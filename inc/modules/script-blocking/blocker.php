<?php
/**
 * Script and Content Blocker.
 *
 * Modifies page output to block third-party scripts and iframes until consent.
 *
 * @package SureCookie\Inc\Modules\ScriptBlocking
 * @since 0.0.1
 */

namespace SureCookie\Inc\Modules\ScriptBlocking;

use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Blocker
 *
 * Handles output buffering, script modification, and iframe placeholders.
 *
 * @since 0.0.1
 */
class Blocker {
	use GetInstance;

	/**
	 * Known scripts instance.
	 *
	 * @var Known_Scripts
	 */
	private Known_Scripts $known_scripts;

	/**
	 * Constructor.
	 *
	 * @since 0.0.1
	 */
	private function __construct() {
		$this->known_scripts = Known_Scripts::get_instance();
		$this->register_hooks();
	}

	/**
	 * Capture the resolved template, process it, and return a blank template.
	 *
	 * @param string $template Resolved template path.
	 * @since 0.0.1
	 * @return string
	 */
	public function intercept_template( string $template ): string {
		if ( ! $this->should_process() || $template === '' || ! file_exists( $template ) ) {
			return $template;
		}

		$buffer = $this->capture_template_output( $template );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Full page HTML needs to be output after processing.
		echo $this->process_buffer( $buffer );

		return SURECOOKIE_DIR . 'inc/modules/script-blocking/empty-template.php';
	}

	/**
	 * Process the output buffer.
	 *
	 * @param string $buffer HTML content.
	 * @since 0.0.1
	 * @return string Modified HTML.
	 */
	public function process_buffer( string $buffer ): string {
		// Skip empty buffers.
		if ( empty( $buffer ) ) {
			return $buffer;
		}

		// Check if this is HTML content.
		if ( ! $this->is_html( $buffer ) ) {
			return $buffer;
		}

		// Block scripts and iframes/content if blocking is enabled.
		if ( Utils::is_blocking_enabled() ) {
			$buffer = $this->block_scripts( $buffer );
			$buffer = $this->block_iframes( $buffer );
		}

		return $buffer;
	}

	/**
	 * Register WordPress hooks.
	 *
	 * @since 0.0.1
	 * @return void
	 */
	private function register_hooks(): void {
		add_filter( 'template_include', [ $this, 'intercept_template' ], PHP_INT_MAX );
	}

	/**
	 * Check if blocking should run.
	 *
	 * @since 0.0.1
	 * @return bool
	 */
	private function should_process(): bool {
		// Check if blocking feature is enabled.
		if ( ! Utils::is_blocking_enabled() ) {
			return false;
		}

		// Skip in admin area.
		if ( is_admin() ) {
			return false;
		}

		// Skip AJAX requests.
		if ( wp_doing_ajax() ) {
			return false;
		}

		// Skip REST API requests.
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return false;
		}

		// Skip feeds.
		if ( is_feed() ) {
			return false;
		}

		// Check content type header.
		$headers_list = headers_list();
		foreach ( $headers_list as $header ) {
			if ( stripos( $header, 'Content-Type:' ) === 0 ) {
				// Skip JSON responses.
				if ( stripos( $header, 'application/json' ) !== false ) {
					return false;
				}
				// Skip XML responses.
				if ( stripos( $header, 'application/xml' ) !== false || stripos( $header, 'text/xml' ) !== false ) {
					return false;
				}
			}
		}

		// Check geo-location rules - bypass blocking if user is not in a configured region -- This ensures script/content blocking respects the same geo-targeting rules as the consent banner.
		if ( ! Utils::should_process_based_on_geo() ) {
			return false;
		}

		// Allow the SaaS scanner to bypass blocking so it sees the full unblocked page.
		if ( $this->is_scan_bypass_request() ) {
			return false;
		}

