<?php
/**
 * Zaramella Core — blocchi dell'editor.
 *
 * Sono blocchi dinamici: l'HTML lo produce il server (funzioni zc_render_*),
 * quindi nel contenuto della pagina resta solo una riga di commento con le
 * opzioni. Niente <svg>, <style> o <script> nelle pagine.
 *
 * Ogni blocco e' descritto da zc_block_definitions(): titolo, campi e valori
 * iniziali. Lo script assets/js/blocks.js costruisce da li' i pannelli
 * dell'editor, senza passaggi di compilazione.
 *
 * Tipi di campo: text, textarea, number, toggle, select (con "options"),
 * list (con "fields": un elenco ripetibile di voci).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_block_definitions() {
	static $defs = null;
	if ( null !== $defs ) {
		return $defs;
	}
	$icon_options = array_merge( array( '' => '— nessuna —' ), array_combine( array_keys( zc_icons() ), array_keys( zc_icons() ) ) );

	$defs = array(
		'icon' => array(
			'title'       => 'Icona',
			'description' => 'Un\'icona lineare scelta per nome: quelle del sito e i file SVG della libreria media.',
			'dashicon'    => 'star-empty',
			'fields'      => array(
				'name' => array( 'type' => 'select', 'label' => 'Icona', 'default' => 'shield', 'options' => $icon_options ),
				'size' => array( 'type' => 'number', 'label' => 'Dimensione (px)', 'default' => 24 ),
			),
		),
		'art' => array(
			'title'       => 'Illustrazione',
			'description' => 'Un\'illustrazione del sito o un file SVG della libreria media, scelta per nome.',
			'dashicon'    => 'format-image',
			'fields'      => array(
				'name' => array( 'type' => 'select', 'label' => 'Illustrazione', 'default' => 'ownership', 'options' => zc_arts() ),
				'size' => array( 'type' => 'number', 'label' => 'Dimensione (px, 0 = automatica)', 'default' => 0 ),
			),
		),
		'scheda' => array(
			'title'       => 'Scheda prodotto',
			'description' => 'Dichiara che la pagina è un prodotto e ne fissa i dati per gli elenchi. Non mostra nulla ai visitatori. Al salvataggio i dati passano alla scheda della pagina.',
			'dashicon'    => 'id',
			'fields'      => array(
				'name'  => array( 'type' => 'text', 'label' => 'Nome breve (vuoto: titolo della pagina)', 'default' => '' ),
				'label' => array( 'type' => 'text', 'label' => 'Etichetta', 'default' => '' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Descrizione breve', 'default' => '' ),
				'icon'  => array( 'type' => 'select', 'label' => 'Icona', 'default' => 'box', 'options' => $icon_options ),
				'home'  => array( 'type' => 'toggle', 'label' => 'In evidenza in home', 'default' => false ),
				'order' => array( 'type' => 'number', 'label' => 'Ordine (i numeri bassi vengono prima)', 'default' => 0 ),
			),
		),
		'products' => array(
			'title'       => 'Elenco prodotti',
			'description' => 'Le pagine con la scheda prodotto attiva. Si aggiorna da solo.',
			'dashicon'    => 'grid-view',
			'fields'      => array(
				'layout'    => array( 'type' => 'select', 'label' => 'Aspetto', 'default' => 'cards', 'options' => array( 'cards' => 'Card (home)', 'index' => 'Card grandi numerate (pagina indice)', 'list' => 'Elenco di link (footer)' ) ),
				'featured'  => array( 'type' => 'toggle', 'label' => 'Solo i prodotti in evidenza', 'default' => false ),
				'allCard'   => array( 'type' => 'toggle', 'label' => 'Aggiungi il box «Tutti i prodotti»', 'default' => false ),
				'allTitle'  => array( 'type' => 'text', 'label' => 'Titolo del box', 'default' => 'Tutti i prodotti' ),
				'allMore'   => array( 'type' => 'text', 'label' => 'Invito del box', 'default' => 'Vedi tutti' ),
				'moreLabel' => array( 'type' => 'text', 'label' => 'Invito delle card', 'default' => 'Scopri' ),
			),
		),
		'workflow' => array(
			'title'       => 'Workflow a fasi',
			'description' => 'Riga dei cerchi e timeline animata. Le fasi si aggiungono e si tolgono dal pannello laterale.',
			'dashicon'    => 'editor-ol',
			'fields'      => array(
				'overview' => array( 'type' => 'text', 'label' => 'Riga sopra i cerchi', 'default' => '// Overview — 5 fasi · 1 obiettivo' ),
				'rail'     => array( 'type' => 'toggle', 'label' => 'Mostra la riga dei cerchi', 'default' => true ),
				'phases'   => array(
					'type'    => 'list',
					'label'   => 'Fasi',
					'item'    => 'Fase',
					'default' => array(),
					'fields'  => array(
						'phase' => array( 'type' => 'text', 'label' => 'Etichetta', 'default' => '' ),
						'title' => array( 'type' => 'text', 'label' => 'Titolo', 'default' => '' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Descrizione', 'default' => '' ),
						'tag'   => array( 'type' => 'text', 'label' => 'Frase breve', 'default' => '' ),
						'icon'  => array( 'type' => 'select', 'label' => 'Icona', 'default' => 'box', 'options' => $icon_options ),
					),
				),
			),
		),
		'ai-panel' => array(
			'title'       => 'Pannello metriche AI',
			'description' => 'Il riquadro con percentuale e contatore animati.',
			'dashicon'    => 'chart-line',
			'fields'      => array(
				'tag'    => array( 'type' => 'text', 'label' => 'Etichetta in alto', 'default' => 'AI-ENGINE' ),
				'live'   => array( 'type' => 'text', 'label' => 'Etichetta dello stato', 'default' => 'LIVE' ),
				'label1' => array( 'type' => 'text', 'label' => 'Prima metrica: titolo', 'default' => '// Velocità di esecuzione' ),
				'sub1'   => array( 'type' => 'text', 'label' => 'Prima metrica: nota', 'default' => '// Codice generato da tool AI' ),
				'pmin'   => array( 'type' => 'number', 'label' => 'Percentuale minima', 'default' => 89 ),
				'pmax'   => array( 'type' => 'number', 'label' => 'Percentuale massima', 'default' => 97 ),
				'label2' => array( 'type' => 'text', 'label' => 'Seconda metrica: titolo', 'default' => '// Linee generate quest\'anno' ),
				'sub2'   => array( 'type' => 'text', 'label' => 'Seconda metrica: nota', 'default' => '// Media per sviluppatore in azienda' ),
				'capmin' => array( 'type' => 'number', 'label' => 'Totale annuo minimo', 'default' => 1999000 ),
				'capmax' => array( 'type' => 'number', 'label' => 'Totale annuo massimo', 'default' => 2100000 ),
			),
		),
		'company' => array(
			'title'       => 'Dati aziendali',
			'description' => 'Ragione sociale, email, partita IVA e stato, presi da Impostazioni > Zaramella.',
			'dashicon'    => 'id',
			'fields'      => array(
				'labelName'   => array( 'type' => 'text', 'label' => 'Etichetta ragione sociale', 'default' => 'ragione sociale:' ),
				'labelEmail'  => array( 'type' => 'text', 'label' => 'Etichetta email', 'default' => 'email:' ),
				'labelVat'    => array( 'type' => 'text', 'label' => 'Etichetta partita IVA', 'default' => 'p.iva:' ),
				'labelStatus' => array( 'type' => 'text', 'label' => 'Etichetta stato', 'default' => 'status:' ),
			),
		),
		'whatsapp' => array(
			'title'       => 'Box WhatsApp',
			'description' => 'Invito a scrivere su WhatsApp. Il numero sta in Impostazioni > Zaramella.',
			'dashicon'    => 'format-chat',
			'fields'      => array(
				'title'  => array( 'type' => 'text', 'label' => 'Titolo', 'default' => 'Preferisci scrivere subito?' ),
				'text'   => array( 'type' => 'text', 'label' => 'Testo', 'default' => 'Chatta con noi su WhatsApp, risposta rapida.' ),
				'button' => array( 'type' => 'text', 'label' => 'Pulsante', 'default' => 'Apri Chat' ),
			),
		),
		'contact-form' => array(
			'title'       => 'Modulo di contatto',
			'description' => 'Modulo con nome, email e richiesta. Arriva all\'email di amministrazione del sito.',
			'dashicon'    => 'email',
			'fields'      => array(
				'bar'       => array( 'type' => 'text', 'label' => 'Barra del titolo', 'default' => 'ZARAMELLA@CONSULTING:~$ DESCRIBE_NEED.SH' ),
				'lName'     => array( 'type' => 'text', 'label' => 'Etichetta nome', 'default' => 'Nome:' ),
				'lEmail'    => array( 'type' => 'text', 'label' => 'Etichetta email', 'default' => 'Email:' ),
				'pEmail'    => array( 'type' => 'text', 'label' => 'Esempio email', 'default' => 'mario@azienda.it' ),
				'lNeed'     => array( 'type' => 'text', 'label' => 'Etichetta richiesta', 'default' => 'Descrivi_Bisogno:' ),
				'pNeed'     => array( 'type' => 'text', 'label' => 'Esempio richiesta', 'default' => '// es: abbiamo bisogno di gestire gli ordini di produzione...' ),
				'lVerify'   => array( 'type' => 'text', 'label' => 'Domanda di verifica', 'default' => 'Verifica: quanto fa' ),
				'button'    => array( 'type' => 'text', 'label' => 'Pulsante', 'default' => 'Esegui · Invia Richiesta →' ),
			),
		),
		'menu' => array(
			'title'       => 'Menu del sito',
			'description' => 'Un menu di Aspetto > Menu: testata con pulsante mobile, oppure elenco di link.',
			'dashicon'    => 'menu',
			'fields'      => array(
				'location' => array( 'type' => 'select', 'label' => 'Posizione del menu', 'default' => 'primary', 'options' => array( 'primary' => 'Menu principale', 'footer' => 'Menu del footer', 'mobile' => 'Barra mobile' ) ),
				'variant'  => array( 'type' => 'select', 'label' => 'Aspetto', 'default' => 'header', 'options' => array( 'header' => 'Testata (con pulsante su mobile)', 'list' => 'Elenco di link' ) ),
				'toggle'   => array( 'type' => 'text', 'label' => 'Testo del pulsante mobile', 'default' => 'Index' ),
				'home'     => array( 'type' => 'toggle', 'label' => 'Nell\'elenco, aggiungi «Home» all\'inizio', 'default' => false ),
			),
		),
		'mobile-bar' => array(
			'title'       => 'Barra mobile',
			'description' => 'Barra fissa in fondo allo schermo sui telefoni, con le voci del menu «Barra mobile».',
			'dashicon'    => 'smartphone',
			'fields'      => array(),
		),
		'site-status' => array(
			'title'       => 'Stato del sistema',
			'description' => 'Orologio, tempo di permanenza e stato, in stile terminale.',
			'dashicon'    => 'clock',
			'fields'      => array(
				'lTime'   => array( 'type' => 'text', 'label' => 'Etichetta ora', 'default' => 'Server Time' ),
				'lUptime' => array( 'type' => 'text', 'label' => 'Etichetta durata', 'default' => 'Uptime' ),
				'lState'  => array( 'type' => 'text', 'label' => 'Etichetta stato', 'default' => 'State' ),
				'state'   => array( 'type' => 'text', 'label' => 'Stato', 'default' => 'Operational' ),
			),
		),
		'copyright' => array(
			'title'       => 'Copyright',
			'description' => 'Anno corrente, ragione sociale e partita IVA da Impostazioni > Zaramella.',
			'dashicon'    => 'admin-site',
			'fields'      => array(
				'upper' => array( 'type' => 'toggle', 'label' => 'Tutto maiuscolo', 'default' => true ),
			),
		),
		'modified-date' => array(
			'title'       => 'Data di aggiornamento',
			'description' => 'La data dell\'ultima modifica della pagina, con un testo davanti.',
			'dashicon'    => 'calendar-alt',
			'fields'      => array(
				'prefix' => array( 'type' => 'text', 'label' => 'Testo davanti alla data', 'default' => '// Ultimo aggiornamento:' ),
			),
		),
		'lang-switch' => array(
			'title'       => 'Selettore di lingua',
			'description' => 'Due bandiere che portano ai gruppi con ancora «it-content» ed «en-content» della stessa pagina.',
			'dashicon'    => 'translation',
			'fields'      => array(
				'it' => array( 'type' => 'text', 'label' => 'Etichetta italiano', 'default' => 'Italiano' ),
				'en' => array( 'type' => 'text', 'label' => 'Etichetta inglese', 'default' => 'English' ),
			),
		),
	);
	return $defs;
}

/** Schema degli attributi di un blocco, dal suo elenco di campi. */
function zc_block_attributes( $fields ) {
	$map  = array( 'text' => 'string', 'textarea' => 'string', 'select' => 'string', 'number' => 'number', 'toggle' => 'boolean', 'list' => 'array' );
	$atts = array();
	foreach ( $fields as $key => $field ) {
		$atts[ $key ] = array( 'type' => $map[ $field['type'] ], 'default' => $field['default'] );
	}
	return $atts;
}

