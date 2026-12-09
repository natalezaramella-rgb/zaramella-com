<?php
/**
 * Zaramella Core — modulo di contatto (blocco "Modulo di contatto").
 * Invio via AJAX all'email di amministrazione del sito. Protezioni: campo
 * trappola, tempo minimo di 3 secondi, somma di verifica firmata, limite di
 * 6 invii l'ora per indirizzo IP. Stessa logica che era nel tema.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_math_challenge() {
	$a     = wp_rand( 2, 9 );
	$b     = wp_rand( 2, 9 );
	$token = hash_hmac( 'sha256', $a . '+' . $b, wp_salt( 'auth' ) );
	return array( 'a' => $a, 'b' => $b, 'token' => $token );
}

function zc_math_challenge_is_valid( $a, $b, $token, $answer ) {
	$expected = hash_hmac( 'sha256', $a . '+' . $b, wp_salt( 'auth' ) );
	return hash_equals( $expected, (string) $token ) && ( (int) $a + (int) $b === (int) $answer );
}

function zc_handle_contact_form() {
	check_ajax_referer( 'zc_contact_nonce', 'nonce' );

	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( array( 'message' => 'Richiesta non valida.' ) );
	}

	$loaded_at = isset( $_POST['form_ts'] ) ? (int) $_POST['form_ts'] : 0;
	if ( ! $loaded_at || ( time() - $loaded_at ) < 3 ) {
		wp_send_json_error( array( 'message' => 'Richiesta non valida. Riprova.' ) );
	}

	$math_a      = isset( $_POST['math_a'] ) ? sanitize_text_field( wp_unslash( $_POST['math_a'] ) ) : '';
	$math_b      = isset( $_POST['math_b'] ) ? sanitize_text_field( wp_unslash( $_POST['math_b'] ) ) : '';
	$math_token  = isset( $_POST['math_token'] ) ? sanitize_text_field( wp_unslash( $_POST['math_token'] ) ) : '';
	$math_answer = isset( $_POST['math_answer'] ) ? sanitize_text_field( wp_unslash( $_POST['math_answer'] ) ) : '';

	if ( ! zc_math_challenge_is_valid( $math_a, $math_b, $math_token, $math_answer ) ) {
		wp_send_json_error( array( 'message' => 'Verifica anti-spam non corretta: quanto fa la somma indicata?' ) );
	}

	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'zc_contact_rate_' . md5( $ip );
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 6 ) {
		wp_send_json_error( array( 'message' => 'Troppe richieste in poco tempo. Riprova più tardi o scrivici su WhatsApp.' ) );
	}
	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	$nome    = isset( $_POST['nome'] ) ? sanitize_text_field( wp_unslash( $_POST['nome'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$bisogno = isset( $_POST['bisogno'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bisogno'] ) ) : '';

	if ( empty( $nome ) || empty( $email ) || ! is_email( $email ) || empty( $bisogno ) ) {
		wp_send_json_error( array( 'message' => 'Compila tutti i campi con un\'email valida.' ) );
	}

	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[%s] Nuova richiesta da %s', get_bloginfo( 'name' ), $nome );
	$body    = "Nome: {$nome}\nEmail: {$email}\n\nBisogno descritto:\n{$bisogno}\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$nome} <{$email}>" );

	if ( wp_mail( $to, $subject, $body, $headers ) ) {
		wp_send_json_success( array( 'message' => 'Richiesta ricevuta. Ti risponderemo a breve.' ) );
	}
	wp_send_json_error( array( 'message' => 'Errore nell\'invio. Riprova o scrivi a ' . get_option( 'admin_email' ) . '.' ) );
}
add_action( 'wp_ajax_zc_contact_form', 'zc_handle_contact_form' );
add_action( 'wp_ajax_nopriv_zc_contact_form', 'zc_handle_contact_form' );

/** I file .vcf si possono caricare nella libreria media. */
add_filter( 'upload_mimes', function ( $mimes ) {
	$mimes['vcf'] = 'text/vcard';
	return $mimes;
} );
