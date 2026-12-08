<?php
/**
 * Zaramella Sovereign — functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'ZS_VERSION', '1.5.0' );

// Numero WhatsApp e messaggio precompilato per i pulsanti "Scrivici su WhatsApp".
// Per cambiarli in futuro, modifica solo queste due righe.
define( 'ZS_WHATSAPP_NUMBER', '393472915571' );
define( 'ZS_WHATSAPP_TEXT', 'Ciao, ho visto il sito zaramella.com e vorrei...' );

/**
 * Restituisce il link wa.me pronto all'uso, con numero e messaggio precompilato.
 */
function zs_whatsapp_url() {
	return 'https://wa.me/' . ZS_WHATSAPP_NUMBER . '?text=' . rawurlencode( ZS_WHATSAPP_TEXT );
}

/**
 * Versione offuscata (base64) del link WhatsApp: nel codice sorgente della
 * pagina non compare il link/numero in chiaro. Viene ricostruito via
 * JavaScript solo nel browser di chi visita la pagina (assets/js/main.js),
 * così un bot che analizza solo l'HTML statico non riesce a raccoglierlo.
 */
function zs_whatsapp_url_encoded() {
	return base64_encode( zs_whatsapp_url() );
}

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/prodotti.php'; // Pagine prodotto: icone e illustrazioni (v1.4.0, 08/12/2026 23:05).

/** Setup tema */
function zs_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );

	register_nav_menus( array(
		'primary' => __( 'Menu Principale', 'zaramella-sovereign' ),
	) );
}
add_action( 'after_setup_theme', 'zs_setup' );

/** Menu di fallback se non ne è stato assegnato uno in Aspetto > Menu */
function zs_default_menu() {
	$items = array(
		array( '#workflow', 'Workflow' ),
		array( '#consulenza', 'Consulenza' ),
		array( '#software',  'Software' ),
		array( '#sovranita','Sovranità' ),
		array( '#contatto', 'Contatto' ),
	);
	echo '<ul>';
	foreach ( $items as $it ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $it[0] ), esc_html( $it[1] ) );
	}
	echo '</ul>';
}

/** Stili e script */
function zs_assets() {
	// Google Fonts
	wp_enqueue_style( 'zs-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap', array(), null );

	// Stile principale del tema
	wp_enqueue_style( 'zs-style', get_stylesheet_uri(), array( 'zs-fonts' ), ZS_VERSION );

	// Script principale
	wp_enqueue_script( 'zs-main', get_template_directory_uri() . '/assets/js/main.js', array(), ZS_VERSION, true );

	wp_localize_script( 'zs-main', 'ZS_DATA', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'zs_contact_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'zs_assets' );

/** Rimuove elementi superflui dall'head */
remove_action( 'wp_head', 'wp_generator' );

/**
 * FIX: forza il titolo corretto della homepage nel tag <title>,
 * indipendentemente da Titolo/Motto impostati in precedenza
 * (Impostazioni > Generali) o da un vecchio sito ancora in memoria.
 * Se in futuro viene attivato un plugin SEO (Yoast, RankMath, ecc.)
 * sarà quello ad avere l'ultima parola sul titolo: questo filtro serve
 * solo finché non ne viene configurato uno.
 */
function zs_force_home_title( $title ) {
	if ( is_front_page() || is_home() ) {
		// Aggiornato 25/11/2026 09:44: la consulenza viene prima del software su misura.
		return 'Consulenza IT e software su misura a Padova | Zaramella';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'zs_force_home_title', 20 );

/**
 * FIX: aggiunge meta description + Open Graph in homepage,
 * assenti nel sito precedente e mancanti nella prima versione del tema.
 */
function zs_head_meta_tags() {
	if ( ! ( is_front_page() || is_home() ) ) {
		return;
	}
	// Descrizioni aggiornate 25/11/2026 09:55: la consulenza viene prima del software su misura.
	$description = "Consulenza IT a Padova: partiamo dai tuoi processi e realizziamo software su misura con AI. Prototipo navigabile prima del preventivo, codice sorgente tuo.";
	$og_description = "Consulenza IT che parte dai tuoi processi e li traduce in software su misura sviluppato con AI. Ascolto, prototipo navigabile, preventivo, consegna del codice. Il software è tuo.";
	?>
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:title" content="Consulenza IT e software su misura a Padova | Zaramella">
	<meta property="og:description" content="<?php echo esc_attr( $og_description ); ?>">
	<meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php
}
add_action( 'wp_head', 'zs_head_meta_tags', 1 );

/**
 * FIX: allinea Titolo del sito e Motto (Impostazioni > Generali)
 * a quelli corretti quando il tema viene attivato, così anche la
 * admin bar, l'RSS e l'eventuale plugin SEO partono già allineati.
 * Non tocca questi campi se sono già stati impostati manualmente
 * dall'utente dopo l'attivazione (evita di sovrascrivere modifiche
 * volute in un secondo momento).
 */
function zs_set_site_identity_on_activation() {
	if ( ! get_option( 'zs_identity_set_once' ) ) {
		update_option( 'blogname', 'Zaramella Consulting SRL' );
		update_option( 'blogdescription', 'The Sovereign Codebase' );
		update_option( 'zs_identity_set_once', 1 );
	}
}
add_action( 'after_switch_theme', 'zs_set_site_identity_on_activation' );

/**
 * FIX: crea automaticamente il menu corretto (Workflow, Servizi,
 * Attività, Sovranità, Contatto) e lo assegna alla posizione
 * "Menu Principale" quando il tema viene attivato, al posto del
 * vecchio menu del sito precedente (es. "ITPowerCore", "Contatti")
 * che altrimenti resterebbe assegnato a quella posizione.
 * Esegue questa sostituzione una sola volta: se in seguito modifichi
 * tu stesso il menu da Aspetto > Menu, l'attivazione successiva del
 * tema non lo tocca più.
 */
function zs_create_menu_on_activation() {
	if ( get_option( 'zs_menu_set_once' ) ) {
		return;
	}

	$menu_name = 'Menu Sovereign';
	$menu_id   = 0;

	$existing = wp_get_nav_menu_object( $menu_name );
	if ( $existing ) {
		$menu_id = $existing->term_id;
	} else {
		$created = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $created ) ) {
			$menu_id = $created;
		}
	}

	if ( $menu_id ) {
		$items = array(
			array( 'title' => 'Workflow',  'url' => home_url( '/#workflow' ) ),
			array( 'title' => 'Consulenza',  'url' => home_url( '/#consulenza' ) ),
			array( 'title' => 'Software',   'url' => home_url( '/#software' ) ),
			array( 'title' => 'Sovranità', 'url' => home_url( '/#sovranita' ) ),
			array( 'title' => 'Contatto',  'url' => home_url( '/#contatto' ) ),
		);

		// Ripulisce eventuali voci pre-esistenti in questo stesso menu
		// prima di ricrearle, per evitare doppioni se lo script gira più volte.
		$current_items = wp_get_nav_menu_items( $menu_id );
		if ( $current_items ) {
			foreach ( $current_items as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}

		foreach ( $items as $position => $item ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $item['title'],
				'menu-item-url'       => $item['url'],
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $position + 1,
			) );
		}

		$locations               = get_theme_mod( 'nav_menu_locations' );
		$locations['primary']    = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'zs_menu_set_once', 1 );
}
add_action( 'after_switch_theme', 'zs_create_menu_on_activation' );
add_action( 'admin_init', 'zs_create_menu_on_activation' );
add_action( 'admin_init', 'zs_set_site_identity_on_activation' );