		/**
		 * Filter whether blocking should run.
		 *
		 * @since 0.0.1
		 * @param bool $should_process Whether to process the output.
		 */
		return apply_filters( 'surecookie_should_block_scripts', true );
	}

	/**
	 * Capture template output and close the buffer in the same scope.
	 *
	 * @param string $template Template path.
	 * @throws \Throwable When template loading fails.
	 * @since 0.0.1
	 * @return string
	 */
	private function capture_template_output( string $template ): string {
		ob_start();

		try {
			load_template( $template, true );
			return (string) ob_get_clean();
		} catch ( \Throwable $throwable ) {
			if ( ob_get_level() > 0 ) {
				ob_end_clean();
			}

			throw $throwable;
		}
	}

	/**
	 * Check if buffer is HTML content.
	 *
	 * @param string $buffer Content to check.
	 * @since 0.0.1
	 * @return bool
	 */
	private function is_html( string $buffer ): bool {
		$trimmed = ltrim( $buffer );

		// Check if starts with HTML-like content.
		if ( empty( $trimmed ) ) {
			return false;
		}

		// Skip JSON (starts with { or [).
		if ( $trimmed[0] === '{' || $trimmed[0] === '[' ) {
			return false;
		}

		// Should start with < for HTML/XML.
		if ( $trimmed[0] !== '<' ) {
			return false;
		}

		// Check for HTML doctype or html tag.
		if ( preg_match( '/^<!DOCTYPE\s+html|^<html/i', $trimmed ) ) {
			return true;
		}

		// Check for common HTML tags.
		if ( preg_match( '/^<(head|body|div|script|style|meta|link)/i', $trimmed ) ) {
			return true;
		}

		return true;
	}

	/**
	 * Find and block matching scripts in HTML.
	 *
	 * @param string $html HTML content.
	 * @since 0.0.1
	 * @return string Modified HTML.
	 */
	private function block_scripts( string $html ): string {
		$all_scripts = $this->known_scripts->get_all_scripts();

		if ( empty( $all_scripts ) ) {
			return $html;
		}

		// Build patterns for matching.
		$patterns = $this->build_script_patterns( $all_scripts );

		if ( empty( $patterns ) ) {
			return $html;
		}

		// Use regex to find and modify script tags.
		$result = preg_replace_callback(
			'/<script\b([^>]*)>(.*?)<\/script>/is',
			function ( $matches ) use ( $patterns ) {
				return $this->process_script_tag( $matches, $patterns );
			},
			$html
		);

		return $result ?? $html;
	}

	/**
	 * Find and block matching iframes in HTML.
	 *
	 * @param string $html HTML content.
	 * @since 0.0.1
	 * @return string Modified HTML.
	 */
	private function block_iframes( string $html ): string {
		$all_scripts = $this->known_scripts->get_all_scripts();

		if ( empty( $all_scripts ) ) {
			return $html;
		}

		// Build patterns for iframe matching.
		$patterns = $this->build_iframe_patterns( $all_scripts );

		if ( empty( $patterns ) ) {
			return $html;
		}

		// Use regex to find and modify iframe tags.
		$result = preg_replace_callback(
			'/<iframe\b([^>]*)(?:>(.*?)<\/iframe>|\s*\/>)/is',
			function ( $matches ) use ( $patterns ) {
				return $this->process_iframe_tag( $matches, $patterns );
			},
			$html
		);

		return $result ?? $html;
	}

	/**
	 * Build patterns for script matching.
	 *
	 * @param array<string, array<string, mixed>> $all_scripts Known scripts by category.
	 * @since 0.0.1
	 * @return array<string, array{name: string, category: string, label: string}>
	 */
	private function build_script_patterns( array $all_scripts ): array {
		$patterns = [];

		foreach ( $all_scripts as $category => $services ) {
			if ( ! is_array( $services ) ) {
				continue;
			}

			foreach ( $services as $service_key => $service ) {
				if ( empty( $service['scripts'] ) || ! is_array( $service['scripts'] ) ) {
					continue;
				}

				foreach ( $service['scripts'] as $pattern ) {
					$patterns[ $pattern ] = [
						'name'     => $service_key,
						'category' => $category,
						'label'    => $service['label'] ?? $service_key,
					];
				}
			}
		}

		return $patterns;
	}

	/**
	 * Build patterns for iframe matching.
	 *
	 * @param array<string, array<string, mixed>> $all_scripts Known scripts by category.
	 * @since 0.0.1
	 * @return array<string, array{name: string, category: string, label: string}>
	 */
	private function build_iframe_patterns( array $all_scripts ): array {
		$patterns = [];

		foreach ( $all_scripts as $category => $services ) {
			if ( ! is_array( $services ) ) {
				continue;
			}

			foreach ( $services as $service_key => $service ) {
				if ( empty( $service['iframes'] ) || ! is_array( $service['iframes'] ) ) {
					continue;
				}

				foreach ( $service['iframes'] as $pattern ) {
					$patterns[ $pattern ] = [
						'name'     => $service_key,
						'category' => $category,
						'label'    => $service['label'] ?? $service_key,
					];
				}
			}
		}

		return $patterns;
	}

	/**
	 * Process a single script tag.
	 *
	 * @param array<int, string>                                                  $matches  Regex matches.
	 * @param array<string, array{name: string, category: string, label: string}> $patterns Pattern mappings.
	 * @since 0.0.1
	 * @return string Modified script tag.
	 */
	private function process_script_tag( array $matches, array $patterns ): string {
		$full_tag   = $matches[0];
		$attributes = $matches[1];
		$content    = $matches[2] ?? '';

		// Skip if already blocked.
		if ( strpos( $attributes, 'data-surecookie-category' ) !== false ) {
			return $full_tag;
		}

		// Skip if type is not javascript (already blocked or template).
		if ( preg_match( '/type\s*=\s*["\'](?!text\/javascript)[^"\']+["\']/i', $attributes ) ) {
			// Check if it's text/plain (might be our own blocking).
			if ( strpos( $attributes, 'text/plain' ) === false ) {
				return $full_tag;
			}
		}

		// Extract src attribute.
		$src = '';
		if ( preg_match( '/src\s*=\s*["\']([^"\']+)["\']/i', $attributes, $src_match ) ) {
			$src = $src_match[1];
		}

		// Try to match against known scripts.
		$match_result = $this->match_pattern( $src, $content, $patterns );

		if ( $match_result === null ) {
			return $full_tag;
		}

		// Check if this script should be skipped.
		$skip = apply_filters(
			'surecookie_skip_script',
			false,
			$src,
			$match_result['name'],
			$match_result['category']
		);

		if ( $skip ) {
			return $full_tag;
		}

		// Skip required category.
		if ( $this->can_category_skip( $match_result['category'] ) ) {
			return $full_tag;
		}

		// Modify the script tag.
		return $this->modify_script_tag(
			$attributes,
			$content,
			$src,
			$match_result['name'],
			$match_result['category']
		);
	}

	/**
	 * Process a single iframe tag.
	 *
	 * @param array<int, string>                                                  $matches  Regex matches.
	 * @param array<string, array{name: string, category: string, label: string}> $patterns Pattern mappings.
	 * @since 0.0.1
	 * @return string Modified iframe tag with placeholder.
	 */
	private function process_iframe_tag( array $matches, array $patterns ): string {
		$full_tag   = $matches[0];
		$attributes = $matches[1];

		// Skip if already blocked.
		if ( strpos( $attributes, 'data-surecookie-src' ) !== false ) {
			return $full_tag;
		}

		// Extract src attribute.
		$src = '';
		if ( preg_match( '/src\s*=\s*["\']([^"\']+)["\']/i', $attributes, $src_match ) ) {
			$src = $src_match[1];
		}

		if ( empty( $src ) ) {
			return $full_tag;
		}

		// Try to match against known iframe patterns.
		$match_result = $this->match_pattern( $src, '', $patterns );

		if ( $match_result === null ) {
			return $full_tag;
		}

		// Check if this iframe should be skipped.
		$skip = apply_filters(
			'surecookie_skip_iframe',
			false,
			$src,
			$match_result['name'],
			$match_result['category']
		);

		if ( $skip ) {
			return $full_tag;
		}

		// Skip required category.
		if ( $this->can_category_skip( $match_result['category'] ) ) {
			return $full_tag;
		}

		// Build blocked iframe with placeholder.
		return $this->build_iframe_placeholder(
			$attributes,
			$src,
			$match_result['name'],
			$match_result['category'],
			$match_result['label']
		);
	}

	/**
	 * Check if a category can be skipped.
	 *
	 * @param string $category Category name.
	 * @since 0.0.1
	 * @return bool True if category can be skipped, false otherwise.
	 */
	private function can_category_skip( string $category ): bool {
		$skippable_categories = apply_filters( 'surecookie_skippable_categories', [ 'essential' ] );
		if ( in_array( $category, $skippable_categories, true ) ) {
			return true;
		}
		return false;
	}

	/**
	 * Match a URL against known patterns.
	 *
	 * @param string                                                              $src      URL to match.
	 * @param string                                                              $content  Content to match.
	 * @param array<string, array{name: string, category: string, label: string}> $patterns Pattern mappings.
	 * @since 0.0.1
	 * @return array{name: string, category: string, label: string}|null Match result or null.
	 */
	private function match_pattern( string $src, string $content, array $patterns ): ?array {
		foreach ( $patterns as $pattern => $info ) {
			// Match in src.
			if ( ! empty( $src ) && strpos( $src, $pattern ) !== false ) {
				return $info;
			}

			// Match in inline content.
			if ( ! empty( $content ) && strpos( $content, $pattern ) !== false ) {
				return $info;
			}
		}

		return null;
	}

	/**
	 * Modify a script tag to block it.
	 *
	 * @param string $attributes Original attributes string.
	 * @param string $content    Inline script content.
	 * @param string $src        Original src attribute.
	 * @param string $name       Service name.
	 * @param string $category   Category name.
	 * @since 0.0.1
	 * @return string Modified script tag.
	 */
	private function modify_script_tag( string $attributes, string $content, string $src, string $name, string $category ): string {
		// Map API category names to SureCookie category names.
		$mapped_category = $this->map_category( $category );

		// Preserve the original type attribute for correct restoration on unblock.
		// Only allow known safe type values to prevent attribute injection.
		$original_type = 'none';
		if ( preg_match( '/type\s*=\s*["\']([^"\']+)["\']/i', $attributes, $type_match ) ) {
			$allowed_types  = [ 'text/javascript', 'module', 'application/javascript', 'application/ecmascript', 'text/ecmascript', 'importmap', 'speculationrules' ];
			$extracted_type = strtolower( trim( $type_match[1] ) );
			if ( in_array( $extracted_type, $allowed_types, true ) ) {
				$original_type = $extracted_type;
			}
		}

		// Remove existing type attribute.
		$new_attributes = preg_replace( '/\s*type\s*=\s*["\'][^"\']*["\']/i', '', $attributes ) ?? $attributes; // phpcs:ignore Generic.PHP.ForbiddenFunctions.FoundWithAlternative -- No /e modifier used, safe replacement.

		// Remove src attribute (will be stored in data attribute).
		if ( ! empty( $src ) ) {
			$new_attributes = preg_replace( '/\s*src\s*=\s*["\'][^"\']*["\']/i', '', $new_attributes ) ?? $new_attributes; // phpcs:ignore Generic.PHP.ForbiddenFunctions.FoundWithAlternative -- No /e modifier used, safe replacement.
		}

		// Build new script tag.
		$new_tag  = '<script type="text/plain"';
		$new_tag .= ' data-surecookie-category="' . esc_attr( $mapped_category ) . '"';
		$new_tag .= ' data-surecookie-name="' . esc_attr( $name ) . '"';
		$new_tag .= ' data-surecookie-original-type="' . esc_attr( $original_type ) . '"';

		if ( ! empty( $src ) ) {
			$new_tag .= ' data-surecookie-src="' . esc_url( $src ) . '"';
		}

		// Add remaining attributes.
		$new_attributes = trim( (string) $new_attributes );
		if ( ! empty( $new_attributes ) ) {
			$new_tag .= ' ' . $new_attributes;
		}

		$new_tag .= '>' . $content . '</script>';

		return $new_tag;
	}

	/**
	 * Build iframe placeholder HTML.
	 *
	 * @param string $attributes Original iframe attributes.
	 * @param string $src        Original src attribute.
	 * @param string $name       Service name.
	 * @param string $category   Category name.
	 * @param string $label      Service label.
	 * @since 0.0.1
	 * @return string Placeholder HTML with blocked iframe.
	 */
	private function build_iframe_placeholder( string $attributes, string $src, string $name, string $category, string $label ): string {
		$mapped_category = $this->map_category( $category );

		// Remove src from original attributes.
		$new_attributes = preg_replace( '/\s*src\s*=\s*["\'][^"\']*["\']/i', '', $attributes ) ?? $attributes; // phpcs:ignore Generic.PHP.ForbiddenFunctions.FoundWithAlternative -- No /e modifier used, safe replacement.

		// Build placeholder.
		$placeholder  = '<div class="surecookie-placeholder surecookie-placeholder-' . esc_attr( $name ) . '"';
		$placeholder .= ' data-surecookie-name="' . esc_attr( $name ) . '"';
		$placeholder .= ' data-surecookie-category="' . esc_attr( $mapped_category ) . '">';

		// Placeholder content.
		$placeholder .= '<div class="surecookie-placeholder-content">';
		$placeholder .= '<p class="surecookie-placeholder-text">';
		$placeholder .= sprintf(
			/* translators: %s: Service name (e.g., YouTube, Google Maps) */
			esc_html__( 'This content is blocked because it requires %s cookies.', 'surecookie' ),
			esc_html( $label )
		);
		$placeholder .= '</p>';
		$placeholder .= '<button type="button" class="surecookie-placeholder-button" data-surecookie-category="' . esc_attr( $mapped_category ) . '">';
		$placeholder .= esc_html__( 'Accept & Load', 'surecookie' );
		$placeholder .= '</button>';
		$placeholder .= '</div>';

		// Blocked iframe (hidden until consent).
		$placeholder .= '<iframe data-surecookie-src="' . esc_url( $src ) . '"';
		$placeholder .= ' data-surecookie-name="' . esc_attr( $name ) . '"';
		$placeholder .= ' data-surecookie-category="' . esc_attr( $mapped_category ) . '"';
		$placeholder .= ' ' . trim( (string) $new_attributes );
		$placeholder .= ' style="display:none;"></iframe>';

		$placeholder .= '</div>';

		return $placeholder;
	}

	/**
	 * Map API category names to SureCookie category names.
	 *
	 * @param string $category Original category name.
	 * @since 0.0.1
	 * @return string Mapped category name.
	 */
	private function map_category( string $category ): string {
		return apply_filters( 'surecookie_map_category', $category, $category );
	}

	/**
	 * Check if this request is from the SaaS scanner with a valid bypass token.
	 *
	 * @since 0.0.0-alpha.2
	 * @return bool
	 */
	private function is_scan_bypass_request(): bool {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Comparing against stored hash, not used for output.
		$header_value = $_SERVER['HTTP_X_SURECOOKIE_SCAN'] ?? '';

		if ( empty( $header_value ) ) {
			return false;
		}

		$stored_token = get_transient( 'surecookie_scan_bypass_token' );

		if ( empty( $stored_token ) ) {
			return false;
		}

		return hash_equals( $stored_token, sanitize_text_field( wp_unslash( $header_value ) ) );
	}
}
