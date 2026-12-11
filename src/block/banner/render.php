<?php
/**
 * Renders the cookie consent banner.
 */

defined( 'ABSPATH' ) || exit;

if ( ! celestial_cookie_consent_prepare_banner_block() ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?> data-wp-interactive="celestial-cookie-consent" data-wp-init="callbacks.initialize" data-wp-bind--hidden="state.isInitializing" hidden>
	<section data-wp-bind--hidden="!state.isBannerVisible" hidden>
		<p><span data-wp-text="state.message"></span> <a data-wp-bind--hidden="!state.policyUrl" data-wp-bind--href="state.policyUrl" data-wp-text="state.linkText" hidden></a></p>
		<div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex ccc-actions">
			<div class="wp-block-button">
				<button type="button" class="wp-block-button__link wp-element-button" data-wp-on--click="actions.accept" data-wp-text="state.acceptText"></button>
			</div>
		</div>
	</section>
</div>
