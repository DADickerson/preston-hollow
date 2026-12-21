<?php
/**
 * Contact form: posts to admin-post.php and is emailed with wp_mail().
 * Spam guards: nonce, a hidden "website" field people never fill in, and one message
 * per visitor every 30 seconds. On hosting without mail, add an SMTP plugin.
 */

defined( 'ABSPATH' ) || exit;

/** "value | label" lines from the section field → [ value => label ]. */
function phcc_contact_topics( $raw ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$label                           = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : $parts[0];
		$out[ sanitize_key( $parts[0] ) ] = $label;
	}
	return $out;
}

function phcc_contact_handle() {
	$back = wp_get_referer();
	$back = $back ? remove_query_arg( array( 'sent', 'topic' ), $back ) : home_url( '/' );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'sent', $code, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['phcc_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['phcc_contact_nonce'] ), 'phcc_contact' ) ) {
		$fail( 'expired' );
	}
	if ( ! empty( $_POST['website'] ) ) { // Honeypot: pretend it worked.
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
		exit;
	}

	$field = function ( $key, $type = 'text' ) {
		$value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		return 'textarea' === $type ? sanitize_textarea_field( $value ) : ( 'email' === $type ? sanitize_email( $value ) : sanitize_text_field( $value ) );
	};
	$name    = $field( 'name' );
	$email   = $field( 'email', 'email' );
	$phone   = $field( 'phone' );
	$org     = $field( 'organization' );
	$topic   = $field( 'topic' );
	$message = $field( 'message', 'textarea' );

	if ( ! $name || ! is_email( $email ) || ! $topic || ! $message ) {
		$fail( 'missing' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'phcc_contact_' . md5( $ip );
	if ( get_transient( $key ) ) {
		$fail( 'wait' );
	}
	set_transient( $key, 1, 30 );

	$to   = phcc_opt( 'form_recipient', get_option( 'admin_email' ) );
	$body = implode( "\n", array_filter( array(
		'Name: ' . $name,
		'Email: ' . $email,
		$phone ? 'Phone: ' . $phone : null,
		$org ? 'Organization: ' . $org : null,
		'I am a: ' . $topic,
		'',
		$message,
		'',
		'-- Sent from the Connect page on ' . home_url( '/' ),
	), function ( $line ) {
		return null !== $line && false !== $line;
	} ) );
	$sent = wp_mail(
		$to,
		sprintf( '[%s] New message from %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	wp_safe_redirect( add_query_arg( 'sent', $sent ? '1' : 'failed', $back ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_phcc_contact', 'phcc_contact_handle' );
add_action( 'admin_post_nopriv_phcc_contact', 'phcc_contact_handle' );
