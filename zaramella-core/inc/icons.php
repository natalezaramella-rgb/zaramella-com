<?php
/**
 * Zaramella Core — icone e illustrazioni, per nome.
 * Il plugin non contiene disegni: sono tutti file SVG della libreria media
 * (vedi svg.php). Qui ci sono gli elenchi dei nomi e le funzioni di resa.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Nomi dei disegni disponibili: nome => forme interne dell'SVG.
 * Le forme si leggono dal file solo con $with_shapes (serve al convertitore).
 */
function zc_icons( $with_shapes = false ) {
	$all = array();
	foreach ( array_keys( zc_library_svgs() ) as $name ) {
		$all[ $name ] = '';
		if ( $with_shapes && preg_match( '~^<svg\b[^>]*>(.*)</svg>$~is', zc_library_svg( $name ), $m ) ) {
			$all[ $name ] = $m[1];
		}
	}
	ksort( $all );
	return $all;
}

/** SVG di un'icona per nome; stringa vuota se il nome non esiste. */
function zc_icon_svg( $name, $size = 24 ) {
	$name = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
	return zc_library_svg_sized( $name, max( 8, min( 256, (int) $size ) ) );
}

/** Illustrazioni: nome => etichetta leggibile. Sono gli stessi file delle icone. */
function zc_arts() {
	$arts = array();
	foreach ( array_keys( zc_library_svgs() ) as $name ) {
		$arts[ $name ] = $name;
	}
	ksort( $arts );
	return $arts;
}

/** SVG di un'illustrazione per nome; $size e' la larghezza, 0 = quella del file. */
function zc_art_svg( $name, $size = 0 ) {
	$name = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $name ) );
	return zc_library_svg_sized( $name, (int) $size );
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
			// Senza dimensioni: nelle vecchie pagine le decide il foglio di stile.
			return preg_replace( '~^<svg width="\d+" height="\d+"~', '<svg', zc_icon_svg( $name_of( $atts ), 24 ) );
		} );
	}
	if ( ! shortcode_exists( 'zs_art' ) ) {
		add_shortcode( 'zs_art', function ( $atts ) use ( $name_of ) {
			return zc_art_svg( $name_of( $atts ), 0 );
		} );
	}
}
add_action( 'init', 'zc_register_legacy_shortcodes', 20 );
