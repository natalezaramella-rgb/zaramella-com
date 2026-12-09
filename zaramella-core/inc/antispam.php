<?php
/**
 * Zaramella Core — anti-spam.
 * 1) Offusca nell'HTML pubblico gli indirizzi email del dominio del sito e li
 *    toglie dai dati strutturati.
 * 2) Chiude commenti, trackback e pingback su tutto il sito.
 * Col vecchio tema attivo questa parte resta ferma: la fa gia' lui.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Dominio del sito senza "www." (gli indirizzi offuscati sono i suoi). */
function zc_antispam_domain() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return preg_replace( '/^www\./i', '', strtolower( $host ) );
}

function zc_antispam_obfuscate_html( $html ) {
	if ( empty( $GLOBALS['zc_antispam_footer_printed'] ) ) {
		return $html; // pagina non servita dal footer del tema: non si tocca.
	}
	if ( ! is_string( $html ) || false === stripos( $html, '@' . zc_antispam_domain() ) ) {
		return $html;
	}
	$dom   = preg_quote( zc_antispam_domain(), '#' );
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$in_body = false;
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			// Blocchi <script>/<style>: si interviene solo sul JSON-LD.
			if ( false !== stripos( $part, 'ld+json' ) ) {
				$clean = preg_replace( '#"email"\s*:\s*"[^"]*@' . $dom . '"\s*,\s*#i', '', $part );
				if ( is_string( $clean ) ) {
					$clean = preg_replace( '#,\s*"email"\s*:\s*"[^"]*@' . $dom . '"#i', '', $clean );
				}
				if ( is_string( $clean ) ) {
					$parts[ $i ] = $clean;
				}
			}
			continue;
		}
		$head = '';
		if ( ! $in_body ) {
			$pos = stripos( $part, '<body' );
			if ( false === $pos ) {
				continue;
			}
			$in_body = true;
			$head    = substr( $part, 0, $pos );
			$part    = substr( $part, $pos );
		}
		// Link mailto: l'indirizzo passa in un attributo codificato.
		$tmp = preg_replace_callback(
			'#(<a\b[^>]*?\bhref=)(["\'])mailto:([A-Za-z0-9._%+\-]+@' . $dom . '[^"\']*)\2#i',
			function ( $m ) {
				return $m[1] . '"#" data-zc-m="' . base64_encode( html_entity_decode( $m[3], ENT_QUOTES, 'UTF-8' ) ) . '"';
			},
			$part
		);
		if ( is_string( $tmp ) ) {
			$part = $tmp;
		}
		// Indirizzi scritti nel testo (non dentro gli attributi dei tag).
		$tmp = preg_replace_callback(
			'#([A-Za-z0-9._%+\-]+)@' . $dom . '(?![^<>]*>)#i',
			function ( $m ) {
				return '<span data-zc-t="' . base64_encode( $m[0] ) . '">' . $m[1] . ' [at] ' . zc_antispam_domain() . '</span>';
			},
			$part
		);
		if ( is_string( $tmp ) ) {
			$part = $tmp;
		}
		$parts[ $i ] = $head . $part;
	}
	return implode( '', $parts );
}

add_action( 'template_redirect', function () {
	if ( zc_legacy_theme_active() ) {
		return;
	}
	if ( is_feed() || is_robots() || is_trackback() ) {
		return;
	}
	ob_start( 'zc_antispam_obfuscate_html' );
}, 0 );

add_action( 'wp_footer', function () {
	if ( zc_legacy_theme_active() ) {
		return;
	}
	$GLOBALS['zc_antispam_footer_printed'] = true;
	echo '<script>(function(){function d(s){try{return atob(s);}catch(e){return "";}}document.querySelectorAll("a[data-zc-m]").forEach(function(a){var v=d(a.getAttribute("data-zc-m"));if(v){a.setAttribute("href","mailto:"+v);}});document.querySelectorAll("span[data-zc-t]").forEach(function(s){var v=d(s.getAttribute("data-zc-t"));if(v){s.textContent=v;}});})();</script>' . "\n";
}, 99 );

// Il sito non usa i commenti: chiusi ovunque, insieme a trackback e pingback.
add_filter( 'comments_open', '__return_false', 99 );
add_filter( 'pings_open', '__return_false', 99 );
add_filter( 'xmlrpc_methods', function ( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
} );

