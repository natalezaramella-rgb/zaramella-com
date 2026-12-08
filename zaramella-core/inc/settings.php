<?php
/**
 * Zaramella Core — impostazioni del sito (Impostazioni > Zaramella).
 * Dati aziendali, WhatsApp e biglietto da visita: prima erano scritti nel
 * codice del tema, ora stanno nel database e si cambiano dalla bacheca.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Campi: chiave => [ etichetta, sezione, tipo, aiuto ]. */
function zc_settings_fields() {
	return array(
		'company_name'   => array( 'Ragione sociale', 'company', 'text', '' ),
		'company_email'  => array( 'Email', 'company', 'email', 'Mostrata nella sezione contatti, nei dati strutturati e nella vCard.' ),
		'company_vat'    => array( 'Partita IVA', 'company', 'text', 'Solo le cifre, senza IT.' ),
		'company_status' => array( 'Stato mostrato nei contatti', 'company', 'text', 'Per esempio ACCEPTING_PROJECTS.' ),
		'wa_number'      => array( 'Numero WhatsApp', 'whatsapp', 'text', 'Con prefisso internazionale, solo cifre (es. 39347…). Vuoto: nessun pulsante WhatsApp.' ),
		'wa_text'        => array( 'Messaggio precompilato', 'whatsapp', 'text', '' ),
		'wa_fab'         => array( 'Pulsante flottante su tutte le pagine', 'whatsapp', 'checkbox', '' ),
		'vc_enabled'     => array( 'Pagina /vcard attiva', 'vcard', 'checkbox', '' ),
		'vc_first'       => array( 'Nome', 'vcard', 'text', '' ),
		'vc_last'        => array( 'Cognome', 'vcard', 'text', '' ),
		'vc_title'       => array( 'Ruolo', 'vcard', 'text', '' ),
		'vc_tel'         => array( 'Telefono', 'vcard', 'text', 'Formato internazionale senza spazi, es. +39347…' ),
		'vc_tel_label'   => array( 'Telefono come va mostrato', 'vcard', 'text', '' ),
		'vc_email2'      => array( 'Email personale', 'vcard', 'email', '' ),
		'vc_street'      => array( 'Via e numero', 'vcard', 'text', '' ),
		'vc_zip'         => array( 'CAP', 'vcard', 'text', '' ),
		'vc_city'        => array( 'Città', 'vcard', 'text', '' ),
		'vc_prov'        => array( 'Provincia', 'vcard', 'text', '' ),
		'vc_country'     => array( 'Paese', 'vcard', 'text', '' ),
		'vc_web'         => array( 'Sito web', 'vcard', 'url', '' ),
		'vc_web_label'   => array( 'Sito come va mostrato', 'vcard', 'text', '' ),
		'vc_linkedin'    => array( 'LinkedIn', 'vcard', 'url', '' ),
		'vc_linkedin_label' => array( 'LinkedIn come va mostrato', 'vcard', 'text', '' ),
		'vc_qr'          => array( 'Immagine del QR code', 'vcard', 'url', 'Indirizzo di un\'immagine della libreria media. Vuoto: nessun pulsante QR.' ),
	);
}

function zc_settings_defaults() {
	return array(
		'company_name'   => 'Zaramella Consulting s.r.l.',
		'company_email'  => '',
		'company_vat'    => '',
		'company_status' => 'ACCEPTING_PROJECTS',
		'wa_number'      => '',
		'wa_text'        => '',
		'wa_fab'         => '1',
		'vc_enabled'     => '',
		'vc_country'     => 'Italia',
	);
}

/** Valore di un'impostazione (stringa). */
function zc_opt( $key ) {
	$saved = get_option( 'zc_settings', array() );
	$all   = array_merge( zc_settings_defaults(), is_array( $saved ) ? $saved : array() );
	return isset( $all[ $key ] ) ? (string) $all[ $key ] : '';
}