function zc_register_blocks() {
	foreach ( zc_block_definitions() as $slug => $def ) {
		register_block_type( 'zaramella/' . $slug, array(
			'api_version'     => 3,
			'title'           => $def['title'],
			'description'     => $def['description'],
			'category'        => 'zaramella',
			'attributes'      => zc_block_attributes( $def['fields'] ),
			'supports'        => array( 'html' => false, 'anchor' => true, 'customClassName' => true ),
			'render_callback' => 'zc_render_' . str_replace( '-', '_', $slug ),
			'editor_script_handles' => array( 'zc-blocks-editor' ),
		) );
	}
}

function zc_blocks_init() {
	wp_register_script( 'zc-blocks-editor', ZC_URL . 'assets/js/blocks.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), ZC_VERSION, true );
	$defs = array();
	foreach ( zc_block_definitions() as $slug => $def ) {
		$defs[ $slug ] = $def;
	}
	wp_localize_script( 'zc-blocks-editor', 'ZC_BLOCKS', array( 'blocks' => $defs ) );
	zc_register_blocks();
}
add_action( 'init', 'zc_blocks_init' );

add_filter( 'block_categories_all', function ( $categories ) {
	array_unshift( $categories, array( 'slug' => 'zaramella', 'title' => 'Zaramella' ) );
	return $categories;
} );

/** Attributi del contenitore di un blocco (classi, ancora, allineamento). */
function zc_wrap( $class, $extra = array() ) {
	$extra['class'] = $class;
	if ( function_exists( 'get_block_wrapper_attributes' ) && class_exists( 'WP_Block_Supports' ) && WP_Block_Supports::$block_to_render ) {
		return get_block_wrapper_attributes( $extra );
	}
	$html = '';
	foreach ( $extra as $k => $v ) {
		$html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
	}
	return trim( $html );
}

function zc_a( $atts, $key, $slug ) {
	$defs = zc_block_definitions();
	if ( isset( $atts[ $key ] ) ) {
		return $atts[ $key ];
	}
	return isset( $defs[ $slug ]['fields'][ $key ] ) ? $defs[ $slug ]['fields'][ $key ]['default'] : '';
}

/* -------------------------------------------------------------------------
 * Funzioni di resa
 * ---------------------------------------------------------------------- */

function zc_render_icon( $atts ) {
	$svg = zc_icon_svg( zc_a( $atts, 'name', 'icon' ), (int) zc_a( $atts, 'size', 'icon' ) );
	if ( '' === $svg ) {
		return '';
	}
	return '<span ' . zc_wrap( 'zc-icon' ) . '>' . $svg . '</span>';
}

function zc_render_art( $atts ) {
	$svg = zc_art_svg( zc_a( $atts, 'name', 'art' ), (int) zc_a( $atts, 'size', 'art' ) );
	if ( '' === $svg ) {
		return '';
	}
	return '<div ' . zc_wrap( 'zc-art zc-art--' . sanitize_html_class( zc_a( $atts, 'name', 'art' ) ) ) . '>' . $svg . '</div>';
}

function zc_render_scheda( $atts ) {
	if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return '';
	}
	$icon = zc_icon_svg( zc_a( $atts, 'icon', 'scheda' ), 22 );
	return '<p ' . zc_wrap( 'zc-scheda-preview' ) . '>' . $icon . ' <strong>Scheda prodotto</strong> · ' . esc_html( zc_a( $atts, 'name', 'scheda' ) ) . ' · ' . esc_html( zc_a( $atts, 'label', 'scheda' ) ) . '<br><small>' . esc_html( zc_a( $atts, 'text', 'scheda' ) ) . '</small></p>';
}

