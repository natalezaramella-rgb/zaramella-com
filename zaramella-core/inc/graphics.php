<?php
/**
 * Zaramella Core — grafica: icone e illustrazioni SVG.
 * Portate dal tema Zaramella Sovereign 1.5.0 (inc/icons.php, inc/prodotti.php).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Icone lineari 24x24 (solo tracciati). */
function zc_line_icons() {
	return array(
		'ear'          => '<path d="M6 10a6 6 0 1 1 8 5.7c-.6.2-1 .8-1 1.4v.4a2.5 2.5 0 0 1-5 0" /><path d="M6 10v3a3 3 0 0 0 3 3" />',
		'box'          => '<path d="M21 8l-9-5-9 5 9 5 9-5Z" /><path d="M3 8v8l9 5 9-5V8" /><path d="M12 13v8" />',
		'scale'        => '<path d="M12 3v3" /><path d="M5 21h14" /><path d="M12 6l-6 3 3 6h6l3-6-6-3Z" /><path d="M6 9l-3 6h6" /><path d="M18 9l3 6h-6" />',
		'code'         => '<path d="M9 8l-4 4 4 4" /><path d="M15 8l4 4-4 4" />',
		'wrench'       => '<path d="M14.7 6.3a4 4 0 1 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2-2 2.6-2.6Z" />',
		'cpu'          => '<rect x="6" y="6" width="12" height="12" rx="1" /><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3" />',
		'link'         => '<path d="M9 15l6-6" /><path d="M11 6l1-1a4 4 0 1 1 6 6l-1 1" /><path d="M13 18l-1 1a4 4 0 1 1-6-6l1-1" />',
		'shield'       => '<path d="M12 3l8 3v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V6l8-3Z" />',
		'check-shield' => '<path d="M12 3l8 3v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V6l8-3Z" /><path d="M9 12l2 2 4-4" />',
		'gauge'        => '<circle cx="12" cy="13" r="8" /><path d="M12 13l4-4" /><path d="M8 4.5l1 1.7M16 4.5l-1 1.7" />',
		'server'       => '<rect x="3" y="4" width="18" height="6" rx="1" /><rect x="3" y="14" width="18" height="6" rx="1" /><path d="M7 7h.01M7 17h.01" />',
		'trend'        => '<path d="M3 17l6-6 4 4 7-8" /><path d="M15 7h5v5" />',
		'target'       => '<circle cx="12" cy="12" r="8" /><circle cx="12" cy="12" r="4" /><circle cx="12" cy="12" r=".6" fill="currentColor" />',
		'users'        => '<circle cx="9" cy="8" r="3" /><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" /><circle cx="17" cy="9" r="2.4" /><path d="M15.5 14a5 5 0 0 1 5.5 5" />',
		'clipboard'    => '<rect x="6" y="4" width="12" height="17" rx="1.5" /><path d="M9 4V3h6v1" /><path d="M9 11l2 2 4-4" />',
		'award'        => '<circle cx="12" cy="8" r="5" /><path d="M9 12.5L7 21l5-2.5L17 21l-2-8.5" />',
		'seal'         => '<polygon points="12,2 21,8.5 18,20 6,20 3,8.5" stroke="#7fe0c4" /><circle cx="12" cy="12" r="5.4" stroke="#7fe0c4" /><path d="M12 6.6v10.8M6.6 12h10.8M8.3 8.3l7.4 7.4M15.7 8.3l-7.4 7.4" stroke="#7fe0c4" stroke-width="1" />',
	);
}

/**
 * Illustrazioni dedicate per i 4 box della sezione Servizi: più ricche e
 * contestualizzate rispetto a un'icona lineare generica, ciascuna pensata
 * sul testo specifico del box.
 *
 * @param string $key  'ai-dev' | 'process-mapping' | 'bespoke' | 'velocity'.
 * @param int    $size Dimensione (lato) in px.
 */
