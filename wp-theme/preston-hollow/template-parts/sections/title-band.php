<?php
/**
 * Title band: photo strip with a navy wash and a big centred heading.
 * As the first section of a page it becomes the page title (H1).
 */

defined( 'ABSPATH' ) || exit;

$title = get_sub_field( 'title' );
$first = 1 === (int) get_row_index();
$tag   = $first ? 'h1' : 'h2';
?>
<div class="uk-section uk-section-xlarge uk-section-default uk-background-cover uk-text-contrast uk-position-relative title-band<?php echo $first ? ' login-hero' : ''; ?>"<?php echo phcc_bg( get_sub_field( 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo phcc_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="uk-position-cover uk-overlay uk-overlay-primary"></div>
	<div class="uk-container uk-position-relative">
		<<?php echo $tag; ?> class="uk-text-center uk-h1 uk-margin-remove"><?php echo phcc_marks( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
	</div>
</div>