function zc_render_products( $atts ) {
	$all      = zc_products();
	$layout   = zc_a( $atts, 'layout', 'products' );
	$featured = (bool) zc_a( $atts, 'featured', 'products' );
	$more     = zc_a( $atts, 'moreLabel', 'products' );
	$list     = $all;
	if ( $featured ) {
		$list = array_values( array_filter( $all, function ( $p ) {
			return $p['home'];
		} ) );
	}
	if ( ! $list && ! $all ) {
		return is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? '<p ' . zc_wrap( 'zc-empty' ) . '>Nessun prodotto: attiva la «Scheda prodotto» nelle pagine dei prodotti.</p>' : '';
	}
	$ico = function ( $p, $size = 22 ) {
		$svg = zc_icon_svg( $p['icon'], $size );
		return '' !== $svg ? $svg : zc_icon_svg( 'box', $size );
	};

	if ( 'list' === $layout ) {
		$html = '<ul ' . zc_wrap( 'zc-products-list' ) . '>';
		foreach ( $list as $p ) {
			$html .= '<li><a href="' . esc_url( $p['url'] ) . '">' . esc_html( $p['name'] ) . '</a></li>';
		}
		return $html . '</ul>';
	}

	if ( 'index' === $layout ) {
		$html = '<div ' . zc_wrap( 'prod-index__grid' ) . '>';
		foreach ( $list as $i => $p ) {
			$html .= '<div class="reveal" style="transition-delay:' . esc_attr( ( $i % 2 ) * 0.08 ) . 's">'
				. '<a class="prod-index__card" href="' . esc_url( $p['url'] ) . '">'
				. '<span class="prod-index__num" aria-hidden="true">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</span>'
				. '<span class="prod-index__ico">' . $ico( $p, 26 ) . '</span>'
				. '<span class="prod-index__body">'
				. '<span class="prod-index__label">' . esc_html( $p['label'] ) . '</span>'
				. '<h2>' . esc_html( $p['name'] ) . '</h2>'
				. '<p>' . esc_html( $p['text'] ) . '</p>'
				. '<span class="prod-index__more">' . esc_html( $more ) . '</span>'
				. '</span></a></div>';
		}
		return $html . '</div>';
	}

	$html = '<div ' . zc_wrap( 'home-prod reveal' ) . '>';
	foreach ( $list as $p ) {
		$html .= '<a class="home-prod__card" href="' . esc_url( $p['url'] ) . '">'
			. '<span class="home-prod__ico">' . $ico( $p ) . '</span>'
			. '<span class="home-prod__label">' . esc_html( $p['label'] ) . '</span>'
			. '<h3>' . esc_html( $p['name'] ) . '</h3>'
			. '<p>' . esc_html( $p['text'] ) . '</p>'
			. '<span class="home-prod__more">' . esc_html( $more ) . '</span>'
			. '</a>';
	}
	$index = zc_products_index_url();
	if ( zc_a( $atts, 'allCard', 'products' ) && $index ) {
		$others = array();
		foreach ( $all as $p ) {
			if ( ! $featured || ! $p['home'] ) {
				$others[] = $p['name'];
			}
		}
		$count = count( $all );
		$text  = ( $featured && $others ) ? 'Ci sono anche ' . zc_join_names( $others ) . ': l\'elenco completo in una pagina.' : 'L\'elenco completo in una pagina.';
		$html .= '<a class="home-prod__card home-prod__card--all" href="' . esc_url( $index ) . '">'
			. '<span class="home-prod__all-main">'
			. '<span class="home-prod__ico">' . zc_icon_svg( 'nav-prodotti', 22 ) . '</span>'
			. '<span class="home-prod__label">Indice · ' . esc_html( $count ) . ' prodotti</span>'
			. '<h3>' . esc_html( zc_a( $atts, 'allTitle', 'products' ) ) . '</h3>'
			. '<p>' . esc_html( $text ) . '</p>'
			. '<span class="home-prod__more">' . esc_html( zc_a( $atts, 'allMore', 'products' ) ) . '</span>'
			. '</span>'
			. '<span class="home-prod__all-num" aria-hidden="true">' . esc_html( sprintf( '%02d', $count ) ) . '</span>'
			. '</a>';
	}
	return $html . '</div>';
}

