<?php
/**
 * SaaS API Client for Cookie Scanning.
 *
 * Handles all communication with the SureCookie SaaS API for cookie scanning.
 *
 * @package SureCookie\Inc\Modules\SiteScanner
 * @since 0.0.1
 */

namespace SureCookie\Inc\Modules\SiteScanner;

use SureCookie\Inc\Functions\Helper;
use SureCookie\Inc\Traits\GetInstance;
use SureCookie\Inc\Traits\IpManager;
use SureCookie\Inc\Utils\Logger;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * SaaS Client
 *
 * Handles API communication with the SureCookie SaaS server.
 *
 * @since 0.0.1
 */
class SaasClient {
	use GetInstance, IpManager;

	/**
	 * Option key for storing active scan data.
	 */
	public const SCAN_OPTION_KEY = 'surecookie_active_scan';

	/**
	 * Cron hook name for polling scan status.
	 */
	public const POLL_SCAN_HOOK = 'surecookie_poll_scan_status';

	/**
	 * Polling interval in seconds.
	 * Backend polling via WP Cron - 60 seconds to avoid WP_CRON_LOCK_TIMEOUT conflicts.
	 * Frontend polling (TanStack Query) still runs every 6 seconds for real-time user feedback.
	 */
	public const POLL_INTERVAL = 60;

	/**
	 * Maximum polling attempts (30 minutes = 30 attempts at 60 second intervals).
	 */
	public const MAX_POLL_ATTEMPTS = 30;

	/**
	 * Constructor
	 *
	 * @since 0.0.1
	 */
	public function __construct() {
		add_action( self::POLL_SCAN_HOOK, [ $this, 'poll_scan_status' ] );
		add_filter( 'cron_schedules', [ $this, 'add_cron_interval' ] ); // phpcs:ignore WordPress.WP.CronInterval.ChangeDetected -- Safe to adjust for plugin needs.
	}

	/**
	 * Add custom cron interval for polling.
	 *
	 * @param array<string, array<string, mixed>> $schedules Existing cron schedules.
	 * @return array<string, array<string, mixed>>
	 */
	public function add_cron_interval( array $schedules ): array {
		$schedules['surecookie_poll_interval'] = [
			'interval' => self::POLL_INTERVAL,
			'display'  => __( 'Every 1 Minute (SureCookie Polling)', 'surecookie' ),
		];
		return $schedules;
	}

	/**
	 * Get the SaaS API base URL.
	 *
	 * @since 0.0.1
	 * @return string
	 */
	public function get_api_base_url(): string {
		return Helper::get_agent_app_url() . 'api/';
	}

	/**
	 * Get the API key for authentication.
	 *
	 * Generates a domain-based hash to identify the site.
	 * Blocks localhost sites from generating an API key.
	 *
	 * @since 0.0.1
	 * @return string MD5 hash of base64-encoded domain, or empty string for localhost.
	 */
	public function get_api_key(): string {
		$site_url = Utils::get_site_url();
		if ( self::is_local_url( $site_url ) ) {
			return '';
		}

		// Generate domain-based identifier.
		$domain = wp_parse_url( $site_url, PHP_URL_HOST );
		if ( empty( $domain ) ) {
			return '';
		}

		return md5( base64_encode( $domain ) );
	}

	/**
	 * Check if a scan is already in progress.
	 *
	 * @since 0.0.1
	 * @return bool
	 */
	public function is_scan_in_progress(): bool {
		$active_scan = get_option( self::SCAN_OPTION_KEY, [] );

		if ( empty( $active_scan ) || empty( $active_scan['group_id'] ) ) {
			return false;
		}

		// Check if scan is stale (stuck/abandoned).
		// Timeout = max expected duration (30 min) + buffer (10 min) = 40 min.
		if ( isset( $active_scan['started_at'] ) ) {
			$max_duration  = self::MAX_POLL_ATTEMPTS * self::POLL_INTERVAL; // 1800 seconds (30 min).
			$stale_timeout = $max_duration + 600; // Add 10 min buffer = 2400 seconds (40 min).
			$elapsed       = time() - $active_scan['started_at'];

			if ( $elapsed > $stale_timeout ) {
				Logger::get_instance()->save_log( sprintf( 'Stale scan detected (running for %d minutes). Cleaning up.', round( $elapsed / 60 ) ) );
				$this->cleanup_active_scan();
				return false;
			}
		}

		return true;
	}

