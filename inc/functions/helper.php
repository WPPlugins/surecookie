<?php
/**
 * Helper
 *
 * @package SureCookie
 * @since 0.0.1
 */

namespace SureCookie\Inc\Functions;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Helper
 * This class will handle all helper functions.
 *
 * @since 1.0.0
 */
class Helper {
	/**
	 * Check if development mode is enabled.
	 *
	 * @since 0.0.1
	 * @return bool True if development mode is enabled.
	 */
	public static function is_development_mode() {
		return defined( 'SURECOOKIE_DEVELOPMENT_MODE' ) && SURECOOKIE_DEVELOPMENT_MODE;
	}

	/**
	 * Recursively decode HTML entities in arrays, objects or strings.
	 *
	 * @param mixed $value Array, object, string or other.
	 * @return mixed Decoded value of the same type.
	 */
	public static function decode_html_entities_recursive( $value ) {
		if ( is_array( $value ) ) {
			foreach ( $value as $key => $item ) {
				$value[ $key ] = self::decode_html_entities_recursive( $item );
			}
			return $value;
		}

		if ( is_object( $value ) ) {
			foreach ( get_object_vars( $value ) as $prop => $item ) {
				$value->{$prop} = self::decode_html_entities_recursive( $item );
			}
			return $value;
		}

		if ( is_string( $value ) ) {
			return html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		}

		// leave ints, bools, null, etc. untouched.
		return $value;
	}

	/**
	 * Check if crons are available and working.
	 *
	 * Returns 'wp_cron' when WP-Cron works normally,
	 * 'server_cron' when DISABLE_WP_CRON is true (hosting panel / server-level cron),
	 * or false when cron is genuinely broken.
	 *
	 * @since 0.0.1
	 * @return string|false 'wp_cron', 'server_cron', or false.
	 */
	public static function are_crons_available() {
		global $wp_version;

		// If we're currently running within a cron, it's obviously working.
		if ( wp_doing_cron() ) {
			return 'wp_cron';
		}

		// DISABLE_WP_CRON is commonly set by hosting panels (Plesk, cPanel, etc.)
		// that replace WP-Cron with a real server cron job — this is actually a
		// better setup than default WP-Cron. Treat it as available.
		if ( defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON ) {
			return 'server_cron';
		}

		// ALTERNATE_WP_CRON uses a redirect-based approach — still functional.
		if ( defined( 'ALTERNATE_WP_CRON' ) && ALTERNATE_WP_CRON ) {
			return 'wp_cron';
		}

		// Check cached status.
		$cached_status = get_option( 'surecookie_cron_test_ok' );

		if ( $cached_status === 'yes' ) {
			return 'wp_cron';
		}
		if ( $cached_status === 'no' ) {
			return false;
		}

		// Prepare cron test request.
		$ssl_verify    = version_compare( $wp_version, '4.0', '<' );
		$doing_wp_cron = sprintf( '%.22F', microtime( true ) );

		$cron_request = apply_filters(
			'surecookie_cron_request',
			[
				'url'  => site_url( 'wp-cron.php?doing_wp_cron=' . $doing_wp_cron ),
				'key'  => $doing_wp_cron,
				'args' => [
					'timeout'   => 5, // phpcs:ignore WordPressVIPMinimum.Performance.RemoteRequestTimeout.timeout_timeout
					'blocking'  => true,
					'sslverify' => apply_filters( 'https_local_ssl_verify', $ssl_verify ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core filter.
				],
			]
		);

		// Ensure blocking is set to true.
		$cron_request['args']['blocking'] = true;

		// Test cron spawn by sending a request to wp-cron.php.
		$result = wp_safe_remote_post( $cron_request['url'], $cron_request['args'] );

		// Handle errors - cache failures to prevent performance issues.
		if ( is_wp_error( $result ) ) {
			update_option( 'surecookie_cron_test_ok', 'no' );
			return false;
		}

		$response_code = wp_remote_retrieve_response_code( $result );

		// Check for non-success HTTP response codes or empty response.
		if ( empty( $response_code ) || $response_code < 200 || $response_code >= 300 ) {
			update_option( 'surecookie_cron_test_ok', 'no' );
			return false;
		}

		// Success - cache the result.
		update_option( 'surecookie_cron_test_ok', 'yes' );
		return 'wp_cron';
	}

	/**
	 * Get SureCookie Agent App API URL.
	 *
	 * Returns the base API URL, handling local development overrides.
	 *
	 * @since 0.0.1
	 * @return string The Agent App API URL.
	 */
	public static function get_agent_app_url(): string {
		$url = defined( 'SURECOOKIE_AGENT_APP_URL' ) ? SURECOOKIE_AGENT_APP_URL : 'https://library.surecookie.com/';

		return rtrim( $url, '/' ) . '/';
	}

	/**
	 * Check if SureCookie Pro is active or not.
	 *
	 * @since 0.0.1
	 * @return bool True if pro is active, false otherwise.
	 */
	public static function is_pro_active() {
		return defined( 'SURECOOKIE_PRO_VERSION' );
	}
}
