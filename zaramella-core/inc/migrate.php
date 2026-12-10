<?php
/**
 * Zaramella Core — passaggio dei dati dal tema Zaramella Sovereign.
 *
 * Alla prima esecuzione copia nel database cio' che nel vecchio tema era
 * scritto nel codice: dati aziendali, WhatsApp, vCard, elenco dei prodotti,
 * titolo e descrizione della home. Ogni passo gira una volta sola e non
 * sovrascrive valori gia' presenti. I dati personali vengono letti dal tema
 * installato sul sito: in questo file non ce ne sono.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_activate() {
	delete_option( 'zc_migration_checked' );
}

function zc_migration_done( $step = null ) {
	$done = get_option( 'zc_migrated', array() );
	$done = is_array( $done ) ? $done : array();
	if ( null === $step ) {
		return $done;
	}
	return ! empty( $done[ $step ] );
}

function zc_migration_mark( $step ) {
	$done          = zc_migration_done();
	$done[ $step ] = gmdate( 'c' );
	update_option( 'zc_migrated', $done, false );
}

function zc_maybe_migrate() {
	if ( ZC_VERSION === get_option( 'zc_migration_checked' ) ) {
		return;
	}
	// Segnato subito: se un passo fallisce non viene ritentato a ogni pagina.
	update_option( 'zc_migration_checked', ZC_VERSION, false );
	foreach ( array( 'settings', 'products', 'home_seo', 'index_seo', 'svg_library' ) as $step ) {
		if ( zc_migration_done( $step ) ) {
			continue;
		}
		try {
			if ( call_user_func( 'zc_migrate_' . $step ) ) {
				zc_migration_mark( $step );
			}
		} catch ( \Throwable $e ) {
			error_log( 'Zaramella Core, passaggio dati "' . $step . '": ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	}
	// Schede dei prodotti aggiunti con questa versione (non tocca quelle gia' compilate).
	try {
		zc_apply_product_presets();
	} catch ( \Throwable $e ) {
		error_log( 'Zaramella Core, schede prodotto: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	update_option( 'zc_migration_checked', ZC_VERSION, false );
}
add_action( 'init', 'zc_maybe_migrate', 99 );

/** Dati aziendali, WhatsApp e vCard dal vecchio tema, se e' quello attivo. */
function zc_migrate_settings() {
	$saved = get_option( 'zc_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();
	$new   = array();

	if ( defined( 'ZS_WHATSAPP_NUMBER' ) ) {
		$new['wa_number'] = preg_replace( '/\D+/', '', (string) ZS_WHATSAPP_NUMBER );
		$new['wa_text']   = defined( 'ZS_WHATSAPP_TEXT' ) ? (string) ZS_WHATSAPP_TEXT : '';
		$new['wa_fab']    = '1';
	}
	if ( function_exists( 'zs_vcard_data' ) ) {
		$d   = (array) zs_vcard_data();
		$map = array(
			'company_name'      => 'org',
			'company_email'     => 'email',
			'company_vat'       => 'vat',
			'vc_first'          => 'first',
			'vc_last'           => 'last',
			'vc_title'          => 'title',
			'vc_tel'            => 'tel',
			'vc_tel_label'      => 'tel_label',
			'vc_email2'         => 'email_personal',
			'vc_street'         => 'street',
			'vc_zip'            => 'zip',
			'vc_city'           => 'city',
			'vc_prov'           => 'prov',
			'vc_country'        => 'country',
			'vc_web'            => 'web',
			'vc_web_label'      => 'web_label',
			'vc_linkedin'       => 'linkedin',
			'vc_linkedin_label' => 'linkedin_label',
		);
		foreach ( $map as $to => $from ) {
			if ( isset( $d[ $from ] ) && '' !== (string) $d[ $from ] ) {
				$new[ $to ] = (string) $d[ $from ];
			}
		}
		$new['vc_enabled'] = '1';
		$qr                = zc_migrate_qr_image();
		if ( '' !== $qr ) {
			$new['vc_qr'] = $qr;
		}
	}
	if ( ! $new ) {
		// Vecchio tema non attivo: niente da copiare, si riprova al prossimo aggiornamento.
		return 'zaramella-sovereign' !== get_template() && ! wp_get_theme( 'zaramella-sovereign' )->exists();
	}
	foreach ( $new as $key => $value ) {
		if ( ! isset( $saved[ $key ] ) || '' === (string) $saved[ $key ] ) {
			$saved[ $key ] = $value;
		}
	}
	$saved += zc_settings_defaults();
	update_option( 'zc_settings', $saved );
	return true;
}

/** Copia nella libreria media l'immagine QR che stava nella cartella del tema. */
function zc_migrate_qr_image() {
	$file = get_template_directory() . '/assets/img/vcard-qr.png';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$bits = wp_upload_bits( 'vcard-qr.png', null, (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $bits['error'] ) || empty( $bits['file'] ) ) {
		return '';
	}
	$id = wp_insert_attachment( array(
		'post_mime_type' => 'image/png',
		'post_title'     => 'QR code vCard',
		'post_status'    => 'inherit',
	), $bits['file'] );
	if ( ! $id || is_wp_error( $id ) ) {
		return (string) $bits['url'];
	}
	if ( ! function_exists( 'wp_generate_attachment_metadata' ) && file_exists( ABSPATH . 'wp-admin/includes/image.php' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}
	if ( function_exists( 'wp_generate_attachment_metadata' ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $bits['file'] ) );
	}
	return (string) wp_get_attachment_url( $id );
}

/** Elenco dei prodotti com'era in zs_products() del tema 1.5.0: slug della pagina => scheda. */
function zc_legacy_products() {
	return array(
		'wms-android'        => array( 'WMS-Android', 'Android · Magazzino', 'Il magazzino sta nel telefono: giacenze, movimenti e liste di prelievo, anche offline.', 'prod-wms', true ),
		'zplanner'           => array( 'ZPlanner', 'Produzione', 'APS a capacità finita: il piano di produzione calcolato sulla capacità reale delle risorse.', 'prod-zplanner', true ),
		'zequa'              => array( 'Zequa', 'Prenotazioni', 'Prenotazione di servizi a capacità finita: i primi orari in cui persone e risorse sono davvero libere.', 'prod-zequa', true ),
		'agenzia-rete'       => array( 'AgenziaRete', 'Agenzie assicurative', 'Fogli cassa, note spese, scadenze e comunicazioni tra sede e subagenzie, dentro WordPress.', 'prod-agenziarete', true ),
		'plugin-znotekeeper' => array( 'ZNoteKeeper', 'Lavoro riservato', 'Note, attività, progetti e password cifrati end-to-end in un\'unica app, sul tuo sito WordPress.', 'prod-znotekeeper', false ),
		'corso-ai'           => array( 'Corso AI per PMI', 'Formazione', 'Il percorso di formazione sull\'intelligenza artificiale per le PMI, online sulla piattaforma ZLearningAI.', 'prod-corso', false ),
		'plugin-redmine'     => array( 'Plugin per Redmine', 'Redmine', 'Report, estrazioni in Excel, segnalazioni automatiche ed email Microsoft 365 smistate da regole.', 'prod-redmine', false ),
		'plugin-wp-mcp'      => array( 'WP MCP', 'WordPress · AI', 'Gestisci il tuo sito WordPress parlando con Claude: permessi a livelli, registro delle azioni e codice di sblocco per le operazioni di amministrazione.', 'prod-wpmcp', false ),
		'znfclink'           => array( 'ZNfcLink', 'Android · NFC', 'Il telefono diventa un tag NFC con il tuo link: chi avvicina il suo lo apre senza installare niente. Con QR code di riserva.', 'prod-znfclink', false ),
		'kiosk-launcher'     => array( 'Kiosk Launcher', 'Android · Kiosk', 'Telefoni e tablet Android che aprono solo le app scelte da te: il resto, Impostazioni comprese, resta bloccato da una password.', 'prod-kiosk', false ),
	);
}

/** Compila la scheda prodotto sulle pagine che esistono gia'. */
function zc_migrate_products() {
	$order = 0;
	foreach ( zc_legacy_products() as $slug => $p ) {
		$order += 10;
		$page   = get_page_by_path( $slug );
		if ( ! $page || 'page' !== $page->post_type ) {
			continue;
		}
		if ( metadata_exists( 'post', $page->ID, 'zc_prod_enabled' ) ) {
			continue; // gia' compilata a mano: non si tocca.
		}
		update_post_meta( $page->ID, 'zc_prod_enabled', 1 );
		update_post_meta( $page->ID, 'zc_prod_name', $p[0] );
		update_post_meta( $page->ID, 'zc_prod_label', $p[1] );
		update_post_meta( $page->ID, 'zc_prod_text', $p[2] );
		update_post_meta( $page->ID, 'zc_prod_icon', $p[3] );
		update_post_meta( $page->ID, 'zc_prod_home', $p[4] ? 1 : 0 );
		update_post_meta( $page->ID, 'zc_prod_order', $order );
	}
	return true;
}

/** Titolo e descrizione della home, che il vecchio tema aveva nel codice. */
function zc_migrate_home_seo() {
	$home_id = (int) get_option( 'page_on_front' );
	if ( ! $home_id || 'page' !== get_option( 'show_on_front' ) ) {
		return false;
	}
	if ( ! function_exists( 'zs_force_home_title' ) && ! wp_get_theme( 'zaramella-sovereign' )->exists() ) {
		return true; // sito senza il vecchio tema: niente da riportare.
	}
	if ( '' === (string) get_post_meta( $home_id, 'zs_seo_title', true ) ) {
		update_post_meta( $home_id, 'zs_seo_title', 'Consulenza IT e software su misura a Padova | Zaramella' );
	}
	if ( '' === (string) get_post_meta( $home_id, 'zs_seo_description', true ) ) {
		update_post_meta( $home_id, 'zs_seo_description', 'Consulenza IT a Padova: partiamo dai tuoi processi e realizziamo software su misura con AI. Prototipo navigabile prima del preventivo, codice sorgente tuo.' );
	}
	return true;
}

/* -------------------------------------------------------------------------
 * Passaggio al tema a blocchi: si esegue una sola volta, alla prima pagina
 * servita con un tema diverso da Zaramella Sovereign.
 * ---------------------------------------------------------------------- */

function zc_maybe_switch_content() {
	if ( zc_legacy_theme_active() || get_option( 'zc_switch_done' ) ) {
		return;
	}
	// add_option fallisce se un'altra richiesta e' arrivata prima: niente doppioni.
	if ( ! add_option( 'zc_switch_done', 'running', '', true ) ) {
		return;
	}
	$log = array();
	try {
		$log = array_merge( $log, zc_switch_adopt_drafts() );
		$log = array_merge( $log, zc_switch_convert_products() );
	} catch ( \Throwable $e ) {
		$log[] = 'ERRORE: ' . $e->getMessage();
	}
	update_option( 'zc_switch_log', $log, false );
	update_option( 'zc_switch_done', gmdate( 'c' ), true );
}
add_action( 'init', 'zc_maybe_switch_content', 100 );

/**
 * Le bozze con indirizzo «<pagina>-nuova» sostituiscono il contenuto della
 * pagina pubblicata «<pagina>» (che tiene id, indirizzo, SEO e revisioni) e
 * finiscono nel cestino.
 */
function zc_switch_adopt_drafts() {
	$log    = array();
	$drafts = get_posts( array( 'post_type' => 'page', 'post_status' => 'draft', 'numberposts' => 50 ) );
	$front  = (int) get_option( 'page_on_front' );
	foreach ( $drafts as $draft ) {
		if ( ! preg_match( '/^(.+)-nuova$/', (string) $draft->post_name, $m ) || '' === trim( $draft->post_content ) ) {
			continue;
		}
		$target = get_page_by_path( $m[1] );
		if ( ! $target || 'publish' !== $target->post_status ) {
			continue;
		}
		if ( (int) $target->ID === $front ) {
			$template = '';
		} elseif ( get_post_meta( $target->ID, 'zc_prod_enabled', true ) ) {
			$template = 'page-prodotto';
		} else {
			$template = 'page-libera';
		}
		if ( zc_save_page_content( $target->ID, $draft->post_content, $template ) ) {
			wp_trash_post( $draft->ID );
			$log[] = 'sostituita: ' . $target->post_name;
		} else {
			$log[] = 'NON sostituita: ' . $target->post_name;
		}
	}
	return $log;
}

/** Converte in blocchi le pagine prodotto ancora nel vecchio formato HTML. */
function zc_switch_convert_products() {
	$log   = array();
	$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 100, 'meta_key' => 'zc_prod_enabled', 'meta_value' => '1' ) );
	$conv  = new ZC_ZP_Converter();
	foreach ( $pages as $page ) {
		$blocks = $conv->convert( $page->post_content );
		if ( null === $blocks ) {
			continue;
		}
		$ok    = zc_save_page_content( $page->ID, $blocks, 'page-prodotto' );
		$log[] = ( $ok ? 'convertita: ' : 'NON convertita: ' ) . $page->post_name . ( $conv->warnings ? ' (' . implode( '; ', array_unique( $conv->warnings ) ) . ')' : '' );
	}
	return $log;
}