	/**
	 * Get the active scan data.
	 *
	 * @since 0.0.1
	 * @return array<string, mixed>
	 */
	public function get_active_scan(): array {
		return get_option( self::SCAN_OPTION_KEY, [] );
	}

	/**
	 * Start a new scan.
	 *
	 * @param array<int, string> $pages Array of page URLs to scan.
	 * @since 0.0.1
	 * @return array{success: bool, message: string, group_id?: string}
	 */
	public function start_scan( array $pages ): array {
		$site_url = Utils::get_site_url();
		if ( self::is_local_url( $site_url ) ) {
			Logger::get_instance()->save_log( 'Scanning blocked: localhost sites are not supported.' );
			return [
				'success' => false,
				'message' => __( 'Cookie scanning is not available for localhost or development sites. Please use a live domain.', 'surecookie' ),
			];
		}

		// Check for existing scan.
		if ( $this->is_scan_in_progress() ) {
			Logger::get_instance()->save_log( 'Scan already in progress. Bailing early.' );
			return [
				'success' => false,
				'message' => __( 'A scan is already in progress. Please wait for it to complete.', 'surecookie' ),
			];
		}

		if ( empty( $pages ) ) {
			return [
				'success' => false,
				'message' => __( 'No pages selected for scanning.', 'surecookie' ),
			];
		}

		$site_id  = Utils::generate_site_id();
		$base_url = Utils::get_site_url();

		// Generate a cryptographically random bypass token so the SaaS scanner can see the full unblocked page.
		$scan_bypass_token = wp_generate_password( 64, false );
		// TTL must cover the full scan window: max polling duration + stale buffer.
		// 30 attempts × 60s = 1800s + 600s buffer = 2400s (40 min).
		$bypass_ttl = ( self::MAX_POLL_ATTEMPTS * self::POLL_INTERVAL ) + 600;
		set_transient( 'surecookie_scan_bypass_token', $scan_bypass_token, $bypass_ttl );

		$request_body = [
			'site_id'           => $site_id,
			'base_url'          => $base_url,
			'pages'             => $pages,
			'scan_bypass_token' => $scan_bypass_token,
		];

		$body = wp_json_encode( $request_body );

		if ( $body === false ) {
			Logger::get_instance()->save_log( 'Failed to encode request body.' );
			return [
				'success' => false,
				'message' => __( 'Failed to encode scan request.', 'surecookie' ),
			];
		}

		$response = wp_remote_post(
			$this->get_api_base_url() . 'scan/start',
			[
				'headers' => $this->get_request_headers(),
				'body'    => $body,
				'timeout' => 30,
			]
		);

		if ( is_wp_error( $response ) ) {
			Logger::get_instance()->save_log( 'Scan API request failed: ' . $response->get_error_message() );
			return [
				'success' => false,
				'message' => sprintf(
					/* translators: %s: Error message */
					__( 'Failed to start scan: %s', 'surecookie' ),
					$response->get_error_message()
				),
			];
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );
		$data          = json_decode( $response_body, true );

		// SaaS API returns group_id instead of scan_id (group-based scanning system).
		if ( $response_code !== 201 || empty( $data['group_id'] ) ) {
			$error_message = $data['message'] ?? __( 'Unknown error occurred.', 'surecookie' );
			$error_code    = $data['error'] ?? null; // Extract error code from response.

			// If error code is missing, use error message as fallback.
			if ( ! $error_code ) {
				$error_code = $data['error'] ?? 'unknown_error';
			}

			// Log detailed error information for debugging.
			Logger::get_instance()->save_log( sprintf( 'Scan API validation failed - Missing group_id or wrong status code. Error: %s (Code: %s)', $error_message, $error_code ) );

			// Log validation errors if present.
			if ( ! empty( $data['errors'] ) && is_array( $data['errors'] ) ) {
				foreach ( $data['errors'] as $field => $errors ) {
					if ( is_array( $errors ) ) {
						Logger::get_instance()->save_log( sprintf( 'Validation error - %s: %s', $field, implode( ', ', $errors ) ) );
					}
				}
			}

			return [
				'success'   => false,
				'message'   => $error_message,
				'code'      => $error_code, // Pass error code to API response.
				'limit'     => $data['limit'] ?? null,
				'used'      => $data['used'] ?? null,
				'remaining' => $data['remaining'] ?? 0,
				'plan'      => $data['plan'] ?? null,
			];
		}

		// Store active scan data using group_id.
		$scan_data = [
			'group_id'      => $data['group_id'],
			'site_id'       => $site_id,
			'pages'         => $pages,
			'pages_count'   => count( $pages ),
			'total_scans'   => $data['total_scans'] ?? count( $pages ),
			'status'        => 'queued',
			'started_at'    => time(),
			'poll_attempts' => 0,
		];

		update_option( self::SCAN_OPTION_KEY, $scan_data );

		// Schedule polling cron.
		$this->schedule_polling();

		return [
			'success'  => true,
			'message'  => __( 'Scan has been started. You will be notified when it completes.', 'surecookie' ),
			'group_id' => $data['group_id'],
		];
	}

