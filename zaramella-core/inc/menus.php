<?php
/**
 * Zaramella Core — menu classici (Aspetto > Menu) anche con il tema a blocchi.
 * Tre posizioni: principale (testata), footer, barra mobile. Restano menu
 * normali di WordPress, quindi si gestiscono dalla bacheca e via WP MCP.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_register_menus() {
	register_nav_menus( array(
		'primary' => 'Menu principale (testata)',
		'footer'  => 'Menu del footer',
		'mobile'  => 'Barra mobile in fondo pagina',
	) );
}
add_action( 'after_setup_theme', 'zc_register_menus', 20 );

/**
 * Voci del menu assegnato a una posizione. Se la posizione e' vuota:
 * - "primary" riprende il menu che era assegnato nel tema Zaramella Sovereign;
 * - "footer" e "mobile" riprendono il menu principale.
 */
function zc_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;
	if ( ! $menu_id && 'primary' === $location ) {
		$legacy = get_option( 'theme_mods_zaramella-sovereign' );
		if ( is_array( $legacy ) && ! empty( $legacy['nav_menu_locations']['primary'] ) ) {
			$menu_id = (int) $legacy['nav_menu_locations']['primary'];
		}
	}
	if ( ! $menu_id && 'primary' !== $location ) {
		return zc_menu_items( 'primary' );
	}
	if ( ! $menu_id ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! is_array( $items ) ) {
		return array();
	}
	$out = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue; // un solo livello.
		}
		$out[] = array(
			'title'   => $item->title,
			'url'     => $item->url,
			'classes' => array_filter( (array) $item->classes ),
			'target'  => $item->target,
		);
	}
	return $out;
}

/** Icona di una voce della barra mobile: classe "ico-nome" oppure parola chiave nell'indirizzo. */
function zc_menu_item_icon( $item ) {
	foreach ( $item['classes'] as $class ) {
		if ( 0 === strpos( $class, 'ico-' ) ) {
			return substr( $class, 4 );
		}
	}
	$hay = strtolower( $item['url'] . ' ' . remove_accents( $item['title'] ) );
	$map = array(
		'vcard'      => 'nav-vcard',
		'consulenza' => 'nav-consulenza',
		'software'   => 'nav-software',
		'sovranita'  => 'nav-sovranita',
		'prodott'    => 'nav-prodotti',
		'contatt'    => 'nav-contatto',
		'workflow'   => 'nav-workflow',
	);
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $hay, $needle ) ) {
			return $icon;
		}
	}
	return 'arrow-right';
}

/** Identificativo di sezione di una voce (parte dopo # oppure ultimo tratto dell'indirizzo). */
function zc_menu_item_section( $item ) {
	$url = $item['url'];
	$pos = strpos( $url, '#' );
	if ( false !== $pos ) {
		return sanitize_title( substr( $url, $pos + 1 ) );
	}
	return sanitize_title( basename( untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) ) );
}

/** Indirizzo della pagina indice dei prodotti (slug "prodotti"), o stringa vuota. */
function zc_products_index_url() {
	$page = get_page_by_path( 'prodotti' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/** Voci della barra mobile: menu "mobile" se assegnato, altrimenti l'elenco storico. */
function zc_mobile_bar_items() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['mobile'] ) ) {
		return zc_menu_items( 'mobile' );
	}
	$index = zc_products_index_url();
	$items = array(
		array( 'title' => 'Consulenza', 'url' => home_url( '/#consulenza' ) ),
		array( 'title' => 'Software', 'url' => home_url( '/#software' ) ),
		array( 'title' => 'Sovranità', 'url' => home_url( '/#sovranita' ) ),
		array( 'title' => 'Prodotti', 'url' => $index ? $index : home_url( '/#prodotti' ) ),
		array( 'title' => 'Contatto', 'url' => home_url( '/#contatto' ) ),
	);
	if ( '1' === zc_opt( 'vc_enabled' ) ) {
		$items[] = array( 'title' => 'vCard', 'url' => home_url( '/vcard/' ), 'rel' => 'nofollow' );
	}
	foreach ( $items as $i => $item ) {
		$items[ $i ] += array( 'classes' => array(), 'target' => '' );
	}
	return $items;
}