function zc_service_art( $key, $size = 56 ) {
	$gold = '#ffd500';
	$teal = '#7fe0c4';
	$fg   = '#8fa2bc';

	$svgs = array();

	// Sviluppo con AI: chip elettronico con una scintilla (l'AI che "accende"
	// lo sviluppo), non un generico simbolo di processore.
	$svgs['ai-dev'] = '
		<rect x="16" y="16" width="26" height="26" rx="3" stroke="' . $fg . '" stroke-width="2.4" />
		<path d="M22 16v-6M34 16v-6M22 48v-6M34 48v-6M16 22h-6M16 34h-6M48 22h-6M48 34h-6" stroke="' . $fg . '" stroke-width="2.4" stroke-linecap="round" />
		<path d="M31 20l-8 10h6l-4 10 10-11h-6l2-9Z" fill="' . $gold . '" stroke="' . $gold . '" stroke-width="1.2" stroke-linejoin="round" />
	';

	// Studio dei processi: flowchart con lente d'ingrandimento sopra,
	// per rendere l'idea di "analizzare" un processo esistente.
	$svgs['process-mapping'] = '
		<g stroke="' . $fg . '" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
			<rect x="8" y="12" width="14" height="10" rx="2" />
			<rect x="8" y="34" width="14" height="10" rx="2" />
			<rect x="34" y="23" width="14" height="10" rx="2" stroke="' . $gold . '" />
			<path d="M22 17h6a4 4 0 0 1 4 4v2M22 39h6a4 4 0 0 0 4-4v-2" />
		</g>
		<circle cx="41" cy="45" r="9" stroke="' . $teal . '" stroke-width="2.4" fill="none" />
		<path d="M47.5 51.5 54 58" stroke="' . $teal . '" stroke-width="2.6" stroke-linecap="round" />
	';

	// Prodotti su misura: tavola da disegno/blueprint con riga e matita,
	// per l'idea di "costruito su misura" invece di un generico scudo.
	$svgs['bespoke'] = '
		<rect x="9" y="9" width="34" height="34" rx="2" stroke="' . $fg . '" stroke-width="2.2" />
		<path d="M9 18h34M18 9v34" stroke="' . $fg . '" stroke-width="1.2" opacity="0.55" />
		<circle cx="26" cy="26" r="6" stroke="' . $fg . '" stroke-width="2" stroke-dasharray="2.5 2.5" />
		<path d="M38 30 54 46M54 46l-3 8-8-3 3-8 8 3Z" fill="' . $gold . '" stroke="' . $gold . '" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" />
	';

	// Velocità di esecuzione: razzo in salita con scia di velocità,
	// più dinamico di un tachimetro statico.
	$svgs['velocity'] = '
		<path d="M32 8c7 5 10 14 9 24l-9 9-9-9c-1-10 2-19 9-24Z" fill="none" stroke="' . $gold . '" stroke-width="2.4" stroke-linejoin="round" />
		<circle cx="32" cy="24" r="4" stroke="' . $gold . '" stroke-width="2.2" />
		<path d="M23 32l-7 7 3 1 1 3 7-7M41 32l7 7-3 1-1 3-7-7" stroke="' . $fg . '" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round" />
		<path d="M32 41v9" stroke="' . $teal . '" stroke-width="2.6" stroke-linecap="round" />
		<path d="M10 50h10M8 56h9M46 56h9M44 50h10" stroke="' . $teal . '" stroke-width="2.2" stroke-linecap="round" opacity="0.75" />
	';

	if ( ! isset( $svgs[ $key ] ) ) {
		return;
	}
	echo '<svg width="' . intval( $size ) . '" height="' . intval( $size ) . '" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">' . $svgs[ $key ] . '</svg>'; // phpcs:ignore
}

/**
 * Illustrazioni dedicate ai 2 box sotto "Il codice è tuo": stesso stile
 * multicolore delle altre illustrazioni (zc_service_art, zc_ownership_art),
 * al posto delle icone lineari a colore singolo usate in precedenza.
 *
 * @param string $key  'code-delivered' | 'no-fees'.
 * @param int    $size Dimensione (lato) in px.
 */
