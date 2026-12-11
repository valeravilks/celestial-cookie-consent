<?php
/**
 * Settings and administration.
 */

defined( 'ABSPATH' ) || exit;

function celestial_cookie_consent_register_settings() {
	register_setting(
		'celestial_cookie_consent',
		'celestial_cookie_consent_message',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_textarea_field',
			'default'           => __( 'Choose whether to allow optional cookies.', 'celestial-cookie-consent' ),
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'celestial_cookie_consent_register_settings' );

function celestial_cookie_consent_can_manage_scripts() {
	return current_user_can( 'manage_options' ) && current_user_can( 'unfiltered_html' );
}

function celestial_cookie_consent_save_scripts() {
	if ( ! celestial_cookie_consent_can_manage_scripts() ) {
		wp_die( esc_html__( 'You are not allowed to edit scripts.', 'celestial-cookie-consent' ), '', array( 'response' => 403 ) );
	}

	if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
		header( 'Allow: POST' );
		wp_die( '', '', array( 'response' => 405 ) );
	}

	$nonce = isset( $_POST['_wpnonce'] ) && is_string( $_POST['_wpnonce'] ) ? wp_unslash( $_POST['_wpnonce'] ) : '';
	if ( ! wp_verify_nonce( $nonce, 'celestial_cookie_consent_save_scripts' ) ) {
		wp_nonce_ays( 'celestial_cookie_consent_save_scripts' );
	}

	$status = 'error';
	$raw = isset( $_POST['scripts'] ) && is_string( $_POST['scripts'] ) ? wp_unslash( $_POST['scripts'] ) : '';
	$submitted = json_decode( $raw );
	if ( is_array( $submitted ) ) {
		$scripts = array();
		foreach ( $submitted as $script ) {
			if ( ! is_object( $script ) ||
				! isset( $script->name, $script->description, $script->code ) ||
				! is_string( $script->name ) ||
				! is_string( $script->description ) ||
				! is_string( $script->code ) ) {
				break;
			}

			$scripts[] = array(
				'name'        => sanitize_text_field( $script->name ),
				'description' => sanitize_textarea_field( $script->description ),
				'code'        => $script->code,
			);
		}

		if ( count( $scripts ) === count( $submitted ) ) {
			if ( update_option( 'celestial_cookie_consent_scripts', $scripts, false ) ||
				$scripts === get_option( 'celestial_cookie_consent_scripts', array() ) ) {
				$status = 'saved';
			}
		}
	}

	wp_safe_redirect( add_query_arg( 'ccc-scripts-status', $status, admin_url( 'options-general.php?page=celestial-cookie-consent' ) ), 303 );
	exit;
}
add_action( 'admin_post_celestial_cookie_consent_save_scripts', 'celestial_cookie_consent_save_scripts' );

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
