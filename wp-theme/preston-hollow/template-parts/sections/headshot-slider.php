<?php
/**
 * Headshot slider: tall leadership photos with name and title.
 */

defined( 'ABSPATH' ) || exit;

$people = array_filter( array_map( 'get_post', (array) get_sub_field( 'people' ) ), function ( $p ) {
	return $p && 'publish' === $p->post_status;
} );
if ( ! $people ) {
	return;
}
?>
<div class="uk-position-relative uk-visible-toggle uk-light headshots" tabindex="-1" uk-slider aria-label="<?php esc_attr_e( 'Leadership', 'phcc' ); ?>">
	<ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-1-4@m">
		<?php foreach ( $people as $person ) : ?>
			<?php $title = phcc_job_title( $person ); ?>
			<li>
				<div class="uk-cover-container overlay-contain"<?php echo phcc_bg( get_post_thumbnail_id( $person ), 'phcc-portrait' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					<canvas width="400" height="600"></canvas>
					<div class="uk-padding uk-position-bottom-left uk-text-left uk-text-contrast">
						<h2 class="uk-margin-remove"><?php echo esc_html( get_the_title( $person ) ); ?></h2>
						<?php if ( $title ) : ?>
							<p class="uk-text-uppercase uk-margin-remove s2 <?php echo strlen( $title ) > 24 ? 'font7' : 'font8'; ?>"><?php echo esc_html( $title ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<a class="uk-position-center-left uk-position-small uk-hidden-hover" href="#" aria-label="<?php esc_attr_e( 'Previous', 'phcc' ); ?>" uk-slidenav-previous uk-slider-item="previous"></a>
	<a class="uk-position-center-right uk-position-small uk-hidden-hover" href="#" aria-label="<?php esc_attr_e( 'Next', 'phcc' ); ?>" uk-slidenav-next uk-slider-item="next"></a>
</div>
