<?php
/**
 * Multilingual Integration - Initialization
 *
 * Bootstraps multilingual compatibility for the consent banner.
 * Only activates when WPML or Polylang is installed and active.
 *
 * @package SureCookie\Inc\Integrations\Multilingual
 * @since 0.0.1-beta.1
 */

namespace SureCookie\Inc\Integrations\Multilingual;

use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Init class.
 *
 * @since 0.0.1-beta.1
 */
class Init {
	use GetInstance;

	/**
	 * Translatable string setting keys.
	 *
	 * Single source of truth used by both String_Registration
	 * and Translation_Filter.
	 *
	 * @since 0.0.1-beta.1
	 */
	public const TRANSLATABLE_KEYS = [
		'message_heading',
		'message_description',
		'accept_btn_text',
		'accept_all_btn_text',
		'decline_btn_text',
		'preferences_btn_text',
		'reconsent_button_label',
	];

	/**
	 * Constructor.
	 *
	 * @since 0.0.1-beta.1
	 */
	private function __construct() {
		if ( ! self::is_multilingual_plugin_active() ) {
			return;
		}

		// Polylang: register strings and apply runtime translations.
		// WPML does not need these — it translates at get_option() level via wpml-config.xml.
		if ( self::is_polylang_active() ) {
			String_Registration::get_instance();
			Translation_Filter::get_instance();
		}

		/**
		 * Action: Fires after the multilingual integration is initialized.
		 *
		 * @since 0.0.1-beta.1
		 */
		do_action( 'surecookie_multilingual_initialized' );
	}

	/**
	 * Check if any supported multilingual plugin is active.
	 *
	 * @return bool
	 * @since 0.0.1-beta.1
	 */
	public static function is_multilingual_plugin_active(): bool {
		return self::is_wpml_active() || self::is_polylang_active();
	}

	/**
	 * Check if WPML is active.
	 *
	 * @return bool
	 * @since 0.0.1-beta.1
	 */
	public static function is_wpml_active(): bool {
		return defined( 'ICL_SITEPRESS_VERSION' );
	}

	/**
	 * Check if Polylang is active.
	 *
	 * @return bool
	 * @since 0.0.1-beta.1
	 */
	public static function is_polylang_active(): bool {
		return function_exists( 'pll_register_string' ) && function_exists( 'pll__' );
	}
}
