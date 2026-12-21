<?php
/**
 * Photo slider: square photos with a title and short text (Areas of Focus, History).
 */

defined( 'ABSPATH' ) || exit;

$heading = get_sub_field( 'heading' );
$items   = (array) get_sub_field( 'items' );
if ( ! $items ) {
	return;
}
?>
<div class="uk-section uk-section-default">
	<?php if ( $heading ) : ?>
		<div class="uk-container">
			<h2 class="uk-text-primary uk-text-center"><?php echo esc_html( $heading ); ?></h2>
		</div>
	<?php endif; ?>
	<div class="uk-margin-large-top" uk-slider="center: true; autoplay: true; autoplay-interval: 4000">
		<ul class="uk-slider-items uk-child-width-1-5@m uk-child-width-1-2 uk-child-width-1-3@s uk-grid">
			<?php foreach ( $items as $item ) : ?>
				<li>
					<div class="uk-cover-container">
						<canvas width="400" height="400"></canvas>
						<?php echo phcc_img( $item['image'], array( 'uk-cover' => '', 'alt' => '' ), 'phcc-tile' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
					<?php if ( $item['title'] ) : ?><h3 class="uk-text-primary uk-h2 uk-margin-small"><?php echo esc_html( $item['title'] ); ?></h3><?php endif; ?>
					<?php if ( $item['text'] ) : ?><p class="uk-text-small"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin-medium-top"></ul>
	</div>
</div>
