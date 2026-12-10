<?php
/**
 * Zaramella Core — icone e illustrazioni come file SVG nella libreria media.
 * Un disegno nuovo non richiede di aggiornare il plugin: sta nella libreria,
 * cartella uploads/zaramella-icone/, e si richiama per nome (il nome del
 * file) dai blocchi Icona e Illustrazione, dalla scheda prodotto, dal
 * workflow e dai menu. Il plugin non contiene disegni propri.
 *
 * Come ci arriva un file:
 * - dalla bacheca, caricando un .svg (solo amministratori);
 * - da una pagina salvata che contiene un blocco Icona o Illustrazione con
 *   "name" e "svg": al salvataggio il disegno diventa un file della libreria
 *   e dalla pagina resta solo il nome. Il disegno va scritto con &lt; e &gt;
 *   al posto di < e > e con gli apici singoli negli attributi, per esempio
 *   {"name":"prod-nuovo","svg":"&lt;path d='M4 4h16v16H4z'/&gt;"}.
 * In entrambi i casi il disegno viene ripulito: passano solo forme e
 * attributi grafici.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Elementi SVG ammessi e loro attributi, oltre a quelli grafici comuni.
 * I nomi sono scritti come li vuole SVG (maiuscole comprese).
 */
function zc_svg_allowed() {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	$paint = array(
		'class', 'id', 'style', 'transform', 'opacity',
		'fill', 'fill-opacity', 'fill-rule', 'clip-rule', 'clip-path', 'mask',
		'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit',
		'stroke-dasharray', 'stroke-dashoffset', 'stroke-opacity', 'vector-effect',
	);
	$anim = array( 'attributeName', 'attributeType', 'type', 'from', 'to', 'by', 'values', 'keyTimes', 'keySplines', 'calcMode', 'dur', 'begin', 'end', 'repeatCount', 'repeatDur', 'fill', 'additive', 'accumulate', 'path', 'rotate' );
	$text = array( 'x', 'y', 'dx', 'dy', 'text-anchor', 'font-size', 'font-weight', 'font-family', 'letter-spacing', 'dominant-baseline' );
	$tags = array(
		'svg'              => array_merge( $paint, array( 'viewBox', 'width', 'height', 'preserveAspectRatio', 'role', 'aria-hidden', 'aria-label', 'focusable' ) ),
		'g'                => $paint,
		'path'             => array_merge( $paint, array( 'd', 'pathLength' ) ),
		'rect'             => array_merge( $paint, array( 'x', 'y', 'width', 'height', 'rx', 'ry' ) ),
		'circle'           => array_merge( $paint, array( 'cx', 'cy', 'r' ) ),
		'ellipse'          => array_merge( $paint, array( 'cx', 'cy', 'rx', 'ry' ) ),
		'line'             => array_merge( $paint, array( 'x1', 'y1', 'x2', 'y2' ) ),
		'polyline'         => array_merge( $paint, array( 'points' ) ),
		'polygon'          => array_merge( $paint, array( 'points' ) ),
		'text'             => array_merge( $paint, $text ),
		'tspan'            => array_merge( $paint, $text ),
		'title'            => array(),
		'defs'             => array(),
		'linearGradient'   => array( 'id', 'x1', 'y1', 'x2', 'y2', 'gradientUnits', 'gradientTransform' ),
		'radialGradient'   => array( 'id', 'cx', 'cy', 'r', 'fx', 'fy', 'gradientUnits', 'gradientTransform' ),
		'stop'             => array( 'offset', 'stop-color', 'stop-opacity', 'style' ),
		'clipPath'         => array( 'id', 'clipPathUnits' ),
		'mask'             => array( 'id', 'x', 'y', 'width', 'height', 'maskUnits' ),
		'animate'          => $anim,
		'animateTransform' => $anim,
		'animateMotion'    => $anim,
	);
	// Indice senza maiuscole: nome scritto in qualunque modo => nome corretto.
	$out = array();
	foreach ( $tags as $tag => $attrs ) {
		$map = array();
		foreach ( $attrs as $attr ) {
			$map[ strtolower( $attr ) ] = $attr;
		}
		$out[ strtolower( $tag ) ] = array( 'name' => $tag, 'attrs' => $map );
	}
	return $out;
}