function zc_render_workflow( $atts ) {
	$phases = zc_a( $atts, 'phases', 'workflow' );
	if ( ! is_array( $phases ) || ! $phases ) {
		return is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? '<p ' . zc_wrap( 'zc-empty' ) . '>Aggiungi le fasi dal pannello laterale.</p>' : '';
	}
	$html = '<div ' . zc_wrap( 'zc-workflow' ) . '>';
	$over = trim( (string) zc_a( $atts, 'overview', 'workflow' ) );
	if ( zc_a( $atts, 'rail', 'workflow' ) ) {
		if ( '' !== $over ) {
			$html .= '<div class="eyebrow muted reveal">' . esc_html( $over ) . '</div>';
		}
		$html .= '<div class="overview-rail reveal" id="zs-overview-rail"><div class="rail-line-bg"></div><div class="rail-line-fill" id="zs-rail-fill"></div><div class="rail-dot" id="zs-rail-dot"></div>';
		foreach ( $phases as $i => $p ) {
			$html .= '<div class="overview-step"><div class="num-circle">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</div>'
				. '<h4>' . esc_html( isset( $p['title'] ) ? $p['title'] : '' ) . '</h4>'
				. '<p>' . esc_html( isset( $p['tag'] ) ? $p['tag'] : '' ) . '</p></div>';
		}
		$html .= '</div>';
	}
	$html .= '<div class="timeline" id="zs-timeline"><div class="timeline-line-bg"></div><div class="timeline-line-fill" id="zs-timeline-fill"></div><div class="timeline-dot" id="zs-timeline-dot"></div>';
	foreach ( $phases as $p ) {
		$p     = wp_parse_args( (array) $p, array( 'phase' => '', 'title' => '', 'text' => '', 'tag' => '', 'icon' => 'box' ) );
		$html .= '<div class="timeline-item reveal">'
			. '<div class="timeline-phase">' . esc_html( $p['phase'] ) . '</div>'
			. '<div class="timeline-grid"><div class="timeline-title-row">'
			. '<span class="timeline-icon">' . zc_icon_svg( $p['icon'], 24 ) . '</span>'
			. '<h3>' . esc_html( $p['title'] ) . '</h3></div>'
			. '<div><p>' . esc_html( $p['text'] ) . '</p>'
			. ( '' !== $p['tag'] ? '<span class="timeline-tag">' . esc_html( mb_strtoupper( $p['tag'] ) ) . '</span>' : '' )
			. '</div></div></div>';
	}
	return $html . '</div></div>';
}

