<?php
/**
 * Maintenance.
 *
 * @package SureCookie
 * @subpackage SureCookie/Core
 * @since 0.0.1
 */

namespace SureCookie\Core;

use SureCookie\Inc\Traits\GetInstance;

defined( 'ABSPATH' ) || exit;

/**
 * Update Compatibility
 *
 * @package SureCookie
 */
class Maintenance {
	use GetInstance;

	/**
	 *  Constructor
	 */
	public function __construct() {
		if ( is_admin() ) {
			add_action( 'admin_init', self::class . '::init' );
		} else {
			add_action( 'init', self::class . '::init' );
		}
	}

	/**
	 * Init
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public static function init(): void {
		do_action( 'surecookie_update_before' );

		// Get auto saved version number.
		$saved_version = get_option( 'surecookie_saved_version', '' );

		// Update auto saved version number.
		if ( ! $saved_version ) {
			update_option( 'surecookie_saved_version', SURECOOKIE_VERSION );
			return;
		}

		// If equals then return.
		if ( version_compare( strval( $saved_version ), SURECOOKIE_VERSION, '=' ) ) {
			return;
		}

		self::manage_backward();

		// Update auto saved version number.
		update_option( 'surecookie_saved_version', SURECOOKIE_VERSION );

		do_action( 'surecookie_update_after' );

		// Finally flush rewrite rules.
		delete_option( 'rewrite_rules' );
	}

	/**
	 * Manage backward compatibility.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public static function manage_backward(): void {
		$saved_version = strval( get_option( 'surecookie_saved_version', false ) );

		// If the saved version is already set then manage some backward compatibility.
		if ( ! $saved_version ) {
			return;
		}

		// Case 1: Future backward compatibility can be add here.
	}
}
