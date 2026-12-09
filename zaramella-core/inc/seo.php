<?php
/**
 * Zaramella Core — SEO di base.
 * Titolo e descrizione per pagina (campi zs_seo_title e zs_seo_description,
 * gli stessi del tema precedente), Open Graph e dati strutturati in home.
 * Se un giorno si attiva un plugin SEO dedicato, questa parte va spenta.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_register_seo_meta() {
	foreach ( array( 'zs_seo_title', 'zs_seo_description' ) as $key ) {
		if ( registered_meta_key_exists( 'post', $key ) ) {
			continue; // gia' registrati dal tema Zaramella Sovereign.
		}
		register_post_meta( '', $key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_pages' );
			},
		) );
	}
}
add_action( 'init', 'zc_register_seo_meta', 20 );

function zc_seo_title( $title ) {
	if ( zc_legacy_theme_active() || ! is_singular() ) {
		return $title;
	}
	$custom = get_post_meta( get_queried_object_id(), 'zs_seo_title', true );
	return $custom ? $custom : $title;
}
add_filter( 'pre_get_document_title', 'zc_seo_title', 21 );

function zc_seo_description() {
	if ( ! is_singular() ) {
		return '';
	}
	$id   = get_queried_object_id();
	$desc = (string) get_post_meta( $id, 'zs_seo_description', true );
	if ( '' === $desc ) {
		$desc = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $id ) ) );
	}
	return $desc;
}

function zc_seo_head() {
	if ( zc_legacy_theme_active() ) {
		return;
	}
	$desc = zc_seo_description();
	if ( '' !== $desc ) {
		$url = is_front_page() ? home_url( '/' ) : get_permalink();
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	if ( is_front_page() ) {
		zc_seo_json_ld();
	}
}
add_action( 'wp_head', 'zc_seo_head', 1 );

/** Dati strutturati della home: organizzazione, sito ed elenco dei prodotti. */
function zc_seo_json_ld() {
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
	);
	if ( '' !== zc_opt( 'company_vat' ) ) {
		$org['vatID'] = 'IT' . zc_opt( 'company_vat' );
	}
	$logo = get_site_icon_url( 512 );
	if ( $logo ) {
		$org['logo'] = $logo;
	}
	$graph = array(
		$org,
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => str_replace( '_', '-', get_locale() ),
			'publisher'  => array( '@id' => $home . '#organization' ),
		),
	);
	$items = array();
	foreach ( zc_products() as $i => $p ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $p['name'], 'url' => $p['url'] );
	}
	if ( $items ) {
		$graph[] = array( '@type' => 'ItemList', '@id' => $home . '#prodotti', 'name' => 'Prodotti', 'itemListElement' => $items );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

add_action( 'init', function () {
	if ( ! zc_legacy_theme_active() ) {
		remove_action( 'wp_head', 'wp_generator' );
	}
} );
