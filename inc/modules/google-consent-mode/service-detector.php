<?php
/**
 * Google Consent Mode - Service Detector
 *
 * Detects if the site uses Google services (GTM, GA, Ads) with transient caching.
 *
 * @package SureCookie
 * @since 0.0.0-alpha.1
 */

namespace SureCookie\Inc\Modules\GoogleConsentMode;

use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Service_Detector class.
 *
 * Detects Google services on the site and caches the result for 24 hours.
 *
 * @since 0.0.0-alpha.1
 */
class Service_Detector {
	use GetInstance;

	/**
	 * Transient key for caching detection results.
	 *
	 * @since 0.0.0-alpha.1
	 */
	private const TRANSIENT_KEY = 'surecookie_gcm_services_detected';

	/**
	 * Cache duration (24 hours).
	 *
	 * @since 0.0.0-alpha.1
	 */
	private const CACHE_DURATION = DAY_IN_SECONDS;

	/**
	 * Check if site has Google services.
	 *
	 * Returns cached result if available, otherwise detects and caches.
	 *
	 * @return bool True if Google services detected, false otherwise.
	 * @since 0.0.0-alpha.1
	 */
	public function has_google_services() {
		$cached = get_transient( self::TRANSIENT_KEY );

		if ( $cached !== false ) {
			return (bool) $cached;
		}

		$detected = $this->detect_services();
		set_transient( self::TRANSIENT_KEY, $detected, self::CACHE_DURATION );

		return $detected;
	}

	/**
	 * Clear cached detection results.
	 *
	 * Call this when settings change to force re-detection.
	 *
	 * @return bool True if cache cleared successfully.
	 * @since 0.0.0-alpha.1
	 */
	public function clear_cache() {
		return delete_transient( self::TRANSIENT_KEY );
	}

	/**
	 * Detect Google services on the site.
	 *
	 * Checks for GTM, GA4, and Google Ads in enqueued scripts.
	 *
	 * @return bool True if any Google service detected.
	 * @since 0.0.0-alpha.1
	 */
	private function detect_services() {
		// Check for GTM.
		if ( $this->has_gtm() ) {
			return true;
		}

		// Check for Google Analytics.
		if ( $this->has_google_analytics() ) {
			return true;
		}

		// Check for Google Ads.
		if ( $this->has_google_ads() ) {
			return true;
		}

		return false;
	}

	/**
	 * Check if Google Tag Manager is present.
	 *
	 * @return bool True if GTM detected.
	 * @since 0.0.0-alpha.1
	 */
	private function has_gtm() {
		global $wp_scripts;

		if ( ! $wp_scripts instanceof \WP_Scripts ) {
			return false;
		}

		// Check enqueued scripts for GTM.
		foreach ( $wp_scripts->queue as $handle ) {
			$dep = $wp_scripts->registered[ $handle ] ?? null;
			if ( $dep === null || ! is_string( $dep->src ) ) {
				continue;
			}
			$src = $dep->src;

			if ( strpos( $src, 'googletagmanager.com/gtm.js' ) !== false ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Check if Google Analytics is present.
	 *
	 * @return bool True if GA detected.
	 * @since 0.0.0-alpha.1
	 */
	private function has_google_analytics() {
		global $wp_scripts;

		if ( ! $wp_scripts instanceof \WP_Scripts ) {
			return false;
		}

		// Check enqueued scripts for GA (gtag.js or analytics.js).
		foreach ( $wp_scripts->queue as $handle ) {
			$dep = $wp_scripts->registered[ $handle ] ?? null;
			if ( $dep === null || ! is_string( $dep->src ) ) {
				continue;
			}
			$src = $dep->src;

			if ( strpos( $src, 'google-analytics.com' ) !== false ||
				strpos( $src, 'googletagmanager.com/gtag/js' ) !== false ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Check if Google Ads is present.
	 *
	 * @return bool True if Google Ads detected.
	 * @since 0.0.0-alpha.1
	 */
	private function has_google_ads() {
		global $wp_scripts;

		if ( ! $wp_scripts instanceof \WP_Scripts ) {
			return false;
		}

		// Check enqueued scripts for Google Ads.
		foreach ( $wp_scripts->queue as $handle ) {
			$dep = $wp_scripts->registered[ $handle ] ?? null;
			if ( $dep === null || ! is_string( $dep->src ) ) {
				continue;
			}
			$src = $dep->src;

			if ( strpos( $src, 'googleadservices.com' ) !== false ||
				strpos( $src, 'googlesyndication.com' ) !== false ) {
				return true;
			}
		}

		return false;
	}
}
