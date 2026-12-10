<?php
/**
 * Zaramella Core — elenco unico di icone e illustrazioni, per nome.
 * I tracciati stanno in graphics.php; qui ci sono le icone aggiunte per
 * prodotti e barra mobile e le funzioni che restituiscono l'SVG.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Tutte le icone lineari 24x24: nome => tracciati SVG (vuoto per i file della libreria). */
function zc_icons() {
	$all = zc_builtin_icons();
	// I disegni della libreria media compaiono negli elenchi con il loro nome.
	foreach ( array_keys( zc_library_svgs() ) as $lib ) {
		if ( ! isset( $all[ $lib ] ) ) {
			$all[ $lib ] = '';
		}
	}
	ksort( $all );
	return $all;
}

/** Le icone ancora contenute nel plugin. */
function zc_builtin_icons() {
	static $all = null;
	if ( null !== $all ) {
		return $all;
	}
	$extra = array(
		// Prodotti.
		'prod-wms'         => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
		'prod-zplanner'    => '<path d="M4 20V4M4 20h16"/><rect x="7" y="6" width="7" height="3"/><rect x="10" y="11" width="8" height="3"/><rect x="7" y="16" width="5" height="2"/>',
		'prod-zequa'       => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4M9 15l2 2 4-4"/>',
		'prod-agenziarete' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M8 8h8M8 12h8M8 16h4"/><circle cx="16" cy="16" r="1.2"/>',
		'prod-znotekeeper' => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 3v18"/><rect x="11.5" y="12" width="5" height="4"/><path d="M12.5 12v-1.5a1.5 1.5 0 0 1 3 0V12"/>',
		'prod-corso'       => '<rect x="3" y="4" width="18" height="12" rx="1"/><path d="M8 20h8M12 16v4M7 9h6M7 12h10"/>',
		'prod-redmine'     => '<path d="M9 3v5M15 3v5M6 8h12v3a6 6 0 01-12 0zM12 17v4"/>',
		'prod-wpmcp'       => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
		'prod-znfclink'    => '<rect x="4" y="3" width="10" height="18" rx="2"/><path d="M8 17.5h2"/><path d="M17 9a4.5 4.5 0 0 1 0 6"/><path d="M19.5 6.5a8 8 0 0 1 0 11"/>',
		'prod-kiosk'       => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M7 9h3v3H7zM14 9h3v3h-3z"/><path d="M11 16h2"/>',
		'prod-zsheets'     => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 9h18M3 14.5h18M9 4v16M15 9v11"/>',
		// Barra mobile e navigazione.
		'nav-consulenza'   => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1"/><circle cx="17.5" cy="9" r="2.2"/><path d="M17 14.2a4.5 4.5 0 0 1 4 4.5V20"/>',
		'nav-software'     => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 5l-3 14"/>',
		'nav-sovranita'    => '<circle cx="8" cy="15" r="4"/><path d="M10.8 12.2L20 3M17 6l2.5 2.5M14.5 8.5l2 2"/>',
		'nav-prodotti'     => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
		'nav-contatto'     => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
		'nav-vcard'        => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><circle cx="8.5" cy="10.5" r="2"/><path d="M5.5 16a3 3 0 0 1 6 0M14 9.5h4.5M14 12.5h4.5M14 15.5h3"/>',
		'nav-workflow'     => '<circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/><path d="M7 12h3M14 12h3"/>',
		'nav-home'         => '<path d="M4 11l8-7 8 7v9h-5v-6h-6v6H4z"/>',
		'arrow-right'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'download'         => '<path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>',
		'mail'             => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
		'calendar'         => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'sliders'          => '<path d="M4 7h10M18 7h2M4 12h3M11 12h9M4 17h12M20 17h0"/><circle cx="16" cy="7" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="18" cy="17" r="2"/>',
		'phone'            => '<rect x="5" y="3" width="14" height="18" rx="1.5"/><path d="M11 18h2"/>',
	);
	// Le icone delle pagine prodotto vincono sulle omonime piu' vecchie.
	$all = array_merge( zc_line_icons(), zc_zp_icons(), $extra );
	return $all;
}