	/**
	 * Check the status of an active scan group.
	 *
	 * @param string $group_id The scan group ID to check.
	 * @since 0.0.1
	 * @return array{status: string, progress?: array<string, int>, error?: string, error_details?: array<int, array{url: string, error: string}>, estimated_remaining_seconds?: int}
	 */
	public function check_scan_status( string $group_id ): array {
		$response = wp_remote_get(
			$this->get_api_base_url() . 'scan/group/' . $this->sanitize_api_id( $group_id ),
			[
				'headers' => $this->get_request_headers(),
				'timeout' => 15,
			]
		);

		if ( is_wp_error( $response ) ) {
			Logger::get_instance()->save_log( 'Status check failed: ' . $response->get_error_message() );
			return [
				'status' => 'error',
				'error'  => $response->get_error_message(),
			];
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );
		$data          = json_decode( $response_body, true );

		if ( $response_code !== 200 ) {
			Logger::get_instance()->save_log( sprintf( 'Status check failed (HTTP %d): %s', $response_code, $response_body ) );
			return [
				'status' => 'error',
				'error'  => $data['message'] ?? $data['error'] ?? __( 'Failed to check scan status.', 'surecookie' ),
			];
		}

		// Parse group status and summary.
		$status  = (string) ( $data['status'] ?? 'unknown' );
		$summary = $data['summary'] ?? [];

		// Build progress from summary.
		$result = [ 'status' => $status ];

		if ( ! empty( $summary ) ) {
			$result['progress'] = [
				'total_pages'     => (int) ( $summary['total'] ?? 0 ),
				'completed_pages' => (int) ( $summary['completed'] ?? 0 ),
				'failed_pages'    => (int) ( $summary['failed'] ?? 0 ),
				'pending_pages'   => (int) ( ( $summary['queued'] ?? 0 ) + ( $summary['running'] ?? 0 ) ),
			];

			// Extract estimated remaining time from SaaS response.
			if ( ! empty( $summary['estimated_remaining_seconds'] ) ) {
				$result['estimated_remaining_seconds'] = (int) $summary['estimated_remaining_seconds'];
			}
		}

		// Extract per-scan error details for failed pages.
		$scans = $data['scans'] ?? [];
		if ( ! empty( $scans ) ) {
			$error_details = [];
			foreach ( $scans as $scan ) {
				if ( ! empty( $scan['error'] ) ) {
					$error_details[] = [
						'url'   => $scan['url'] ?? '',
						'error' => $scan['error'],
					];
				}
			}
			if ( ! empty( $error_details ) ) {
				$result['error_details'] = $error_details;
			}
		}

		return $result;
	}

