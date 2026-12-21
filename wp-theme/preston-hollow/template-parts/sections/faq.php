<?php
/**
 * FAQ accordion.
 */

defined( 'ABSPATH' ) || exit;

$heading = get_sub_field( 'heading' );
$items   = (array) get_sub_field( 'items' );
if ( ! $items ) {
	return;
}
?>
<div class="uk-section uk-section-default" id="faq">
	<div class="uk-container">
		<?php if ( $heading ) : ?>
			<h2 class="uk-text-primary uk-text-center uk-margin-medium-bottom"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<ul class="faq-acc" uk-accordion="collapsible: true">
			<?php foreach ( $items as $item ) : ?>
				<li>
					<a class="uk-accordion-title" href="#"><?php echo esc_html( $item['question'] ); ?></a>
					<div class="uk-accordion-content"><p><?php echo esc_html( $item['answer'] ); ?></p></div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
