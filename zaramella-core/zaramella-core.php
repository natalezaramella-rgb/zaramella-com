<?php
/**
 * Plugin Name: Zaramella Core
 * Plugin URI: https://zaramella.com
 * Description: Funzioni del sito Zaramella Consulting indipendenti dal tema: blocchi riusabili, scheda prodotto, impostazioni aziendali, modulo di contatto, pagina vCard, SEO e anti-spam.
 * Version: 0.4.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Zaramella Consulting S.r.l.
 * Author URI: https://zaramella.com
 * Text Domain: zaramella-core
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'ZC_VERSION', '0.4.0' );
define( 'ZC_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Vero finche' e' attivo il vecchio tema "Zaramella Sovereign", che contiene
 * ancora modulo di contatto, vCard, SEO, anti-spam e shortcode. In quel caso
 * le parti doppie del plugin restano ferme: fanno fede quelle del tema.
 * Blocchi, impostazioni e scheda prodotto funzionano sempre.
 */
function zc_legacy_theme_active() {
	return 'zaramella-sovereign' === get_template();
}

require_once ZC_DIR . 'inc/graphics.php';
require_once ZC_DIR . 'inc/svg.php';
require_once ZC_DIR . 'inc/icons.php';
require_once ZC_DIR . 'inc/settings.php';
require_once ZC_DIR . 'inc/products.php';
require_once ZC_DIR . 'inc/menus.php';
require_once ZC_DIR . 'inc/contact.php';
require_once ZC_DIR . 'inc/blocks.php';
require_once ZC_DIR . 'inc/seo.php';
require_once ZC_DIR . 'inc/antispam.php';
require_once ZC_DIR . 'inc/vcard.php';
require_once ZC_DIR . 'inc/convert.php';
require_once ZC_DIR . 'inc/migrate.php';

register_activation_hook( __FILE__, 'zc_activate' );

/** Script e dati per il lato pubblico (solo con il nuovo tema). */
function zc_front_assets() {
	if ( zc_legacy_theme_active() ) {
		return;
	}
	wp_enqueue_script( 'zc-front', ZC_URL . 'assets/js/front.js', array(), ZC_VERSION, true );
	wp_localize_script( 'zc-front', 'ZC_DATA', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'zc_contact_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'zc_front_assets' );