/**
 * Genera una piccola somma casuale (es. "4 + 7") per il form di contatto,
 * con una firma HMAC che lega insieme i due numeri: al momento dell'invio
 * si verifica che risposta e numeri corrispondano e non siano stati alterati,
 * senza bisogno di salvare nulla lato server (niente sessioni/transient).
 */
function zs_math_challenge() {
	$a     = wp_rand( 2, 9 );
	$b     = wp_rand( 2, 9 );
	$token = hash_hmac( 'sha256', $a . '+' . $b, wp_salt( 'auth' ) );
	return array( 'a' => $a, 'b' => $b, 'token' => $token );
}

function zs_math_challenge_is_valid( $a, $b, $token, $answer ) {
	$expected = hash_hmac( 'sha256', $a . '+' . $b, wp_salt( 'auth' ) );
	return hash_equals( $expected, (string) $token ) && ( (int) $a + (int) $b === (int) $answer );
}

/**
 * Gestione invio form di contatto (AJAX, funziona sia per utenti loggati che ospiti)
 */
function zs_handle_contact_form() {
	check_ajax_referer( 'zs_contact_nonce', 'nonce' );

	// Honeypot anti-spam: campo nascosto che un utente reale non compila mai.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( array( 'message' => 'Richiesta non valida.' ) );
	}

	// Trappola temporale: un bot compila e invia il form in una frazione di
	// secondo. Richiediamo almeno 3 secondi fra il caricamento della pagina
	// e l'invio.
	$loaded_at = isset( $_POST['form_ts'] ) ? (int) $_POST['form_ts'] : 0;
	if ( ! $loaded_at || ( time() - $loaded_at ) < 3 ) {
		wp_send_json_error( array( 'message' => 'Richiesta non valida. Riprova.' ) );
	}

	// Sfida matematica: verifica numeri, token e risposta.
	$math_a      = isset( $_POST['math_a'] ) ? sanitize_text_field( wp_unslash( $_POST['math_a'] ) ) : '';
	$math_b      = isset( $_POST['math_b'] ) ? sanitize_text_field( wp_unslash( $_POST['math_b'] ) ) : '';
	$math_token  = isset( $_POST['math_token'] ) ? sanitize_text_field( wp_unslash( $_POST['math_token'] ) ) : '';
	$math_answer = isset( $_POST['math_answer'] ) ? sanitize_text_field( wp_unslash( $_POST['math_answer'] ) ) : '';

	if ( ! zs_math_challenge_is_valid( $math_a, $math_b, $math_token, $math_answer ) ) {
		wp_send_json_error( array( 'message' => 'Verifica anti-spam non corretta: quanto fa la somma indicata?' ) );
	}

	// Limite invii per IP: max 6 richieste ogni 60 minuti dallo stesso indirizzo.
	$ip           = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key     = 'zs_contact_rate_' . md5( $ip );
	$attempts     = (int) get_transient( $rate_key );
	if ( $attempts >= 6 ) {
		wp_send_json_error( array( 'message' => 'Troppe richieste in poco tempo. Riprova più tardi o scrivici su WhatsApp.' ) );
	}
	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	$nome     = isset( $_POST['nome'] ) ? sanitize_text_field( wp_unslash( $_POST['nome'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$bisogno  = isset( $_POST['bisogno'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bisogno'] ) ) : '';

	if ( empty( $nome ) || empty( $email ) || ! is_email( $email ) || empty( $bisogno ) ) {
		wp_send_json_error( array( 'message' => 'Compila tutti i campi con un\'email valida.' ) );
	}

	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[%s] Nuova richiesta da %s', get_bloginfo( 'name' ), $nome );
	$body    = "Nome: {$nome}\nEmail: {$email}\n\nBisogno descritto:\n{$bisogno}\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$nome} <{$email}>" );

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => 'Richiesta ricevuta. Ti risponderemo a breve.' ) );
	} else {
		wp_send_json_error( array( 'message' => 'Errore nell\'invio. Riprova o scrivi a ' . get_option( 'admin_email' ) . '.' ) );
	}
}
add_action( 'wp_ajax_zs_contact_form', 'zs_handle_contact_form' );
add_action( 'wp_ajax_nopriv_zs_contact_form', 'zs_handle_contact_form' );
function aggiungi_vcf_ai_mime_types($mimes) {
    $mimes['vcf'] = 'text/vcard';
    return $mimes;
}
add_filter('upload_mimes', 'aggiungi_vcf_ai_mime_types');

/**
 * SEO (aggiunto 24/11/2026 15:30): title e meta description per singola pagina.
 * Si impostano dai campi personalizzati zs_seo_title e zs_seo_description
 * della pagina. Se il campo e' vuoto resta il comportamento standard.
 */
function zs_register_seo_meta() {
	foreach ( array( 'zs_seo_title', 'zs_seo_description' ) as $zs_key ) {
		register_post_meta( '', $zs_key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'zs_seo_meta_auth',
		) );
	}
}
add_action( 'init', 'zs_register_seo_meta' );

function zs_seo_meta_auth() {
	return current_user_can( 'edit_pages' );
}

