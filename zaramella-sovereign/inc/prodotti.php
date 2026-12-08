<?php
/**
 * Zaramella Sovereign — prodotti.php
 *
 * Pagine prodotto (.zp) — aggiunto l'08/12/2026 23:05 (v1.4.0).
 *
 * Le pagine prodotto sono pagine normali di WordPress scritte con blocchi
 * "HTML personalizzato" e le classi .zp-* (hero, griglie di card, passi,
 * tabella, pannello, invito al contatto). Fino alla 1.3.3 ogni pagina si
 * portava dentro il proprio <style>, le icone <svg> e lo <script> delle
 * animazioni. Una pagina creata via WP MCP non puo' contenerli: il sito li
 * toglie per sicurezza. Da questa versione li fornisce il tema:
 *
 * - gli stili .zp-* stanno in style.css (sezione "PAGINE PRODOTTO");
 * - l'animazione di comparsa (.zp-rv) sta in assets/js/main.js;
 * - le icone e le illustrazioni si richiamano con due shortcode:
 *     [zs_ico nome]   icona 24x24 da mettere dentro <span class="zp-ico">
 *     [zs_art nome]   illustrazione animata da mettere dentro <div class="zp-art">
 *
 * Le pagine gia' esistenti, che hanno ancora stili e icone al proprio
 * interno, continuano a funzionare come prima.
 *
 * Per aggiungere un'icona o un'illustrazione basta una voce negli elenchi
 * qui sotto: sono SVG statici scritti nel tema, il nome nello shortcode
 * serve solo a scegliere la voce.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Icone delle pagine prodotto: tracciati SVG su griglia 24x24 (solo contorno,
 * colore e spessore arrivano dal CSS di .zp-ico).
 */
function zs_zp_icons() {
	return array(
		'nfc'         => '<circle cx="4.5" cy="12" r="1"/><path d="M8 8.5a5 5 0 0 1 0 7"/><path d="M12 6a8.5 8.5 0 0 1 0 12"/><path d="M16 3.5a12 12 0 0 1 0 17"/>',
		'phone-nfc'   => '<rect x="4" y="3" width="10" height="18" rx="2"/><path d="M8 17.5h2"/><path d="M17 9a4.5 4.5 0 0 1 0 6"/><path d="M19.5 6.5a8 8 0 0 1 0 11"/>',
		'phone-note'  => '<rect x="6" y="2.5" width="12" height="19" rx="2"/><rect x="8.5" y="6" width="7" height="4.5"/><path d="M10.5 18h3"/>',
		'phone-check' => '<rect x="6" y="2.5" width="12" height="19" rx="2"/><path d="M9.3 11.5l2 2 3.4-4"/><path d="M10.5 18h3"/>',
		'cards'       => '<rect x="3" y="8" width="14" height="12" rx="1"/><path d="M7 8V4h14v12h-4"/><path d="M6 12h8M6 16h5"/>',
		'idcard'      => '<rect x="3" y="5" width="18" height="14" rx="1"/><circle cx="8.5" cy="10.5" r="2"/><path d="M5.5 16c.5-1.7 1.6-2.5 3-2.5s2.5.8 3 2.5M14.5 10h3.5M14.5 14h3.5"/>',
		'qr'          => '<rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h2.5v2.5H14zM17.5 17.5H20V20h-2.5zM20 14v1M14 19.5v.5"/>',
		'power'       => '<path d="M12 3v8"/><path d="M6.3 7a8 8 0 1 0 11.4 0"/>',
		'pause'       => '<circle cx="12" cy="12" r="9"/><path d="M10 9v6M14 9v6"/>',
		'camera'      => '<path d="M4 8h3l1.5-2h7L17 8h3v11H4z"/><circle cx="12" cy="13" r="3.2"/>',
		'shield'      => '<path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
		'key'         => '<circle cx="8" cy="15" r="4"/><path d="M11 12l8.5-8.5M16.5 6.5l2.5 2.5M14 9l2 2"/>',
		'lock'        => '<rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'briefcase'   => '<rect x="3" y="7" width="18" height="13" rx="1"/><path d="M9 7V4h6v3M3 13h18"/>',
		'users'       => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2a3.2 3.2 0 0 1 0 5.6M17.5 14.3c2.1.8 3.5 2.9 3.5 5.7"/>',
		'store'       => '<path d="M4 11v9h16v-9"/><path d="M3 10l2-6h14l2 6a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M10 20v-5h4v5"/>',
		'link'        => '<path d="M9 15l6-6"/><path d="M11 6l1-1a4 4 0 1 1 6 6l-1 1"/><path d="M13 18l-1 1a4 4 0 1 1-6-6l1-1"/>',
		// Aggiunte l'08/12/2026 (v1.5.0) per Kiosk Launcher.
		'apps'        => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
		'eye'         => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
		'restart'     => '<path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 4v4.5h-4.5"/>',
		'tablet'      => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M11 16h2"/>',
		'hint'        => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>',
		'switch'      => '<path d="M4 8h13l-3-3M20 16H7l3 3"/>',
	);
}

