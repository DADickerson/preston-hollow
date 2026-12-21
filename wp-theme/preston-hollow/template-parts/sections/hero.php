<?php
/**
 * Hero: full-width photo with a navy wash, title and text.
 */

defined( 'ABSPATH' ) || exit;

$image  = get_sub_field( 'image' );
$title  = get_sub_field( 'title' );
$text   = get_sub_field( 'text' );
$button = get_sub_field( 'button' );
$center = 'left' !== get_sub_field( 'align' );
$style  = 'primary' === get_sub_field( 'button_style' ) ? 'primary' : 'secondary';
?>
<div class="uk-position-relative uk-text-contrast hero" uk-slideshow="min-height: 560; max-height: 860; autoplay: false">
	<ul class="uk-slideshow-items">
		<li>
			<?php echo phcc_img( $image, array( 'uk-cover' => '', 'alt' => '', 'loading' => false, 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="uk-position-cover uk-overlay uk-overlay-primary"></div>
			<div class="uk-position-center">
				<div class="uk-container-narrow">
					<div class="<?php echo $center ? 'uk-text-center' : 'uk-width-3-4'; ?>">
						<?php if ( $title ) : ?><h1><?php echo phcc_marks( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1><?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="uk-text-large <?php echo $center ? 'uk-width-3-5@m uk-align-center' : 'uk-width-4-5@m'; ?>"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $button['url'] ) ) : ?>
							<p><?php echo phcc_link( $button, 'uk-button uk-button-' . $style ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</li>
	</ul>
</div>
