<?php
/**
 * Admin Sync
 *
 * Handles processing and storage of cookie scan results from SaaS API.
 *
 * @since 0.0.1
 * @package SureCookie
 */

namespace SureCookie\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use SureCookie\Inc\Functions\Get;
use SureCookie\Inc\Functions\Settings;
use SureCookie\Inc\Functions\Update;
use SureCookie\Inc\Traits\GetInstance;
use SureCookie\Inc\Utils\Logger;

/**
 * Admin Sync
 *
 * @since 0.0.1
 */
class Sync {
	use GetInstance;

	/**
	 * Constructor - Hook into SaaS API results.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public function __construct() {
		add_action( 'surecookie_saas_scan_results_received', [ $this, 'process_saas_results' ], 10, 1 );
	}

	/**
	 * Process results from SaaS API scan.
	 *
	 * Stores cookies directly from the SaaS API response, grouped by category.
	 *
	 * @param array<string, mixed> $data The scan results from SaaS API.
	 * @since 0.0.1
	 * @return void
	 */
	public function process_saas_results( array $data ): void {
		Logger::get_instance()->save_log( 'Processing scanned results...' );

		// Extract pages data from API response.
		$pages = $data['pages'] ?? [];

		if ( empty( $pages ) ) {
			Logger::get_instance()->save_log( 'No pages found in scan results.' );
			$this->store_all_cookies_from_agent_app( [] );
			return;
		}

		// Group cookies by category and deduplicate.
		$cookies_by_category = $this->group_cookies_by_category( $pages );

		$cookies_count = $this->get_cookies_count( $cookies_by_category );
		Logger::get_instance()->save_log( '' ); // Blank line.
		Logger::get_instance()->save_log( sprintf( 'Found %d unique cookies in this scan.', $cookies_count ) );

		// Store cookies (merges with existing).
		$this->store_all_cookies_from_agent_app( $cookies_by_category );
	}

	/**
	 * Get pages selected for scanning.
	 *
	 * @since 0.0.1
	 * @return array<int, array{id: string, name: string}>
	 */
	public function get_pages_to_scan() {
		$scan_pages = Settings::get( 'scan_pages' );

		if ( ! is_array( $scan_pages ) ) {
			return [];
		}

		/**
		 * Filter the pages to scan.
		 *
		 * @since 0.0.1
		 * @param array<int, array{id: string, name: string}> $scan_pages Array of pages to scan.
		 */
		return apply_filters( 'surecookie_scanner_pages_to_scan', $scan_pages );
	}

	/**
	 * Group cookies by category from scan results.
	 *
	 * @param array<int, array<string, mixed>> $pages Scan results pages.
	 * @since 0.0.1
	 * @return array<string, array<int, array<string, mixed>>> Cookies grouped by category.
	 */
	private function group_cookies_by_category( array $pages ): array {
		$cookies_by_category = array_fill_keys( Get::default_cookie_categories_keys(), [] );
		$seen_signatures     = [];

		foreach ( $pages as $page ) {
			foreach ( $page['cookies'] ?? [] as $cookie ) {
				$signature_id = $cookie['signature_id'] ?? '';

				// Skip if no signature or already seen.
				if ( empty( $signature_id ) || isset( $seen_signatures[ $signature_id ] ) ) {
					continue;
				}

				$seen_signatures[ $signature_id ] = true;
				$category                         = $cookie['category'] ?? 'uncategorized';

				// Validate category exists.
				if ( ! isset( $cookies_by_category[ $category ] ) ) {
					$category = 'uncategorized';
				}

				// Add transformed cookie.
				$cookies_by_category[ $category ][] = $this->transform_cookie_data( $cookie, $category );
			}
		}

		return $cookies_by_category;
	}

	/**
	 * Transform cookie data to minimal required format.
	 *
	 * @param array<string, mixed> $cookie Raw cookie data from API.
	 * @param string               $category Cookie category.
	 * @since 0.0.1
	 * @return array<string, mixed> Minimal cookie data.
	 */
	private function transform_cookie_data( array $cookie, string $category ): array {
		// Use signature_id as the unique identifier.
		$signature_id = $cookie['signature_id'] ?? '';

		return [
			// Cookie properties.
			'name'         => $cookie['name'] ?? '',
			'value'        => $cookie['value'] ?? '',
			'domain'       => $cookie['domain'] ?? '',
			'path'         => $cookie['path'] ?? '/',
			'expires'      => $cookie['expires_at'] ?? null,
			'httpOnly'     => ! empty( $cookie['http_only'] ),
			'secure'       => ! empty( $cookie['secure'] ),
			'sameSite'     => $cookie['same_site'] ?? 'lax',
			'category'     => $category,

			// Unique identifier for deduplication.
			'signature_id' => $signature_id,
		];
	}