function zc_feat_art( $key, $size = 44 ) {
	$gold = '#ffd500';
	$teal = '#7fe0c4';
	$fg   = '#8fa2bc';

	$svgs = array();

	// Codice sorgente consegnato: file di codice con freccia in uscita,
	// per rendere l'idea di "passaggio di consegne" più di uno scudo generico.
	$svgs['code-delivered'] = '
		<path d="M10 6h14l8 8v22a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z" stroke="' . $fg . '" stroke-width="2.2" stroke-linejoin="round" />
		<path d="M24 6v6a2 2 0 0 0 2 2h6" stroke="' . $fg . '" stroke-width="2.2" stroke-linejoin="round" />
		<path d="M16 24l-3 3 3 3M23 24l3 3-3 3" stroke="' . $gold . '" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
		<path d="M34 26h9M39 21l5 5-5 5" stroke="' . $teal . '" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
	';

	// Nessun canone nascosto: simbolo di rinnovo/abbonamento sbarrato,
	// per rendere l'idea di "niente addebiti ricorrenti".
	$svgs['no-fees'] = '
		<path d="M12 20a12 12 0 0 1 20.5-8.5M36 20a12 12 0 0 1-20.5 8.5" stroke="' . $fg . '" stroke-width="2.4" stroke-linecap="round" fill="none" />
		<path d="M28 8l4.5 3.5L29 15M20 32l-4.5-3.5L19 25" stroke="' . $fg . '" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" fill="none" />
		<circle cx="24" cy="20" r="17" stroke="' . $teal . '" stroke-width="1.6" opacity="0.4" fill="none" />
		<path d="M8 8l32 32" stroke="' . $gold . '" stroke-width="3" stroke-linecap="round" />
	';

	if ( ! isset( $svgs[ $key ] ) ) {
		return;
	}
	echo '<svg width="' . intval( $size ) . '" height="' . intval( $size ) . '" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">' . $svgs[ $key ] . '</svg>'; // phpcs:ignore
}

/**
 * Icona WhatsApp (glifo semplificato), colore bianco fisso per l'uso su
 * sfondo verde del pulsante/badge.
 *
 * @param int $size Dimensione (lato) in px.
 */
function zc_whatsapp_icon( $size = 24 ) {
	?>
	<svg width="<?php echo intval( $size ); ?>" height="<?php echo intval( $size ); ?>" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M16.02 3C9.4 3 4 8.35 4 14.93c0 2.24.62 4.34 1.7 6.14L3 29l8.14-2.6a12.9 12.9 0 0 0 4.88.96h.01c6.63 0 12.02-5.35 12.02-11.93C28.05 8.85 22.66 3 16.02 3Z" fill="#fff" fill-opacity="0.08" />
		<path d="M16.02 4.4c-5.85 0-10.6 4.72-10.6 10.53 0 2.05.6 3.96 1.63 5.58l.25.4-1.08 3.93 4.05-1.3.4.24a10.6 10.6 0 0 0 5.35 1.45h.01c5.85 0 10.6-4.72 10.6-10.53 0-5.8-4.75-10.3-10.6-10.3Z" fill="#25D366" />
		<path d="M12.1 9.9c-.24-.53-.5-.54-.73-.55h-.62c-.22 0-.57.08-.87.4-.3.31-1.13 1.1-1.13 2.68 0 1.57 1.16 3.1 1.32 3.31.16.22 2.24 3.58 5.53 4.88 2.74 1.08 3.3.87 3.89.81.6-.05 1.9-.78 2.17-1.53.27-.75.27-1.4.19-1.53-.08-.13-.3-.22-.62-.38-.32-.16-1.9-.94-2.19-1.05-.3-.1-.5-.16-.72.17-.21.32-.83 1.04-1.02 1.26-.18.21-.37.24-.69.08-.32-.16-1.34-.5-2.55-1.58-.94-.84-1.58-1.88-1.76-2.2-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.19.21-.32.32-.53.1-.22.05-.4-.03-.56-.08-.16-.7-1.77-.99-2.41Z" fill="#fff" />
	</svg>
	<?php
}

/**
 * Illustrazione dedicata per la sezione "Il codice è tuo": un certificato
 * di proprietà del codice, con simbolo </>, sigillo di autenticità e un
 * lucchetto aperto (nessun vincolo). A differenza di zc_icon(), non è
 * un'icona a singolo colore riutilizzabile ma un'illustrazione a più
 * colori pensata solo per questo punto della pagina.
 *
 * @param int $size Dimensione (lato) in px.
 */