function zc_render_ai_panel( $atts ) {
	$g = function ( $k ) use ( $atts ) {
		return zc_a( $atts, $k, 'ai-panel' );
	};
	$data = array(
		'data-pmin'   => (int) $g( 'pmin' ),
		'data-pmax'   => (int) $g( 'pmax' ),
		'data-capmin' => (int) $g( 'capmin' ),
		'data-capmax' => (int) $g( 'capmax' ),
	);
	return '<div ' . zc_wrap( 'ai-panel reveal', $data ) . '>'
		. '<div class="row-top"><span class="tag">' . esc_html( $g( 'tag' ) ) . '</span><span class="live"><span class="blip"></span> ' . esc_html( $g( 'live' ) ) . '</span></div>'
		. '<div class="metric-block"><div class="metric-label">' . esc_html( $g( 'label1' ) ) . '</div>'
		. '<div class="metric-value metric-value-sm"><span id="zs-ai-percent">—</span>%</div>'
		. '<div class="metric-sub">' . esc_html( $g( 'sub1' ) ) . '</div></div>'
		. '<div class="metric-block metric-block-secondary"><div class="metric-label">' . esc_html( $g( 'label2' ) ) . '</div>'
		. '<div class="metric-value metric-value-sm"><span id="zs-counter">0</span></div>'
		. '<div class="metric-sub">' . esc_html( $g( 'sub2' ) ) . '</div></div>'
		. '</div>';
}