	/**
	 * Store cookies from scan, merging with existing ones.
	 *
	 * Simple logic: If same signature_id exists, replace it. Otherwise, add new.
	 *
	 * @param array<string, array<int, array<string, mixed>>> $new_cookies New cookies by category.
	 * @since 0.0.1
	 * @return void
	 */
	private function store_all_cookies_from_agent_app( array $new_cookies ): void {
		// Get existing cookies.
		$existing_cookies = get_option( SURECOOKIE_SCANNED_COOKIES_OPTION, [] );
		if ( ! is_array( $existing_cookies ) ) {
			$existing_cookies = [];
		}

		// Initialize all categories.
		$default_categories = Get::default_cookie_categories_keys();
		foreach ( $default_categories as $category ) {
			if ( ! isset( $existing_cookies[ $category ] ) ) {
				$existing_cookies[ $category ] = [];
			}
		}

		// Track changes.
		$new_count     = 0;
		$updated_count = 0;

		// Process each new cookie.
		foreach ( $new_cookies as $category => $cookies ) {
			foreach ( $cookies as $new_cookie ) {
				$signature_id = $new_cookie['signature_id'] ?? '';

				if ( empty( $signature_id ) ) {
					continue; // Skip cookies without signature.
				}

				// Remove old cookie with same signature_id from ALL categories.
				$found_existing = false;
				foreach ( $existing_cookies as $existing_category => $existing_category_cookies ) {
					foreach ( $existing_category_cookies as $index => $existing_cookie ) {
						if ( ( $existing_cookie['signature_id'] ?? '' ) === $signature_id ) {
							unset( $existing_cookies[ $existing_category ][ $index ] );
							$existing_cookies[ $existing_category ] = array_values( $existing_cookies[ $existing_category ] );
							$found_existing                         = true;
							break 2; // Exit both loops.
						}
					}
				}

				// Add new cookie to its category.
				$existing_cookies[ $category ][] = $new_cookie;

				// Track if new or updated.
				if ( $found_existing ) {
					$updated_count++;
				} else {
					$new_count++;
				}
			}
		}

		// Save to database.
		Update::option( SURECOOKIE_SCANNED_COOKIES_OPTION, $existing_cookies );

		// Update scan history.
		$total_cookies = $this->get_cookies_count( $existing_cookies );
		$this->update_scan_history( $total_cookies );

		// Log results.
		if ( $new_count > 0 && $updated_count > 0 ) {
			Logger::get_instance()->save_log( sprintf( '%d new, %d updated (total: %d).', $new_count, $updated_count, $total_cookies ) );
		} elseif ( $new_count > 0 ) {
			Logger::get_instance()->save_log( sprintf( '%d new (total: %d).', $new_count, $total_cookies ) );
		} elseif ( $updated_count > 0 ) {
			Logger::get_instance()->save_log( sprintf( '%d updated (total: %d).', $updated_count, $total_cookies ) );
		} else {
			Logger::get_instance()->save_log( sprintf( 'No changes (total: %d).', $total_cookies ) );
		}
	}

	/**
	 * Get cookies count.
	 *
	 * @param array<string, array<int, array<string, mixed>>> $all_cookies All cookies array.
	 * @since 0.0.1
	 * @return int
	 */
	private function get_cookies_count( array $all_cookies ): int {
		if ( empty( $all_cookies ) ) {
			return 0;
		}

		$count = 0;
		foreach ( $all_cookies as $cookies ) {
			$count += count( $cookies );
		}

		return $count;
	}

	/**
	 * Update scan history option.
	 *
	 * Stores only the latest scan record.
	 *
	 * @param int $cookies_count Number of cookies found.
	 * @since 0.0.1
	 * @return void
	 */
	private function update_scan_history( int $cookies_count ): void {
		$option = get_option(
			SURECOOKIE_SCANNED_DETAILS_OPTION,
			[
				'total_scans' => 0,
			]
		);

		$history = [
			'date'          => current_time( 'mysql' ),
			'cookies_count' => $cookies_count,
			'scan_type'     => 'saas',
			'total_scans'   => $option['total_scans'] + 1, // Required for future analytics.
			'success'       => true,
		];

		Update::option( SURECOOKIE_SCANNED_DETAILS_OPTION, $history );
	}
}
