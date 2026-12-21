<?php
/**
 * Intro statement on the patterned background.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = get_sub_field( 'eyebrow' );
$statement = get_sub_field( 'statement' );
$lead      = get_sub_field( 'lead' );
$text      = get_sub_field( 'text' );
$button    = get_sub_field( 'button' );
$width     = '4-5' === get_sub_field( 'width' ) ? 'uk-width-4-5@m' : 'uk-width-5-6@m';
$center    = get_sub_field( 'centered' ) ? ' uk-align-center' : '';
?>
<div class="uk-section uk-section-default uk-background-cover" style="background-image:url('<?php echo esc_url( phcc_asset( 'images/web/bg-pattern.webp' ) ); ?>');">
	<div class="uk-container-narrow">
		<?php if ( $eyebrow ) : ?>
			<h2 class="highlight"><?php echo phcc_marks( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php endif; ?>
		<?php if ( $statement ) : ?>
			<?php if ( $eyebrow ) : ?>
				<p class="uk-h2 uk-text-primary lh8 uk-margin-remove-top <?php echo esc_attr( $width . $center ); ?>"><?php echo phcc_marks( $statement ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php else : ?>
				<h2 class="uk-text-primary lh8 uk-margin-remove-top <?php echo esc_attr( $width . $center ); ?>"><?php echo phcc_marks( $statement ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( $lead ) : ?>
			<p class="uk-text-large uk-text-primary uk-width-2-3@m"><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
		<?php if ( $text ) : ?>
			<div class="uk-text-large intro-text"><?php echo wp_kses_post( $text ); ?></div>
		<?php endif; ?>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<p class="uk-margin-medium-top"><?php echo phcc_link( $button ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
	</div>
</div>
