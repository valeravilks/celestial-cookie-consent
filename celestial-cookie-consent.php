<?php
/**
 * Plugin Name: Celestial Cookie Consent
 * Description: Lets visitors set their cookie preferences.
 * Version: 1.1.1
 * Text Domain: celestial-cookie-consent
 * Domain Path: /languages
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Update URI: https://github.com/valeravilks/celestial-cookie-consent
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/updates.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/banner.php';

function celestial_cookie_consent_load_textdomain() {
	load_plugin_textdomain( 'celestial-cookie-consent', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'celestial_cookie_consent_load_textdomain', 0 );