/** Proprieta' CSS in piu' ammesse negli attributi style dei disegni. */
function zc_svg_safe_css( $props ) {
	return array_merge( $props, array( 'fill', 'fill-opacity', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-linecap', 'stroke-linejoin', 'transform-origin', 'transform-box', 'animation-delay', 'animation-duration', 'transition-delay' ) );
}

/** Riscrive un nodo tenendo solo cio' che e' ammesso. */
function zc_svg_node( $node, $is_root, $depth = 0 ) {
	if ( XML_TEXT_NODE === $node->nodeType || XML_CDATA_SECTION_NODE === $node->nodeType ) {
		$parent = $node->parentNode ? strtolower( $node->parentNode->localName ) : '';
		return in_array( $parent, array( 'text', 'tspan', 'title' ), true ) ? htmlspecialchars( $node->nodeValue, ENT_NOQUOTES | ENT_XML1, 'UTF-8' ) : '';
	}
	if ( XML_ELEMENT_NODE !== $node->nodeType || $depth > 40 ) {
		return '';
	}
	$allowed = zc_svg_allowed();
	$key     = strtolower( $node->localName );
	if ( ! isset( $allowed[ $key ] ) || ( 'svg' === $key && ! $is_root ) ) {
		return ''; // Elemento non ammesso: via lui e il suo contenuto.
	}
	$html = '<' . $allowed[ $key ]['name'];
	if ( $is_root ) {
		$html .= ' xmlns="http://www.w3.org/2000/svg"';
	}
	foreach ( $node->attributes as $attr ) {
		$akey = strtolower( $attr->nodeName );
		if ( ! isset( $allowed[ $key ]['attrs'][ $akey ] ) ) {
			continue;
		}
		$value = trim( (string) $attr->nodeValue );
		if ( 'style' === $akey ) {
			$value = safecss_filter_attr( $value );
		}
		// Niente indirizzi: solo riferimenti interni del tipo url(#id).
		if ( '' === $value || preg_match( '~javascript:|data:|expression\(|url\(\s*["\']?(?!#)~i', $value ) ) {
			continue;
		}
		if ( in_array( $key, array( 'animate', 'animatetransform', 'animatemotion' ), true ) && 'attributename' === $akey && preg_match( '~href|^on~i', $value ) ) {
			return '';
		}
		$html .= ' ' . $allowed[ $key ]['attrs'][ $akey ] . '="' . htmlspecialchars( $value, ENT_QUOTES | ENT_XML1, 'UTF-8' ) . '"';
	}
	$inner = '';
	foreach ( $node->childNodes as $child ) {
		$inner .= zc_svg_node( $child, false, $depth + 1 );
	}
	return '' === $inner ? $html . '/>' : $html . '>' . $inner . '</' . $allowed[ $key ]['name'] . '>';
}

/**
 * Ripulisce un disegno SVG. Con $with_root resta l'elemento <svg> esterno
 * (illustrazioni); senza, restano solo le forme interne (icone 24x24).
 * Il disegno deve essere XML ben formato; altrimenti il risultato e' vuoto.
 */
function zc_sanitize_svg( $markup, $with_root = false ) {
	$markup = trim( (string) $markup );
	if ( '' === $markup || strlen( $markup ) > 60000 || ! class_exists( 'DOMDocument' ) || false !== stripos( $markup, '<!ENTITY' ) ) {
		return '';
	}
	$markup = preg_replace( '~<\?.*?\?>|<!DOCTYPE[^>]*>~is', '', $markup );
	if ( ! preg_match( '~^\s*(?:<!--.*?-->\s*)*<svg\b~is', $markup ) ) {
		if ( $with_root ) {
			return '';
		}
		$markup = '<svg>' . $markup . '</svg>';
	}
	$doc  = new DOMDocument();
	$prev = libxml_use_internal_errors( true );
	$ok   = $doc->loadXML( $markup, LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	if ( ! $ok || ! $doc->documentElement || 'svg' !== strtolower( $doc->documentElement->localName ) ) {
		return '';
	}
	add_filter( 'safe_style_css', 'zc_svg_safe_css' );
	if ( $with_root ) {
		$clean = zc_svg_node( $doc->documentElement, true );
	} else {
		$clean = '';
		foreach ( $doc->documentElement->childNodes as $child ) {
			$clean .= zc_svg_node( $child, false, 1 );
		}
	}
	remove_filter( 'safe_style_css', 'zc_svg_safe_css' );
	return trim( $clean );
}

define( 'ZC_SVG_DIR', 'zaramella-icone' );

function zc_svg_name( $name ) {
	return trim( preg_replace( '/[^a-z0-9-]+/', '-', strtolower( (string) $name ) ), '-' );
}

/** File SVG completo e pulito per un'icona 24x24, dalle sole forme interne. */
function zc_svg_icon_file( $markup ) {
	$inner = zc_sanitize_svg( $markup, false );
	if ( '' === $inner || false === strpos( $inner, '<' ) ) {
		return '';
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
}

/** File SVG completo e pulito per un'illustrazione (serve l'elemento svg con viewBox). */
function zc_svg_art_file( $markup ) {
	$clean = zc_sanitize_svg( $markup, true );
	if ( '' === $clean || ! preg_match( '~^<svg\b[^>]*\bviewBox=~i', $clean ) ) {
		return '';
	}
	return $clean;
}

/** Disegni della libreria: nome => id dell'allegato. */
function zc_library_svgs( $reset = false ) {
	static $map = null;
	if ( $reset ) {
		$map = null;
		return array();
	}
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	$ids = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => 'image/svg+xml',
		'posts_per_page' => 500,
		'orderby'        => 'ID',
		'order'          => 'ASC',
		'fields'         => 'ids',
		'no_found_rows'  => true,
	) );
	if ( $ids ) {
		update_meta_cache( 'post', $ids ); // Una sola lettura per tutti i file.
	}
	foreach ( $ids as $id ) {
		$file = (string) get_post_meta( $id, '_wp_attached_file', true );
		$name = zc_svg_name( preg_replace( '/\.svg$/i', '', basename( $file ) ) );
		if ( '' !== $name ) {
			$map[ $name ] = (int) $id; // A parita' di nome vale il piu' recente.
		}
	}
	return $map;
}

/** SVG pulito di un disegno della libreria; vuoto se non c'e'. */
function zc_library_svg( $name ) {
	$map  = zc_library_svgs();
	$name = zc_svg_name( $name );
	if ( ! isset( $map[ $name ] ) ) {
		return '';
	}
	$id   = $map[ $name ];
	$path = get_attached_file( $id );
	if ( ! $path || ! is_readable( $path ) || filesize( $path ) > 60000 ) {
		return '';
	}
	// La versione pulita resta in memoria finche' il file non cambia.
	$hash  = filemtime( $path ) . '-' . filesize( $path );
	$cache = get_post_meta( $id, '_zc_svg_clean', true );
	if ( is_array( $cache ) && isset( $cache['hash'], $cache['svg'] ) && $cache['hash'] === $hash ) {
		return $cache['svg'];
	}
	$clean = zc_sanitize_svg( (string) file_get_contents( $path ), true );
	update_post_meta( $id, '_zc_svg_clean', wp_slash( array( 'hash' => $hash, 'svg' => $clean ) ) );
	return $clean;
}

/** Disegno della libreria pronto per la pagina, con la dimensione chiesta (0 = quella del file). */
function zc_library_svg_sized( $name, $size = 0 ) {
	$svg = zc_library_svg( $name );
	if ( '' === $svg || ! preg_match( '~^<svg\b([^>]*)>~i', $svg, $m ) ) {
		return '';
	}
	$attrs = preg_replace( '~\s(?:xmlns|aria-hidden)="[^"]*"~i', '', $m[1] );
	$size  = (int) $size;
	if ( $size > 0 ) {
		// La dimensione chiesta e' la larghezza; l'altezza segue le proporzioni del disegno.
		$size   = max( 8, min( 1200, $size ) );
		$height = $size;
		if ( preg_match( '~\sviewBox="\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)\s*"~', $attrs, $vb ) && (float) $vb[1] > 0 ) {
			$height = (int) round( $size * (float) $vb[2] / (float) $vb[1] );
		}
		$attrs = preg_replace( '~\s(?:width|height)="[^"]*"~i', '', $attrs );
		$attrs = ' width="' . $size . '" height="' . $height . '"' . $attrs;
	}
	if ( false === stripos( $attrs, 'aria-label' ) ) {
		$attrs .= ' aria-hidden="true"';
	}
	return '<svg' . $attrs . '>' . substr( $svg, strlen( $m[0] ) );
}

/**
 * Salva un disegno gia' pulito nella libreria col nome dato. Se il nome
 * esiste gia' il file viene sostituito. Restituisce l'id dell'allegato o 0.
 */
function zc_library_store( $name, $file_markup ) {
	$name = zc_svg_name( $name );
	if ( '' === $name || '' === $file_markup ) {
		return 0;
	}
	$up = wp_upload_dir();
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$dir = trailingslashit( $up['basedir'] ) . ZC_SVG_DIR;
	if ( ! wp_mkdir_p( $dir ) ) {
		return 0;
	}
	$rel  = ZC_SVG_DIR . '/' . $name . '.svg';
	$path = $dir . '/' . $name . '.svg';
	if ( false === file_put_contents( $path, $file_markup ) ) {
		return 0;
	}
	clearstatcache( true, $path );
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_wp_attached_file', 'meta_value' => $rel, 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true ) );
	if ( $found ) {
		$id = (int) $found[0];
		delete_post_meta( $id, '_zc_svg_clean' );
	} else {
		$id = wp_insert_attachment( array(
			'post_title'     => $name,
			'post_name'      => 'zc-svg-' . $name, // Non occupa l'indirizzo /<nome>/ del sito.
			'post_mime_type' => 'image/svg+xml',
			'post_status'    => 'inherit',
		), $path, 0, false );
		$id = is_wp_error( $id ) ? 0 : (int) $id;
	}
	zc_library_svgs( true );
	return $id;
}

/**
 * Al salvataggio di una pagina: i blocchi Icona e Illustrazione che portano
 * un disegno ("svg") lo depositano nella libreria e tengono solo il nome.
 */
function zc_svg_extract_on_save( $data, $postarr ) {
	if ( empty( $data['post_content'] ) || ! in_array( $data['post_type'], array( 'page', 'post', 'wp_block', 'wp_template', 'wp_template_part' ), true ) ) {
		return $data;
	}
	if ( false === strpos( $data['post_content'], 'wp:zaramella/' ) || false === strpos( $data['post_content'], 'svg' ) ) {
		return $data;
	}
	$content = wp_unslash( $data['post_content'] );
	$changed = false;
	$content = preg_replace_callback( '~<!--\s+wp:zaramella/(icon|art)\s+(\{.*?\})\s+(/)?-->~s', function ( $m ) use ( &$changed ) {
		$atts = json_decode( $m[2], true );
		if ( ! is_array( $atts ) || ! isset( $atts['svg'] ) ) {
			return $m[0];
		}
		$svg = (string) $atts['svg'];
		// Il filtro HTML di WordPress toglie i tag dagli attributi dei blocchi:
		// il disegno arriva quindi con &lt; e &gt; al posto di < e >.
		if ( false === strpos( $svg, '<' ) ) {
			$svg = html_entity_decode( $svg, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		}
		unset( $atts['svg'] );
		$changed = true;
		if ( '' !== trim( $svg ) ) {
			$file = 'icon' === $m[1] ? zc_svg_icon_file( $svg ) : zc_svg_art_file( $svg );
			$name = zc_svg_name( isset( $atts['name'] ) ? $atts['name'] : '' );
			if ( '' === $name ) {
				$name = ( 'icon' === $m[1] ? 'icona-' : 'disegno-' ) . substr( md5( $file ), 0, 8 );
			}
			if ( '' !== $file && zc_library_store( $name, $file ) ) {
				$atts['name'] = $name;
			}
		}
		return '<!-- wp:zaramella/' . $m[1] . ( $atts ? ' ' . serialize_block_attributes( $atts ) : '' ) . ' ' . ( empty( $m[3] ) ? '' : '/' ) . '-->';
	}, $content );
	if ( $changed && is_string( $content ) ) {
		$data['post_content'] = wp_slash( $content );
	}
	return $data;
}
add_filter( 'wp_insert_post_data', 'zc_svg_extract_on_save', 20, 2 );

/* Caricamento di file .svg dalla bacheca: solo amministratori, sempre ripuliti. */
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );

add_filter( 'wp_check_filetype_and_ext', function ( $info, $file, $filename ) {
	if ( empty( $info['type'] ) && preg_match( '/\.svg$/i', (string) $filename ) && current_user_can( 'manage_options' ) ) {
		$info['ext']  = 'svg';
		$info['type'] = 'image/svg+xml';
	}
	return $info;
}, 10, 3 );

add_filter( 'wp_handle_upload_prefilter', function ( $file ) {
	if ( empty( $file['name'] ) || ! preg_match( '/\.svg$/i', $file['name'] ) || empty( $file['tmp_name'] ) ) {
		return $file;
	}
	$clean = zc_svg_art_file( (string) file_get_contents( $file['tmp_name'] ) );
	if ( '' === $clean ) {
		$file['error'] = 'File SVG non valido: serve un elemento svg con viewBox e sole forme grafiche.';
		return $file;
	}
	file_put_contents( $file['tmp_name'], $clean );
	$file['size'] = strlen( $clean );
	return $file;
} );

foreach ( array( 'add_attachment', 'delete_attachment', 'edit_attachment' ) as $zc_hook ) {
	add_action( $zc_hook, function () {
		zc_library_svgs( true );
	} );
}

/**
 * I file SVG della libreria non hanno una pagina propria: l'indirizzo della
 * «pagina allegato» risponde con un 404 e non compare nelle mappe del sito.
 */
function zc_svg_no_attachment_page() {
	if ( is_attachment() && 'image/svg+xml' === get_post_mime_type( get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'zc_svg_no_attachment_page', 1 );

// Niente reindirizzamento automatico da /<nome>/ alla pagina allegato.
add_filter( 'redirect_canonical', function ( $redirect, $requested ) {
	return is_attachment() && 'image/svg+xml' === get_post_mime_type( get_queried_object_id() ) ? false : $redirect;
}, 10, 2 );
