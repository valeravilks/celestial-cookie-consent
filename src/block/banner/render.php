<?php
/**
 * Renders the cookie consent banner.
 */

defined( 'ABSPATH' ) || exit;

if ( ! celestial_cookie_consent_prepare_banner_block() ) {
	return;
}

$position      = 'right' === ( $attributes['position'] ?? '' ) ? 'right' : 'left';
$outline_class = celestial_cookie_consent_get_outline_class();
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'ccc-position-' . $position ) ); ?> data-wp-interactive="celestial-cookie-consent" data-wp-init="callbacks.initialize" data-wp-bind--hidden="state.hideBanner" aria-hidden="true" hidden>
	<section aria-labelledby="celestial-cookie-consent-title" data-wp-bind--hidden="state.hidePanel" hidden>
		<h2 id="celestial-cookie-consent-title" data-wp-text="state.labels.title"></h2>
		<p><span data-wp-text="state.message"></span> <a data-wp-bind--hidden="state.hidePolicy" data-wp-bind--href="state.policyUrl" data-wp-text="state.labels.policy" hidden></a></p>
		<div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex ccc-actions">
			<div class="wp-block-button">
				<button type="button" class="wp-block-button__link wp-element-button" data-wp-on--click="actions.accept" data-wp-text="state.labels.accept"></button>
			</div>
		</div>
	</section>
</div>
<?php if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) : ?>
	<button type="button" class="ccc-debug-reset" data-wp-interactive="celestial-cookie-consent" data-wp-on--click="actions.reset" data-wp-text="state.labels.reset"></button>
<?php endif; ?>
