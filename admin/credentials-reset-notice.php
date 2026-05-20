<?php
/**
 * Credentials Reset Notice — surfaces when an authenticated install lost its
 * scanner credentials (issue #473). Dismissing clears `surecookie_auth` so
 * the user re-runs the Connect flow.
 *
 * Will have to remove this notice after 1 update.
 *
 * @package    SureCookie
 * @subpackage SureCookie\Admin
 * @since      0.0.1-beta.4
 */

namespace SureCookie\Admin;

use SureCookie\Inc\Modules\Auth\Controller as AuthController;
use SureCookie\Inc\Traits\GetInstance;

defined( 'ABSPATH' ) || exit;

/**
 * Eligibility gate + message body. BSF_Admin_Notices owns the chrome + dismissal.
 *
 * @since 0.0.1-beta.4
 */
class Credentials_Reset_Notice {
	use GetInstance;

	/**
	 * Notice ID used by BSF_Admin_Notices for dismissal tracking.
	 *
	 * @since 0.0.1-beta.4
	 */
	private const NOTICE_ID = 'surecookie-credentials-reset-notice';

	/**
	 * Constructor.
	 *
	 * @since 0.0.1-beta.4
	 */
	public function __construct() {
		add_action( 'admin_notices', [ $this, 'display_notice' ] );

		// BSF persists dismissal as user_meta (key=NOTICE_ID, value='notice-dismissed'), cap+nonce verified upstream.
		add_action( 'added_user_meta', [ $this, 'force_reauth_on_dismissal' ], 10, 4 );
		add_action( 'updated_user_meta', [ $this, 'force_reauth_on_dismissal' ], 10, 4 );
	}

	/**
	 * Register the notice with BSF_Admin_Notices when eligible.
	 *
	 * @since 0.0.1-beta.4
	 * @return void
	 */
	public function display_notice(): void {
		if ( ! current_user_can( SURECOOKIE_CAPABILITY ) ) {
			return;
		}

		/**
		 * Suppress the credentials reset notice (agencies, managed hosts).
		 *
		 * @since 0.0.1-beta.4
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
	 * Eligibility — scanned before, no new sk_* yet, currently authed.
	 *
	 * @since 0.0.1-beta.4
	 * @return bool
	 */
	private function needs_notice(): bool {
		$creds = get_option( SURECOOKIE_SITE_CREDENTIALS_OPTION, [] );
		if ( is_array( $creds ) && ! empty( $creds['api_key'] ) ) {
			return false;
		}

		// Anonymous scanners re-register silently — only nag authed users.
		return (bool) AuthController::get_instance()->get_auth_status();
	}

	/**
	 * Clear `surecookie_auth` when the user dismisses this notice.
	 *
	 * @since 0.0.1-beta.4
	 * @param int    $meta_id    Meta row ID (unused).
	 * @param int    $user_id    User ID (unused).
	 * @param string $meta_key   Meta key.
	 * @param mixed  $meta_value Meta value.
	 * @return void
	 */
	public function force_reauth_on_dismissal( $meta_id, $user_id, $meta_key, $meta_value ): void {
		if ( $meta_key !== self::NOTICE_ID || $meta_value !== 'notice-dismissed' ) {
			return;
		}

		AuthController::get_instance()->clear_auth();
	}

	/**
	 * Build the notice HTML. `astra-notice-close` triggers BSF's dismiss AJAX.
	 *
	 * @since 0.0.1-beta.4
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
				<?php esc_html_e( 'Reconnect SureCookie to continue', 'surecookie' ); ?>
			</div>
			<?php
			esc_html_e(
				'For improved security, your SureCookie scanner credentials have been reset. To keep your account-linked scans working, please reconnect SureCookie from the plugin settings - dismissing this notice will sign you out of the agent app until you reconnect.',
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
