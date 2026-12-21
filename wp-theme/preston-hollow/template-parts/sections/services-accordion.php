<?php
/**
 * Services accordion: each open row shows a photo beside its text.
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
			<h2 class="uk-text-primary uk-text-center uk-margin-medium-bottom"><?php echo esc_html( $heading ); ?></h2>
		</div>
	<?php endif; ?>
	<ul class="services-acc" uk-accordion>
		<?php foreach ( $items as $i => $item ) : ?>
			<li<?php echo 0 === $i ? ' class="uk-open"' : ''; ?>>
				<a class="uk-accordion-title uk-container-narrow" href="#"><?php echo esc_html( $item['title'] ); ?></a>
				<div class="uk-accordion-content uk-container-narrow">
					<div class="uk-child-width-1-3@m" uk-grid>
						<div aria-hidden="true">&nbsp;</div>
						<div><?php echo phcc_img( $item['image'], array( 'class' => 'img-pull', 'alt' => '', 'uk-scrollspy' => 'cls:uk-animation-fade; delay:300' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
						<div><p><?php echo esc_html( $item['text'] ); ?></p></div>
					</div>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