/**
 * Illustrazioni animate delle pagine prodotto (riquadro .zp-art dell'hero).
 * Le classi zp-bar, zp-cell e zp-dot sono le animazioni definite in style.css.
 */
function zs_zp_arts() {
	return array(
		// ZNfcLink: il telefono di chi trasmette (scheda con logo, riquadri NFC
		// e QR), le onde NFC e il telefono di chi riceve con la notifica del link.
		'znfclink' => '<svg viewBox="0 0 360 230" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">'
			. '<rect x="14" y="14" width="332" height="202" fill="none" stroke="#1e2939"/>'
			. '<rect x="52" y="34" width="96" height="162" rx="10" fill="#0a0c10" stroke="#e1e7ef" stroke-opacity=".8" stroke-width="1.5"/>'
			. '<rect x="88" y="41" width="24" height="3" rx="1.5" fill="#1e2939"/>'
			. '<rect x="64" y="56" width="22" height="22" fill="#ffd500"/>'
			. '<rect x="94" y="59" width="42" height="6" fill="#e1e7ef" opacity=".85"/>'
			. '<rect x="94" y="70" width="30" height="5" fill="#5c6b82"/>'
			. '<rect x="64" y="90" width="72" height="1" fill="#1e2939"/>'
			. '<rect x="64" y="100" width="60" height="5" fill="#5c6b82"/>'
			. '<rect x="64" y="111" width="48" height="5" fill="#5c6b82"/>'
			. '<rect x="64" y="122" width="66" height="5" fill="#5c6b82"/>'
			. '<rect x="64" y="142" width="34" height="42" fill="rgba(255,213,0,.06)" stroke="#4d4200"/>'
			. '<circle class="zp-dot" cx="73" cy="163" r="2.2" fill="#ffd500"/>'
			. '<path d="M79 157.5a7.5 7.5 0 0 1 0 11M84.5 153.5a13 13 0 0 1 0 19" fill="none" stroke="#ffd500" stroke-width="1.6" stroke-linecap="round"/>'
			. '<rect x="102" y="142" width="34" height="42" fill="none" stroke="#1e2939"/>'
			. '<rect class="zp-cell" style="animation-delay:0s" x="108" y="150" width="9" height="9" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:.6s" x="121" y="150" width="9" height="9" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:1.2s" x="108" y="167" width="9" height="9" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:1.8s" x="121" y="167" width="4" height="4" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:2.4s" x="126" y="172" width="4" height="4" fill="#ffd500"/>'
			. '<path class="zp-cell" style="animation-delay:0s" d="M162 100a22 22 0 0 1 0 30" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round"/>'
			. '<path class="zp-cell" style="animation-delay:.35s" d="M173 90a36 36 0 0 1 0 50" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round"/>'
			. '<path class="zp-cell" style="animation-delay:.7s" d="M184 80a50 50 0 0 1 0 70" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round"/>'
			. '<rect x="212" y="34" width="96" height="162" rx="10" fill="#0a0c10" stroke="#5c6b82" stroke-width="1.5"/>'
			. '<rect x="248" y="41" width="24" height="3" rx="1.5" fill="#1e2939"/>'
			. '<rect x="222" y="58" width="76" height="36" fill="#10141c" stroke="#ffd500"/>'
			. '<circle class="zp-dot" cx="232" cy="69" r="3" fill="#ffd500"/>'
			. '<rect x="240" y="66" width="36" height="5" fill="#e1e7ef" opacity=".85"/>'
			. '<rect class="zp-bar" style="animation-delay:.9s" x="230" y="80" width="60" height="6" fill="#ffd500" opacity=".85"/>'
			. '<rect x="222" y="108" width="76" height="1" fill="#1e2939"/>'
			. '<rect x="222" y="120" width="56" height="5" fill="#1e2939"/>'
			. '<rect x="222" y="131" width="68" height="5" fill="#1e2939"/>'
			. '<rect x="222" y="142" width="44" height="5" fill="#1e2939"/>'
			. '<rect x="222" y="162" width="76" height="20" fill="none" stroke="#1e2939"/>'
			. '</svg>',
		// Kiosk Launcher (v1.5.0): un tablet con la griglia delle app, le abilitate
		// accese e le altre spente con il lucchetto, la tessera Kiosk e il guardiano
		// che scorre la griglia; a destra il pannello amministratore con la password.
		'kiosk' => '<svg viewBox="0 0 360 230" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">'
			. '<rect x="14" y="14" width="332" height="202" fill="none" stroke="#1e2939"/>'
			. '<rect x="30" y="34" width="200" height="162" rx="10" fill="#0a0c10" stroke="#e1e7ef" stroke-opacity=".8" stroke-width="1.5"/>'
			. '<rect x="118" y="40" width="24" height="3" rx="1.5" fill="#1e2939"/>'
			. '<rect x="46" y="56" width="34" height="34" fill="#ffd500"/>'
			. '<path d="M57 74v-5a6 6 0 0 1 12 0v5" fill="none" stroke="#0a0c10" stroke-width="2"/>'
			. '<rect x="54" y="73" width="18" height="11" fill="#0a0c10"/>'
			. '<rect class="zp-cell" style="animation-delay:0s" x="92" y="56" width="34" height="34" fill="rgba(255,213,0,.12)" stroke="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:.5s" x="138" y="56" width="34" height="34" fill="rgba(255,213,0,.12)" stroke="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:1s" x="184" y="56" width="34" height="34" fill="rgba(255,213,0,.12)" stroke="#ffd500"/>'
			. '<rect x="46" y="102" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<rect x="92" y="102" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<rect x="138" y="102" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<rect x="184" y="102" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<path d="M59 122v-3a4 4 0 0 1 8 0v3M105 122v-3a4 4 0 0 1 8 0v3M151 122v-3a4 4 0 0 1 8 0v3M197 122v-3a4 4 0 0 1 8 0v3" fill="none" stroke="#5c6b82" stroke-width="1.5"/>'
			. '<path d="M57 122h12v7H57zM103 122h12v7h-12zM149 122h12v7h-12zM195 122h12v7h-12z" fill="#5c6b82"/>'
			. '<rect x="46" y="148" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<rect x="92" y="148" width="34" height="34" fill="none" stroke="#1e2939"/>'
			. '<rect class="zp-scan" x="40" y="52" width="2" height="134" fill="#ffd500" opacity=".5"/>'
			. '<rect x="248" y="34" width="84" height="162" fill="#10141c" stroke="#1e2939"/>'
			. '<rect x="260" y="50" width="48" height="6" fill="#e1e7ef" opacity=".85"/>'
			. '<rect x="260" y="68" width="60" height="16" fill="none" stroke="#ffd500"/>'
			. '<circle class="zp-dot" cx="270" cy="76" r="2" fill="#ffd500"/>'
			. '<circle cx="279" cy="76" r="2" fill="#ffd500"/>'
			. '<circle cx="288" cy="76" r="2" fill="#ffd500"/>'
			. '<circle cx="297" cy="76" r="2" fill="#ffd500"/>'
			. '<rect x="260" y="96" width="60" height="5" fill="#5c6b82"/>'
			. '<rect x="260" y="108" width="44" height="5" fill="#5c6b82"/>'
			. '<rect x="260" y="128" width="60" height="1" fill="#1e2939"/>'
			. '<rect x="260" y="140" width="60" height="12" fill="#1e2939"/>'
			. '<rect class="zp-bar" x="260" y="140" width="60" height="12" fill="#ffd500" opacity=".85"/>'
			. '<rect x="260" y="160" width="60" height="12" fill="none" stroke="#1e2939"/>'
			. '</svg>',
	);
}

