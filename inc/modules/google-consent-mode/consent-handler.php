<?php
/**
 * Google Consent Mode - Consent Handler
 *
 * Handles default consent script output and consent state updates.
 *
 * @package SureCookie
 * @since 0.0.0-alpha.1
 */

namespace SureCookie\Inc\Modules\GoogleConsentMode;

use SureCookie\Inc\Functions\Settings;
use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Consent_Handler class.
 *
 * Outputs default consent script and handles consent state management.
 *
 * @since 0.0.0-alpha.1
 */
class Consent_Handler {
	use GetInstance;

	/**
	 * Pre-generated consent script HTML.
	 *
	 * @var string
	 */
	private $consent_script = '';

	/**
	 * Constructor.
	 *
	 * @since 0.0.0-alpha.1
	 */
	private function __construct() {
		// Use output buffering to inject consent script at start of <head>.
		// This guarantees execution before any tracking scripts (Critical Fix #4).
		add_action( 'template_redirect', [ $this, 'start_output_buffer' ], 1 );
	}

	/**
	 * Start output buffering to inject consent script.
	 *
	 * @return void
	 * @since 0.0.0-alpha.1
	 */
	public function start_output_buffer(): void {
		// Skip on admin pages.
		if ( is_admin() ) {
			return;
		}

		// Skip if GCM not enabled.
		if ( ! Settings::get( 'gcm_enabled' ) ) {
			return;
		}

		// Pre-generate the consent script before starting the output buffer.
		// This avoids calling ob_start() inside the buffer callback (which PHP forbids).
		$this->consent_script = $this->generate_consent_script();

		// Start output buffering.
		ob_start( [ $this, 'inject_consent_script' ] );
	}

	/**
	 * Inject consent script into HTML buffer.
	 *
	 * @param string $buffer HTML buffer.
	 * @return string Modified HTML buffer with consent script.
	 * @since 0.0.0-alpha.1
	 */
	public function inject_consent_script( $buffer ) {
		// Check for conflicts before injecting.
		if ( $this->has_consent_mode_conflict() ) {
			return $buffer;
		}

		// Detect Google services from enqueued scripts or raw HTML in the buffer.
		if ( ! $this->has_google_services( $buffer ) ) {
			return $buffer;
		}

		// Inject pre-generated script immediately after <head> tag.
		$script = $this->consent_script;
		$buffer = preg_replace_callback(
			'/(<head[^>]*>)/i',
			static function ( $matches ) use ( $script ) {
				return $matches[1] . $script;
			},
			$buffer,
			1
		) ?? $buffer;

		return $buffer;
	}

