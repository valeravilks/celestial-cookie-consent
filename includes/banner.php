<?php
/**
 * Banner block registration and frontend rendering.
 */

defined( 'ABSPATH' ) || exit;

function celestial_cookie_consent_register_banner_block() {
	$plugin_directory = dirname( __DIR__ );
	$block_directory  = $plugin_directory . '/build/block/banner';
	if ( ! function_exists( 'wp_register_script_module' ) || ! is_readable( $block_directory . '/block.json' ) ) {
		return;
	}

	register_block_type( $block_directory );
	wp_set_script_translations(
		generate_block_asset_handle( 'celestial-cookie-consent/banner', 'editorScript' ),
		'celestial-cookie-consent',
		$plugin_directory . '/languages'
	);
}
add_action( 'init', 'celestial_cookie_consent_register_banner_block' );

function celestial_cookie_consent_schedule_banner() {
	if ( is_feed() || ! WP_Block_Type_Registry::get_instance()->is_registered( 'celestial-cookie-consent/banner' ) ) {
		return;
	}

	$render_banner = static function () {
		return do_blocks( '<!-- wp:celestial-cookie-consent/banner /-->' );
	};

	if ( wp_is_block_theme() ) {
		// Block themes render their template before wp_head, which prints the import map.
		$banner = $render_banner();
		$render_banner = static function () use ( $banner ) {
			return $banner;
		};
	}

	add_action(
		'wp_footer',
		static function () use ( $render_banner ) {
			echo $render_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The block escapes its markup when rendered.
		},
		5
	);
}
add_action( 'wp_enqueue_scripts', 'celestial_cookie_consent_schedule_banner' );

function celestial_cookie_consent_default_block_styles( $theme_json ) {
	return $theme_json->update_with(
		array(
			'version' => 2,
			'styles'  => array(
				'blocks' => array(
					'celestial-cookie-consent/banner' => array(
						'border'     => array(
							'color'  => 'color-mix(in srgb, currentColor 18%, transparent)',
							'radius' => '0.5rem',
							'style'  => 'solid',
							'width'  => '1px',
						),
						'shadow'     => '0 0.4rem 1.5rem rgb(0 0 0 / 10%)',
						'spacing'    => array(
							'padding' => array(
								'top'    => '1.25rem',
								'right'  => '1.25rem',
								'bottom' => '1.25rem',
								'left'   => '1.25rem',
							),
						),
						// Preserve the banner's text hierarchy with fluid typography enabled.
						'typography' => array(
							'fontSize'   => 'calc(1rem)',
							'lineHeight' => '1.5',
						),
						'elements'   => array(
							'h2' => array( 'typography' => array( 'fontSize' => 'calc(1.25em)', 'fontWeight' => '700' ) ),
							'h3' => array( 'typography' => array( 'fontSize' => 'calc(1.125em)' ) ),
						),
					),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_default', 'celestial_cookie_consent_default_block_styles' );

function celestial_cookie_consent_prepare_banner_block() {
	static $prepared = false;

	if ( $prepared || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	$prepared = true;

	$policy_page_id = absint( get_option( 'celestial_cookie_consent_policy_page_id' ) );
	$policy_url     = $policy_page_id ? get_permalink( $policy_page_id ) : '';

	wp_interactivity_state(
		'celestial-cookie-consent',
		array(
			// The server renders before the browser can check its consent cookie.
			'isInitializing' => true,
			'message'        => get_option( 'celestial_cookie_consent_message' ),
			'policyUrl'      => $policy_url ? esc_url_raw( $policy_url, array( 'http', 'https' ) ) : '',
			'linkText'       => get_option( 'celestial_cookie_consent_link_text' ),
			'acceptText'     => get_option( 'celestial_cookie_consent_accept_text' ),
		)
	);

	return true;
}
