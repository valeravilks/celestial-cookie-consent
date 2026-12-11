<?php
/**
 * Settings and administration.
 */

defined( 'ABSPATH' ) || exit;

function celestial_cookie_consent_register_settings() {
	$settings = array(
		'celestial_cookie_consent_message' => array(
			'default' => __( 'This site uses cookies.', 'celestial-cookie-consent' ),
		),
		'celestial_cookie_consent_link_text' => array(
			'default' => __( 'Privacy policy', 'celestial-cookie-consent' ),
		),
		'celestial_cookie_consent_policy_page_id' => array(
			'default' => 0,
			'type'    => 'integer',
		),
		'celestial_cookie_consent_accept_text' => array(
			'default' => __( 'Accept', 'celestial-cookie-consent' ),
		),
	);

	foreach ( $settings as $option => $args ) {
		register_setting(
			'celestial_cookie_consent',
			$option,
			array(
				'type'              => $args['type'] ?? 'string',
				'sanitize_callback' => 'integer' === ( $args['type'] ?? 'string' ) ? 'absint' : 'sanitize_text_field',
				'default'           => $args['default'],
				'show_in_rest'      => true,
			)
		);
	}
}
add_action( 'init', 'celestial_cookie_consent_register_settings' );

function celestial_cookie_consent_admin_menu() {
	$page = add_options_page(
		'Celestial Cookie Consent',
		__( 'Cookie Consent', 'celestial-cookie-consent' ),
		'manage_options',
		'celestial-cookie-consent',
		'celestial_cookie_consent_render_settings'
	);

	if ( $page ) {
		add_action( 'admin_enqueue_scripts', static function ( $hook ) use ( $page ) {
			$plugin_directory = dirname( __DIR__ );
			$asset_file       = $plugin_directory . '/build/backend/index.asset.php';

			if ( $hook !== $page || ! is_readable( $asset_file ) ) {
				return;
			}

			$asset = require $asset_file;
			wp_enqueue_style( 'wp-components' );
			wp_enqueue_script( 'celestial-cookie-consent-admin', plugins_url( 'build/backend/index.js', $plugin_directory . '/celestial-cookie-consent.php' ), $asset['dependencies'], $asset['version'], true );
			wp_set_script_translations( 'celestial-cookie-consent-admin', 'celestial-cookie-consent', $plugin_directory . '/languages' );
		} );
	}
}
add_action( 'admin_menu', 'celestial_cookie_consent_admin_menu' );

function celestial_cookie_consent_render_settings() {
	echo '<div class="wrap"><h1>Celestial Cookie Consent</h1><div id="celestial-cookie-consent-settings"></div></div>';

	if ( ! is_readable( dirname( __DIR__ ) . '/build/backend/index.asset.php' ) ) {
		echo '<p>' . esc_html__( 'Build the admin assets with npm run build.', 'celestial-cookie-consent' ) . '</p>';
	}
}