/** Title e description della pagina indice dei prodotti (prima li dava il modello del vecchio tema). */
function zc_migrate_index_seo() {
	$page = get_page_by_path( 'prodotti' );
	if ( ! $page ) {
		return true;
	}
	if ( '' === (string) get_post_meta( $page->ID, 'zs_seo_title', true ) ) {
		update_post_meta( $page->ID, 'zs_seo_title', 'Prodotti: app, piattaforme e plugin | Zaramella' );
	}
	if ( '' === (string) get_post_meta( $page->ID, 'zs_seo_description', true ) ) {
		$names = array();
		foreach ( zc_products() as $p ) {
			$names[] = $p['name'];
		}
		if ( $names ) {
			update_post_meta( $page->ID, 'zs_seo_description', 'Tutti i prodotti di Zaramella Consulting: ' . zc_join_names( $names ) . '.' );
		}
	}
	return true;
}

/**
 * Copia nella libreria media, come file SVG, tutte le icone e le
 * illustrazioni che stavano nel plugin. Non tocca i nomi gia' presenti.
 * Riesce solo se alla fine ogni disegno ha il suo file.
 */
function zc_migrate_svg_library() {
	if ( ! function_exists( 'zc_builtin_icons' ) ) {
		return true; // Il plugin non contiene piu' disegni: niente da copiare.
	}
	$missing = 0;
	foreach ( zc_builtin_icons() as $name => $inner ) {
		$have = zc_library_svgs();
		if ( isset( $have[ zc_svg_name( $name ) ] ) ) {
			continue;
		}
		if ( ! zc_library_store( $name, zc_svg_icon_file( $inner ) ) ) {
			$missing++;
		}
	}
	foreach ( array_keys( zc_builtin_arts() ) as $name ) {
		$have = zc_library_svgs();
		if ( isset( $have[ zc_svg_name( $name ) ] ) ) {
			continue;
		}
		if ( ! zc_library_store( $name, zc_svg_art_file( zc_builtin_art_svg( $name ) ) ) ) {
			$missing++;
		}
	}
	if ( $missing ) {
		error_log( 'Zaramella Core, libreria SVG: ' . $missing . ' disegni non copiati.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	return 0 === $missing;
}
