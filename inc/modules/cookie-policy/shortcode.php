<?php
/**
 * Cookie Policy Content Shortcode.
 *
 * Registers [surecookie_cookie_policy_content] shortcode that renders
 * dynamically generated cookie tables grouped by category.
 *
 * @package SureCookie\Inc\Modules\CookiePolicy
 * @since 1.0.0-alpha.1
 */

namespace SureCookie\Inc\Modules\CookiePolicy;

use SureCookie\Inc\Functions\Get;
use SureCookie\Inc\Functions\Settings;
use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Shortcode
 *
 * @since 1.0.0-alpha.1
 */
class Shortcode {
	use GetInstance;

	/**
	 * Constructor.
	 *
	 * @since 1.0.0-alpha.1
	 */
	private function __construct() {
		add_shortcode( 'surecookie_cookie_policy_content', [ $this, 'render' ] );
	}

	/**
	 * Render the cookie policy content shortcode.
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 * @return string Rendered HTML.
	 * @since 1.0.0-alpha.1
	 */
	public function render( $atts ): string {
		$atts = shortcode_atts( [], $atts, 'surecookie_cookie_policy_content' );

		wp_enqueue_style(
			'surecookie-cookie-policy',
			SURECOOKIE_URL . 'assets/css/cookie-policy.css',
			[],
			SURECOOKIE_VERSION
		);

		$output = '<div class="surecookie-cookie-policy">';

		// Cookie tables grouped by category.
		$output .= self::build_cookie_tables();

		$output .= '</div>';

		return $output;
	}

	/**
	 * Build HTML cookie tables grouped by category.
	 *
	 * Merges scanned and custom cookies per category and renders a table
	 * for each non-empty category.
	 *
	 * @since 1.0.0-alpha.1
	 * @return string HTML tables.
	 */
	private static function build_cookie_tables(): string {
		$categories     = Settings::get( 'cookie_categories' );
		$scanned_raw    = Get::option( SURECOOKIE_SCANNED_COOKIES_OPTION, [], 'array' );
		$custom_grouped = Get::formatted_custom_cookies();

		if ( ! is_array( $categories ) || empty( $categories ) ) {
			return '';
		}

		$html = '';

		foreach ( $categories as $category ) {
			if ( ! is_array( $category ) || empty( $category['id'] ) ) {
				continue;
			}

			$category_id = $category['id'];
			$cookies     = self::get_merged_cookies( $category_id, $scanned_raw, $custom_grouped );

			if ( empty( $cookies ) ) {
				continue;
			}

			$html .= '<div class="surecookie-cookie-policy-category">';
			$html .= '<h3>' . esc_html( $category['name'] ?? '' ) . '</h3>';

			if ( ! empty( $category['description'] ) ) {
				$html .= '<p>' . esc_html( $category['description'] ) . '</p>';
			}

			$html .= '<div class="surecookie-cookie-policy-table-wrap">';
			$html .= '<table class="surecookie-cookie-policy-table">';
			$html .= '<thead><tr>';
			$html .= '<th scope="col">' . esc_html__( 'Cookie Name', 'surecookie' ) . '</th>';
			$html .= '<th scope="col">' . esc_html__( 'Purpose', 'surecookie' ) . '</th>';
			$html .= '<th scope="col">' . esc_html__( 'Duration', 'surecookie' ) . '</th>';
			$html .= '</tr></thead>';
			$html .= '<tbody>';

			foreach ( $cookies as $cookie ) {
				$name     = esc_html( $cookie['name'] ?? '' );
				$purpose  = esc_html( $cookie['description'] ?? $cookie['purpose'] ?? '' );
				$duration = esc_html( self::format_duration( $cookie ) );

				$html .= '<tr>';
				$html .= '<td>' . $name . '</td>';
				$html .= '<td>' . ( ! empty( $purpose ) ? $purpose : '-' ) . '</td>';
				$html .= '<td>' . ( ! empty( $duration ) ? $duration : '-' ) . '</td>';
				$html .= '</tr>';
			}

			$html .= '</tbody></table>';
			$html .= '</div>'; // table-wrap.
			$html .= '</div>'; // category.
		}

		return $html;
	}

	/**
	 * Merge scanned and custom cookies for a given category.
	 *
	 * @param string                                    $category_id    Category identifier.
	 * @param array<string, array<int, mixed>>          $scanned_raw    Raw scanned cookies grouped by category.
	 * @param array<string, list<array<string, mixed>>> $custom_grouped Custom cookies grouped by category.
	 * @return array<int, array<string, mixed>> Merged cookie list.
	 * @since 1.0.0-alpha.1
	 */
	private static function get_merged_cookies( string $category_id, array $scanned_raw, array $custom_grouped ): array {
		$scanned = [];
		$custom  = [];

		if ( isset( $scanned_raw[ $category_id ] ) && is_array( $scanned_raw[ $category_id ] ) ) {
			$scanned = $scanned_raw[ $category_id ];
		}

		if ( isset( $custom_grouped[ $category_id ] ) && is_array( $custom_grouped[ $category_id ] ) ) {
			$custom = $custom_grouped[ $category_id ];
		}

		return array_merge( $scanned, $custom );
	}

	/**
	 * Format a cookie duration for display.
	 *
	 * @param array<string, mixed> $cookie Cookie data.
	 * @return string Formatted duration string.
	 * @since 1.0.0-alpha.1
	 */
	private static function format_duration( array $cookie ): string {
		if ( ! empty( $cookie['duration'] ) ) {
			return (string) $cookie['duration'];
		}

		if ( ! empty( $cookie['expires'] ) ) {
			return (string) $cookie['expires'];
		}

		return '';
	}
}