function zc_ownership_art( $size = 220 ) {
	$gold = '#ffd500';
	$teal = '#7fe0c4';
	$fg   = '#8fa2bc';
	$bg   = '#0a0c10';
	?>
	<svg width="<?php echo intval( $size ); ?>" height="<?php echo intval( $size ); ?>" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
		<!-- lucchetto aperto: nessun vincolo -->
		<g stroke="<?php echo esc_attr( $gold ); ?>" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
			<path d="M27 32v-6a9 9 0 0 1 16.5-5" />
			<rect x="18" y="32" width="20" height="15" rx="2.5" />
		</g>

		<!-- certificato / documento -->
		<path d="M46 26h72l18 18v112a4 4 0 0 1-4 4H46a4 4 0 0 1-4-4V30a4 4 0 0 1 4-4Z"
			  stroke="<?php echo esc_attr( $fg ); ?>" stroke-width="2" stroke-linejoin="round" fill="<?php echo esc_attr( $bg ); ?>" />
		<path d="M118 26v14a4 4 0 0 0 4 4h14" stroke="<?php echo esc_attr( $fg ); ?>" stroke-width="2" stroke-linejoin="round" />

		<!-- simbolo codice, elemento centrale -->
		<g stroke="<?php echo esc_attr( $gold ); ?>" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round">
			<path d="M74 78 60 92l14 14" />
			<path d="M104 78l14 14-14 14" />
		</g>

		<!-- righe di testo del certificato -->
		<g stroke="<?php echo esc_attr( $fg ); ?>" stroke-width="2" stroke-linecap="round" opacity="0.5">
			<line x1="58" y1="122" x2="112" y2="122" />
			<line x1="58" y1="132" x2="100" y2="132" />
			<line x1="58" y1="142" x2="106" y2="142" />
		</g>

		<!-- sigillo di autenticità -->
		<path d="M126 164l-6 20 12-5 12 5-6-20" fill="<?php echo esc_attr( $teal ); ?>" opacity="0.9" />
		<circle cx="132" cy="150" r="24" fill="<?php echo esc_attr( $teal ); ?>" opacity="0.16" stroke="<?php echo esc_attr( $teal ); ?>" stroke-width="2" />
		<path d="M122 150l7 7 13-14" stroke="<?php echo esc_attr( $teal ); ?>" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none" />
	</svg>
	<?php
}

/**
 * Icona bandiera (Italia/Regno Unito), per il selettore di lingua nelle
 * pagine con doppia versione (es. Informativa Privacy).
 *
 * @param string $lang 'it' | 'en'.
 * @param int    $width Larghezza in px (l'altezza segue il rapporto 3:2).
 */
function zc_flag_icon( $lang, $width = 30 ) {
	$height = round( $width * 20 / 30 );
	if ( 'it' === $lang ) {
		?>
		<svg width="<?php echo intval( $width ); ?>" height="<?php echo intval( $height ); ?>" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
			<rect width="30" height="20" fill="#F4F5F0" />
			<rect width="10" height="20" fill="#008C45" />
			<rect x="20" width="10" height="20" fill="#CD212A" />
		</svg>
		<?php
		return;
	}
	if ( 'en' === $lang ) {
		?>
		<svg width="<?php echo intval( $width ); ?>" height="<?php echo intval( $height ); ?>" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
			<rect width="30" height="20" fill="#00247D" />
			<path d="M0 0L30 20M30 0L0 20" stroke="#fff" stroke-width="4" />
			<path d="M0 0L30 20M30 0L0 20" stroke="#CF142B" stroke-width="1.6" />
			<path d="M15 0V20M0 10H30" stroke="#fff" stroke-width="6.5" />
			<path d="M15 0V20M0 10H30" stroke="#CF142B" stroke-width="3.5" />
		</svg>
		<?php
	}
}

/**
 * Icone delle pagine prodotto: tracciati SVG su griglia 24x24 (solo contorno,
 * colore e spessore arrivano dal CSS di .zp-ico).
 */
