<?php
/**
 * Plugin class
 *
 * Handles installed products related REST API endpoints for the SureCookie plugin.
 *
 * @package SureCookie\Inc\API
 */

namespace SureCookie\Inc\API;

use SureCookie\Admin\Product_Promotion;
use SureCookie\Inc\Functions\Get;
use SureCookie\Inc\Functions\SendJson;
use SureCookie\Inc\Traits\GetInstance;
use WP_REST_Server;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Plugin
 *
 * Handles this related REST API endpoints.
 */
class Plugin extends Base {
	use GetInstance;

	/**
	 * Get conflicting plugins.
	 */
	protected const CONFLICTING_PLUGINS = '/plugin/get-conflicts';

	/**
	 * Route get promotional plugins data.
	 */
	protected const GET_PROMOTIONS = '/plugin/get-promotions';

	/**
	 * Register API routes.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route(
			$this->get_api_namespace(),
			self::CONFLICTING_PLUGINS,
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_conflicting_plugins' ],
				'permission_callback' => [ $this, 'validate_permission' ],
			]
		);

		register_rest_route(
			$this->get_api_namespace(),
			self::GET_PROMOTIONS,
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_promotional_plugins_data' ],
				'permission_callback' => [ $this, 'validate_permission' ],
			]
		);
	}

	/**
	 * Get promotional plugins data.
	 *
	 * @param \WP_REST_Request<array<string, mixed>> $request Full data about the request.
	 * @since 0.0.1
	 */
	public function get_promotional_plugins_data( $request ): void {
		$promoting_plugins = Product_Promotion::get_instance()->get_promotional_plugins();

		SendJson::success(
			[
				'message' => __( 'Promotional plugins data retrieved.', 'surecookie' ),
				'plugins' => $promoting_plugins,
			]
		);
	}

	/**
	 * Get plugins that can be conflicting with the main plugin.
	 *
	 * @param \WP_REST_Request<array<string, mixed>> $request Full data about the request.
	 * @since 0.0.1
	 */
	public function get_conflicting_plugins( $request ): void {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins    = get_plugins();
		$active_plugins = Get::option( 'active_plugins', [], 'array' );

		$conflicting_plugins = [];

		foreach ( $all_plugins as $plugin_path => $plugin_data ) {
			if ( in_array( $plugin_path, $active_plugins, true ) ) {
				if ( strpos( $plugin_path, 'surecookie' ) !== false ) {
					continue;
				}

				// Check if plugin name or description matches our criteria based on the keywords.
				$plugin_name        = strtolower( $plugin_data['Name'] );
				$plugin_description = strtolower( $plugin_data['Description'] );
				$text_domain        = isset( $plugin_data['TextDomain'] ) ? strtolower( $plugin_data['TextDomain'] ) : '';
				$keywords           = $this->get_plugins_keywords();

				$is_conflicting = false;
				foreach ( $keywords as $keyword ) {
					if (
						strpos( $plugin_name, $keyword ) !== false ||
						strpos( $plugin_description, $keyword ) !== false ||
						strpos( $text_domain, $keyword ) !== false
					) {
						$is_conflicting = true;
						break;
					}
				}

				if ( $is_conflicting ) {
					// Extract plugin slug from path for icon URL.
					$slug = strpos( $plugin_path, '/' ) !== false
						? dirname( $plugin_path )
						: str_replace( '.php', '', $plugin_path );

					$conflicting_plugins[ $plugin_path ] = [
						'name'          => $plugin_data['Name'],
						'slug'          => $slug,
						'path'          => $plugin_path,
						'version'       => $plugin_data['Version'],
						'description'   => $plugin_data['Description'],
						'managementUrl' => $this->get_plugin_management_url( $plugin_path ),
						'icon'          => "https://ps.w.org/{$slug}/assets/icon-256x256.png",
					];
				}
			}
		}

		SendJson::success(
			[
				'message' => __( 'Conflicting plugins retrieved.', 'surecookie' ),
				'plugins' => array_values( $conflicting_plugins ),
			]
		);
	}

	/**
	 * Get the plugins screen URL for a plugin.
	 *
	 * @param string $plugin_path Plugin path.
	 * @since 0.0.1
	 * @return string
	 */
	private function get_plugin_management_url( string $plugin_path ): string {
		$plugin_slug = strpos( $plugin_path, '/' ) !== false
			? dirname( $plugin_path )
			: str_replace( '.php', '', $plugin_path );

		return (string) add_query_arg(
			[
				'plugin_status' => 'all',
				's'             => $plugin_slug,
			],
			self_admin_url( 'plugins.php' )
		);
	}

	/**
	 * Get keywords of plugins that might be conflicting with the main plugin.
	 *
	 * @return array<string> List of associated plugin keywords to check.
	 * @since 0.0.1
	 */
	private function get_plugins_keywords() {
		return [
			'gdpr',
			'ccpa',
			'eu-law',
			'compliance',
			'cookie-law',
			'data-protection',
			'trustarc',
			'iubenda',
			'onetrust',
			'cookiebot',
			'cookieyes',
			'cookie-notice',
			'cookie-manager',
			'cookie-control',
			'cookiehub',
			'webtoffee',
			'wpgdpr',
			'moove-gdpr',
			'borlabs',
			'real-cookie-banner',
			'complianz',
			'optanon',
			'cookie consent',
			'privacy policy',
			'eprivacy',
			'cookie banner',
			'consent management',
			'cookie preference',
			'cookie popup',
			'cookie widget',
			'eu cookie law',
			'california consumer privacy',
			'personal data protection',
			'cookie regulation',
			'privacy compliance',
			'data privacy',
			'user consent',
			'cookie tracking',
			'cookie solution',
		];
	}
}
