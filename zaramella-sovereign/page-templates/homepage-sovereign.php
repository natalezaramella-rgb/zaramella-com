<?php
/**
 * Template Name: Homepage Sovereign
 *
 * Modello selezionabile per qualsiasi pagina (pannello "Attributi pagina").
 * I testi discorsivi (titoli, paragrafi) vengono letti dal contenuto della
 * pagina — modificabile con l'editor a blocchi standard — tramite le
 * funzioni in inc/content.php. Le etichette tecniche dei widget animati
 * (pannello AI, eyebrow "//...", dati di contatto) restano fisse nel tema.
 * Se un blocco previsto non è (ancora) presente nella pagina, viene usato
 * un testo di default, in modo che il sito non si rompa mai.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		// zs_page_blocks() usa $post->post_content già impostato da the_post().
		?>

<main id="main">

	<!-- ============ HERO ============ -->
	<section class="hero">
		<style>
		/* Su mobile meno spazio vuoto sopra il claim, così claim, sottotitolo e pulsanti stanno nella prima schermata (aggiunto 25/11/2026 10:13) */
		@media (max-width:620px){ .hero{ padding-top:104px; } .hero p.lede{ margin-top:18px; } .hero .btn-row{ margin-top:24px; } }
		</style>
		<div class="container hero-grid">
			<div>
				<span class="eyebrow"><span class="dot" style="width:6px;height:6px;border-radius:50%;background:var(--accent);display:inline-block;"></span> Zaramella Consulting SRL</span>
				<h1><?php echo wp_kses_post( zs_text( 'hero', 'heading', 0, 'Prototipo in giorni. <span class="accent">Proprietà per sempre.</span>', true ) ); ?></h1>
				<p class="lede"><?php echo esc_html( zs_text( 'hero', 'paragraph', 0, 'Consulenza IT che studia i processi, comprende le necessità software e sviluppa prodotti su misura. Strumenti di sviluppo con AI per un prodotto migliore e una velocità di esecuzione che il mercato tradizionale non può eguagliare.' ) ); ?></p>
				<div class="btn-row">
					<a href="#workflow" class="btn btn-ghost">Scopri il Workflow</a>
					<a href="#contatto" class="btn btn-primary">Avvia la Fase 01</a>
				</div>
			</div>

			<div class="ai-panel reveal">
				<div class="row-top">
					<span class="tag">AI-ENGINE</span>
					<span class="live"><span class="blip"></span> LIVE</span>
				</div>

				<div class="metric-block">
					<div class="metric-label">// Velocità di esecuzione</div>
					<div class="metric-value metric-value-sm"><span id="zs-ai-percent">—</span>%</div>
					<div class="metric-sub">// Codice generato da tool AI</div>
				</div>

				<div class="metric-block metric-block-secondary">
					<div class="metric-label">// Linee generate quest'anno</div>
					<div class="metric-value metric-value-sm"><span id="zs-counter">0</span></div>
					<div class="metric-sub">// Media per sviluppatore in azienda</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============ WORKFLOW ============ -->
	<section class="section" id="workflow">
		<div class="container">
			<?php
			$wf_intro = zs_group_fields( 'workflow-intro', true );
			?>
			<div class="section-grid-head reveal">
				<div>
					<span class="eyebrow">// Focus Principale</span>
					<h2><?php echo wp_kses_post( zs_text( 'workflow-intro', 'heading', 0, 'Il flusso di lavoro, <span class="accent">trasparente.</span>', true ) ); ?></h2>
				</div>
				<p class="lede"><?php echo esc_html( zs_text( 'workflow-intro', 'paragraph', 0, "Cinque fasi. Nessuna opacità. Dall'ascolto alla consegna del codice sorgente, ogni passo è progettato per dimostrare valore prima di chiederlo." ) ); ?></p>
			</div>

			<div class="eyebrow muted reveal">// Overview — 5 fasi · 1 obiettivo</div>

			<?php
			// Dati di default (icona + numero + testi) per le 5 fasi. I testi
			// discorsivi vengono sovrascritti da quanto scritto nella pagina,
			// se presente, tramite zs_group_fields( 'workflow-phase-N' ).
			$phase_defaults = array(
				array(
					'icon'  => 'ear',
					'phase' => 'Fase 01 · The Acoustic Phase',
					'title' => 'Ascolto',
					'text'  => 'Ascoltiamo le esigenze del cliente. Studiamo i processi ed estraiamo la logica dai tuoi bisogni reali, prima di scrivere una sola riga di codice.',
					'tag'   => 'Estraiamo la logica dalle tue necessità.',
				),
				array(
					'icon'  => 'box',
					'phase' => 'Fase 02 · The Ghost Prototype',
					'title' => 'Modello Navigabile',
					'text'  => 'Prepariamo un modello navigabile del progetto software. Lo tocchi, lo provi, verifichi che copra le funzioni richieste — prima che esista il prodotto.',
					'tag'   => 'Vedi prima di costruire.',
				),
				array(
					'icon'  => 'scale',
					'phase' => 'Fase 03 · The Value Equilibrium',
					'title' => 'Preventivo a Valore',
					'text'  => 'Solo se il modello risponde alle esigenze e copre le funzioni richieste, facciamo un preventivo. Prezzo basato sulla validazione, nessuna sorpresa.',
					'tag'   => 'Validazione prima del prezzo.',
				),
				array(
					'icon'  => 'code',
					'phase' => 'Fase 04 · The Sovereign Handoff',
					'title' => 'Consegna & Codice',
					'text'  => 'Consegniamo il progetto ed anche il codice sorgente. Il cliente è proprietario del proprio software: proprietà intellettuale totale, senza vincoli.',
					'tag'   => 'Il codice è tuo. IP totale.',
				),
				array(
					'icon'  => 'wrench',
					'phase' => 'Fase 05 · The Perpetual Zero',
					'title' => 'Manutenzione su Richiesta',
					'text'  => 'Facciamo manutenzione su richiesta. Non ci sono costi di mantenimento, nessun canone nascosto. La manutenzione avviene alle tue condizioni.',
					'tag'   => 'Zero canoni. Ai tuoi termini.',
				),
			);

			// Risolve i testi effettivi (pagina o default) una sola volta,
			// così vengono riusati sia nella riga overview che nella timeline.
			$phases = array();
			foreach ( $phase_defaults as $i => $d ) {
				$anchor       = 'workflow-phase-' . ( $i + 1 );
				$fields       = zs_group_fields( $anchor );
				$phases[]     = array(
					'icon'  => $d['icon'],
					'phase' => isset( $fields['paragraphs'][0] ) && '' !== $fields['paragraphs'][0] ? $fields['paragraphs'][0] : $d['phase'],
					'title' => isset( $fields['headings'][0] ) && '' !== $fields['headings'][0] ? $fields['headings'][0] : $d['title'],
					'text'  => isset( $fields['paragraphs'][1] ) && '' !== $fields['paragraphs'][1] ? $fields['paragraphs'][1] : $d['text'],
					'tag'   => isset( $fields['paragraphs'][2] ) && '' !== $fields['paragraphs'][2] ? $fields['paragraphs'][2] : $d['tag'],
				);
			}
			?>

			<div class="overview-rail reveal" id="zs-overview-rail">
				<div class="rail-line-bg"></div>
				<div class="rail-line-fill" id="zs-rail-fill"></div>
				<div class="rail-dot" id="zs-rail-dot"></div>
				<?php foreach ( $phases as $i => $p ) : ?>
					<div class="overview-step">
						<div class="num-circle"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
						<h4><?php echo esc_html( $p['title'] ); ?></h4>
						<p><?php echo esc_html( $p['tag'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="timeline" id="zs-timeline">
				<div class="timeline-line-bg"></div>
				<div class="timeline-line-fill" id="zs-timeline-fill"></div>
				<div class="timeline-dot" id="zs-timeline-dot"></div>
				<?php foreach ( $phases as $p ) : ?>
					<div class="timeline-item reveal">
						<div class="timeline-phase"><?php echo esc_html( $p['phase'] ); ?></div>
						<div class="timeline-grid">
							<div class="timeline-title-row">
								<span class="timeline-icon"><?php zs_icon( $p['icon'] ); ?></span>
								<h3><?php echo esc_html( $p['title'] ); ?></h3>
							</div>
							<div>
								<p><?php echo esc_html( $p['text'] ); ?></p>
								<span class="timeline-tag"><?php echo esc_html( mb_strtoupper( $p['tag'] ) ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============ IL MESTIERE (ex Attivita'; spostata sopra i Servizi e ridotta a 4 card il 25/11/2026 09:44) ============ -->
	<section class="section" id="consulenza">
		<?php // Vecchia ancora #attivita, tenuta per i link già in giro (aggiunto 25/11/2026 10:41). ?>
		<span id="attivita" aria-hidden="true" style="position:absolute;top:0"></span>
		<style>
		/* 4 card su una riga (aggiunto 25/11/2026 09:44); sotto i 620px vale la colonna unica di style.css */
		@media (min-width:1101px){ #consulenza .activities-grid{ grid-template-columns:repeat(4,1fr); } }
		@media (min-width:621px) and (max-width:1100px){ #consulenza .activities-grid{ grid-template-columns:repeat(2,1fr); } }
		</style>
		<div class="container">
			<div class="section-grid-head reveal">
				<div>
					<span class="eyebrow">// Il Mestiere</span>
					<h2><?php echo esc_html( zs_text( 'activities-intro', 'heading', 0, 'Consulenti, prima che sviluppatori.' ) ); ?></h2>
				</div>
				<p class="lede"><?php echo esc_html( zs_text( 'activities-intro', 'paragraph', 0, "Veniamo dalla consulenza: IT management, evoluzione digitale, affiancamento alla direzione. Il software è arrivato dopo, come lo strumento più rapido per mettere in pratica quello che la consulenza individua." ) ); ?></p>
			</div>

			<div class="activities-grid reveal">
				<?php
				$activity_defaults = array(
					array( 'IT Management', 'Gestione strategica di server, gestionali, cloud, reti e macchinari connessi. Analizziamo le esigenze e le opportunità offerte dalle nuove tecnologie.', 'server' ),
					array( 'Digital Evolution', "Usiamo la tecnologia per ottimizzare i processi e rendere l'azienda più competitiva, produttiva e scalabile.", 'trend' ),
					array( 'Affiancamento Direzionale', 'Affianchiamo la direzione: traduciamo visione e obiettivi aziendali in scelte tecnologiche concrete, allineando strumenti e processi al risultato.', 'users' ),
					array( 'Cura del Progetto', "Seguiamo l'intero ciclo, dalla rilevazione delle criticità alla consegna, scegliendo i partner tecnologici più qualificati entro il budget disponibile.", 'clipboard' ),
				);
				foreach ( $activity_defaults as $i => $d ) :
					$anchor = 'activity-' . ( $i + 1 );
					$fields = zs_group_fields( $anchor );
					$title  = isset( $fields['headings'][0] ) && '' !== $fields['headings'][0] ? $fields['headings'][0] : $d[0];
					$text   = isset( $fields['paragraphs'][0] ) && '' !== $fields['paragraphs'][0] ? $fields['paragraphs'][0] : $d[1];
					?>
					<div class="activity-card">
						<span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<span class="icon"><?php zs_icon( $d[2], 26 ); ?></span>
						<h4><?php echo esc_html( $title ); ?></h4>
						<p><?php echo esc_html( $text ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============ LO STRUMENTO (ex Servizi; aggiornato 25/11/2026 09:44) ============ -->
	<section class="section" id="software">
		<?php // Vecchia ancora #servizi, tenuta per i link già in giro (aggiunto 25/11/2026 10:41). ?>
		<span id="servizi" aria-hidden="true" style="position:absolute;top:0"></span>
		<div class="container">
			<div class="section-grid-head reveal">
				<div>
					<span class="eyebrow">// Lo Strumento</span>
					<h2><?php echo esc_html( zs_text( 'services-intro', 'heading', 0, 'Software su misura, sviluppato con AI.' ) ); ?></h2>
				</div>
				<p class="lede"><?php echo esc_html( zs_text( 'services-intro', 'paragraph', 0, "Quando la soluzione è un software, lo costruiamo noi: su misura per i processi che abbiamo studiato, con l'intelligenza artificiale come moltiplicatore di qualità e velocità." ) ); ?></p>
			</div>

			<div class="services-grid reveal">
				<?php
				$service_defaults = array(
					array( 'PROCESS_MAPPING', 'Studio dei Processi', 'Comprendiamo le necessità software analizzando i processi aziendali reali, prima di proporre qualsiasi soluzione tecnologica.', 'process-mapping' ),
					array( 'BESPOKE_ARCHITECTURE', 'Dal Requisito al Prodotto', 'Trasformiamo i requisiti raccolti in software che copre le esigenze specifiche del cliente: niente soluzioni generiche riadattate.', 'bespoke' ),
					array( 'AI_AUGMENTED_DEV', 'Sviluppo con AI', 'Sfruttiamo al massimo strumenti di sviluppo con intelligenza artificiale che migliorano il prodotto e garantiscono velocità di esecuzione.', 'ai-dev' ),
					array( 'VELOCITY_ENGINE', 'Velocità di Esecuzione', "L'AI applicata al ciclo di sviluppo comprime i tempi senza sacrificare la qualità: prototipi navigabili in giorni, non mesi.", 'velocity' ),
				);
				foreach ( $service_defaults as $i => $d ) :
					$anchor = 'service-' . ( $i + 1 );
					$fields = zs_group_fields( $anchor );
					$label  = isset( $fields['paragraphs'][0] ) && '' !== $fields['paragraphs'][0] ? $fields['paragraphs'][0] : $d[0];
					$title  = isset( $fields['headings'][0] ) && '' !== $fields['headings'][0] ? $fields['headings'][0] : $d[1];
					$text   = isset( $fields['paragraphs'][1] ) && '' !== $fields['paragraphs'][1] ? $fields['paragraphs'][1] : $d[2];
					?>
					<div class="service-card">
						<span class="icon"><?php zs_service_art( $d[3], 56 ); ?></span>
						<span class="label"><?php echo esc_html( $label ); ?></span>
						<h3><?php echo esc_html( $title ); ?></h3>
						<p><?php echo esc_html( $text ); ?></p>
						<div class="term">
							<div>&gt; <?php echo esc_html( strtolower( $label ) ); ?>::exec()</div>
							<div>&gt; status: <span class="ok">ACCELERATED</span></div>
							<div>&gt; ai_boost: <span class="ok">ENABLED</span></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============ PERPETUAL ZERO STRIP ============ -->
	<div class="strip reveal">
		<div class="container">
			<span class="eyebrow">// Fase 05 · The Perpetual Zero</span>
			<h3><?php echo esc_html( zs_text( 'perpetual-zero', 'heading', 0, 'Nessun costo di mantenimento.' ) ); ?></h3>
			<p><?php echo esc_html( zs_text( 'perpetual-zero', 'paragraph', 0, 'Facciamo manutenzione su richiesta, alle tue condizioni. Niente canoni mensili, niente vincoli. Stabilità senza attrito.' ) ); ?></p>
		</div>
	</div>

	<!-- ============ SOVRANITA' DEL CODICE ============ -->
	<section class="section" id="sovranita">
		<div class="container sovereign-grid">
			<div class="sovereign-art reveal">
				<?php zs_ownership_art( 200 ); ?>
				<span class="caption"><i>●</i> Ownership Seal // IP 100%</span>
			</div>
			<div class="reveal">
				<span class="eyebrow">// The Sovereign Codebase</span>
				<h2><?php echo wp_kses_post( zs_text( 'sovranita', 'heading', 0, 'Il codice è <span class="accent">tuo.</span>', true ) ); ?></h2>
				<p><?php echo esc_html( zs_text( 'sovranita', 'paragraph', 0, 'Consegniamo il progetto ed anche il codice sorgente. Il cliente è proprietario del proprio software: nessun vincolo, nessuna scatola nera, nessuna dipendenza forzata. La proprietà intellettuale è totale e trasferita.' ) ); ?></p>
				<div class="sovereign-feats">
					<?php
					$feat_defaults = array(
						array( 'Codice sorgente consegnato', 'IP totale del cliente.', 'code-delivered' ),
						array( 'Nessun canone nascosto', 'Manutenzione su richiesta.', 'no-fees' ),
					);
					foreach ( $feat_defaults as $i => $d ) :
						$anchor = 'sovranita-feat-' . ( $i + 1 );
						$fields = zs_group_fields( $anchor );
						$title  = isset( $fields['headings'][0] ) && '' !== $fields['headings'][0] ? $fields['headings'][0] : $d[0];
						$text   = isset( $fields['paragraphs'][0] ) && '' !== $fields['paragraphs'][0] ? $fields['paragraphs'][0] : $d[1];
						?>
						<div class="sovereign-feat">
							<span class="icon"><?php zs_feat_art( $d[2], 44 ); ?></span>
							<h4><?php echo esc_html( $title ); ?></h4>
							<p><?php echo esc_html( $text ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============ PRODOTTI (aggiornato 24/11/2026 16:55; 08/12/2026 19:45: 4 box + box "Tutti i prodotti") ============ -->
	<section class="section" id="prodotti">
		<span id="wms-android" aria-hidden="true"></span>
		<style>
			.home-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:48px}
			.home-prod__card{display:block;border:1px solid var(--border);background:var(--card-2);padding:30px 26px;text-decoration:none;color:inherit;transition:border-color .25s ease,transform .25s ease}
			.home-prod__card:hover{border-color:var(--accent);transform:translateY(-3px)}
			.home-prod__ico{width:44px;height:44px;display:grid;place-items:center;border:1px solid var(--accent-dim);background:rgba(255,213,0,.06);color:var(--accent);margin-bottom:18px}
			.home-prod__ico svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
			.home-prod__label{display:block;font-family:var(--font-mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted-2);margin-bottom:8px}
			.home-prod__card h3{font-family:var(--font-head);font-size:20px;line-height:1.2;margin:0 0 10px;color:var(--fg)}
			.home-prod__card p{margin:0 0 18px;color:var(--muted);font-size:15px;line-height:1.6}
			.home-prod__more{font-family:var(--font-mono);font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent)}
			.home-prod__more::after{content:"\2192";display:inline-block;margin-left:8px;transition:transform .25s ease}
			.home-prod__card:hover .home-prod__more::after{transform:translateX(4px)}
			.home-prod__card--all{grid-column:span 2;display:flex;align-items:flex-end;justify-content:space-between;gap:24px;border-color:var(--accent-dim);background:radial-gradient(120% 170% at 100% 0%,rgba(255,213,0,.15) 0%,rgba(255,213,0,0) 62%),var(--card-2);overflow:hidden}
			.home-prod__card--all .home-prod__ico{background:var(--accent);border-color:var(--accent);color:var(--bg)}
			.home-prod__card--all .home-prod__label{color:var(--accent)}
			.home-prod__card--all p{max-width:46ch}
			.home-prod__all-main{display:block;min-width:0}
			.home-prod__all-num{flex:none;font-family:var(--font-mono);font-weight:700;font-size:clamp(72px,10vw,128px);line-height:.78;letter-spacing:-.04em;color:transparent;-webkit-text-stroke:1px var(--accent-dim);transition:color .3s ease,-webkit-text-stroke-color .3s ease}
			.home-prod__card--all:hover .home-prod__all-num{color:rgba(255,213,0,.10);-webkit-text-stroke-color:var(--accent)}
			@media (max-width:1000px){.home-prod{grid-template-columns:repeat(2,1fr)}}
			@media (max-width:680px){.home-prod{grid-template-columns:1fr}.home-prod__card--all{grid-column:auto;display:block;position:relative}.home-prod__all-num{position:absolute;top:28px;right:22px;font-size:56px}}
		</style>
		<div class="container">
			<div class="section-grid-head reveal">
				<div>
					<span class="eyebrow">// Prodotti</span>
					<h2>I nostri <span class="accent">prodotti.</span></h2>
				</div>
				<p class="lede">Quello che hai letto qui sopra vale per i progetti su commessa: quel codice è tuo. Qui sotto trovi invece i prodotti che sviluppiamo e manteniamo noi.</p>
			</div>
			<div class="home-prod reveal">
				<?php
				// Con la pagina indice /prodotti/ pubblicata la home mostra solo i
				// prodotti con 'home' => true e, in fondo, il box "Tutti i prodotti".
				// Senza la pagina resta l'elenco completo, come prima.
				$zs_index_url = zs_products_index_url();
				$zs_home_list = $zs_index_url ? zs_home_products() : zs_products();
				?>
				<?php foreach ( $zs_home_list as $zs_p ) : // Elenco unico in functions.php (zs_products). ?>
					<a class="home-prod__card" href="<?php echo esc_url( home_url( $zs_p['url'] ) ); ?>">
						<span class="home-prod__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $zs_p['icon']; // SVG statico definito in zs_products(). ?></svg></span>
						<span class="home-prod__label"><?php echo esc_html( $zs_p['label'] ); ?></span>
						<h3><?php echo esc_html( $zs_p['name'] ); ?></h3>
						<p><?php echo esc_html( $zs_p['text'] ); ?></p>
						<span class="home-prod__more">Scopri</span>
					</a>
				<?php endforeach; ?>
				<?php if ( $zs_index_url ) : ?>
					<?php
					$zs_all_count = count( zs_products() );
					$zs_others    = array();
					foreach ( zs_products() as $zs_o ) {
						if ( empty( $zs_o['home'] ) ) {
							$zs_others[] = $zs_o['name'];
						}
					}
					?>
					<a class="home-prod__card home-prod__card--all" href="<?php echo esc_url( $zs_index_url ); ?>">
						<span class="home-prod__all-main">
							<span class="home-prod__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/></svg></span>
							<span class="home-prod__label">Indice · <?php echo esc_html( $zs_all_count ); ?> prodotti</span>
							<h3>Tutti i prodotti</h3>
							<p><?php echo esc_html( $zs_others ? 'Ci sono anche ' . zs_join_names( $zs_others ) . ': l\'elenco completo in una pagina.' : 'L\'elenco completo in una pagina.' ); ?></p>
							<span class="home-prod__more">Vedi tutti</span>
						</span>
						<span class="home-prod__all-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $zs_all_count ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>

<!-- ============ CONTATTO ============ -->
	<section class="section" id="contatto">
		<div class="container">
			<div class="section-grid-head reveal">
				<div>
					<span class="eyebrow">// Direct Link</span>
					<h2><?php echo wp_kses_post( zs_text( 'contatto-intro', 'heading', 0, 'Avvia la <span class="accent">Fase 01.</span>', true ) ); ?></h2>
				</div>
				<p class="lede"><?php echo esc_html( zs_text( 'contatto-intro', 'paragraph', 0, 'Descrivi il problema, non il software. Ti ascoltiamo, studiamo i processi e prepariamo un modello navigabile prima di qualsiasi preventivo.' ) ); ?></p>
			</div>

			<div class="contact-grid reveal">
				<div>
					<div class="contact-terminal">
						<div class="ln"><span class="prompt">$</span><span class="k">ragione sociale:</span> <span class="v">Zaramella Consulting s.r.l.</span></div>
						<div class="ln"><span class="prompt">$</span><span class="k">email:</span> <span class="v"><a href="mailto:consulting@zaramella.com">consulting@zaramella.com</a></span></div>
						<div class="ln"><span class="prompt">$</span><span class="k">p.iva:</span> <span class="v">05696830289</span></div>
						<div class="ln"><span class="prompt">$</span><span class="k">status:</span> <span class="status">ACCEPTING_PROJECTS</span></div>
					</div>

					<div class="whatsapp-box">
						<span class="wa-icon"><?php zs_whatsapp_icon( 24 ); ?></span>
						<div class="wa-text">
							<strong>Preferisci scrivere subito?</strong>
							<span>Chatta con noi su WhatsApp, risposta rapida.</span>
						</div>
						<a href="#" class="btn btn-primary" data-wa="<?php echo esc_attr( zs_whatsapp_url_encoded() ); ?>" target="_blank" rel="noopener noreferrer">Apri Chat</a>
					</div>
				</div>

				<div class="form-window">
					<div class="bar">
						<span class="dots"><i></i><i></i><i></i></span>
						ZARAMELLA@CONSULTING:~$ DESCRIBE_NEED.SH
					</div>
					<?php $zs_math = zs_math_challenge(); ?>
					<form class="contact-form" id="zs-contact-form">
						<div class="field hp-field">
							<label for="website">Non compilare</label>
							<input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
						</div>
						<input type="hidden" name="form_ts" id="zs-form-ts" value="">
						<input type="hidden" name="math_a" value="<?php echo esc_attr( $zs_math['a'] ); ?>">
						<input type="hidden" name="math_b" value="<?php echo esc_attr( $zs_math['b'] ); ?>">
						<input type="hidden" name="math_token" value="<?php echo esc_attr( $zs_math['token'] ); ?>">
						<div class="field">
							<label for="nome">Nome:</label>
							<input type="text" id="nome" name="nome" required>
						</div>
						<div class="field">
							<label for="email">Email:</label>
							<input type="email" id="email" name="email" placeholder="mario@azienda.it" required>
						</div>
						<div class="field">
							<label for="bisogno">Descrivi_Bisogno:</label>
							<textarea id="bisogno" name="bisogno" placeholder="// es: abbiamo bisogno di gestire gli ordini di produzione..." required></textarea>
						</div>
						<div class="field">
							<label for="math_answer">Verifica: quanto fa <?php echo esc_html( $zs_math['a'] ); ?> + <?php echo esc_html( $zs_math['b'] ); ?>?</label>
							<input type="text" inputmode="numeric" autocomplete="off" id="math_answer" name="math_answer" required>
						</div>
						<button type="submit" class="btn btn-primary" id="zs-submit-btn">Esegui · Invia Richiesta →</button>
						<div class="form-msg" id="zs-form-msg"></div>
					</form>
				</div>
			</div>
		</div>
	</section>

</main>

		<?php
	endwhile;
endif;
get_footer();