/** SVG di un'icona per nome; stringa vuota se il nome non esiste. */
function zc_icon_svg( $name, $size = 24 ) {
	$icons = zc_icons();
	$name  = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
	$size  = max( 8, min( 256, (int) $size ) );
	// Un file della libreria media vince sul disegno del plugin.
	$lib = zc_library_svg_sized( $name, $size );
	if ( '' !== $lib ) {
		return $lib;
	}
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}

/** Illustrazioni: nome => etichetta leggibile. */
function zc_arts() {
	$arts = zc_builtin_arts();
	foreach ( array_keys( zc_library_svgs() ) as $lib ) {
		if ( ! isset( $arts[ $lib ] ) ) {
			$arts[ $lib ] = $lib . ' (libreria media)';
		}
	}
	return $arts;
}

function zc_builtin_arts() {
	return array(
		'ownership'       => 'Certificato di proprietà del codice',
		'process-mapping' => 'Studio dei processi',
		'bespoke'         => 'Dal requisito al prodotto',
		'ai-dev'          => 'Sviluppo con AI',
		'velocity'        => 'Velocità di esecuzione',
		'code-delivered'  => 'Codice consegnato',
		'no-fees'         => 'Nessun canone',
		'znfclink'        => 'ZNfcLink (animata)',
		'kiosk'           => 'Kiosk Launcher (animata)',
		'zsheets'         => 'ZSheets (animata)',
		'whatsapp'        => 'WhatsApp',
		'flag-it'         => 'Bandiera italiana',
		'flag-en'         => 'Bandiera inglese',
	);
}

/** SVG di un'illustrazione per nome. */
function zc_art_svg( $name, $size = 0 ) {
	$name = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
	$size = (int) $size;
	$lib  = zc_library_svg_sized( $name, $size );
	if ( '' !== $lib ) {
		return $lib;
	}
	return zc_builtin_art_svg( $name, $size );
}

/** Illustrazione ancora contenuta nel plugin. */
function zc_builtin_art_svg( $name, $size = 0 ) {
	ob_start();
	switch ( $name ) {
		case 'ownership':
			zc_ownership_art( $size ? $size : 200 );
			break;
		case 'process-mapping':
		case 'bespoke':
		case 'ai-dev':
		case 'velocity':
			zc_service_art( $name, $size ? $size : 56 );
			break;
		case 'code-delivered':
		case 'no-fees':
			zc_feat_art( $name, $size ? $size : 44 );
			break;
		case 'whatsapp':
			zc_whatsapp_icon( $size ? $size : 24 );
			break;
		case 'flag-it':
		case 'flag-en':
			zc_flag_icon( substr( $name, 5 ), $size ? $size : 34 );
			break;
		default:
			$arts = zc_zp_arts();
			if ( isset( $arts[ $name ] ) ) {
				echo $arts[ $name ]; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG statico del plugin.
			}
	}
	return trim( (string) ob_get_clean() );
}

/**
 * Shortcode [zs_ico nome] e [zs_art nome], usati dalle pagine prodotto
 * scritte prima dei blocchi. Registrati solo se non li fornisce gia' il tema.
 */
function zc_register_legacy_shortcodes() {
	$name_of = function ( $atts ) {
		$name = '';
		if ( is_array( $atts ) ) {
			$name = isset( $atts['name'] ) ? $atts['name'] : ( isset( $atts[0] ) ? $atts[0] : '' );
		}
		return preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
	};
	if ( ! shortcode_exists( 'zs_ico' ) ) {
		add_shortcode( 'zs_ico', function ( $atts ) use ( $name_of ) {
			$icons = zc_icons();
			$name  = $name_of( $atts );
			return ! empty( $icons[ $name ] ) ? '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[ $name ] . '</svg>' : zc_library_svg_sized( $name, 24 );
		} );
	}
	if ( ! shortcode_exists( 'zs_art' ) ) {
		add_shortcode( 'zs_art', function ( $atts ) use ( $name_of ) {
			$arts = zc_zp_arts();
			$name = $name_of( $atts );
			return isset( $arts[ $name ] ) ? $arts[ $name ] : '';
		} );
	}
}
add_action( 'init', 'zc_register_legacy_shortcodes', 20 );