	/**
	 * Get scan results for a group.
	 *
	 * Fetches the group data, then retrieves individual scan results
	 * for each scan in the group to get complete cookie data.
	 *
	 * @param string $group_id The scan group ID to get results for.
	 * @since 0.0.1
	 * @return array{success: bool, data?: array<string, mixed>, message?: string}
	 */
	public function get_scan_results( string $group_id ): array {
		Logger::get_instance()->save_log( 'Fetching scan results for group: ' . $group_id );

		// First, get the group data to find individual scan IDs.
		$response = wp_remote_get(
			$this->get_api_base_url() . 'scan/group/' . $this->sanitize_api_id( $group_id ),
			[
				'headers' => $this->get_request_headers(),
				'timeout' => 30,
			]
		);

		if ( is_wp_error( $response ) ) {
			Logger::get_instance()->save_log( 'Group fetch failed: ' . $response->get_error_message() );
			return [
				'success' => false,
				'message' => $response->get_error_message(),
			];
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );
		$group_data    = json_decode( $response_body, true );

		if ( $response_code !== 200 ) {
			Logger::get_instance()->save_log( sprintf( 'Group fetch failed (HTTP %d): %s', $response_code, $response_body ) );
			return [
				'success' => false,
				'message' => $group_data['message'] ?? $group_data['error'] ?? __( 'Failed to get scan group.', 'surecookie' ),
			];
		}

		// Extract individual scans.
		$scans = $group_data['scans'] ?? [];

		if ( empty( $scans ) ) {
			Logger::get_instance()->save_log( 'No scans found in group.' );
			return [
				'success' => true,
				'data'    => [ 'pages' => [] ],
			];
		}

		// Fetch detailed results for each scan and combine into pages array.
		$pages = [];

		foreach ( $scans as $scan ) {
			$scan_id = $scan['scan_id'] ?? null;

			if ( empty( $scan_id ) ) {
				continue;
			}

			Logger::get_instance()->save_log( sprintf( 'Fetching detailed results for scan #%d', $scan_id ) );

			$scan_response = wp_remote_get(
				$this->get_api_base_url() . 'scan/results/' . $this->sanitize_api_id( $scan_id ),
				[
					'headers' => $this->get_request_headers(),
					'timeout' => 30,
				]
			);

			if ( is_wp_error( $scan_response ) ) {
				Logger::get_instance()->save_log( sprintf( 'Scan #%d fetch failed: %s', $scan_id, $scan_response->get_error_message() ) );
				continue;
			}

			$scan_response_code = wp_remote_retrieve_response_code( $scan_response );
			$scan_response_body = wp_remote_retrieve_body( $scan_response );
			$scan_data          = json_decode( $scan_response_body, true );

			if ( $scan_response_code !== 200 || empty( $scan_data ) ) {
				Logger::get_instance()->save_log( sprintf( 'Scan #%d fetch failed (HTTP %d)', $scan_id, $scan_response_code ) );
				continue;
			}

			// The individual scan results endpoint returns a 'pages' array.
			// Merge these pages into our main pages array.
			if ( isset( $scan_data['pages'] ) && is_array( $scan_data['pages'] ) ) {
				foreach ( $scan_data['pages'] as $page ) {
					$pages[] = $page;
				}
				Logger::get_instance()->save_log( sprintf( 'Added %d page(s) from scan #%d', count( $scan_data['pages'] ), $scan_id ) );
			}
		}

		Logger::get_instance()->save_log( sprintf( 'Fetched results for %d scans.', count( $pages ) ) );

		return [
			'success' => true,
			'data'    => [ 'pages' => $pages ],
		];
	}

