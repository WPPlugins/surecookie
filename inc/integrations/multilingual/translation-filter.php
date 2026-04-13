<?php
/**
 * Multilingual Integration - Translation Filter
 *
 * Applies translations to frontend localized data
 * before it reaches the React consent banner.
 *
 * WPML does not need this filter — it translates at the
 * get_option() level via wpml-config.xml admin-texts.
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
 * Translation_Filter class.
 *
 * @since 0.0.1-beta.1
 */
class Translation_Filter {
	use GetInstance;

	/**
	 * Constructor.
	 *
	 * @since 0.0.1-beta.1
	 */
	private function __construct() {
		add_filter( 'surecookie_frontend_localize_data', [ $this, 'translate_frontend_data' ] );
	}

	/**
	 * Apply translations to frontend localized data.
	 *
	 * @param array<string, mixed> $data Frontend localized data.
	 * @return array<string, mixed> Translated data.
	 * @since 0.0.1-beta.1
	 */
	public function translate_frontend_data( array $data ): array {
		if ( ! Init::is_polylang_active() ) {
			return $data;
		}

		$data = $this->translate_settings( $data );
		return $this->translate_categories( $data );
	}

	/**
	 * Translate setting string values.
	 *
	 * @param array<string, mixed> $data Frontend data.
	 * @return array<string, mixed>
	 * @since 0.0.1-beta.1
	 */
	private function translate_settings( array $data ): array {
		foreach ( Init::TRANSLATABLE_KEYS as $key ) {
			if ( empty( $data[ $key ] ) || ! is_string( $data[ $key ] ) ) {
				continue;
			}

			$translated = pll__( $data[ $key ] );

			// Descriptions may contain HTML; single-line strings should not.
			$data[ $key ] = $key === 'message_description'
				? wp_kses_post( $translated )
				: sanitize_text_field( $translated );
		}

		return $data;
	}

	/**
	 * Translate cookie category names and descriptions.
	 *
	 * @param array<string, mixed> $data Frontend data.
	 * @return array<string, mixed>
	 * @since 0.0.1-beta.1
	 */
	private function translate_categories( array $data ): array {
		if ( empty( $data['cookie_categories'] ) || ! is_array( $data['cookie_categories'] ) ) {
			return $data;
		}

		foreach ( $data['cookie_categories'] as $key => $category ) {
			if ( ! is_array( $category ) ) {
				continue;
			}

			if ( ! empty( $category['name'] ) && is_string( $category['name'] ) ) {
				$data['cookie_categories'][ $key ]['name'] = sanitize_text_field( pll__( $category['name'] ) );
			}

			if ( ! empty( $category['description'] ) && is_string( $category['description'] ) ) {
				$data['cookie_categories'][ $key ]['description'] = wp_kses_post( pll__( $category['description'] ) );
			}
		}

		return $data;
	}
}