function zc_render_company( $atts ) {
	$g = function ( $k ) use ( $atts ) {
		return zc_a( $atts, $k, 'company' );
	};
	$rows  = array();
	$name  = zc_opt( 'company_name' );
	$email = zc_opt( 'company_email' );
	$vat   = zc_opt( 'company_vat' );
	$stat  = zc_opt( 'company_status' );
	if ( '' !== $name ) {
		$rows[] = '<span class="k">' . esc_html( $g( 'labelName' ) ) . '</span> <span class="v">' . esc_html( $name ) . '</span>';
	}
	if ( '' !== $email ) {
		$rows[] = '<span class="k">' . esc_html( $g( 'labelEmail' ) ) . '</span> <span class="v"><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></span>';
	}
	if ( '' !== $vat ) {
		$rows[] = '<span class="k">' . esc_html( $g( 'labelVat' ) ) . '</span> <span class="v">' . esc_html( $vat ) . '</span>';
	}
	if ( '' !== $stat ) {
		$rows[] = '<span class="k">' . esc_html( $g( 'labelStatus' ) ) . '</span> <span class="status">' . esc_html( $stat ) . '</span>';
	}
	$html = '<div ' . zc_wrap( 'contact-terminal' ) . '>';
	foreach ( $rows as $row ) {
		$html .= '<div class="ln"><span class="prompt">$</span>' . $row . '</div>';
	}
	return $html . '</div>';
}

