<?php
/**
 * Quote block: a leader's quote over a photo with a gradient.
 */

defined( 'ABSPATH' ) || exit;

$quote = get_sub_field( 'quote' );
$cite  = get_sub_field( 'cite' );
if ( ! $quote ) {
	return;
}
?>
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-contrast uk-position-relative quote-block"<?php echo phcc_bg( get_sub_field( 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="uk-position-cover uk-overlay"></div>
	<div class="uk-container uk-position-relative uk-float-right">
		<figure class="uk-width-1-2@m uk-float-right uk-margin-remove">
			<blockquote class="quote-text">“<?php echo esc_html( trim( $quote, "“”\" " ) ); ?>”</blockquote>
			<?php if ( $cite ) : ?><figcaption class="quote-cite"><i><?php echo esc_html( $cite ); ?></i></figcaption><?php endif; ?>
		</figure>
	</div>
</div>
