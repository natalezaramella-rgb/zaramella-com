<?php
/**
 * Zaramella Base — tema a blocchi.
 *
 * Qui c'e' solo l'aspetto: stili, modelli, parti e pattern. I contenuti
 * stanno nelle pagine di WordPress; le funzioni del sito (blocchi dinamici,
 * modulo di contatto, vCard, SEO, anti-spam, menu) stanno nel plugin
 * Zaramella Core, cosi' restano anche cambiando tema.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZB_VERSION', '0.1.0' );
define( 'ZB_FONTS_URL', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap' );

function zb_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( array( ZB_FONTS_URL, 'style.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'zb_setup' );

function zb_assets() {
	wp_enqueue_style( 'zb-fonts', ZB_FONTS_URL, array(), null );
	wp_enqueue_style( 'zb-style', get_stylesheet_uri(), array( 'zb-fonts' ), ZB_VERSION );
	wp_enqueue_script( 'zb-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), ZB_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'zb_assets', 20 );

function zb_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'zb_resource_hints', 10, 2 );

function zb_pattern_categories() {
	register_block_pattern_category( 'zaramella', array( 'label' => 'Zaramella: sezioni' ) );
	register_block_pattern_category( 'zaramella-prodotto', array( 'label' => 'Zaramella: pagina prodotto' ) );
	register_block_pattern_category( 'zaramella-pagine', array( 'label' => 'Zaramella: pagine intere' ) );
}
add_action( 'init', 'zb_pattern_categories' );

/** Avviso in bacheca se manca il plugin che fornisce i blocchi del sito. */
function zb_plugin_notice() {
	if ( defined( 'ZC_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>Il tema Zaramella Base ha bisogno del plugin <strong>Zaramella Core</strong>: senza, menu, elenco prodotti, modulo di contatto e animazioni non compaiono.</p></div>';
}
add_action( 'admin_notices', 'zb_plugin_notice' );