function zc_render_whatsapp( $atts ) {
	$url = zc_whatsapp_url();
	if ( '' === $url ) {
		return is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? '<p ' . zc_wrap( 'zc-empty' ) . '>Box WhatsApp: imposta il numero in Impostazioni > Zaramella.</p>' : '';
	}
	return '<div ' . zc_wrap( 'whatsapp-box' ) . '>'
		. '<span class="wa-icon">' . zc_art_svg( 'whatsapp', 24 ) . '</span>'
		. '<div class="wa-text"><strong>' . esc_html( zc_a( $atts, 'title', 'whatsapp' ) ) . '</strong><span>' . esc_html( zc_a( $atts, 'text', 'whatsapp' ) ) . '</span></div>'
		. '<a href="#" class="btn btn-primary" data-wa="' . esc_attr( base64_encode( $url ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( zc_a( $atts, 'button', 'whatsapp' ) ) . '</a>'
		. '</div>';
}

function zc_render_contact_form( $atts ) {
	$g = function ( $k ) use ( $atts ) {
		return zc_a( $atts, $k, 'contact-form' );
	};
	$m = zc_math_challenge();
	return '<div ' . zc_wrap( 'form-window' ) . '>'
		. '<div class="bar"><span class="dots"><i></i><i></i><i></i></span>' . esc_html( $g( 'bar' ) ) . '</div>'
		. '<form class="contact-form" id="zs-contact-form">'
		. '<div class="field hp-field"><label for="website">Non compilare</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>'
		. '<input type="hidden" name="form_ts" id="zs-form-ts" value="">'
		. '<input type="hidden" name="math_a" value="' . esc_attr( $m['a'] ) . '">'
		. '<input type="hidden" name="math_b" value="' . esc_attr( $m['b'] ) . '">'
		. '<input type="hidden" name="math_token" value="' . esc_attr( $m['token'] ) . '">'
		. '<div class="field"><label for="nome">' . esc_html( $g( 'lName' ) ) . '</label><input type="text" id="nome" name="nome" required></div>'
		. '<div class="field"><label for="email">' . esc_html( $g( 'lEmail' ) ) . '</label><input type="email" id="email" name="email" placeholder="' . esc_attr( $g( 'pEmail' ) ) . '" required></div>'
		. '<div class="field"><label for="bisogno">' . esc_html( $g( 'lNeed' ) ) . '</label><textarea id="bisogno" name="bisogno" placeholder="' . esc_attr( $g( 'pNeed' ) ) . '" required></textarea></div>'
		. '<div class="field"><label for="math_answer">' . esc_html( $g( 'lVerify' ) ) . ' ' . esc_html( $m['a'] ) . ' + ' . esc_html( $m['b'] ) . '?</label><input type="text" inputmode="numeric" autocomplete="off" id="math_answer" name="math_answer" required></div>'
		. '<button type="submit" class="btn btn-primary" id="zs-submit-btn">' . esc_html( $g( 'button' ) ) . '</button>'
		. '<div class="form-msg" id="zs-form-msg"></div>'
		. '</form></div>';
}

function zc_render_menu( $atts ) {
	$location = zc_a( $atts, 'location', 'menu' );
	$variant  = zc_a( $atts, 'variant', 'menu' );
	$items    = zc_menu_items( $location );
	$lis      = '';
	if ( 'list' === $variant && zc_a( $atts, 'home', 'menu' ) ) {
		$lis .= '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
	}
	foreach ( $items as $item ) {
		$lis .= '<li><a href="' . esc_url( $item['url'] ) . '"' . ( $item['target'] ? ' target="' . esc_attr( $item['target'] ) . '" rel="noopener"' : '' ) . '>' . esc_html( $item['title'] ) . '</a></li>';
	}
	if ( 'list' === $variant ) {
		return '<ul ' . zc_wrap( 'zc-menu-list' ) . '>' . $lis . '</ul>';
	}
	return '<div ' . zc_wrap( 'zc-menu-header' ) . '>'
		. '<nav class="main-nav" id="zs-main-nav" aria-label="Menu principale"><ul>' . $lis . '</ul></nav>'
		. '<div class="nav-right"><button class="menu-toggle" id="zs-menu-toggle" aria-expanded="false" aria-controls="zs-main-nav"><span class="bars"><i></i><i></i><i></i></span><span>' . esc_html( zc_a( $atts, 'toggle', 'menu' ) ) . '</span></button></div>'
		. '</div>';
}

function zc_render_mobile_bar( $atts ) {
	$items = zc_mobile_bar_items();
	if ( ! $items ) {
		return '';
	}
	$html = '<nav ' . zc_wrap( 'mobile-bar', array( 'id' => 'zs-mobile-bar', 'aria-label' => 'Sezioni del sito', 'style' => '--zc-bar-n:' . count( $items ) ) ) . '>';
	foreach ( $items as $item ) {
		$section = zc_menu_item_section( $item );
		$current = untrailingslashit( (string) strtok( $item['url'], '#' ) ) === untrailingslashit( (string) get_permalink() ) && false === strpos( $item['url'], '#' ) && is_singular();
		$html   .= '<a href="' . esc_url( $item['url'] ) . '" data-section="' . esc_attr( $section ) . '"'
			. ( $current ? ' class="is-active" aria-current="page"' : '' )
			. ( ! empty( $item['rel'] ) ? ' rel="' . esc_attr( $item['rel'] ) . '"' : '' )
			. '>' . zc_icon_svg( zc_menu_item_icon( $item ), 23 ) . '<span>' . esc_html( $item['title'] ) . '</span></a>';
	}
	return $html . '</nav>';
}

function zc_render_site_status( $atts ) {
	$g = function ( $k ) use ( $atts ) {
		return zc_a( $atts, $k, 'site-status' );
	};
	return '<div ' . zc_wrap( 'zc-site-status' ) . '>'
		. '<div class="status-row"><span>' . esc_html( $g( 'lTime' ) ) . '</span><span class="v mono" id="zs-clock">--:--:--</span></div>'
		. '<div class="status-row"><span>' . esc_html( $g( 'lUptime' ) ) . '</span><span class="v mono" id="zs-uptime">0s</span></div>'
		. '<div class="status-row"><span>' . esc_html( $g( 'lState' ) ) . '</span><span class="v ok mono">' . esc_html( $g( 'state' ) ) . '</span></div>'
		. '</div>';
}

function zc_render_copyright( $atts ) {
	$name = zc_opt( 'company_name' );
	if ( '' === $name ) {
		$name = get_bloginfo( 'name' );
	}
	$text = '© ' . date_i18n( 'Y' ) . ' ' . ( zc_a( $atts, 'upper', 'copyright' ) ? mb_strtoupper( $name ) : $name );
	$vat  = zc_opt( 'company_vat' );
	if ( '' !== $vat ) {
		$text .= ' — P.IVA ' . $vat;
	}
	return '<span ' . zc_wrap( 'zc-copyright' ) . '>' . esc_html( $text ) . '</span>';
}

function zc_render_lang_switch( $atts ) {
	return '<div ' . zc_wrap( 'lang-switch' ) . '>'
		. '<a href="#it-content" aria-label="Italiano">' . zc_art_svg( 'flag-it', 34 ) . '<span>' . esc_html( zc_a( $atts, 'it', 'lang-switch' ) ) . '</span></a>'
		. '<a href="#en-content" aria-label="English">' . zc_art_svg( 'flag-en', 34 ) . '<span>' . esc_html( zc_a( $atts, 'en', 'lang-switch' ) ) . '</span></a>'
		. '</div>';
}

function zc_render_modified_date( $atts ) {
	$date = get_the_modified_date( 'j F Y' );
	if ( ! $date ) {
		$date = date_i18n( 'j F Y' );
	}
	return '<p ' . zc_wrap( 'page-meta' ) . '>' . esc_html( trim( zc_a( $atts, 'prefix', 'modified-date' ) . ' ' . $date ) ) . '</p>';
}

/**
 * Pagine con doppia versione IT/EN: se il contenuto ha i due gruppi con
 * ancora «it-content» ed «en-content» e nessun selettore di lingua, il
 * selettore viene messo in testa da solo (come faceva il tema precedente).
 */
function zc_auto_lang_switch( $content ) {
	if ( zc_legacy_theme_active() || is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( false === strpos( $content, 'id="it-content"' ) || false === strpos( $content, 'id="en-content"' ) || false !== strpos( $content, 'lang-switch' ) ) {
		return $content;
	}
	return zc_render_lang_switch( array() ) . $content;
}
add_filter( 'the_content', 'zc_auto_lang_switch', 12 );
