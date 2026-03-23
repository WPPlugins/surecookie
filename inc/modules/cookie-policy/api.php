<?php
/**
 * Cookie Policy API class.
 *
 * Handles REST API endpoint for auto-generating cookie policy pages.
 *
 * @package SureCookie\Inc\Modules\CookiePolicy
 * @since 1.0.0-alpha.1
 */

namespace SureCookie\Inc\Modules\CookiePolicy;

use SureCookie\Inc\API\Base;
use SureCookie\Inc\Functions\SendJson;
use SureCookie\Inc\Functions\Settings;
use SureCookie\Inc\Traits\GetInstance;
use WP_REST_Request;
use WP_REST_Server;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Api
 *
 * @package SureCookie\Inc\Modules\CookiePolicy
 * @since 1.0.0-alpha.1
 */
class Api extends Base {
	use GetInstance;

	/**
	 * Route for generating a cookie policy page.
	 */
	protected const GENERATE_PAGE = '/cookie-policy/generate-page';

	/**
	 * Register API routes.
	 *
	 * @since 1.0.0-alpha.1
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route(
			$this->get_api_namespace(),
			self::GENERATE_PAGE,
			[
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => [ $this, 'generate_page' ],
				'permission_callback' => [ $this, 'validate_permission' ],
			]
		);
	}

	/**
	 * Generate a cookie policy page.
	 *
	 * Creates a published WordPress page containing the cookie policy shortcode.
	 * If a valid published page already exists, returns its details instead.
	 *
	 * @param WP_REST_Request $request REST request object.
	 * @return void
	 * @since 1.0.0-alpha.1
	 */
	public function generate_page( WP_REST_Request $request ): void {
		// Check if a valid cookie policy page already exists.
		$existing_id = absint( Settings::get( 'cookie_policy_page_id' ) );

		if ( $existing_id > 0 ) {
			$page = get_post( $existing_id );

			if ( $page instanceof \WP_Post && $page->post_status === 'publish' && $page->post_type === 'page' ) {
				SendJson::success(
					[
						'message'        => __( 'Cookie Policy page already exists.', 'surecookie' ),
						'page_id'        => $page->ID,
						'edit_url'       => get_edit_post_link( $page->ID, 'raw' ),
						'view_url'       => get_permalink( $page->ID ),
						'already_exists' => true,
					]
				);
				return; // wp_send_json exits, but return for clarity.
			}
		}

		// Create a new cookie policy page.
		$page_id = wp_insert_post(
			[
				'post_title'   => __( 'Cookie Policy', 'surecookie' ),
				'post_content' => self::get_default_page_content(),
				'post_status'  => 'publish',
				'post_type'    => 'page',
			],
			true
		);

		if ( is_wp_error( $page_id ) ) {
			SendJson::error(
				[
					'message' => $page_id->get_error_message(),
				]
			);
			return;
		}

		// Save the new page ID to plugin settings.
		Settings::update( 'cookie_policy_page_id', $page_id );

		SendJson::success(
			[
				'message'        => __( 'Cookie Policy page created successfully.', 'surecookie' ),
				'page_id'        => $page_id,
				'edit_url'       => get_edit_post_link( $page_id, 'raw' ),
				'view_url'       => get_permalink( $page_id ),
				'already_exists' => false,
			]
		);
	}

	/**
	 * Build the default page content with paragraph blocks and shortcode.
	 *
	 * The disclaimer text is inserted as native WordPress paragraph blocks so
	 * that end-users can freely edit it in the block editor. The shortcode
	 * block at the end renders the dynamic cookie tables.
	 *
	 * @since 1.0.0-alpha.1
	 * @return string Block-editor-ready post content.
	 */
	private static function get_default_page_content(): string {
		$paragraphs = [
			__( 'This website uses cookies and similar tracking technologies to ensure you get the best experience. Cookies are small text files that are placed on your device when you visit a website. They are widely used to make websites work efficiently and to provide information to the website owners.', 'surecookie' ),
			__( 'We use cookies for various purposes, including ensuring the basic functionality of the website, enhancing your browsing experience, analyzing site traffic, and personalizing content. Some cookies are essential for the website to function properly, while others help us understand how you interact with our site so we can improve it.', 'surecookie' ),
			__( 'You can manage your cookie preferences at any time through the cookie consent banner or the preferences option available on this website. Below you will find detailed information about the cookies we use, organized by category, including their purpose and duration.', 'surecookie' ),
		];

		$content = '';

		foreach ( $paragraphs as $paragraph ) {
			$content .= '<!-- wp:paragraph -->' . "\n";
			$content .= '<p>' . esc_html( $paragraph ) . '</p>' . "\n";
			$content .= '<!-- /wp:paragraph -->' . "\n\n";
		}

		$content .= '<!-- wp:shortcode -->' . "\n";
		$content .= '[surecookie_cookie_policy_content]' . "\n";
		$content .= '<!-- /wp:shortcode -->';

		return $content;
	}
}
