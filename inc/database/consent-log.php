<?php
/**
 * SureCookie Database ConsentLog Table Class.
 *
 * @package SureCookie
 * @since 0.0.1
 */

namespace SureCookie\Inc\Database;

use SureCookie\Inc\Functions\Validate;
use SureCookie\Inc\Traits\GetInstance;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * SureCookie Database ConsentLog Table Class.
 *
 * @since 0.0.1
 */
class ConsentLog extends Base {
	use GetInstance;

	/**
	 * Object cache group for consent log reporting queries.
	 */
	private const QUERY_CACHE_GROUP = 'surecookie_consent_log';

	/**
	 * {@inheritDoc}
	 *
	 * @var string
	 */
	protected $table_suffix = SURECOOKIE_CONSENT_LOG_DB;

	/**
	 * {@inheritDoc}
	 */
	public function get_schema() {
		return [
			// Consent log ID.
			'id'            => [
				'type' => 'number',
			],
			// IP Address.
			'ip_address'    => [
				'type' => 'string',
			],
			// User ID.
			'user_id'       => [
				'type' => 'number',
			],
			// Session ID (UUID for tracking anonymous users across visits).
			'session_id'    => [
				'type' => 'string',
			],
			// Preferences.
			'preferences'   => [
				'type' => 'string',
			],
			// Action.
			'action'        => [
				'type' => 'string',
			],
			// Created timestamp.
			'timestamp'     => [
				'type' => 'string',
			],
			// Country.
			'country'       => [
				'type' => 'string',
			],
			// Geo preset ID (which geo preset was active when consent was recorded).
			'geo_preset_id' => [
				'type' => 'string',
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_columns_definition() {
		return [
			'id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY',
			'ip_address varchar(45) NOT NULL',
			'user_id bigint(20) DEFAULT NULL',
			'session_id varchar(36) NOT NULL',
			'preferences longtext NOT NULL',
			'action ENUM(\'accepted\', \'declined\', \'partially_accepted\') NOT NULL DEFAULT \'partially_accepted\'',
			'country varchar(100) DEFAULT \'Unknown\'',
			'geo_preset_id varchar(100) DEFAULT NULL',
			'timestamp datetime NOT NULL DEFAULT CURRENT_TIMESTAMP',
			// Index for geo preset filtering and audit queries.
			'KEY geo_preset_id (geo_preset_id)',
			// Composite index for user consent history queries (most common).
			// Also covers session_id-only lookups via leftmost prefix rule.
			'KEY session_timestamp (session_id, timestamp DESC)',
			// Index for date-based queries and cleanup operations.
			'KEY timestamp (timestamp)',
			// Index for logged-in user queries.
			'KEY user_id (user_id)',
			// Index for action-based analytics.
			'KEY action (action)',
			// Index for IP-based admin searches.
			'KEY ip_address (ip_address)',
		];
	}

	/**
	 * Add a new log entry to the database.
	 *
	 * @param array<mixed> $data An associative array of data for the new log. Must include 'id' and 'logs'.
	 * @since 0.0.1
	 * @return int|false The ID of the inserted entry, or false if insertion fails.
	 */
	public static function add( $data ) {
		if ( empty( $data['ip_address'] ) || empty( $data['preferences'] ) ) {
			return false;
		}

		if ( isset( $data['id'] ) ) {
			// Unset ID if exists because we are creating a new entry.
			unset( $data['id'] );
		}

		$instance = self::get_instance();
		$result   = $instance->use_insert( $data );

		if ( $result !== false ) {
			self::invalidate_query_cache();
		}

		return $result;
	}

	/**
	 * Delete an log entry by log ID.
	 *
	 * @param int $log_id Log ID to delete.
	 * @since 0.0.1
	 * @return int|false The number of rows deleted, or false on error.
	 */
	public static function delete_by_log_id( $log_id ) {
		$result = self::get_instance()->use_delete( [ 'id' => absint( $log_id ) ], [ '%d' ] );

		if ( $result !== false ) {
			self::invalidate_query_cache();
		}

		return $result;
	}

	/**
	 * Delete multiple log entries by an array of log IDs in a single query.
	 *
	 * @param array<int> $log_ids Array of log IDs to delete.
	 * @since 0.0.1-beta.1
	 * @return int|false The number of rows deleted, or false on error.
	 */
	public static function delete_by_log_ids( array $log_ids ) {
		$ids = array_filter( array_map( 'absint', $log_ids ) );

		if ( empty( $ids ) ) {
			return false;
		}

		global $wpdb;

		$table_name   = self::get_instance()->get_tablename();
		$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Bulk delete with dynamic %d placeholders on custom table.
		$result = $wpdb->query( $wpdb->prepare( "DELETE FROM `{$table_name}` WHERE id IN ({$placeholders})", $ids ) );

		if ( $result !== false ) {
			self::invalidate_query_cache();
		}

		return $result;
	}

	/**
	 * Retrieve log data by log ID.
	 *
	 * @param int $log_id The log ID of the consent log.
	 * @since 0.0.1
	 * @return array<mixed> An associative array representing the log, or an empty array if not found.
	 */
	public static function get_by_log_id( $log_id ) {
		$results = self::get_instance()->get_results(
			[
				'id' => $log_id,
			]
		);

		return ! empty( $results ) && isset( $results[0] ) ? $results[0] : [];
	}

	/**
	 * Retrieve all log entries for a given session ID, ordered by timestamp descending.
	 *
	 * @param string $session_id The session UUID.
	 * @since 0.0.0-alpha.1
	 * @return array<mixed> Array of log rows, or empty array if none found.
	 */
	public static function get_by_session_id( string $session_id ): array {
		if ( empty( $session_id ) ) {
			return [];
		}

		return self::get_instance()->get_results(
			[
				'session_id' => $session_id,
			],
			'*',
			[
				'ORDER BY `timestamp` DESC',
			]
		);
	}

	/**
	 * Get filtered logs with search, action, country, and pagination.
	 *
	 * @param string $search  Search term matched against ip_address and session_id.
	 * @param string $action  Filter by action type. Empty string returns all actions.
	 * @param string $country Filter by country. Empty string returns all countries.
	 * @param int    $limit   Number of results to return.
	 * @param int    $offset  Number of results to skip.
	 * @since 0.0.1
	 * @return array<mixed> Array of log rows.
	 */
	public static function get_filtered( string $search, string $action, string $country, int $limit, int $offset ): array {
		global $wpdb;

		$table_name = self::get_instance()->get_tablename();
		$where_sql  = self::build_filter_where_clause( $search, $country, $action );
		$cache_key  = self::get_query_cache_key(
			'filtered',
			[
				'search'  => $search,
				'action'  => $action,
				'country' => $country,
				'limit'   => $limit,
				'offset'  => $offset,
			]
		);
		$cached     = wp_cache_get( $cache_key, self::QUERY_CACHE_GROUP );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$query  = 'SELECT * FROM %i' . $where_sql['sql'] . ' ORDER BY %i DESC LIMIT %d OFFSET %d';
		$values = array_merge( [ $table_name ], $where_sql['values'], [ 'timestamp', $limit, $offset ] );
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnsupportedPlaceholder, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
		$query = $wpdb->prepare( $query, ...$values );
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnsupportedPlaceholder, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

		if ( ! is_string( $query ) ) {
			return [];
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Custom table query prepared above; results are cached with a versioned object-cache key.
		$results = $wpdb->get_results( $query, ARRAY_A );

		$results = is_array( $results ) ? $results : [];
		wp_cache_set( $cache_key, $results, self::QUERY_CACHE_GROUP );

		return $results;
	}

	/**
	 * Get total and per-action counts in a single query using conditional aggregation.
	 *
	 * Replaces N+1 separate COUNT queries with one aggregate query.
	 *
	 * @param string $search  Search term matched against ip_address and session_id.
	 * @param string $country Filter by country. Empty string matches all countries.
	 * @param string $action  Filter by action type. Empty string matches all actions.
	 * @since 0.0.1
	 * @return array{total: int, accepted: int, declined: int, partially_accepted: int}
	 */
	public static function count_all_actions( string $search, string $country, string $action = '' ): array {
		global $wpdb;

		$table_name = self::get_instance()->get_tablename();
		$cache_key  = self::get_query_cache_key(
			'action-counts',
			[
				'search'  => $search,
				'country' => $country,
				'action'  => $action,
			]
		);
		$cached     = wp_cache_get( $cache_key, self::QUERY_CACHE_GROUP );

		if ( is_array( $cached ) ) {
			return self::normalize_action_counts( $cached );
		}

		// Build WHERE with active filters so chart counts match the filtered dataset.
		$where_sql = self::build_filter_where_clause( $search, $country, $action );
		$query     = "SELECT
			COUNT(*) AS total,
			SUM(action = 'accepted') AS accepted,
			SUM(action = 'declined') AS declined,
			SUM(action = 'partially_accepted') AS partially_accepted
			FROM %i{$where_sql['sql']}";
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnsupportedPlaceholder, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
		$query = $wpdb->prepare( $query, ...array_merge( [ $table_name ], $where_sql['values'] ) );
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnsupportedPlaceholder, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

		if ( ! is_string( $query ) ) {
			return [
				'total'              => 0,
				'accepted'           => 0,
				'declined'           => 0,
				'partially_accepted' => 0,
			];
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Custom table aggregate query prepared above; results are cached with a versioned object-cache key.
		$row = $wpdb->get_row( $query, ARRAY_A );

		$results = self::normalize_action_counts(
			is_array( $row ) ? $row : []
		);

		wp_cache_set( $cache_key, $results, self::QUERY_CACHE_GROUP );

		return $results;
	}

	/**
	 * Delete consent logs older than specified days.
	 *
	 * @param int $days Number of days. Records older than this will be deleted. Must be positive.
	 * @since 0.0.1
	 * @return int|false The number of rows deleted, or false on error.
	 *                   Returns false if: days <= 0, timestamp column not in schema,
	 *                   strtotime fails, query preparation fails, or query execution fails.
	 */
	public static function delete_logs_older_than( int $days ) {
		if ( $days <= 0 ) {
			return false;
		}

		$result = self::get_instance()->delete_older_than( 'timestamp', $days );

		if ( $result !== false ) {
			self::invalidate_query_cache();
		}

		return $result;
	}

	/**
	 * Insert or update logs for a post.
	 *
	 * @param string $ip_address    The IP address of the consent log.
	 * @param int    $user_id       The user ID of the consent log.
	 * @param string $session_id    The session ID of the consent log (UUID).
	 * @param string $preferences   The preferences of the consent log.
	 * @param string $action        The action of the consent log.
	 * @param string $country       The country of the consent log.
	 * @param string $timestamp     The timestamp of the consent log.
	 * @param string $geo_preset_id The geo preset ID active when consent was recorded.
	 * @since 0.0.1
	 * @return int|false The ID of the inserted/updated entry, or false on error.
	 */
	public static function upsert( $ip_address, $user_id, $session_id, $preferences, $action, $country, $timestamp = null, $geo_preset_id = null ) {
		if ( Validate::is_null( $timestamp ) ) {
			$timestamp = current_time( 'mysql', true );
		}

		if ( empty( $ip_address ) || empty( $preferences ) || empty( $action ) || empty( $country ) ) {
			return false;
		}

		$data = [
			'ip_address'  => $ip_address,
			'user_id'     => $user_id,
			'session_id'  => $session_id,
			'preferences' => $preferences,
			'action'      => $action,
			'country'     => $country,
			'timestamp'   => $timestamp,
		];

		if ( ! empty( $geo_preset_id ) ) {
			$data['geo_preset_id'] = sanitize_text_field( $geo_preset_id );
		}

		// Insert new record.
		return self::add( $data );
	}

	/**
	 * Normalize action count query results into the expected return shape.
	 *
	 * @param array<string, mixed> $results Raw database results.
	 * @since 0.0.2
	 * @return array{total: int, accepted: int, declined: int, partially_accepted: int}
	 */
	private static function normalize_action_counts( array $results ): array {
		return [
			'total'              => (int) ( $results['total'] ?? 0 ),
			'accepted'           => (int) ( $results['accepted'] ?? 0 ),
			'declined'           => (int) ( $results['declined'] ?? 0 ),
			'partially_accepted' => (int) ( $results['partially_accepted'] ?? 0 ),
		];
	}

	/**
	 * Build a versioned object cache key for reporting queries.
	 *
	 * @param string               $context Cache context.
	 * @param array<string, mixed> $args Cache arguments.
	 * @since 0.0.2
	 * @return string
	 */
	private static function get_query_cache_key( string $context, array $args ): string {
		$payload = wp_json_encode(
			[
				'context' => $context,
				'version' => self::get_query_cache_version(),
				'args'    => $args,
			]
		);

		return md5( $payload === false ? $context : $payload );
	}

	/**
	 * Get the current cache version used to invalidate reporting queries.
	 *
	 * @since 0.0.2
	 * @return int
	 */
	private static function get_query_cache_version(): int {
		$version = wp_cache_get( 'query-version', self::QUERY_CACHE_GROUP );

		if ( $version === false ) {
			$version = 1;
			wp_cache_set( 'query-version', $version, self::QUERY_CACHE_GROUP );
		}

		return (int) $version;
	}

	/**
	 * Invalidate cached reporting queries after a write.
	 *
	 * @since 0.0.2
	 * @return void
	 */
	private static function invalidate_query_cache(): void {
		wp_cache_set( 'query-version', self::get_query_cache_version() + 1, self::QUERY_CACHE_GROUP );
	}

	/**
	 * Build prepared WHERE clause parts for search, country, and action filters.
	 *
	 * @param string $search  Search term matched against ip_address and session_id.
	 * @param string $country Filter by country. Empty string matches all countries.
	 * @param string $action  Filter by action type. Empty string matches all actions.
	 * @since 0.0.1
	 * @return array{sql: string, values: array<int, string>} Prepared WHERE clause data.
	 */
	private static function build_filter_where_clause( string $search, string $country, string $action ): array {
		global $wpdb;

		$where_parts = [];
		$values      = [];

		if ( ! empty( $search ) ) {
			$search_like   = '%' . $wpdb->esc_like( $search ) . '%';
			$where_parts[] = '(ip_address LIKE %s OR session_id LIKE %s)';
			$values[]      = $search_like;
			$values[]      = $search_like;
		}

		if ( ! empty( $country ) ) {
			$where_parts[] = 'country = %s';
			$values[]      = $country;
		}

		if ( ! empty( $action ) ) {
			$where_parts[] = 'action = %s';
			$values[]      = $action;
		}

		return [
			'sql'    => ! empty( $where_parts ) ? ' WHERE ' . implode( ' AND ', $where_parts ) : '',
			'values' => $values,
		];
	}
}
