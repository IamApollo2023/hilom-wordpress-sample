<?php
/**
 * Booking form extras for Contact Form 7.
 *
 * Spam protection is layered: the honeypot field (Honeypot for Contact Form 7
 * plugin), WordPress's disallowed-words list (used by CF7 automatically) and a
 * link-count check below. No paid captcha needed.
 *
 * @package HilomSite
 */

defined( 'ABSPATH' ) || exit;

/* Booking requests rarely contain links; spam almost always does. */
add_filter(
	'wpcf7_spam',
	static function ( $spam ) {
		if ( $spam ) {
			return $spam;
		}
		$notes = isset( $_POST['notes'] ) ? wp_unslash( $_POST['notes'] ) : ''; // phpcs:ignore WordPress.Security
		return preg_match_all( '#https?://|www\.#i', (string) $notes ) > 1;
	}
);

/*
 * Demo sites (WordPress Playground) have no mail server. In demo mode the
 * form validates and runs its spam checks as normal but skips sending, so
 * visitors see the real success message. Production uses SMTP instead.
 */
if ( defined( 'HILOM_DEMO' ) && HILOM_DEMO ) {
	add_filter( 'wpcf7_skip_mail', '__return_true' );
}
