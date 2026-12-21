<?php
/**
 * A single centred button.
 */

defined( 'ABSPATH' ) || exit;

$button = get_sub_field( 'button' );
if ( empty( $button['url'] ) ) {
	return;
}
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<p class="uk-text-center uk-margin-remove"><?php echo phcc_link( $button ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	</div>
</div>
