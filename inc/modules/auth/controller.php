<?php
/**
 * Auth Controller
 *
 * Main controller class for handling authentication functionality.
 *
 * @package SureCookie\Inc\Modules\Auth
 * @since 0.0.2
 */

namespace SureCookie\Inc\Modules\Auth;

use SureCookie\Inc\Traits\GetInstance;
use WP_Error;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Controller class
 *
 * Main controller class for authentication functionality.
 */
class Controller {
	use GetInstance;

	/**
	 * Module settings key.
	 *
	 * @since 0.0.2
	 */
	public const SETTINGS_KEY = 'surecookie_auth';

	/**
	 * Encryption key.
	 *
	 * @since 0.0.2
	 * @var string
	 */
	public $key;

	/**
	 * Get Auth URL.
	 *
	 * @since 0.0.2
	 * @return string|WP_Error
	 */
	public function get_auth_url() {
		$user_id = get_current_user_id();

		// Reuse existing key if an auth flow is already in progress for this user.
		// This prevents the polling mechanism from overwriting the key that was sent to the billing portal and used for encryption.
		$existing_key = get_transient( 'scap_auth_key_' . $user_id );

		if ( ! empty( $existing_key ) ) {
			$this->key = $existing_key;
		} else {
			$this->key = wp_generate_password( 16, false );
		}

		$nonce = wp_create_nonce( 'surecookie_auth_nonce' );

		// Store (or refresh TTL of) the key in a transient keyed by user ID (30 min TTL).
		// This allows save_auth() to retrieve the key in a separate HTTP request.
		// One active auth flow per WP user at a time.
		set_transient( 'scap_auth_key_' . $user_id, $this->key, 1800 );

		// Prepare the token data.
		$token_data = [
			'redirect-back' => admin_url( 'admin.php?page=surecookie' ),
			'key'           => $this->key,
			'site-url'      => site_url(),
			'nonce'         => $nonce,
		];

		$encoded_token_data = wp_json_encode( $token_data );

		if ( empty( $encoded_token_data ) ) {
			return new WP_Error( 'failed_to_encode_token_data', __( 'Failed to encode the token data.', 'surecookie' ) );
		}

		return SURECOOKIE_BILLING_PORTAL . 'auth/?token=' . base64_encode( $encoded_token_data ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
	}

	/**
	 * Get Auth status.
	 *
	 * Checks if user is authenticated via stored credentials or via Pro license.
	 *
	 * @since 0.0.2
	 * @return bool
	 */
	public function get_auth_status() {
		$auth_status      = get_option( self::SETTINGS_KEY, false );
		$is_authenticated = ! empty( $auth_status );

		/**
		 * Filter to allow Pro plugin to override authentication status.
		 *
		 * @since 0.0.2
		 * @param bool $is_authenticated Whether user is authenticated.
		 */
		return apply_filters( 'surecookie_is_authenticated', $is_authenticated );
	}

	/**
	 * Get authenticated user email.
	 *
	 * @since 0.0.2
	 * @return string|null
	 */
	public function get_auth_email() {
		$auth_data = get_option( self::SETTINGS_KEY, [] );
		return $auth_data['user_email'] ?? null;
	}

	/**
	 * Save Auth.
	 *
	 * Decrypts the access key using the stored transient key and random IV.
	 * Expected input format: base64( iv + ciphertext )
	 *
	 * @since 0.0.2
	 * @param string $data   Base64-encoded encrypted data.
	 * @param string $key    Unused (kept for backward compatibility). Key is retrieved from transient.
	 * @param string $method Encryption method. Default is AES-256-CBC.
	 * @return bool|WP_Error
	 */
	public function save_auth( $data, $key = '', $method = 'AES-256-CBC' ) {

		// Convert URL-safe base64 (RFC 4648 §5) back to standard base64.
		// The auth-provider uses '-' and '_' instead of '+' and '/' to survive URL query parameter transmission without corruption.
		$data = strtr( $data, '-_', '+/' );

		// Decode the base64 data.
		$decoded_data = base64_decode( $data ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode

		if ( empty( $decoded_data ) ) {
			return new WP_Error( 'failed_to_decode', __( 'Failed to decode the access key.', 'surecookie' ) );
		}

		// Extract IV from the beginning of the decoded data.
		$iv_length = openssl_cipher_iv_length( $method );
		if ( $iv_length === false || strlen( $decoded_data ) <= $iv_length ) {
			return new WP_Error( 'invalid_data_format', __( 'Invalid data format.', 'surecookie' ) );
		}

		$iv        = substr( $decoded_data, 0, $iv_length );
		$encrypted = substr( $decoded_data, $iv_length );

		// First attempt: try decrypting with the transient key (new format).
		// We need to try all active auth nonces to find the matching transient.
		$decrypted = $this->attempt_transient_decrypt( $encrypted, $iv, $method );

		// Fallback: try legacy format (key::ciphertext) for backward compatibility.
		if ( $decrypted === false ) {
			$decrypted = $this->attempt_legacy_decrypt( $data, $method );
		}

		if ( empty( $decrypted ) ) {
			return new WP_Error( 'failed_to_decrypt', __( 'Failed to decrypt the access key.', 'surecookie' ) );
		}

		// JSON decode the decrypted data.
		$decrypted_data_array = json_decode( $decrypted, true );

		if ( ! is_array( $decrypted_data_array ) || empty( $decrypted_data_array ) ) {
			return new WP_Error( 'failed_to_json_decode', __( 'Failed to json decode the decrypted data.', 'surecookie' ) );
		}

		// Verify the nonce.
		$nonce = $decrypted_data_array['nonce'] ?? '';
		if ( ! empty( $nonce ) && ! wp_verify_nonce( $nonce, 'surecookie_auth_nonce' ) ) {
			return new WP_Error( 'nonce_verification_failed', __( 'Nonce verification failed.', 'surecookie' ) );
		}

		// One-time use: delete the key transient to prevent replay.
		$user_id = get_current_user_id();
		delete_transient( 'scap_auth_key_' . $user_id );

		// Check if the user email is present in the decrypted data.
		if ( empty( $decrypted_data_array['user_email'] ) ) {
			return new WP_Error( 'no_user_email', __( 'No user email found in the decrypted data.', 'surecookie' ) );
		}

		// Extract is_subscribed value if present.
		if ( isset( $decrypted_data_array['is_subscribed'] ) ) {
			// Convert string 'true'/'false' to boolean if needed.
			$is_subscribed = false;
			if ( is_string( $decrypted_data_array['is_subscribed'] ) ) {
				$is_subscribed = $decrypted_data_array['is_subscribed'] === 'true';
			} else {
				$is_subscribed = (bool) $decrypted_data_array['is_subscribed'];
			}

			// Update the analytics option based on the preference.
			$enable_contribution = $is_subscribed ? 'yes' : 'no';
			update_option( 'surecookie_usage_optin', $enable_contribution );

			unset( $decrypted_data_array['is_subscribed'] );
		}

		// Remove the nonce from the decrypted data before saving.
		unset( $decrypted_data_array['nonce'] );

		// Save the auth data.
		update_option( self::SETTINGS_KEY, $decrypted_data_array );

		return true;
	}

	/**
	 * Clear Auth data.
	 *
	 * @since 0.0.2
	 * @return bool
	 */
	public function clear_auth() {
		return delete_option( self::SETTINGS_KEY );
	}

	/**
	 * Attempt decryption using key stored in transient (new format).
	 *
	 * Retrieves the encryption key from a user-keyed transient.
	 *
	 * @since 0.0.2
	 * @param string $encrypted Raw encrypted data (without IV).
	 * @param string $iv        The initialization vector.
	 * @param string $method    Encryption method.
	 * @return string|false Decrypted string or false on failure.
	 */
	private function attempt_transient_decrypt( string $encrypted, string $iv, string $method ) {
		// Use the key stored in the instance if available (same-request scenario).
		if ( ! empty( $this->key ) ) {
			$result = openssl_decrypt( $encrypted, $method, $this->key, OPENSSL_RAW_DATA, $iv );
			if ( $result !== false ) {
				return $result;
			}
		}

		// Retrieve the key from the user-keyed transient.
		$user_id       = get_current_user_id();
		$transient_key = get_transient( 'scap_auth_key_' . $user_id );

		if ( ! empty( $transient_key ) ) {
			$result = openssl_decrypt( $encrypted, $method, $transient_key, OPENSSL_RAW_DATA, $iv );
			if ( $result !== false ) {
				return $result;
			}
		}

		return false;
	}

	/**
	 * Attempt decryption using legacy format (key::ciphertext).
	 *
	 * Provides backward compatibility with the old encryption format where
	 * the key was embedded in the payload.
	 *
	 * @since 0.0.2
	 * @param string $data   Base64-encoded data in legacy format.
	 * @param string $method Encryption method.
	 * @return string|false Decrypted string or false on failure.
	 */
	private function attempt_legacy_decrypt( string $data, string $method ) {
		$decoded = base64_decode( $data ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
		if ( empty( $decoded ) || strpos( $decoded, '::' ) === false ) {
			return false;
		}

		$parts = explode( '::', $decoded, 2 );
		if ( count( $parts ) !== 2 ) {
			return false;
		}

		[ $legacy_key, $legacy_encrypted ] = $parts;

		return openssl_decrypt( $legacy_encrypted, $method, $legacy_key, 0, $legacy_key );
	}
}
