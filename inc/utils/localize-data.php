<?php
/**
 * Localize Data Utility
 *
 * Centralized utility for managing wp_localize_script data
 *
 * @package SureCookie\Inc\Utils
 */

namespace SureCookie\Inc\Utils;

use SureCookie\Admin\Product_Promotion;
use SureCookie\Inc\Functions\Get;
use SureCookie\Inc\Functions\Helper;
use SureCookie\Inc\Functions\Settings;
use SureCookie\Inc\Modules\Nudges\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class LocalizeData
 *
 * Handles all localized script data for admin and frontend
 */
class LocalizeData {
	/**
	 * Get admin localized data
	 *
	 * @return array<string, mixed> Admin localized data
	 * @since 0.0.1
	 */
	public static function get_admin_data(): array {
		$promotional_plugins = Product_Promotion::get_instance()->get_promotional_plugins_filtered();
		$shuffle_id          = ! empty( $promotional_plugins ) ? wp_rand( 0, count( $promotional_plugins ) - 1 ) : 0;
		$cron_status         = Helper::are_crons_available();

		return apply_filters(
			'surecookie_localized_admin_data',
			[
				// AJAX & REST API.
				'ajaxurl'              => admin_url( 'admin-ajax.php' ),
				'adminUrl'             => admin_url(),
				'nonce'                => wp_create_nonce( 'wp_rest' ),

				// Plugin data.
				'promotionalPlugins'   => $promotional_plugins,
				'promotionalShuffleId' => $shuffle_id,
				'cookieCategories'     => Settings::get( 'cookie_categories' ),
				'colorPalettes'        => Get::color_palette_codes(),
				'nudges'               => Utils::get_instance()->get_nudges(),
				'is_pro_active'        => Helper::is_pro_active(),
				'pricing_link'         => esc_url( 'https://surecookie.com/pro/' ),
				'core_version'         => SURECOOKIE_VERSION,
				'eu_countries'         => Get::eu_countries(),
				'navMenus'             => Get::nav_menus(),

				// Common data.
				'helpLink'             => esc_url( 'https://surecookie.com/docs/' ),
				'whatsNewLink'         => esc_url( 'https://surecookie.com/whats-new/' ),
				'privacyPolicyURL'     => esc_url( 'https://surecookie.com/privacy-policy/' ),
				'isCronAvailable'      => (bool) $cron_status,
				'cronType'             => $cron_status ? $cron_status : 'unavailable',
			]
		);
	}

	/**
	 * Get frontend localized data
	 *
	 * @return array<string, mixed> Frontend localized data.
	 * @since 0.0.1
	 */
	public static function get_frontend_data(): array {
		return array_merge(
			Settings::get_public_settings_dataset(),
			[
				'eu_countries'             => Get::eu_countries(),
				'scanned_cookies'          => Get::all_scanned_cookies(),
				'cookie_policy_page_url'   => Get::cookie_policy_page_details()['url'] ?? '',
				'cookie_policy_page_title' => Get::cookie_policy_page_details()['title'] ?? '',
				'locale'                   => get_locale(),
			]
		);
	}

	/**
	 * Get onboarding localized data
	 *
	 * @return array<string, mixed> Onboarding localized data.
	 * @since 0.0.1
	 */
	public static function get_onboarding_data(): array {
		$cron_status = Helper::are_crons_available();

		return [
			'privacyPolicyURL' => esc_url( 'https://surecookie.com/privacy-policy/' ),
			'isCronAvailable'  => (bool) $cron_status,
			'cronType'         => $cron_status ? $cron_status : 'unavailable',
		];
	}

	/**
	 * Localize admin script
	 *
	 * @param string $script_handle Script handle.
	 * @param string $object_name   Object name for JavaScript.
	 * @return void
	 * @since 0.0.1
	 */
	public static function localize_admin_script( string $script_handle, string $object_name = 'surecookieAdminData' ): void {
		wp_localize_script(
			$script_handle,
			$object_name,
			apply_filters( 'surecookie_admin_localize_data', self::get_admin_data() )
		);
	}

	/**
	 * Localize frontend script
	 *
	 * @param string $script_handle Script handle.
	 * @param string $object_name   Object name for JavaScript.
	 * @return void
	 * @since 0.0.1
	 */
	public static function localize_frontend_script( string $script_handle, string $object_name = 'surecookiePublicSettings' ): void {
		wp_localize_script(
			$script_handle,
			$object_name,
			apply_filters( 'surecookie_frontend_localize_data', self::get_frontend_data() )
		);
	}

	/**
	 * Localize onboarding script
	 *
	 * @param string $script_handle Script handle.
	 * @param string $object_name   Object name for JavaScript.
	 * @return void
	 * @since 0.0.1
	 */
	public static function localize_onboarding_script( string $script_handle, string $object_name = 'surecookieOnboardingData' ): void {
		wp_localize_script(
			$script_handle,
			$object_name,
			apply_filters( 'surecookie_onboarding_localize_data', self::get_onboarding_data() )
		);
	}
}
