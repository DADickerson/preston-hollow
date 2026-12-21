<?php
/**
 * Footer: logo and social links, "Who We Are", menu columns, contact, copyright.
 */

defined( 'ABSPATH' ) || exit;

$columns = phcc_menu_tree( 'footer' );
$logo    = phcc_opt( 'footer_logo' );
$name    = get_bloginfo( 'name' );
$social  = (array) phcc_opt( 'social', array() );
$address = phcc_opt( 'address' );
$phone   = phcc_opt( 'phone' );
$email   = phcc_opt( 'email' );
$credit  = phcc_opt( 'credit' );
$labels  = array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X / Twitter', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' );
?>
</main>

<footer class="uk-section uk-section-large uk-section-primary footer">
	<div class="uk-container">
		<div uk-grid>
			<div class="uk-width-1-3@m">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php if ( $logo ) : ?>
						<?php echo phcc_img( $logo, array( 'class' => 'uk-align-center footer-logo', 'alt' => $name ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php else : ?>
						<img src="<?php echo esc_url( phcc_asset( 'images/logo-alt.png' ) ); ?>" width="200" height="130" alt="<?php echo esc_attr( $name ); ?>" class="uk-align-center" loading="lazy" />
					<?php endif; ?>
				</a>
				<?php if ( $social ) : ?>
					<ul class="uk-iconnav uk-flex-center">
						<?php foreach ( $social as $link ) : ?>
							<?php if ( ! empty( $link['url'] ) ) : ?>
								<li><a href="<?php echo esc_url( $link['url'] ); ?>" class="uk-icon-button" uk-icon="<?php echo esc_attr( $link['network'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( isset( $labels[ $link['network'] ] ) ? $labels[ $link['network'] ] : $link['network'] ); ?>"></a></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="uk-width-expand@m">
				<div class="uk-child-width-1-2 uk-child-width-expand@m" uk-grid>
					<?php if ( phcc_opt( 'footer_about' ) ) : ?>
						<div>
							<h2 class="uk-h4"><?php echo esc_html( phcc_opt( 'footer_heading', __( 'Who We Are', 'phcc' ) ) ); ?></h2>
							<p class="font8"><?php echo esc_html( phcc_opt( 'footer_about' ) ); ?></p>
						</div>
					<?php endif; ?>

					<?php foreach ( $columns as $column ) : ?>
						<div>
							<h2 class="uk-h4"><?php echo esc_html( $column->title ); ?></h2>
							<?php if ( $column->children ) : ?>
								<ul class="uk-list uk-list-collapse font8 footer-links">
									<?php foreach ( $column->children as $child ) : ?>
										<?php echo phcc_menu_li( $child ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<div>
						<h2 class="uk-h4"><?php esc_html_e( 'Contact', 'phcc' ); ?></h2>
						<?php if ( $address || $phone || $email ) : ?>
							<p class="font8">
								<?php echo wp_kses( $address, array( 'br' => array() ) ); ?>
								<?php if ( $phone ) : ?><br /><a href="<?php echo esc_attr( phcc_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
								<?php if ( $email ) : ?><br /><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
							</p>
						<?php endif; ?>
						<p class="font8"><a href="<?php echo esc_url( phcc_page_link( 'connect' ) ); ?>"><?php esc_html_e( 'Send us a message', 'phcc' ); ?> &rsaquo;</a></p>
					</div>
				</div>
			</div>
		</div>

		<div class="footer-bottom font7">
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( phcc_opt( 'copyright', $name . '. All rights reserved.' ) ); ?>
			<?php if ( ! empty( $credit['url'] ) ) : ?>
				<span class="sep">|</span> <?php esc_html_e( 'Site Design', 'phcc' ); ?> <?php echo phcc_link( $credit, '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</div>
	</div>
</footer>

<div id="video-modal" class="uk-flex-top" uk-modal>
	<div class="uk-modal-dialog uk-width-auto uk-margin-auto-vertical video-dialog">
		<button class="uk-modal-close-outside" type="button" uk-close aria-label="<?php esc_attr_e( 'Close video', 'phcc' ); ?>"></button>
		<div class="video-frame">
			<div class="video-placeholder">
				<span uk-icon="icon: play-circle; ratio: 3"></span>
				<p><?php esc_html_e( 'Video coming soon', 'phcc' ); ?></p>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
