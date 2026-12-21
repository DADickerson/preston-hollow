<?php
/**
 * Contact form with the headquarters card. Messages are emailed (inc/contact.php).
 */

defined( 'ABSPATH' ) || exit;

$topics  = phcc_contact_topics( get_sub_field( 'topics' ) );
$address = phcc_opt( 'address' );
$phone   = phcc_opt( 'phone' );
$email   = phcc_opt( 'email' );
$sent    = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$chosen  = isset( $_GET['topic'] ) ? sanitize_key( $_GET['topic'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$notes   = array(
	'1'       => array( 'is-ok', __( 'Thank you! Your message is on its way and a member of our team will be in touch soon.', 'phcc' ) ),
	'missing' => array( 'is-error', __( 'Please fill in the fields marked * (with a valid email address).', 'phcc' ) ),
	'wait'    => array( 'is-error', __( 'Please wait a moment before sending another message.', 'phcc' ) ),
	'expired' => array( 'is-error', __( 'The form expired. Please send your message again.', 'phcc' ) ),
	'failed'  => array( 'is-error', __( 'Sorry, the message could not be sent. Please email or call us instead.', 'phcc' ) ),
);
$note    = isset( $notes[ $sent ] ) ? $notes[ $sent ] : null;
?>
<div class="uk-section uk-section-default uk-background-cover" id="contact-form" style="background-image:url('<?php echo esc_url( phcc_asset( 'images/web/bg-pattern.webp' ) ); ?>');">
	<div class="uk-container-narrow">
		<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
			<h2 class="highlight"><?php echo phcc_marks( get_sub_field( 'eyebrow' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php endif; ?>
		<?php if ( get_sub_field( 'lead' ) ) : ?>
			<p class="uk-text-large uk-text-primary uk-width-2-3@m"><?php echo esc_html( get_sub_field( 'lead' ) ); ?></p>
		<?php endif; ?>

		<div class="uk-grid-large uk-margin-medium-top" uk-grid>
			<div class="uk-width-3-5@m">
				<form class="uk-form-stacked site-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
					<input type="hidden" name="action" value="phcc_contact">
					<?php wp_nonce_field( 'phcc_contact', 'phcc_contact_nonce' ); ?>
					<div class="form-trap" aria-hidden="true"><label for="c-website">Website</label><input id="c-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>

					<div class="uk-grid-small uk-child-width-1-2@s" uk-grid>
						<div>
							<label class="uk-form-label" for="c-name"><?php esc_html_e( 'Name', 'phcc' ); ?> *</label>
							<input class="uk-input" id="c-name" name="name" type="text" autocomplete="name" required>
						</div>
						<div>
							<label class="uk-form-label" for="c-email"><?php esc_html_e( 'Email', 'phcc' ); ?> *</label>
							<input class="uk-input" id="c-email" name="email" type="email" autocomplete="email" required>
						</div>
						<div>
							<label class="uk-form-label" for="c-phone"><?php esc_html_e( 'Phone', 'phcc' ); ?></label>
							<input class="uk-input" id="c-phone" name="phone" type="tel" autocomplete="tel">
						</div>
						<div>
							<label class="uk-form-label" for="c-org"><?php esc_html_e( 'Organization', 'phcc' ); ?></label>
							<input class="uk-input" id="c-org" name="organization" type="text" autocomplete="organization">
						</div>
						<?php if ( $topics ) : ?>
							<div class="uk-width-1-1">
								<label class="uk-form-label" for="c-topic"><?php esc_html_e( 'I am a...', 'phcc' ); ?> *</label>
								<select class="uk-select" id="c-topic" name="topic" required>
									<option value=""><?php esc_html_e( 'Please choose', 'phcc' ); ?></option>
									<?php foreach ( $topics as $value => $label ) : ?>
										<option value="<?php echo esc_attr( $label ); ?>" data-topic="<?php echo esc_attr( $value ); ?>"<?php selected( $chosen, $value ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php else : ?>
							<input type="hidden" name="topic" value="General">
						<?php endif; ?>
						<div class="uk-width-1-1">
							<label class="uk-form-label" for="c-message"><?php esc_html_e( 'Message', 'phcc' ); ?> *</label>
							<textarea class="uk-textarea" id="c-message" name="message" rows="6" required></textarea>
						</div>
						<div class="uk-width-1-1">
							<button type="submit" class="uk-button uk-button-primary"><?php esc_html_e( 'Send Message', 'phcc' ); ?></button>
							<p class="form-status<?php echo $note ? ' ' . esc_attr( $note[0] ) : ''; ?>" role="status"<?php echo $note ? '' : ' hidden'; ?>><?php echo $note ? esc_html( $note[1] ) : ''; ?></p>
						</div>
					</div>
				</form>
			</div>

			<div class="uk-width-2-5@m">
				<div class="contact-card uk-background-primary uk-text-contrast">
					<h3 class="uk-margin-small-bottom"><?php echo esc_html( get_sub_field( 'card_heading' ) ? get_sub_field( 'card_heading' ) : __( 'Headquarters', 'phcc' ) ); ?></h3>
					<?php if ( $address ) : ?><p><?php echo wp_kses( $address, array( 'br' => array() ) ); ?></p><?php endif; ?>
					<?php if ( $phone || $email ) : ?>
						<p>
							<?php if ( $phone ) : ?><span uk-icon="icon: receiver"></span> <a href="<?php echo esc_attr( phcc_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><br /><?php endif; ?>
							<?php if ( $email ) : ?><span uk-icon="icon: mail"></span> <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
						</p>
					<?php endif; ?>
					<?php if ( get_sub_field( 'card_text' ) ) : ?>
						<hr class="uk-margin-medium" />
						<div class="contact-notes font8"><?php echo wp_kses_post( get_sub_field( 'card_text' ) ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
