<?php
/**
 * News tiles: the four latest stories as a photo mosaic.
 */

defined( 'ABSPATH' ) || exit;

$posts   = phcc_stories( 4, max( 0, (int) get_sub_field( 'offset' ) ) );
$heading = get_sub_field( 'heading' );
$button  = get_sub_field( 'button' );
if ( ! $posts ) {
	return;
}
?>
<div class="uk-section uk-section-default">
	<?php if ( $heading ) : ?>
		<div class="uk-container">
			<h2 class="uk-text-primary uk-text-center"><?php echo esc_html( $heading ); ?></h2>
		</div>
	<?php endif; ?>
	<?php echo phcc_news_tiles( $posts ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php if ( ! empty( $button['url'] ) ) : ?>
		<div class="uk-container">
			<p class="uk-text-center"><?php echo phcc_link( $button ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>
	<?php endif; ?>
</div>