	/**
	 * Show admin notice about Google Site Kit conflict.
	 *
	 * @return void
	 * @since 0.0.0-alpha.1
	 */
	public function show_site_kit_conflict_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		?>
		<div class="notice notice-warning">
			<p>
				<strong><?php esc_html_e( 'SureCookie:', 'surecookie' ); ?></strong>
				<?php
				esc_html_e(
					'Google Site Kit\'s Consent Mode is active. Please disable it in Site Kit settings to use SureCookie\'s implementation.',
					'surecookie'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Generate consent script HTML.
	 *
	 * @return string Consent script HTML.
	 * @since 0.0.0-alpha.1
	 */
	private function generate_consent_script() {
		// Parse consent cookie with security validation (Critical Fix #6).
		$consent_cookie = $this->parse_consent_cookie();

		// Check for Global Privacy Control (CCPA) - Critical Fix #3.
		$gpc_enabled = $this->is_gpc_enabled();

		// Determine preferences.
		if ( $gpc_enabled ) {
			// Respect GPC signal - deny all tracking.
			$preferences = [
				'essential'  => true,
				'functional' => false,
				'analytics'  => false,
				'marketing'  => false,
			];
		} elseif ( $consent_cookie && isset( $consent_cookie['preferences'] ) ) {
			// User has existing consent.
			$preferences = $consent_cookie['preferences'];
		} else {
			// First-time visitor - deny all except essential.
			$preferences = [
				'essential'  => true,
				'functional' => false,
				'analytics'  => false,
				'marketing'  => false,
			];
		}

		// Map to Google consent parameters.
		$consent_state = $this->map_to_google_consent( $preferences );

		// Get settings with validation.
		$developer_id = $this->validate_developer_id( Settings::get( 'gcm_developer_id' ) );
		$wait_time    = $this->validate_wait_time( Settings::get( 'gcm_wait_for_update' ) );

		// Add required parameters (Critical Fix #1 - wait_for_update).
		$consent_state['wait_for_update'] = $wait_time;

		// Add optional advanced parameters.
		if ( Settings::get( 'gcm_url_passthrough' ) ) {
			$consent_state['url_passthrough'] = true;
		}

		if ( Settings::get( 'gcm_ads_data_redaction' ) ) {
			$consent_state['ads_data_redaction'] = true;
		}

		// Use JSON_HEX_* flags for XSS prevention (security hardening).
		$json_state = wp_json_encode(
			$consent_state,
			JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		// Build script HTML.
		$output  = '<script data-cfasync="false" data-surecookie-gcm="default">' . "\n";
		$output .= 'window.dataLayer = window.dataLayer || [];' . "\n";
		$output .= 'function gtag(){dataLayer.push(arguments);}' . "\n";
		if ( $developer_id ) {
			$output .= 'gtag(\'set\', \'developer_id.' . esc_js( $developer_id ) . '\', true);' . "\n";
		}
		$output .= 'gtag(\'consent\', \'default\', ' . $json_state . ');' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already JSON-encoded with XSS flags.
		$output .= '</script>';

		return $output;
	}

	/**
	 * Parse consent cookie with security validation.
	 *
	 * Critical Fix #6: Secure cookie parsing.
	 *
	 * @return array<string, mixed>|null Parsed consent data or null if invalid.
	 * @since 0.0.0-alpha.1
	 */
	private function parse_consent_cookie() {
		if ( ! isset( $_COOKIE['surecookie_user_consent'] ) ) {
			return null;
		}

		// Sanitize cookie value.
		$cookie_value = sanitize_text_field( wp_unslash( $_COOKIE['surecookie_user_consent'] ) );

		// Decode JSON with error handling.
		$decoded = json_decode( urldecode( $cookie_value ), true );

		// Validate structure.
		if ( ! is_array( $decoded ) ||
			! isset( $decoded['preferences'] ) ||
			! is_array( $decoded['preferences'] ) ) {
			return null;
		}

		// Validate required preference keys.
		$required_keys = [ 'essential', 'functional', 'analytics', 'marketing' ];
		foreach ( $required_keys as $key ) {
			if ( ! isset( $decoded['preferences'][ $key ] ) ) {
				return null;
			}
		}

		return $decoded;
	}

	/**
	 * Check if Global Privacy Control (GPC) is enabled.
	 *
	 * Critical Fix #3: GPC support for CCPA compliance.
	 *
	 * @return bool True if GPC signal detected.
	 * @since 0.0.0-alpha.1
	 */
	private function is_gpc_enabled() {
		return isset( $_SERVER['HTTP_SEC_GPC'] ) && $_SERVER['HTTP_SEC_GPC'] === '1';
	}

	/**
	 * Map SureCookie categories to Google consent parameters.
	 *
	 * @param array<string, mixed> $preferences User preferences.
	 * @return array<string, mixed> Google consent state.
	 * @since 0.0.0-alpha.1
	 */
	private function map_to_google_consent( $preferences ) {
		$mapping = [
			'ad_storage'            => $preferences['marketing'] ? 'granted' : 'denied',
			'ad_user_data'          => $preferences['marketing'] ? 'granted' : 'denied',
			'ad_personalization'    => $preferences['marketing'] ? 'granted' : 'denied',
			'analytics_storage'     => $preferences['analytics'] ? 'granted' : 'denied',
			'functionality_storage' => $preferences['functional'] ? 'granted' : 'denied',
			'security_storage'      => 'granted', // Always granted (essential).
		];

		/**
		 * Filter: Allow developers to customize category mapping.
		 *
		 * @param array $mapping    Google consent parameters.
		 * @param array $preferences User category preferences.
		 * @since 0.0.0-alpha.1
		 */
		return apply_filters( 'surecookie_google_consent_mapping', $mapping, $preferences );
	}

	/**
	 * Validate developer ID.
	 *
	 * Critical Fix #5: Input validation.
	 *
	 * @param string $value Developer ID value.
	 * @return string Validated developer ID or empty string.
	 * @since 0.0.0-alpha.1
	 */
	private function validate_developer_id( $value ) {
		// Allow alphanumeric, underscore, and dots only.
		if ( ! preg_match( '/^[a-zA-Z0-9_.]*$/', $value ) ) {
			return '';
		}

		return $value;
	}

	/**
	 * Validate wait time.
	 *
	 * Critical Fix #5: Input validation.
	 *
	 * @param int $value Wait time in milliseconds.
	 * @return int Validated wait time (0-2000ms).
	 * @since 0.0.0-alpha.1
	 */
	private function validate_wait_time( $value ) {
		$int_value = absint( $value );
		return min( max( $int_value, 0 ), 2000 ); // Clamp to 0-2000ms range.
	}

	/**
	 * Detect Google services from enqueued scripts or raw HTML buffer.
	 *
	 * First checks the Service_Detector (enqueued scripts with transient cache),
	 * then falls back to scanning the HTML buffer for Google service URLs.
	 * This catches scripts added via WPCode, theme header, or other non-enqueued methods.
	 *
	 * @param string $buffer HTML buffer to scan as fallback.
	 * @return bool True if any Google service detected.
	 * @since 0.0.0-alpha.1
	 */
	private function has_google_services( $buffer ) {
		// Fast path: check cached enqueued script detection first.
		$service_detector = Service_Detector::get_instance();
		if ( $service_detector->has_google_services() ) {
			return true;
		}

		// Fallback: scan HTML buffer for raw Google script tags.
		$google_domains = [
			'googletagmanager.com/gtag/js',
			'googletagmanager.com/gtm.js',
			'google-analytics.com/analytics.js',
			'googleadservices.com',
			'googlesyndication.com',
		];

		foreach ( $google_domains as $domain ) {
			if ( strpos( $buffer, $domain ) !== false ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Check for Google Consent Mode conflicts with other plugins.
	 *
	 * Critical Fix #10: Google Site Kit conflict detection.
	 *
	 * @return bool True if conflict detected.
	 * @since 0.0.0-alpha.1
	 */
	private function has_consent_mode_conflict() {
		// Check for Google Site Kit.
		if ( class_exists( 'Google\Site_Kit\Core\Consent_Mode\Consent_Mode' ) ) {
			$sitekit_options = get_option( 'googlesitekit_consent_mode', [] );

			if ( ! empty( $sitekit_options['enabled'] ) ) {
				// Show admin notice about conflict.
				add_action( 'admin_notices', [ $this, 'show_site_kit_conflict_notice' ] );
				return true;
			}
		}

		return false;
	}
}