function zc_settings_sanitize( $input ) {
	$out = array();
	foreach ( zc_settings_fields() as $key => $field ) {
		$value = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
		switch ( $field[2] ) {
			case 'checkbox':
				$out[ $key ] = $value ? '1' : '';
				break;
			case 'email':
				$out[ $key ] = sanitize_email( $value );
				break;
			case 'url':
				$out[ $key ] = esc_url_raw( $value );
				break;
			default:
				$out[ $key ] = sanitize_text_field( $value );
		}
	}
	$out['wa_number'] = preg_replace( '/\D+/', '', $out['wa_number'] );
	return $out;
}

function zc_settings_register() {
	register_setting( 'zc_settings_group', 'zc_settings', array(
		'type'              => 'array',
		'sanitize_callback' => 'zc_settings_sanitize',
		'default'           => array(),
	) );
}
add_action( 'admin_init', 'zc_settings_register' );

function zc_settings_menu() {
	add_options_page( 'Zaramella', 'Zaramella', 'manage_options', 'zaramella-core', 'zc_settings_page' );
}
add_action( 'admin_menu', 'zc_settings_menu' );

function zc_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$sections = array(
		'company'  => 'Dati aziendali',
		'whatsapp' => 'WhatsApp',
		'vcard'    => 'Biglietto da visita (/vcard)',
	);
	?>
	<div class="wrap">
		<h1>Zaramella — impostazioni del sito</h1>
		<p>Questi dati compaiono nei blocchi «Dati aziendali», «WhatsApp», «Copyright», nei dati strutturati e nella pagina /vcard.</p>
		<?php if ( zc_legacy_theme_active() ) : ?>
			<div class="notice notice-info inline"><p>È ancora attivo il tema Zaramella Sovereign: modulo di contatto, vCard, SEO e anti-spam li gestisce lui. Questi valori entrano in uso quando attivi il nuovo tema.</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'zc_settings_group' ); ?>
			<?php foreach ( $sections as $sid => $stitle ) : ?>
				<h2><?php echo esc_html( $stitle ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( zc_settings_fields() as $key => $f ) : ?>
						<?php
						if ( $f[1] !== $sid ) {
							continue;
						}
						$val = zc_opt( $key );
						?>
						<tr>
							<th scope="row"><label for="zc_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
							<td>
								<?php if ( 'checkbox' === $f[2] ) : ?>
									<input type="checkbox" id="zc_<?php echo esc_attr( $key ); ?>" name="zc_settings[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( '1', $val ); ?>>
								<?php else : ?>
									<input type="<?php echo esc_attr( 'text' === $f[2] ? 'text' : $f[2] ); ?>" class="regular-text" id="zc_<?php echo esc_attr( $key ); ?>" name="zc_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>">
								<?php endif; ?>
								<?php if ( $f[3] ) : ?>
									<p class="description"><?php echo esc_html( $f[3] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/** Link WhatsApp completo, o stringa vuota se il numero manca. */
function zc_whatsapp_url() {
	$number = zc_opt( 'wa_number' );
	if ( '' === $number ) {
		return '';
	}
	$url  = 'https://wa.me/' . $number;
	$text = zc_opt( 'wa_text' );
	return '' !== $text ? $url . '?text=' . rawurlencode( $text ) : $url;
}

/** Pulsante WhatsApp flottante: il link vero viene ricostruito via JavaScript. */
function zc_whatsapp_fab() {
	if ( zc_legacy_theme_active() || '1' !== zc_opt( 'wa_fab' ) ) {
		return;
	}
	$url = zc_whatsapp_url();
	if ( '' === $url ) {
		return;
	}
	echo '<a href="#" class="whatsapp-fab" data-wa="' . esc_attr( base64_encode( $url ) ) . '" target="_blank" rel="noopener noreferrer" aria-label="Scrivici su WhatsApp">' . zc_art_svg( 'whatsapp', 30 ) . '</a>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_footer', 'zc_whatsapp_fab', 20 );
