<?php
/**
 * Video testimonials: video preview beside a client quote; rows alternate navy / light.
 */

defined( 'ABSPATH' ) || exit;

$rows = (array) get_sub_field( 'rows' );
if ( ! $rows ) {
	return;
}
$seal = phcc_asset( 'images/graphic-seal.png' );
$play = phcc_asset( 'images/graphic-play.png' );
?>
<div class="video-testimonials">
	<?php foreach ( array_values( $rows ) as $i => $row ) : ?>
		<?php $dark = 0 === $i % 2; ?>
		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-2-3@m">
				<div class="uk-cover-container">
					<canvas width="720" height="550"></canvas>
					<?php echo phcc_img( $row['image'], array( 'uk-cover' => '', 'alt' => '' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<img loading="lazy" alt="" src="<?php echo esc_url( $play ); ?>" class="<?php echo $dark ? 'uk-position-bottom-right' : 'uk-position-bottom-left'; ?> uk-position-medium" width="100" height="100" />
					<a href="#video-modal" uk-toggle class="uk-position-cover video-link" data-video="<?php echo esc_url( $row['video'] ); ?>"><span class="uk-hidden-visually"><?php echo esc_html( sprintf( /* translators: %s: client */ __( 'Play the %s video', 'phcc' ), $row['name'] ) ); ?></span></a>
				</div>
			</div>
			<div class="uk-width-expand@m <?php echo $dark ? 'uk-background-primary uk-text-contrast' : 'uk-background-muted uk-flex-first@m'; ?> uk-flex uk-flex-middle uk-flex-center uk-position-relative testimonial-panel">
				<img loading="lazy" alt="" src="<?php echo esc_url( $seal ); ?>" class="testimonial-seal <?php echo $dark ? 'is-right' : 'is-left'; ?>" />
				<div class="uk-width-2-3 uk-position-relative">
					<h2 class="uk-margin-remove<?php echo $dark ? '' : ' uk-text-primary'; ?>"><?php echo esc_html( $row['name'] ); ?></h2>
					<?php if ( $row['location'] ) : ?><p class="uk-h4 uk-margin-small-top<?php echo $dark ? '' : ' uk-text-primary'; ?>"><?php echo esc_html( $row['location'] ); ?></p><?php endif; ?>
					<?php if ( $row['quote'] ) : ?><p>“<?php echo esc_html( trim( $row['quote'], "“”\" " ) ); ?>”</p><?php endif; ?>
					<?php if ( $row['cite'] ) : ?><p><i><?php echo esc_html( $row['cite'] ); ?></i></p><?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