function zc_zp_icons() {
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
		// Aggiunte il 10/12/2026 (0.2.2) per ZSheets.
		'sheet'       => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 9h18M3 14.5h18M9 9v11M15 9v11"/>',
		'formula'     => '<path d="M10.5 5.2C8.3 4.6 7 5.8 6.7 8L5.2 19"/><path d="M3.8 11h5.2"/><path d="M13 11.5l6 7.5M19 11.5l-6 7.5"/>',
		'upload'      => '<path d="M12 16V5M7 9l5-5 5 5M5 20h14"/>',
		'filter'      => '<path d="M4 5h16l-6 7.5V19l-4-2v-4.5z"/>',
		'pivot'       => '<rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 9v12"/><path d="M13 17.5h4.5V13M17.5 17.5l-4.5-4.5"/>',
		'chart'       => '<path d="M4 4v16h16"/><rect x="7.5" y="12" width="3" height="5"/><rect x="12" y="8" width="3" height="9"/><rect x="16.5" y="10" width="3" height="7"/>',
		'book'        => '<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M5 17a3 3 0 0 1 3-3h11"/><path d="M9 8h6"/>',
		'history'     => '<path d="M4 12a8 8 0 1 0 2.3-5.6"/><path d="M4 4v4.5h4.5"/><path d="M12 8v4.5l3 2"/>',
		'alert'       => '<path d="M12 4l9 16H3z"/><path d="M12 10v4.5M12 17.3v.2"/>',
		'database'    => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v12c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12c0 1.7 3.1 3 7 3s7-1.3 7-3"/>',
		'feed'        => '<circle cx="6" cy="18" r="1.6"/><path d="M4.5 11.5a8 8 0 0 1 8 8M4.5 5A14.5 14.5 0 0 1 19 19.5"/>',
		'columns'     => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M9 4v16M15 4v16"/>',
		'folder'      => '<path d="M3 7V5h6l2 2h10v12H3z"/>',
		'tree'        => '<path d="M4 5h8M9 12h11M9 19h11"/><path d="M5.5 5v14H9M5.5 12H9"/>',
		'sum'         => '<path d="M17 6.5V4.5H6.5l6 7.5-6 7.5H17v-2"/>',
	);
}

/**
 * Illustrazioni animate delle pagine prodotto (riquadro .zp-art dell'hero).
 * Le classi zp-bar, zp-cell e zp-dot sono le animazioni definite in style.css.
 */
