<?php
/**
 * Zaramella Core — scheda prodotto.
 * Un prodotto e' una pagina normale con in piu' una scheda: etichetta,
 * descrizione breve, icona, "in evidenza" e ordine. L'elenco dei prodotti
 * (home, pagina indice, footer, dati strutturati) si costruisce da qui.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_product_meta_keys() {
	return array(
		'zc_prod_enabled' => 'boolean',
		'zc_prod_name'    => 'string',
		'zc_prod_label'   => 'string',
		'zc_prod_text'    => 'string',
		'zc_prod_icon'    => 'string',
		'zc_prod_home'    => 'boolean',
		'zc_prod_order'   => 'integer',
	);
}

function zc_register_product_meta() {
	foreach ( zc_product_meta_keys() as $key => $type ) {
		register_post_meta( 'page', $key, array(
			'type'              => $type,
			'single'            => true,
			'show_in_rest'      => true,
			'default'           => 'boolean' === $type ? false : ( 'integer' === $type ? 0 : '' ),
			'sanitize_callback' => function ( $value ) use ( $type ) {
				if ( 'boolean' === $type ) {
					return rest_sanitize_boolean( $value );
				}
				return 'integer' === $type ? (int) $value : sanitize_text_field( (string) $value );
			},
			'auth_callback'     => function () {
				return current_user_can( 'edit_pages' );
			},
		) );
	}
	// Il riassunto delle pagine fa da meta description di riserva e si puo'
	// scrivere anche via WP MCP.
	add_post_type_support( 'page', 'excerpt' );
	add_post_type_support( 'page', 'custom-fields' );
}
add_action( 'init', 'zc_register_product_meta' );

/**
 * Elenco dei prodotti: pagine pubblicate con la scheda attiva, in ordine.
 * Ogni voce: id, name, url, label, text, icon, home.
 */
function zc_products() {
	static $list = null;
	if ( null !== $list ) {
		return $list;
	}
	$list  = array();
	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'meta_key'       => 'zc_prod_enabled',
		'meta_value'     => '1',
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	) );
	foreach ( $pages as $page ) {
		$name   = get_post_meta( $page->ID, 'zc_prod_name', true );
		$list[] = array(
			'id'    => $page->ID,
			'name'  => '' !== (string) $name ? (string) $name : get_the_title( $page ),
			'url'   => get_permalink( $page ),
			'label' => (string) get_post_meta( $page->ID, 'zc_prod_label', true ),
			'text'  => (string) get_post_meta( $page->ID, 'zc_prod_text', true ),
			'icon'  => (string) get_post_meta( $page->ID, 'zc_prod_icon', true ),
			'home'  => (bool) get_post_meta( $page->ID, 'zc_prod_home', true ),
			'order' => (int) get_post_meta( $page->ID, 'zc_prod_order', true ),
		);
	}
	usort( $list, function ( $a, $b ) {
		if ( $a['order'] === $b['order'] ) {
			return strcasecmp( $a['name'], $b['name'] );
		}
		return $a['order'] < $b['order'] ? -1 : 1;
	} );
	return $list;
}

/** Elenco di nomi in italiano: "A, B, C e D". */
function zc_join_names( $names ) {
	$names = array_values( $names );
	$last  = array_pop( $names );
	if ( ! $names ) {
		return (string) $last;
	}
	return implode( ', ', $names ) . ' e ' . $last;
}

/** Pannello "Scheda prodotto" nella barra laterale dell'editor delle pagine. */
function zc_product_editor_assets() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_script( 'zc-product-panel', ZC_URL . 'assets/js/product-panel.js', array( 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-core-data' ), ZC_VERSION, true );
	wp_localize_script( 'zc-product-panel', 'ZC_PRODUCT', array(
		'icons' => array_keys( zc_icons() ),
	) );
}
add_action( 'enqueue_block_editor_assets', 'zc_product_editor_assets' );
