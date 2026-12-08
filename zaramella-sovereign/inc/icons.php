<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Stampa un'icona SVG inline (stroke, stile "lucide").
 *
 * @param string $name Nome icona.
 * @param int    $size Dimensione in px.
 */
function zs_icon( $name, $size = 24 ) {
	$stroke = 'currentColor';
	$common = 'width="' . intval( $size ) . '" height="' . intval( $size ) . '" viewBox="0 0 24 24" fill="none" stroke="' . $stroke . '" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';

	$paths = array(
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

	if ( ! isset( $paths[ $name ] ) ) {
		return;
	}

	echo '<svg ' . $common . '>' . $paths[ $name ] . '</svg>'; // phpcs:ignore
}

/**
 * Illustrazioni dedicate per i 4 box della sezione Servizi: più ricche e
 * contestualizzate rispetto a un'icona lineare generica, ciascuna pensata
 * sul testo specifico del box.
 *
 * @param string $key  'ai-dev' | 'process-mapping' | 'bespoke' | 'velocity'.
 * @param int    $size Dimensione (lato) in px.
 */
function zs_service_art( $key, $size = 56 ) {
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
 * multicolore delle altre illustrazioni (zs_service_art, zs_ownership_art),
 * al posto delle icone lineari a colore singolo usate in precedenza.
 *
 * @param string $key  'code-delivered' | 'no-fees'.
 * @param int    $size Dimensione (lato) in px.
 */
function zs_feat_art( $key, $size = 44 ) {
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
function zs_whatsapp_icon( $size = 24 ) {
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
 * lucchetto aperto (nessun vincolo). A differenza di zs_icon(), non è
 * un'icona a singolo colore riutilizzabile ma un'illustrazione a più
 * colori pensata solo per questo punto della pagina.
 *
 * @param int $size Dimensione (lato) in px.
 */
function zs_ownership_art( $size = 220 ) {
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
function zs_flag_icon( $lang, $width = 30 ) {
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