function zc_zp_arts() {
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
		// ZSheets (0.2.2): a sinistra il file Excel con la griglia e la colonna
		// delle formule; al centro il passaggio; a destra l'applicazione con il
		// menu dei file e dei fogli, la barra della formula, la griglia e il totale.
		'zsheets' => '<svg viewBox="0 0 360 230" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">'
			. '<rect x="14" y="14" width="332" height="202" fill="none" stroke="#1e2939"/>'
			. '<path d="M30 40h84l22 22v128H30z" fill="#0a0c10" stroke="#e1e7ef" stroke-opacity=".8" stroke-width="1.5" stroke-linejoin="round"/>'
			. '<path d="M114 40v22h22" fill="none" stroke="#e1e7ef" stroke-opacity=".8" stroke-width="1.5" stroke-linejoin="round"/>'
			. '<rect x="40" y="50" width="18" height="18" fill="#ffd500"/>'
			. '<path d="M45 55l8 8M53 55l-8 8" fill="none" stroke="#0a0c10" stroke-width="2.2" stroke-linecap="round"/>'
			. '<rect x="66" y="53" width="34" height="5" fill="#e1e7ef" opacity=".85"/>'
			. '<rect x="66" y="62" width="22" height="4" fill="#5c6b82"/>'
			. '<rect x="40" y="80" width="84" height="18" fill="#131822"/>'
			. '<path d="M40 80h84M40 98h84M40 116h84M40 134h84M40 152h84M40 170h84M40 80v90M68 80v90M96 80v90M124 80v90" fill="none" stroke="#1e2939"/>'
			. '<rect x="45" y="87" width="16" height="4" fill="#8fa2bc"/><rect x="73" y="87" width="14" height="4" fill="#8fa2bc"/><rect x="101" y="87" width="16" height="4" fill="#ffd500"/>'
			. '<rect x="45" y="105" width="18" height="4" fill="#5c6b82"/><rect x="73" y="105" width="12" height="4" fill="#5c6b82"/>'
			. '<rect x="45" y="123" width="14" height="4" fill="#5c6b82"/><rect x="73" y="123" width="16" height="4" fill="#5c6b82"/>'
			. '<rect x="45" y="141" width="17" height="4" fill="#5c6b82"/><rect x="73" y="141" width="10" height="4" fill="#5c6b82"/>'
			. '<rect x="45" y="159" width="12" height="4" fill="#5c6b82"/><rect x="73" y="159" width="15" height="4" fill="#5c6b82"/>'
			. '<rect class="zp-cell" style="animation-delay:0s" x="101" y="104" width="18" height="6" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:.3s" x="101" y="122" width="18" height="6" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:.6s" x="101" y="140" width="18" height="6" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:.9s" x="101" y="158" width="18" height="6" fill="#ffd500"/>'
			. '<path class="zp-cell" style="animation-delay:1.2s" d="M148 105l10 10-10 10" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
			. '<path class="zp-cell" style="animation-delay:1.5s" d="M160 105l10 10-10 10" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
			. '<path class="zp-cell" style="animation-delay:1.8s" d="M172 105l10 10-10 10" fill="none" stroke="#ffd500" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
			. '<rect x="196" y="40" width="136" height="150" fill="#10141c" stroke="#5c6b82" stroke-width="1.5"/>'
			. '<path d="M196 54h136M232 54v136" fill="none" stroke="#1e2939"/>'
			. '<circle cx="204" cy="47" r="1.8" fill="#5c6b82"/><circle cx="211" cy="47" r="1.8" fill="#5c6b82"/><circle cx="218" cy="47" r="1.8" fill="#5c6b82"/>'
			. '<rect x="202" y="62" width="24" height="5" fill="#e1e7ef" opacity=".85"/>'
			. '<rect x="199" y="71" width="2" height="8" fill="#ffd500"/><rect x="208" y="73" width="18" height="4" fill="#ffd500"/>'
			. '<rect x="208" y="83" width="15" height="4" fill="#5c6b82"/><rect x="208" y="93" width="18" height="4" fill="#5c6b82"/>'
			. '<rect x="202" y="108" width="22" height="5" fill="#5c6b82"/>'
			. '<rect x="208" y="119" width="16" height="4" fill="#1e2939"/><rect x="208" y="129" width="13" height="4" fill="#1e2939"/>'
			. '<rect x="240" y="62" width="84" height="14" fill="rgba(255,213,0,.06)" stroke="#4d4200"/>'
			. '<circle class="zp-dot" cx="248" cy="69" r="2.2" fill="#ffd500"/>'
			. '<rect class="zp-bar" style="animation-delay:.6s" x="256" y="66" width="60" height="6" fill="#ffd500" opacity=".85"/>'
			. '<rect x="240" y="86" width="84" height="16" fill="#131822"/>'
			. '<path d="M240 86h84M240 102h84M240 118h84M240 134h84M240 150h84M240 86v64M268 86v64M296 86v64M324 86v64" fill="none" stroke="#1e2939"/>'
			. '<rect x="245" y="92" width="16" height="4" fill="#8fa2bc"/><rect x="273" y="92" width="14" height="4" fill="#8fa2bc"/><rect x="301" y="92" width="16" height="4" fill="#ffd500"/>'
			. '<rect x="245" y="108" width="18" height="4" fill="#e1e7ef" opacity=".7"/><rect x="273" y="108" width="12" height="4" fill="#e1e7ef" opacity=".7"/>'
			. '<rect x="245" y="124" width="14" height="4" fill="#e1e7ef" opacity=".7"/><rect x="273" y="124" width="16" height="4" fill="#e1e7ef" opacity=".7"/>'
			. '<rect x="245" y="140" width="17" height="4" fill="#e1e7ef" opacity=".7"/><rect x="273" y="140" width="10" height="4" fill="#e1e7ef" opacity=".7"/>'
			. '<rect class="zp-cell" style="animation-delay:2.1s" x="301" y="107" width="18" height="6" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:2.4s" x="301" y="123" width="18" height="6" fill="#ffd500"/>'
			. '<rect class="zp-cell" style="animation-delay:2.7s" x="301" y="139" width="18" height="6" fill="#ffd500"/>'
			. '<rect x="240" y="160" width="84" height="1" fill="#1e2939"/>'
			. '<rect x="240" y="170" width="26" height="5" fill="#5c6b82"/>'
			. '<rect class="zp-bar" style="animation-delay:1.6s" x="296" y="167" width="28" height="10" fill="#ffd500" opacity=".85"/>'
			. '</svg>',
	);
}

