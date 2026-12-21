<?php
/**
 * Investor login card. Sends to the investor portal once its address is set;
 * until then the form only shows a notice (nothing is sent anywhere).
 */

defined( 'ABSPATH' ) || exit;

$portal = get_sub_field( 'portal_url' );
?>
<div class="uk-section uk-section-default uk-background-cover" style="background-image:url('<?php echo esc_url( phcc_asset( 'images/web/bg-pattern.webp' ) ); ?>');">
	<div class="uk-container-narrow">
		<div class="login-card uk-card uk-card-default uk-card-body uk-margin-auto">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-margin-small-bottom"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 uk-margin-remove-top"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p><?php endif; ?>

			<form class="uk-form-stacked site-form" action="<?php echo esc_url( $portal ? $portal : '#' ); ?>" method="post" novalidate<?php echo $portal ? '' : ' data-demo data-demo-message="' . esc_attr__( 'The investor portal is not connected yet. Please contact us for your reports.', 'phcc' ) . '"'; ?>>
				<div class="uk-margin">
					<label class="uk-form-label" for="l-email"><?php esc_html_e( 'Email', 'phcc' ); ?> *</label>
					<input class="uk-input" id="l-email" name="email" type="email" autocomplete="username" required>
				</div>
				<div class="uk-margin">
					<label class="uk-form-label" for="l-pass"><?php esc_html_e( 'Password', 'phcc' ); ?> *</label>
					<input class="uk-input" id="l-pass" name="password" type="password" autocomplete="current-password" required>
				</div>
				<div class="uk-margin uk-flex uk-flex-between uk-flex-middle uk-flex-wrap login-row">
					<label class="remember"><input class="uk-checkbox" type="checkbox" name="remember"> <?php esc_html_e( 'Remember me', 'phcc' ); ?></label>
					<a href="<?php echo esc_url( add_query_arg( 'topic', 'investor', phcc_page_link( 'connect' ) ) . '#contact-form' ); ?>" class="font8"><?php esc_html_e( 'Forgot password?', 'phcc' ); ?></a>
				</div>
				<button type="submit" class="uk-button uk-button-primary uk-width-1-1"><?php esc_html_e( 'Sign In', 'phcc' ); ?></button>
				<p class="form-status" role="status" hidden></p>
			</form>

			<?php if ( get_sub_field( 'help' ) ) : ?>
				<div class="font8 uk-text-center uk-margin-medium-top login-help"><?php echo wp_kses_post( get_sub_field( 'help' ) ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</div>