/**
 * Nome richiesto da uno shortcode: [zs_ico nfc] oppure [zs_ico name="nfc"].
 * Ammette solo lettere minuscole, cifre e trattini.
 */
function zs_zp_shortcode_name( $atts ) {
	$name = '';
	if ( is_array( $atts ) ) {
		if ( isset( $atts['name'] ) ) {
			$name = $atts['name'];
		} elseif ( isset( $atts[0] ) ) {
			$name = $atts[0];
		}
	}
	return preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
}

/** [zs_ico nome] — icona di una card. Nome sconosciuto: non stampa nulla. */
function zs_ico_shortcode( $atts ) {
	$icons = zs_zp_icons();
	$name  = zs_zp_shortcode_name( $atts );
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}
add_shortcode( 'zs_ico', 'zs_ico_shortcode' );

/** [zs_art nome] — illustrazione dell'hero. Nome sconosciuto: non stampa nulla. */
function zs_art_shortcode( $atts ) {
	$arts = zs_zp_arts();
	$name = zs_zp_shortcode_name( $atts );
	return isset( $arts[ $name ] ) ? $arts[ $name ] : '';
}
add_shortcode( 'zs_art', 'zs_art_shortcode' );

/**
 * Le pagine hanno il campo "Riassunto": se il campo zs_seo_description e'
 * vuoto, il tema lo usa come meta description (vedi zs_singular_seo_meta_tags
 * in functions.php). Serve alle pagine create via WP MCP, che puo' scrivere
 * il riassunto ma non i campi personalizzati.
 */
function zs_page_excerpt_support() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'zs_page_excerpt_support' );