	/**
	 * Poll scan status (cron callback).
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public function poll_scan_status(): void {
		$active_scan = $this->get_active_scan();

		if ( empty( $active_scan ) || empty( $active_scan['group_id'] ) ) {
			$this->unschedule_polling();
			return;
		}

		$group_id      = $active_scan['group_id'];
		$poll_attempts = $active_scan['poll_attempts'] ?? 0;

		Logger::get_instance()->save_log( sprintf( 'Status check: attempt %d of %d.', $poll_attempts + 1, self::MAX_POLL_ATTEMPTS ) );

		// Check if max attempts exceeded.
		if ( $poll_attempts >= self::MAX_POLL_ATTEMPTS ) {
			Logger::get_instance()->save_log( 'Max polling attempts reached. Marking scan as failed.' );
			$this->handle_scan_failure( __( 'Scan timed out. Please try again.', 'surecookie' ) );
			return;
		}

		// Increment poll attempts.
		$active_scan['poll_attempts'] = $poll_attempts + 1;
		update_option( self::SCAN_OPTION_KEY, $active_scan );

		// Check status.
		$status_result = $this->check_scan_status( $group_id );

		if ( $status_result['status'] === 'error' ) {
			Logger::get_instance()->save_log( 'Status check returned error: ' . ( $status_result['error'] ?? 'Unknown' ) );
			// Continue polling, might be temporary network issue.
			return;
		}

		Logger::get_instance()->save_log( sprintf( 'Current status: %s.', $status_result['status'] ) );

		// Persist progress, errors, and ETA into active scan option for frontend display.
		$needs_update = false;

		if ( ! empty( $status_result['progress'] ) ) {
			$prev_completed = $active_scan['progress']['completed_pages'] ?? 0;
			$new_completed  = $status_result['progress']['completed_pages'] ?? 0;

			$active_scan['progress'] = $status_result['progress'];
			$needs_update            = true;

			// Track when progress last changed for smart stuck detection.
			if ( $new_completed !== $prev_completed ) {
				$active_scan['last_progress_change_at'] = time();
			}

			// Log user-friendly progress message.
			Logger::get_instance()->save_log(
				sprintf(
					/* translators: 1: completed pages count, 2: total pages count */
					__( 'Progress: %1$d of %2$d pages scanned.', 'surecookie' ),
					$status_result['progress']['completed_pages'],
					$status_result['progress']['total_pages']
				)
			);

			if ( $status_result['progress']['failed_pages'] > 0 ) {
				Logger::get_instance()->save_log(
					sprintf(
						/* translators: %d: number of failed pages */
						__( '%d page(s) failed to scan.', 'surecookie' ),
						$status_result['progress']['failed_pages']
					)
				);
			}
		}

		if ( ! empty( $status_result['error_details'] ) ) {
			$active_scan['error_details'] = $status_result['error_details'];
			$needs_update                 = true;
		}

		if ( ! empty( $status_result['estimated_remaining_seconds'] ) ) {
			$active_scan['estimated_remaining_seconds'] = $status_result['estimated_remaining_seconds'];
			$needs_update                               = true;
		}

		if ( $needs_update ) {
			update_option( self::SCAN_OPTION_KEY, $active_scan );
		}

		switch ( $status_result['status'] ) {
			case 'completed':
				Logger::get_instance()->save_log( __( 'Scan completed!', 'surecookie' ) );
				Logger::get_instance()->save_log( '' ); // Blank line.
				$this->handle_scan_completion( $group_id );
				break;

			case 'failed':
				// Log per-page error details so users can see what went wrong.
				if ( ! empty( $status_result['error_details'] ) ) {
					foreach ( $status_result['error_details'] as $detail ) {
						Logger::get_instance()->save_log(
							sprintf(
								/* translators: 1: page URL, 2: error message */
								__( 'Page failed: %1$s — %2$s', 'surecookie' ),
								$detail['url'],
								$detail['error']
							)
						);
					}
				}
				$this->handle_scan_failure( $status_result['error'] ?? __( 'Scan failed on server.', 'surecookie' ) );
				break;

			case 'queued':
			case 'running':
				// Continue polling.
				Logger::get_instance()->save_log( __( 'Scan is in progress. Checking again…', 'surecookie' ) );
				Logger::get_instance()->save_log( '' ); // Blank line.
				break;

			default:
				Logger::get_instance()->save_log( 'Unknown status: ' . $status_result['status'] );
				break;
		}
	}

	/**
	 * Cleanup active scan data.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	public function cleanup_active_scan(): void {
		delete_option( self::SCAN_OPTION_KEY );
		$this->unschedule_polling();
	}

	/**
	 * Sanitize a SaaS-provided ID for safe use in URL paths.
	 *
	 * Prevents path traversal if the SaaS ever returns a crafted ID.
	 *
	 * @param string|int $id The ID to sanitize.
	 * @since 0.0.0-alpha.2
	 * @return string Alphanumeric-only ID.
	 */
	private function sanitize_api_id( $id ): string {
		return (string) preg_replace_callback(
			'/[^a-zA-Z0-9]/',
			static function () {
				return '';
			},
			(string) $id
		);
	}

	/**
	 * Get default request headers.
	 *
	 * @since 0.0.1
	 * @return array<string, string>
	 */
	private function get_request_headers(): array {
		$headers = [
			'Content-Type'     => 'application/json',
			'Accept'           => 'application/json',
			'X-Plugin-Version' => SURECOOKIE_VERSION,
		];

		// Add domain-based API key for authentication.
		$api_key = $this->get_api_key();
		if ( ! empty( $api_key ) ) {
			$headers['X-API-Key'] = $api_key;
		}

		// Signal SaaS to allow local/private URLs when local scanning is enabled.
		if ( defined( 'SURECOOKIE_ALLOW_LOCAL_SCAN' ) && SURECOOKIE_ALLOW_LOCAL_SCAN ) {
			$headers['X-Allow-Local'] = 'true';
		}

		return apply_filters( 'surecookie_scanning_request_header', $headers );
	}

	/**
	 * Schedule the polling cron job.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	private function schedule_polling(): void {
		if ( ! wp_next_scheduled( self::POLL_SCAN_HOOK ) ) {
			wp_schedule_event( time() + self::POLL_INTERVAL, 'surecookie_poll_interval', self::POLL_SCAN_HOOK );
		}
	}

	/**
	 * Unschedule the polling cron job.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	private function unschedule_polling(): void {
		$timestamp = wp_next_scheduled( self::POLL_SCAN_HOOK );
		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, self::POLL_SCAN_HOOK );
		}
	}

	/**
	 * Handle scan completion.
	 *
	 * @param string $group_id The completed scan group ID.
	 * @since 0.0.1
	 * @return void
	 */
	private function handle_scan_completion( string $group_id ): void {
		Logger::get_instance()->save_log( 'Fetching results for group: ' . $group_id );

		// Get results.
		$results = $this->get_scan_results( $group_id );

		if ( ! $results['success'] ) {
			$this->handle_scan_failure( $results['message'] ?? __( 'Failed to fetch results.', 'surecookie' ) );
			return;
		}

		// Process and save results.
		if ( ! empty( $results['data'] ) ) {
			$this->process_scan_results( $results['data'] );
		}

		// Cleanup local state.
		$this->cleanup_active_scan();

		Logger::get_instance()->save_log( '' ); // Blank line.
		Logger::get_instance()->save_log( 'Cookies scanning workflow completed successfully.' );
	}

	/**
	 * Handle scan failure.
	 *
	 * @param string $error_message The error message.
	 * @since 0.0.1
	 * @return void
	 */
	private function handle_scan_failure( string $error_message ): void {
		Logger::get_instance()->save_log( 'Scan failed: ' . $error_message );

		// Cleanup local state.
		$this->cleanup_active_scan();
	}

	/**
	 * Process and save scan results.
	 *
	 * @param array<string, mixed> $data The scan results data.
	 * @since 0.0.1
	 * @return void
	 */
	private function process_scan_results( array $data ): void {
		Logger::get_instance()->save_log( 'Processing scan results...' );

		// Trigger the action to process results.
		// This allows sync.php to handle the data storage.
		do_action( 'surecookie_saas_scan_results_received', $data );

		Logger::get_instance()->save_log( 'Scan results processed.' );
	}
}
