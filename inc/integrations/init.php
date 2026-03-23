<?php
/**
 * Integrations Initializer
 *
 * Hub for all third-party and platform integrations.
 * Currently handles WordPress Abilities API (WP 6.9+).
 * Future integrations can be added here with their own feature gates.
 *
 * @package    SureCookie
 * @subpackage SureCookie/Inc/Integrations
 * @since      1.0.0-alpha.1
 */

namespace SureCookie\Inc\Integrations;

use SureCookie\Inc\Integrations\Wordpress\Init as Wordpress_Abilities;
use SureCookie\Inc\Traits\GetInstance;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Init
 *
 * Conditionally initializes available integrations.
 *
 * @since 1.0.0-alpha.1
 */
class Init {
	use GetInstance;

	/**
	 * Constructor.
	 *
	 * Feature-gates each integration behind its own availability check.
	 *
	 * @since 1.0.0-alpha.1
	 */
	public function __construct() {
		// WordPress Abilities API (WP 6.9+).
		if ( function_exists( 'wp_register_ability' ) ) {
			Wordpress_Abilities::get_instance();
		}
	}
}
