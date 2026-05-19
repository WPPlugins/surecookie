<?php
/**
 * Credentials Reset Notice handler for SureCookie plugin.
 *
 * Surfaces a one-time admin notice to beta-testers transitioning from the
 * legacy `md5(base64_encode($domain))` scanner authentication scheme to the
 * new per-site sk_* credentials issued by the SaaS register flow (issue #473).
 *
 * The gate is data-driven, not version-driven: a notice fires only when the
 * user has previously run a scan (legacy scheme was in use) AND the new
 * credentials option is still empty (re-registration hasn't happened yet).
 * Once the plugin auto-re-registers on the next scan, the gate closes and
 * the notice disappears naturally.
 *
 * @package    SureCookie
 * @subpackage SureCookie\Admin
 * @since      0.0.1-beta.3
 */

namespace SureCookie\Admin;

use SureCookie\Inc\Traits\GetInstance;

defined( 'ABSPATH' ) || exit;

/**
 * Credentials Reset Notice.
 *
 * Registers an info-style notice via the BSF_Admin_Notices library (matches
 * the {@see Rating_Notice} pattern). The library handles dismissal tracking,
 * AJAX dismissal, repeat scheduling, and the WordPress notice chrome; this
 * class only owns the eligibility gate and the message body.
 *
 * @since 0.0.1-beta.3
 */
class Credentials_Reset_Notice {
	use GetInstance;

	/**
	 * Unique notice ID used by BSF_Admin_Notices for dismissal tracking.
	 *
	 * @since 0.0.1-beta.3
	 */
	private const NOTICE_ID = 'surecookie-credentials-reset-notice';

	/**
	 * Constructor.
	 *
	 * @since 0.0.1-beta.3
	 */
	public function __construct() {
		add_action( 'admin_notices', [ $this, 'display_notice' ] );
	}

	/**
	 * Register the notice with BSF_Admin_Notices when the eligibility gate is met.
	 *
	 * Short-circuits (in order) when:
	 *  - the current user lacks {@see SURECOOKIE_CAPABILITY},
	 *  - the `surecookie_show_credentials_reset_notice` filter returns false,
	 *  - the user never ran a scan under the legacy scheme (nothing to migrate),
	 *  - new credentials have already been issued (re-registration succeeded).
	 *
	 * @since 0.0.1-beta.3
	 * @return void
	 */
	public function display_notice(): void {
		if ( ! current_user_can( SURECOOKIE_CAPABILITY ) ) {
			return;
		}

		/**
		 * Allow third parties (agencies, managed hosts) to suppress the
		 * credentials reset notice entirely.
		 *
		 * @since 0.0.1-beta.3
		 * @param bool $show Whether to register the notice. Default true.
		 */
		if ( ! apply_filters( 'surecookie_show_credentials_reset_notice', true ) ) {
			return;
		}

		if ( ! $this->needs_notice() ) {
			return;
		}

		if ( ! class_exists( 'BSF_Admin_Notices' ) ) {
			require_once SURECOOKIE_DIR . 'inc/lib/astra-notices/class-bsf-admin-notices.php';
		}

		\BSF_Admin_Notices::add_notice(
			[
				'id'                         => self::NOTICE_ID,
				'type'                       => 'info',
				'message'                    => $this->build_message(),
				'repeat-notice-after'        => WEEK_IN_SECONDS,
				'display-with-other-notices' => true,
				'capability'                 => SURECOOKIE_CAPABILITY,
			]
		);
	}

	/**
	 * Eligibility gate — true when the user has a legacy scan history but no
	 * new credentials yet.
	 *
	 * This is intentionally data-driven (not version-driven): once the plugin
	 * auto-re-registers on the next scan and writes
	 * {@see SURECOOKIE_SITE_CREDENTIALS_OPTION}, this returns false and the
	 * notice stops surfacing — no version comparison required.
	 *
	 * @since 0.0.1-beta.3
	 * @return bool
	 */
	private function needs_notice(): bool {
		// The user never scanned under the legacy scheme — nothing to migrate.
		if ( ! get_option( 'surecookie_first_scan_started_flag', false ) ) {
			return false;
		}

		// The user has already been issued new sk_* credentials — gate closes.
		$creds = get_option( SURECOOKIE_SITE_CREDENTIALS_OPTION, [] );
		if ( is_array( $creds ) && ! empty( $creds['api_key'] ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Build the HTML markup for the notice body.
	 *
	 * Mirrors {@see Rating_Notice::build_message()} so styling inherits from
	 * the shared BSF_Admin_Notices stylesheet already enqueued by the library.
	 *
	 * The "Got it" link carries the `astra-notice-close` class which the
	 * library's dismissal handler intercepts.
	 *
	 * @since 0.0.1-beta.3
	 * @return string
	 */
	private function build_message(): string {
		$logo_url = SURECOOKIE_URL . 'assets/images/surecookie--brand-colored.svg';

		ob_start();
		?>
		<div class="notice-image">
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				class="custom-logo"
				alt="SureCookie"
			/>
		</div>
		<div class="notice-content">
			<div class="notice-heading">
				<?php esc_html_e( 'SureCookie scanner credentials reset', 'surecookie' ); ?>
			</div>
			<?php
			esc_html_e(
				'For improved security, your SureCookie scanner credentials have been reset. The next time you run a cookie scan, the plugin will automatically re-register with the SureCookie service — no action is required from you.',
				'surecookie'
			);
			?>
			<br />
			<div class="astra-review-notice-container">
				<a href="#" class="button-primary astra-notice-close">
					<?php esc_html_e( 'Got it', 'surecookie' ); ?>
				</a>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