function zs_singular_seo_title( $title ) {
	if ( is_singular() && ! is_front_page() ) {
		$custom = get_post_meta( get_queried_object_id(), 'zs_seo_title', true );
		if ( $custom ) {
			return $custom;
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'zs_singular_seo_title', 21 );

function zs_singular_seo_meta_tags() {
	if ( ! is_singular() || is_front_page() ) {
		return;
	}
	$description = get_post_meta( get_queried_object_id(), 'zs_seo_description', true );
	if ( ! $description ) {
		// 08/12/2026 23:05 (v1.4.0): in mancanza del campo dedicato vale il
		// riassunto della pagina, che si puo' scrivere anche via WP MCP.
		$description = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', get_queried_object_id() ) ) );
	}
	if ( ! $description ) {
		return;
	}
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
}
add_action( 'wp_head', 'zs_singular_seo_meta_tags', 1 );

/**
 * Elenco unico dei prodotti (aggiunto 24/11/2026 17:04): usato dalla sezione
 * Prodotti della home, dal footer e dal JSON-LD. Per aggiungere un prodotto
 * basta una voce qui (nome, indirizzo, etichetta, testo, tracciato SVG dell'icona).
 *
 * Aggiornato l'08/12/2026 19:45 (v1.3.0): le voci con 'home' => true sono i
 * box mostrati in homepage; tutte le voci compaiono nella pagina indice
 * /prodotti/ (modello page-templates/prodotti.php), nel footer e nel JSON-LD.
 */
function zs_products() {
	return array(
		array(
			'name'  => 'WMS-Android',
			'home'  => true,
			'url'   => '/wms-android/',
			'label' => 'Android · Magazzino',
			'text'  => 'Il magazzino sta nel telefono: giacenze, movimenti e liste di prelievo, anche offline.',
			'icon'  => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
		),
		array(
			'name'  => 'ZPlanner',
			'home'  => true,
			'url'   => '/zplanner/',
			'label' => 'Produzione',
			'text'  => 'APS a capacità finita: il piano di produzione calcolato sulla capacità reale delle risorse.',
			'icon'  => '<path d="M4 20V4M4 20h16"/><rect x="7" y="6" width="7" height="3"/><rect x="10" y="11" width="8" height="3"/><rect x="7" y="16" width="5" height="2"/>',
		),
		array(
			'name'  => 'Zequa',
			'home'  => true,
			'url'   => '/zequa/',
			'label' => 'Prenotazioni',
			'text'  => 'Prenotazione di servizi a capacità finita: i primi orari in cui persone e risorse sono davvero libere.',
			'icon'  => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4M9 15l2 2 4-4"/>',
		),
		array(
			'name'  => 'AgenziaRete',
			'home'  => true,
			'url'   => '/agenzia-rete/',
			'label' => 'Agenzie assicurative',
			'text'  => 'Fogli cassa, note spese, scadenze e comunicazioni tra sede e subagenzie, dentro WordPress.',
			'icon'  => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M8 8h8M8 12h8M8 16h4"/><circle cx="16" cy="16" r="1.2"/>',
		),
		array(
			'name'  => 'ZNoteKeeper',
			'url'   => '/plugin-znotekeeper/',
			'label' => 'Lavoro riservato',
			'text'  => 'Note, attività, progetti e password cifrati end-to-end in un\'unica app, sul tuo sito WordPress.',
			'icon'  => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 3v18"/><rect x="11.5" y="12" width="5" height="4"/><path d="M12.5 12v-1.5a1.5 1.5 0 0 1 3 0V12"/>',
		),
		array(
			'name'  => 'Corso AI per PMI',
			'url'   => '/corso-ai/',
			'label' => 'Formazione',
			'text'  => "Il percorso di formazione sull'intelligenza artificiale per le PMI, online sulla piattaforma ZLearningAI.",
			'icon'  => '<rect x="3" y="4" width="18" height="12" rx="1"/><path d="M8 20h8M12 16v4M7 9h6M7 12h10"/>',
		),
		array(
			'name'  => 'Plugin per Redmine',
			'url'   => '/plugin-redmine/',
			'label' => 'Redmine',
			'text'  => 'Report, estrazioni in Excel, segnalazioni automatiche ed email Microsoft 365 smistate da regole.',
			'icon'  => '<path d="M9 3v5M15 3v5M6 8h12v3a6 6 0 01-12 0zM12 17v4"/>',
		),
		array(
			'name'  => 'WP MCP',
			'url'   => '/plugin-wp-mcp/',
			'label' => 'WordPress · AI',
			'text'  => 'Gestisci il tuo sito WordPress parlando con Claude: permessi a livelli, registro delle azioni e codice di sblocco per le operazioni di amministrazione.',
			'icon'  => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
		),
		// Aggiunto l'08/12/2026 23:05 (v1.4.0).
		array(
			'name'  => 'ZNfcLink',
			'url'   => '/znfclink/',
			'label' => 'Android · NFC',
			'text'  => 'Il telefono diventa un tag NFC con il tuo link: chi avvicina il suo lo apre senza installare niente. Con QR code di riserva.',
			'icon'  => '<rect x="4" y="3" width="10" height="18" rx="2"/><path d="M8 17.5h2"/><path d="M17 9a4.5 4.5 0 0 1 0 6"/><path d="M19.5 6.5a8 8 0 0 1 0 11"/>',
		),
		// Aggiunto l'08/12/2026 (v1.5.0).
		array(
			'name'  => 'Kiosk Launcher',
			'url'   => '/kiosk-launcher/',
			'label' => 'Android · Kiosk',
			'text'  => 'Telefoni e tablet Android che aprono solo le app scelte da te: il resto, Impostazioni comprese, resta bloccato da una password.',
			'icon'  => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M7 9h3v3H7zM14 9h3v3h-3z"/><path d="M11 16h2"/>',
		),
	);
}

/**
 * Prodotti in homepage e pagina indice — aggiunto l'08/12/2026 19:45 (v1.3.0).
 *
 * zs_home_products(): solo i prodotti con 'home' => true (i box della home).
 * zs_products_index_url(): indirizzo della pagina indice "Prodotti" (slug
 * "prodotti"), oppure stringa vuota se la pagina non esiste o non e'
 * pubblicata. In quel caso la home mostra tutti i prodotti come prima e la
 * barra mobile punta alla sezione #prodotti: nessun link rotto.
 */
function zs_home_products() {
	$list = array();
	foreach ( zs_products() as $p ) {
		if ( ! empty( $p['home'] ) ) {
			$list[] = $p;
		}
	}
	return $list;
}

function zs_products_index_url() {
	static $url = null;
	if ( null === $url ) {
		$page = get_page_by_path( 'prodotti' );
		$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
	}
	return $url;
}

/** Elenco di nomi in italiano: "A, B, C e D". */
function zs_join_names( $names ) {
	$names = array_values( $names );
	$last  = array_pop( $names );
	if ( ! $names ) {
		return (string) $last;
	}
	return implode( ', ', $names ) . ' e ' . $last;
}

/**
 * Barra mobile in fondo pagina — aggiunta l'08/12/2026 19:45 (v1.3.0).
 *
 * Sotto gli 860px mostra una barra fissa con le icone delle sezioni della
 * home. "Prodotti" porta alla pagina indice /prodotti/ (non alla sezione) e
 * "vCard" alla pagina /vcard/. Stili in style.css (.mobile-bar), sezione
 * corrente evidenziata da assets/js/main.js. Richiamata da footer.php.
 */
function zs_mobile_bar() {
	$index = zs_products_index_url();
	$items = array(
		array(
			'id'    => 'consulenza',
			'label' => 'Consulenza',
			'url'   => home_url( '/#consulenza' ),
			'icon'  => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1"/><circle cx="17.5" cy="9" r="2.2"/><path d="M17 14.2a4.5 4.5 0 0 1 4 4.5V20"/>',
		),
		array(
			'id'    => 'software',
			'label' => 'Software',
			'url'   => home_url( '/#software' ),
			'icon'  => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 5l-3 14"/>',
		),
		array(
			'id'    => 'sovranita',
			'label' => 'Sovranità',
			'url'   => home_url( '/#sovranita' ),
			'icon'  => '<circle cx="8" cy="15" r="4"/><path d="M10.8 12.2L20 3M17 6l2.5 2.5M14.5 8.5l2 2"/>',
		),
		array(
			'id'     => 'prodotti',
			'label'  => 'Prodotti',
			'url'    => $index ? $index : home_url( '/#prodotti' ),
			'icon'   => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
			'active' => is_page( 'prodotti' ),
		),
		array(
			'id'    => 'contatto',
			'label' => 'Contatto',
			'url'   => home_url( '/#contatto' ),
			'icon'  => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
		),
		array(
			'id'    => 'vcard',
			'label' => 'vCard',
			'url'   => home_url( '/vcard/' ),
			'icon'  => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><circle cx="8.5" cy="10.5" r="2"/><path d="M5.5 16a3 3 0 0 1 6 0M14 9.5h4.5M14 12.5h4.5M14 15.5h3"/>',
			'rel'   => 'nofollow',
		),
	);
	echo '<nav class="mobile-bar" id="zs-mobile-bar" aria-label="Sezioni del sito">' . "\n";
	foreach ( $items as $item ) {
		$active = ! empty( $item['active'] );
		printf(
			'<a href="%1$s" data-section="%2$s"%3$s%4$s><svg viewBox="0 0 24 24" aria-hidden="true">%5$s</svg><span>%6$s</span></a>' . "\n",
			esc_url( $item['url'] ),
			esc_attr( $item['id'] ),
			$active ? ' class="is-active" aria-current="page"' : '',
			! empty( $item['rel'] ) ? ' rel="' . esc_attr( $item['rel'] ) . '"' : '',
			$item['icon'], // SVG statico definito qui sopra.
			esc_html( $item['label'] )
		);
	}
	echo '</nav>' . "\n";
}

/**
 * SEO (aggiunto 24/11/2026 16:58, aggiornato 24/11/2026 17:04): dati strutturati
 * JSON-LD in homepage (Organization + WebSite + elenco dei prodotti).
 * Contiene solo dati gia' pubblicati sul sito.
 */
function zs_home_json_ld() {
	if ( ! is_front_page() ) {
		return;
	}
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
		'email' => 'consulting@zaramella.com',
		'vatID' => 'IT05696830289',
	);
	$logo = get_site_icon_url( 512 );
	if ( $logo ) {
		$org['logo'] = $logo;
	}
	$items = array();
	foreach ( zs_products() as $i => $p ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $p['name'],
			'url'      => home_url( $p['url'] ),
		);
	}
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$org,
			array(
				'@type'      => 'WebSite',
				'@id'        => $home . '#website',
				'url'        => $home,
				'name'       => get_bloginfo( 'name' ),
				'inLanguage' => 'it-IT',
				'publisher'  => array( '@id' => $home . '#organization' ),
			),
			array(
				'@type'           => 'ItemList',
				'@id'             => $home . '#prodotti',
				'name'            => 'Prodotti',
				'itemListElement' => $items,
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'zs_home_json_ld', 2 );


/* ==========================================================================
 * Anti-spam — aggiunto il 01/12/2026 18:41
 * 1) Offusca gli indirizzi @zaramella.com nell'HTML pubblico (anti-harvesting)
 *    e li toglie dai dati strutturati JSON-LD.
 * 2) Disabilita commenti, trackback e pingback su tutto il sito.
 * ========================================================================== */

function zs_antispam_obfuscate_html( $html ) {
	if ( empty( $GLOBALS['zs_antispam_footer_printed'] ) ) {
		return $html; // pagina non servita dal footer del tema: non si tocca.
	}
	if ( ! is_string( $html ) || false === stripos( $html, '@zaramella.com' ) ) {
		return $html;
	}
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$in_body = false;
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			// Blocchi <script>/<style>: si interviene solo sul JSON-LD.
			if ( false !== stripos( $part, 'ld+json' ) ) {
				$clean = preg_replace( '#"email"\s*:\s*"[^"]*@zaramella\.com"\s*,\s*#i', '', $part );
				if ( is_string( $clean ) ) {
					$clean = preg_replace( '#,\s*"email"\s*:\s*"[^"]*@zaramella\.com"#i', '', $clean );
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
			'#(<a\b[^>]*?\bhref=)(["\'])mailto:([A-Za-z0-9._%+\-]+@zaramella\.com[^"\']*)\2#i',
			function ( $m ) {
				return $m[1] . '"#" data-zs-m="' . base64_encode( html_entity_decode( $m[3], ENT_QUOTES, 'UTF-8' ) ) . '"';
			},
			$part
		);
		if ( is_string( $tmp ) ) {
			$part = $tmp;
		}
		// Indirizzi scritti nel testo (non dentro gli attributi dei tag).
		$tmp = preg_replace_callback(
			'#([A-Za-z0-9._%+\-]+)@zaramella\.com(?![^<>]*>)#i',
			function ( $m ) {
				return '<span data-zs-t="' . base64_encode( $m[0] ) . '">' . $m[1] . ' [at] zaramella.com</span>';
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
	if ( is_feed() || is_robots() || is_trackback() ) {
		return;
	}
	ob_start( 'zs_antispam_obfuscate_html' );
}, 0 );

add_action( 'wp_footer', function () {
	$GLOBALS['zs_antispam_footer_printed'] = true;
	echo '<script>(function(){function d(s){try{return atob(s);}catch(e){return "";}}document.querySelectorAll("a[data-zs-m]").forEach(function(a){var v=d(a.getAttribute("data-zs-m"));if(v){a.setAttribute("href","mailto:"+v);}});document.querySelectorAll("span[data-zs-t]").forEach(function(s){var v=d(s.getAttribute("data-zs-t"));if(v){s.textContent=v;}});})();</script>' . "\n";
}, 99 );

// Il sito non usa i commenti: chiusi ovunque, insieme a trackback e pingback.
add_filter( 'comments_open', '__return_false', 99 );
add_filter( 'pings_open', '__return_false', 99 );
add_filter( 'xmlrpc_methods', function ( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
} );

/* ==========================================================================
 * Pagina /vcard — aggiunta il 04/12/2026 15:40
 * Biglietto da visita digitale: pagina autonoma (senza header, menu e footer
 * del tema), non indicizzata e non collegata dal resto del sito.
 * Non e' una pagina di WordPress: la genera il tema quando viene chiesto
 * /vcard, quindi non compare ne' nella sitemap ne' nell'elenco delle pagine.
 * I dati si modificano solo in zs_vcard_data().
 * ========================================================================== */
function zs_vcard_data() {
	return array(
		'first'          => 'Natale',
		'last'           => 'Zaramella',
		'title'          => 'CEO',
		'org'            => 'Zaramella Consulting s.r.l.',
		'tel'            => '+393472915571',
		'tel_label'      => '+39 347 291 5571',
		'email'          => 'consulting@zaramella.com',
		'email_personal' => 'natale@zaramella.com',
		'vat'            => '05696830289',
		'street'         => 'Via Cristoforo Colombo 75',
		'zip'            => '35043',
		'city'           => 'Monselice',
		'prov'           => 'PD',
		'country'        => 'Italia',
		'web'            => 'https://zaramella.com/',
		'web_label'      => 'zaramella.com',
		'linkedin'       => 'https://www.linkedin.com/in/natalezaramella/',
		'linkedin_label' => 'in/natalezaramella',
	);
}

/* Chiave del link di download: il link al file .vcf viene composto dal
 * browser al momento del clic, cosi' non resta scritto nell'HTML. */
function zs_vcard_key() {
	return substr( wp_hash( 'zs-vcard-download' ), 0, 12 );
}

/* Logo in giallo su fondo scuro (l'originale e' nero su trasparente):
 * serve come foto del contatto e come anteprima del link condiviso. */
function zs_vcard_photo_jpeg() {
	$cached = get_transient( 'zs_vcard_photo_v1' );
	if ( is_string( $cached ) && '' !== $cached ) {
		$bin = base64_decode( $cached );
		if ( $bin ) {
			return $bin;
		}
	}
	if ( ! function_exists( 'imagecreatefrompng' ) || ! function_exists( 'imagecreatetruecolor' ) ) {
		return '';
	}
	$file = get_attached_file( (int) get_option( 'site_icon' ) );
	if ( ! $file || ! is_readable( $file ) ) {
		return '';
	}
	$src = @imagecreatefrompng( $file );
	if ( ! $src ) {
		return '';
	}
	if ( function_exists( 'imagepalettetotruecolor' ) && ! imageistruecolor( $src ) ) {
		imagepalettetotruecolor( $src );
	}
	imagealphablending( $src, false );
	imagesavealpha( $src, true );
	imagefilter( $src, IMG_FILTER_COLORIZE, 255, 213, 0 );

	$size = 480;
	$pad  = 104;
	$dst  = imagecreatetruecolor( $size, $size );
	imagefill( $dst, 0, 0, imagecolorallocate( $dst, 10, 12, 16 ) );
	imagealphablending( $dst, true );
	imagecopyresampled( $dst, $src, $pad, $pad, 0, 0, $size - 2 * $pad, $size - 2 * $pad, imagesx( $src ), imagesy( $src ) );

	ob_start();
	imagejpeg( $dst, null, 88 );
	$jpeg = (string) ob_get_clean();
	imagedestroy( $src );
	imagedestroy( $dst );
	if ( '' !== $jpeg ) {
		set_transient( 'zs_vcard_photo_v1', base64_encode( $jpeg ), MONTH_IN_SECONDS );
	}
	return $jpeg;
}

function zs_vcard_escape( $value ) {
	return str_replace( array( '\\', ';', ',', "\n" ), array( '\\\\', '\;', '\,', '\n' ), (string) $value );
}

function zs_vcard_build() {
	$d     = zs_vcard_data();
	$lines = array(
		'BEGIN:VCARD',
		'VERSION:3.0',
		'PRODID:-//Zaramella Consulting//vCard//IT',
		'N:' . zs_vcard_escape( $d['last'] ) . ';' . zs_vcard_escape( $d['first'] ) . ';;;',
		'FN:' . zs_vcard_escape( $d['first'] . ' ' . $d['last'] ),
		'ORG:' . zs_vcard_escape( $d['org'] ),
		'TITLE:' . zs_vcard_escape( $d['title'] ),
		'TEL;TYPE=CELL,VOICE,PREF:' . $d['tel'],
		'EMAIL;TYPE=INTERNET,WORK,PREF:' . $d['email'],
		'EMAIL;TYPE=INTERNET,HOME:' . $d['email_personal'],
		'ADR;TYPE=WORK:;;' . zs_vcard_escape( $d['street'] ) . ';' . zs_vcard_escape( $d['city'] ) . ';' . zs_vcard_escape( $d['prov'] ) . ';' . zs_vcard_escape( $d['zip'] ) . ';' . zs_vcard_escape( $d['country'] ),
		'URL;TYPE=WORK:' . $d['web'],
		'item1.URL:' . $d['linkedin'],
		'item1.X-ABLabel:LinkedIn',
		'NOTE:' . zs_vcard_escape( 'P.IVA ' . $d['vat'] ),
	);
	$jpeg = zs_vcard_photo_jpeg();
	if ( '' !== $jpeg ) {
		// Riga lunga: va spezzata a 75 caratteri come da specifica vCard.
		$lines[] = rtrim( chunk_split( 'PHOTO;ENCODING=b;TYPE=JPEG:' . base64_encode( $jpeg ), 75, "\r\n " ), "\r\n " );
	}
	$lines[] = 'REV:' . gmdate( 'Ymd\THis\Z' );
	$lines[] = 'END:VCARD';
	return implode( "\r\n", $lines ) . "\r\n";
}

function zs_vcard_route( $wp ) {
	if ( ! is_object( $wp ) || ! isset( $wp->request ) || 'vcard' !== strtolower( trim( (string) $wp->request, '/' ) ) ) {
		return;
	}
	status_header( 200 );
	header( 'X-Robots-Tag: noindex, nofollow, noarchive' );

	if ( isset( $_GET['dl'] ) ) {
		if ( ! hash_equals( zs_vcard_key(), (string) wp_unslash( $_GET['dl'] ) ) ) {
			wp_safe_redirect( home_url( '/vcard/' ) );
			exit;
		}
		$d    = zs_vcard_data();
		$vcf  = zs_vcard_build();
		$ua   = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
		// iPhone e iPad aprono subito la scheda contatto se il file non e' "allegato".
		$mode = preg_match( '/iPhone|iPad|iPod/i', $ua ) ? 'inline' : 'attachment';
		header( 'Content-Type: text/vcard; charset=utf-8' );
		header( 'Content-Disposition: ' . $mode . '; filename="' . sanitize_title( $d['first'] . ' ' . $d['last'] ) . '.vcf"' );
		header( 'Cache-Control: no-store' );
		header( 'Content-Length: ' . strlen( $vcf ) );
		echo $vcf; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	if ( isset( $_GET['img'] ) ) {
		$jpeg = zs_vcard_photo_jpeg();
		if ( '' === $jpeg ) {
			wp_safe_redirect( get_site_icon_url( 512 ) );
			exit;
		}
		header( 'Content-Type: image/jpeg' );
		header( 'Cache-Control: public, max-age=604800' );
		header( 'Content-Length: ' . strlen( $jpeg ) );
		echo $jpeg; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
	zs_vcard_render_page();
	exit;
}
add_action( 'parse_request', 'zs_vcard_route', 1 );

function zs_vcard_render_page() {
	$d       = zs_vcard_data();
	$name    = $d['first'] . ' ' . $d['last'];
	$address = $d['street'] . ', ' . $d['zip'] . ' ' . $d['city'] . ' ' . $d['prov'];
	$maps    = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
	$logo    = get_site_icon_url( 512 );
	// Telefono ed email non sono scritti in chiaro nell'HTML (anti-harvesting).
	$payload = base64_encode(
		wp_json_encode(
			array(
				't'  => $d['tel'],
				'tl' => $d['tel_label'],
				'e1' => $d['email'],
				'e2' => $d['email_personal'],
				'd'  => home_url( '/vcard/?dl=' . zs_vcard_key() ),
			)
		)
	);
	$arrow = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 16l8-8M9 8h7v7"/></svg>';
	// QR code del biglietto (08/12/2026 21:10, v1.3.3): immagine in assets/img/vcard-qr.png.
	// Se il file manca, il box "QR" non compare e i box restano tre.
	$qr = file_exists( get_template_directory() . '/assets/img/vcard-qr.png' ) ? get_template_directory_uri() . '/assets/img/vcard-qr.png?v=' . ZS_VERSION : '';
	?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="theme-color" content="#0a0c10">
<meta name="format-detection" content="telephone=no">
<title><?php echo esc_html( $name . ' · ' . $d['org'] ); ?></title>
<meta property="og:type" content="profile">
<meta property="og:title" content="<?php echo esc_attr( $name . ' · ' . $d['org'] ); ?>">
<meta property="og:description" content="Contatti e biglietto da visita da salvare in rubrica.">
<meta property="og:image" content="<?php echo esc_url( home_url( '/vcard/?img=1' ) ); ?>">
<meta property="og:url" content="<?php echo esc_url( home_url( '/vcard/' ) ); ?>">
<?php if ( $logo ) : ?>
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 32 ) ); ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&amp;family=Inter:wght@400;500;600&amp;family=JetBrains+Mono:wght@400;500;700&amp;display=swap">
<style>
:root{--bg:#0a0c10;--bg-soft:#0d1016;--card:#0f1218;--border:#1e2939;--border-soft:#161b26;--fg:#e1e7ef;--muted:#8fa2bc;--muted-2:#5c6b82;--accent:#ffd500;--accent-glow:rgba(255,213,0,.35);--wa:#25d366;--font-head:"Space Grotesk",ui-sans-serif,system-ui,sans-serif;--font-body:"Inter",ui-sans-serif,system-ui,sans-serif;--font-mono:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,monospace}
*,*::before,*::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{margin:0;background:var(--bg);color:var(--fg);font-family:var(--font-body);font-size:16px;line-height:1.35;-webkit-font-smoothing:antialiased}
body::before{content:"";position:fixed;inset:0;pointer-events:none;background:radial-gradient(60% 40% at 85% 0%,rgba(255,213,0,.09),transparent 70%),linear-gradient(var(--border-soft) 1px,transparent 1px) 0 0/100% 44px,linear-gradient(90deg,var(--border-soft) 1px,transparent 1px) 0 0/44px 100%;opacity:.55}
::selection{background:var(--accent);color:var(--bg)}
a{color:inherit;text-decoration:none}
.vc{position:relative;min-height:100vh;min-height:100svh;display:flex;flex-direction:column;padding:12px;padding:max(12px,env(safe-area-inset-top)) max(12px,env(safe-area-inset-right)) max(12px,env(safe-area-inset-bottom)) max(12px,env(safe-area-inset-left))}
.vc-win{flex:1;display:flex;flex-direction:column;width:100%;margin:0 auto;border:1px solid var(--border);background:var(--card);border-radius:2px;box-shadow:0 24px 60px rgba(0,0,0,.45)}
.vc-body{flex:1;display:flex;flex-direction:column;padding:16px 16px 14px}
.vc-id{display:flex;align-items:center;gap:14px}
.vc-logo-wrap{flex:none;width:58px;height:58px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);background:var(--bg);filter:drop-shadow(0 0 10px rgba(255,213,0,.18))}
.vc-logo{display:block;width:68%;height:68%;background:var(--accent);-webkit-mask:var(--logo) center/contain no-repeat;mask:var(--logo) center/contain no-repeat}
.vc-eyebrow{display:block;font-family:var(--font-mono);font-size:11.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:4px}
.vc h1{margin:0;font-family:var(--font-head);font-weight:600;font-size:clamp(27px,8vw,34px);line-height:1.05;letter-spacing:-.01em}
.vc h1 span{color:var(--accent);text-shadow:0 0 24px var(--accent-glow)}
.vc-role{margin:5px 0 0;font-size:14.5px;color:var(--muted)}
.vc-role b{color:var(--fg);font-weight:600}
.vc-list{flex:1 1 auto;display:flex;flex-direction:column;list-style:none;margin:clamp(10px,2svh,22px) 0 0;padding:0;border-top:1px solid var(--border-soft)}
.vc-list li{flex:1 1 auto;display:flex;max-height:74px;border-bottom:1px solid var(--border-soft)}
.vc-row{display:flex;align-items:center;gap:10px;width:100%;padding:clamp(7px,1.45svh,14px) 2px;background:none;border:0;color:inherit;font:inherit;text-align:left;cursor:pointer;-webkit-tap-highlight-color:transparent;transition:background .15s ease}
.vc-row:hover,.vc-row:focus-visible{background:rgba(255,213,0,.05);outline:none}
.vc-row:focus-visible{box-shadow:inset 0 0 0 1px var(--accent)}
.vc-row .k{flex:none;width:84px;font-family:var(--font-mono);font-size:11.5px;color:var(--muted-2);white-space:nowrap}
.vc-row .k::before{content:"";display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--accent);box-shadow:0 0 6px var(--accent-glow);margin-right:8px;vertical-align:middle;position:relative;top:-1px}
.vc-row .v{flex:1;min-width:0;font-size:15.5px;color:var(--fg);overflow-wrap:anywhere}
.vc-row .ic{flex:none;width:16px;height:16px;fill:none;stroke:var(--muted-2);stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;transition:stroke .15s ease}
.vc-row:hover .ic,.vc-row:focus-visible .ic{stroke:var(--accent)}
.vc-row .ic.wa{stroke:var(--wa)}
.vc-row .tag{flex:none;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);display:none}
.vc-row.is-copied .tag{display:inline}
.vc-row.is-copied .ic{display:none}
.vc-actions{margin-top:auto;padding-top:14px;display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.vc-actions--4{grid-template-columns:repeat(4,1fr)}
.vc-btn{display:flex;align-items:center;justify-content:center;gap:9px;min-height:44px;padding:10px 12px;border:1px solid var(--border);border-radius:2px;font-family:var(--font-mono);font-size:13px;letter-spacing:.13em;text-transform:uppercase;color:var(--fg);white-space:nowrap;transition:border-color .2s ease,color .2s ease,box-shadow .2s ease,transform .2s ease;-webkit-tap-highlight-color:transparent}
.vc-btn svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.vc-btn:hover,.vc-btn:focus-visible{border-color:var(--accent);color:var(--accent);outline:none}
.vc-btn--primary{grid-column:1/-1;min-height:50px;background:var(--accent);border-color:var(--accent);color:var(--bg);font-weight:700;font-size:14px}
.vc-btn--primary:hover,.vc-btn--primary:focus-visible{color:var(--bg);box-shadow:0 0 0 3px var(--accent-glow);transform:translateY(-1px)}
.vc-btn--wa svg{stroke:var(--wa)}
.vc-btn--wa:hover,.vc-btn--wa:focus-visible{border-color:var(--wa);color:var(--wa)}
/* 08/12/2026 19:55 (v1.3.1): box in riga (Chiama, WhatsApp, WWW).
   08/12/2026 21:10 (v1.3.3): quarto box "QR"; icona sopra l'etichetta a tutte le larghezze. */
button.vc-btn{background:none;cursor:pointer}
.vc-btn:not(.vc-btn--primary){flex-direction:column;gap:4px;padding:6px 4px;font-size:11.5px;letter-spacing:.08em}
@media (max-width:389px){.vc-btn:not(.vc-btn--primary){font-size:10.5px;letter-spacing:.05em}}
@media (min-width:560px){.vc-btn:not(.vc-btn--primary){font-size:12px;padding:8px 4px}}
/* QR a tutto schermo, sopra la pagina: fondo nero, immagine grande quanto il lato corto. */
.vc-qr{position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:#000;cursor:zoom-out}
.vc-qr[hidden]{display:none}
.vc-qr img{display:block;width:min(100vw,100vh);width:min(100vw,100svh);height:auto;max-height:100vh;max-height:100svh;object-fit:contain}
.vc-qr-x{position:absolute;top:max(10px,env(safe-area-inset-top));right:max(10px,env(safe-area-inset-right));width:44px;height:44px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:2px;background:rgba(0,0,0,.7);color:var(--accent);font-family:var(--font-mono);font-size:22px;line-height:1;cursor:pointer}
.vc-noscript{margin:10px 0 0;font-family:var(--font-mono);font-size:11px;color:var(--muted)}
@media (max-width:389px){.vc-row{gap:8px}.vc-row .k{width:80px;font-size:11px}.vc-row .v{font-size:14.5px}}
@media (max-width:350px){.vc-row{gap:8px}.vc-row .k{width:70px;font-size:10px}.vc-row .k::before{margin-right:5px}.vc-row .v{font-size:13px}.vc-row .ic{width:14px;height:14px}.vc-body{padding:14px 12px 12px}.vc-btn{letter-spacing:.08em;font-size:12px}.vc-btn:not(.vc-btn--primary){font-size:9.5px;letter-spacing:.02em}.vc-role{font-size:13.5px}}
@media (min-width:390px) and (max-width:559px){.vc-row .v{font-size:15.5px}}
@media (min-width:410px) and (max-width:559px){.vc-row .v{font-size:16px}}
@media (min-height:720px) and (max-width:559px){.vc-body{padding-top:22px}.vc-logo-wrap{width:66px;height:66px}.vc-list{margin-top:22px}.vc-actions{padding-top:18px}.vc-btn{min-height:48px}.vc-btn--primary{min-height:54px}}
@media (max-height:610px){.vc-logo-wrap{width:50px;height:50px}.vc-body{padding-top:14px}.vc-btn{min-height:42px}.vc-btn--primary{min-height:46px}}
/* 08/12/2026 20:00 (v1.3.2): su telefoni bassi le righe si compattano, cosi' i caratteri piu' grandi restano in una schermata. */
@media (max-height:610px) and (max-width:559px){.vc-row{padding-top:clamp(3px,.75svh,14px);padding-bottom:clamp(3px,.75svh,14px)}.vc-list{margin-top:8px}.vc-actions{padding-top:10px}}
@media (min-width:560px){.vc{align-items:center;justify-content:center;padding:28px}.vc-win{flex:none;max-width:480px}.vc-body{padding:26px 26px 24px}.vc-row{padding:13px 2px}.vc-row .v{font-size:16px}.vc-list{margin-top:22px}.vc-actions{padding-top:22px}}
@media (min-width:920px){.vc-win{max-width:940px}.vc-body{display:grid;grid-template-columns:.9fr 1.1fr;grid-template-rows:auto 1fr;column-gap:48px;padding:40px}.vc-id{grid-column:1;grid-row:1;flex-direction:column;align-items:flex-start;gap:22px}.vc-logo-wrap{width:92px;height:92px}.vc h1{font-size:46px}.vc-eyebrow{font-size:12.5px;margin-bottom:10px}.vc-role{font-size:17px;margin-top:12px}.vc-list{grid-column:2;grid-row:1/3;margin-top:0;align-self:center}.vc-row{padding:15px 4px}.vc-row .k{width:112px;font-size:13px}.vc-row .v{font-size:16.5px}.vc-actions{grid-column:1;grid-row:2;align-self:end;margin-top:0;padding-top:34px}.vc-btn{min-height:48px}.vc-btn--primary{min-height:54px}}
@media (prefers-reduced-motion:no-preference){.vc-win{animation:vcIn .5s ease both}.vc-list li{animation:vcIn .45s ease both;animation-delay:calc(var(--i)*45ms + 120ms)}@keyframes vcIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}}
</style>
</head>
<body>
<main class="vc" id="vc" data-p="<?php echo esc_attr( $payload ); ?>">
	<div class="vc-win">
		<div class="vc-body">
			<header class="vc-id">
				<?php if ( $logo ) : ?>
				<div class="vc-logo-wrap"><span class="vc-logo" role="img" aria-label="<?php echo esc_attr( 'Logo ' . $d['org'] ); ?>" style="--logo:url('<?php echo esc_url( $logo ); ?>')"></span></div>
				<?php endif; ?>
				<div>
					<span class="vc-eyebrow">// vCard</span>
					<h1><?php echo esc_html( $d['first'] ); ?> <span><?php echo esc_html( $d['last'] ); ?>.</span></h1>
					<p class="vc-role"><b><?php echo esc_html( $d['title'] ); ?></b> · <?php echo esc_html( $d['org'] ); ?></p>
				</div>
			</header>
			<ul class="vc-list">
				<li style="--i:0"><a class="vc-row" href="#" data-h="wa" target="_blank" rel="noopener noreferrer" aria-label="Scrivi su WhatsApp"><span class="k">tel:</span><span class="v" data-t="tl">+39 &middot;&middot;&middot; &middot;&middot;&middot; &middot;&middot;&middot;&middot;</span><svg class="ic wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.400-4.200A8 8 0 1 1 8.300 18.800z"/><path d="M9 10.500h6M9 13.500h3.500"/></svg></a></li>
				<li style="--i:1"><a class="vc-row" href="#" data-h="e1"><span class="k">email:</span><span class="v" data-t="e1">consulting [at] zaramella.com</span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:2"><a class="vc-row" href="#" data-h="e2"><span class="k">personale:</span><span class="v" data-t="e2">natale [at] zaramella.com</span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:3"><a class="vc-row" href="<?php echo esc_url( $d['web'] ); ?>"><span class="k">web:</span><span class="v"><?php echo esc_html( $d['web_label'] ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:4"><a class="vc-row" href="<?php echo esc_url( $d['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer"><span class="k">linkedin:</span><span class="v"><?php echo esc_html( $d['linkedin_label'] ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:5"><a class="vc-row" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Apri l'indirizzo sulla mappa"><span class="k">sede:</span><span class="v"><?php echo esc_html( $address ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:6"><button type="button" class="vc-row" data-copy="<?php echo esc_attr( $d['vat'] ); ?>" aria-label="Copia la partita IVA"><span class="k">p.iva:</span><span class="v"><?php echo esc_html( $d['vat'] ); ?></span><span class="tag" aria-live="polite">copiata</span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="1"/><path d="M5 15V5a1 1 0 0 1 1-1h10"/></svg></button></li>
			</ul>
			<noscript><p class="vc-noscript">// attiva JavaScript per vedere telefono ed email</p></noscript>
			<div class="vc-actions<?php echo $qr ? ' vc-actions--4' : ''; ?>">
				<a class="vc-btn vc-btn--primary" href="#" data-h="d"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="8" r="3.5"/><path d="M3.500 20c.6-3.500 3.200-5.500 6.500-5.500 1.300 0 2.500.3 3.500.9M18 14v6M15 17h6"/></svg>Salva in rubrica</a>
				<a class="vc-btn" href="#" data-h="tel"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.500 3.500h3l1.500 4-2 1.500a11 11 0 0 0 6 6l1.500-2 4 1.500v3a1.500 1.500 0 0 1-1.600 1.500C10.500 18.300 5.700 13.500 5 5.100a1.500 1.500 0 0 1 1.500-1.600z"/></svg>Chiama</a>
				<a class="vc-btn vc-btn--wa" href="#" data-h="wa" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.400-4.200A8 8 0 1 1 8.300 18.800z"/><path d="M9 10.500h6M9 13.500h3.500"/></svg>WhatsApp</a>
				<a class="vc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Vai al sito zaramella.com"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.500"/><path d="M3.500 12h17M12 3.500c2.600 2.400 3.900 5.200 3.900 8.500s-1.300 6.100-3.900 8.500c-2.600-2.400-3.900-5.200-3.900-8.500s1.300-6.100 3.900-8.500z"/></svg>WWW</a>
				<?php if ( $qr ) : ?>
				<button type="button" class="vc-btn" id="vc-qr-open" aria-haspopup="dialog" aria-controls="vc-qr"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h2.500v2.500H14zM20 14v6h-6M17.500 17.500h.01"/></svg>QR</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php if ( $qr ) : ?>
	<div class="vc-qr" id="vc-qr" role="dialog" aria-modal="true" aria-label="QR code del biglietto da visita" hidden>
		<img src="<?php echo esc_url( $qr ); ?>" alt="QR code che porta a zaramella.com/vcard" width="815" height="815" decoding="async">
		<button type="button" class="vc-qr-x" id="vc-qr-close" aria-label="Chiudi il QR code">&times;</button>
	</div>
	<?php endif; ?>
</main>
<script>
(function(){
	var el=document.getElementById('vc'),D;
	try{D=JSON.parse(atob(el.getAttribute('data-p')));}catch(e){return;}
	var H={wa:'https://wa.me/'+D.t.replace(/\D/g,''),tel:'tel:'+D.t,e1:'mailto:'+D.e1,e2:'mailto:'+D.e2,d:D.d};
	var T={tl:D.tl,e1:D.e1,e2:D.e2};
	document.querySelectorAll('[data-h]').forEach(function(a){var k=a.getAttribute('data-h');if(H[k]){a.setAttribute('href',H[k]);}});
	document.querySelectorAll('[data-t]').forEach(function(s){var k=s.getAttribute('data-t');if(T[k]){s.textContent=T[k];}});
	var Q=document.getElementById('vc-qr'),QO=document.getElementById('vc-qr-open');
	if(Q&&QO){
		var qClose=function(){Q.hidden=true;QO.focus();};
		QO.addEventListener('click',function(){Q.hidden=false;document.getElementById('vc-qr-close').focus();});
		Q.addEventListener('click',qClose);
		document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!Q.hidden){qClose();}});
	}
	document.querySelectorAll('[data-copy]').forEach(function(b){
		b.addEventListener('click',function(){
			var v=b.getAttribute('data-copy');
			function done(){b.classList.add('is-copied');setTimeout(function(){b.classList.remove('is-copied');},1600);}
			if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(v).then(done,function(){});}
		});
	});
})();
</script>
</body>
</html>
	<?php
}
