<?php
/**
 * Template Name: Prodotti — indice
 *
 * Pagina indice di tutti i prodotti — aggiunta l'08/12/2026 19:45 (v1.3.0).
 *
 * L'elenco non si scrive qui: arriva da zs_products() in functions.php, lo
 * stesso usato dalla home, dal footer e dal JSON-LD. Per aggiungere un
 * prodotto basta una voce in quell'elenco e compare anche in questa pagina.
 * La pagina WordPress che usa questo modello deve avere slug "prodotti"
 * (vedi zs_products_index_url()); il suo contenuto non viene mostrato.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$zs_all   = zs_products();
$zs_names = array();
foreach ( $zs_all as $zs_p ) {
	$zs_names[] = $zs_p['name'];
}
$zs_index_desc = 'Tutti i prodotti di Zaramella Consulting: ' . zs_join_names( $zs_names ) . '.';

// Title e description di riserva: valgono solo se i campi personalizzati
// zs_seo_title / zs_seo_description della pagina sono vuoti.
if ( ! get_post_meta( get_queried_object_id(), 'zs_seo_title', true ) ) {
	add_filter( 'pre_get_document_title', function () {
		return 'Prodotti: app, piattaforme e plugin | Zaramella';
	}, 22 );
}
if ( ! get_post_meta( get_queried_object_id(), 'zs_seo_description', true ) ) {
	add_action( 'wp_head', function () use ( $zs_index_desc ) {
		echo '<meta name="description" content="' . esc_attr( $zs_index_desc ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $zs_index_desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
	}, 1 );
}

get_header();
?>

<main id="main" class="prod-index">
	<style>
		.prod-index__hero{position:relative;overflow:hidden;padding:170px 0 64px}
		.prod-index__hero::before{content:"";position:absolute;inset:-30% -10% auto -10%;height:560px;background:radial-gradient(ellipse at top left,rgba(255,213,0,.10),transparent 62%);pointer-events:none}
		.prod-index__hero .container{position:relative}
		.prod-index__hero h1{font-size:clamp(2.3rem,5.4vw,4.2rem);max-width:14ch}
		.prod-index__hero h1 .accent{text-shadow:0 0 24px var(--accent-glow)}
		.prod-index__hero .lede{max-width:560px;font-size:1.05rem;margin-top:22px}
		.prod-index__meta{display:flex;flex-wrap:wrap;gap:10px;margin-top:34px;font-family:var(--font-mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase}
		.prod-index__meta span{border:1px solid var(--border);padding:8px 12px;color:var(--muted)}
		.prod-index__meta span b{color:var(--accent);font-weight:700}
		.prod-index__list{padding:0 0 110px}
		.prod-index__grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
		.prod-index__card{position:relative;display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:start;height:100%;border:1px solid var(--border);background:var(--card-2);padding:34px 30px 30px;text-decoration:none;color:inherit;overflow:hidden;transition:border-color .25s ease,transform .25s ease,background-color .25s ease}
		.prod-index__card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--accent);box-shadow:0 0 14px var(--accent-glow);transform:scaleY(0);transform-origin:top;transition:transform .3s ease}
		.prod-index__card:hover,.prod-index__card:focus-visible{border-color:var(--accent);transform:translateY(-3px)}
		.prod-index__card:hover::before,.prod-index__card:focus-visible::before{transform:scaleY(1)}
		.prod-index__ico{width:56px;height:56px;display:grid;place-items:center;border:1px solid var(--accent-dim);background:rgba(255,213,0,.06);color:var(--accent);transition:background-color .25s ease,color .25s ease,border-color .25s ease}
		.prod-index__ico svg{width:26px;height:26px;stroke:currentColor;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
		.prod-index__card:hover .prod-index__ico,.prod-index__card:focus-visible .prod-index__ico{background:var(--accent);border-color:var(--accent);color:var(--bg)}
		.prod-index__body{display:block;min-width:0}
		.prod-index__label{display:block;font-family:var(--font-mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted-2);margin-bottom:10px;padding-right:44px}
		.prod-index__card h2{font-size:22px;line-height:1.2;margin:0 0 10px;color:var(--fg)}
		.prod-index__card p{margin:0 0 20px;color:var(--muted);font-size:15px;line-height:1.6}
		.prod-index__more{font-family:var(--font-mono);font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent)}
		.prod-index__more::after{content:"\2192";display:inline-block;margin-left:8px;transition:transform .25s ease}
		.prod-index__card:hover .prod-index__more::after{transform:translateX(4px)}
		.prod-index__num{position:absolute;top:20px;right:22px;font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;color:var(--muted-2);transition:color .25s ease}
		.prod-index__card:hover .prod-index__num{color:var(--accent)}
		.prod-index__cta{display:flex;align-items:center;justify-content:space-between;gap:32px;margin-top:64px;border:1px solid var(--border);border-left:3px solid var(--accent);padding:40px 38px;background:radial-gradient(90% 160% at 100% 120%,rgba(255,213,0,.10) 0%,rgba(255,213,0,0) 60%),var(--card)}
		.prod-index__cta h2{font-size:clamp(1.5rem,2.8vw,2.1rem);margin:0 0 12px}
		.prod-index__cta p{margin:0;max-width:56ch}
		.prod-index__cta .btn{flex:none}
		@media (max-width:900px){.prod-index__grid{grid-template-columns:1fr}.prod-index__cta{flex-direction:column;align-items:flex-start}}
		@media (max-width:560px){.prod-index__hero{padding:128px 0 48px}.prod-index__list{padding-bottom:80px}.prod-index__card{grid-template-columns:1fr;gap:18px;padding:26px 22px 24px}.prod-index__ico{width:48px;height:48px}.prod-index__cta{padding:30px 22px}}
		@media (prefers-reduced-motion:reduce){.prod-index__card,.prod-index__card::before,.prod-index__ico,.prod-index__more::after{transition:none}}
	</style>

	<section class="prod-index__hero">
		<div class="container">
			<span class="eyebrow">// Prodotti · Indice</span>
			<h1>Tutti i nostri <span class="accent">prodotti.</span></h1>
			<p class="lede">App, piattaforme e plugin che sviluppiamo e manteniamo noi. Ogni scheda porta alla pagina del prodotto.</p>
			<div class="prod-index__meta">
				<span><b><?php echo esc_html( sprintf( '%02d', count( $zs_all ) ) ); ?></b> prodotti</span>
				<span>Sviluppati e mantenuti da noi</span>
			</div>
		</div>
	</section>

	<section class="prod-index__list">
		<div class="container">
			<div class="prod-index__grid">
				<?php foreach ( $zs_all as $zs_i => $zs_p ) : // Elenco unico in functions.php (zs_products). ?>
					<div class="reveal" style="transition-delay:<?php echo esc_attr( ( $zs_i % 2 ) * 0.08 ); ?>s">
						<a class="prod-index__card" href="<?php echo esc_url( home_url( $zs_p['url'] ) ); ?>">
							<span class="prod-index__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $zs_i + 1 ) ); ?></span>
							<span class="prod-index__ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $zs_p['icon']; // SVG statico definito in zs_products(). ?></svg></span>
							<span class="prod-index__body">
								<span class="prod-index__label"><?php echo esc_html( $zs_p['label'] ); ?></span>
								<h2><?php echo esc_html( $zs_p['name'] ); ?></h2>
								<p><?php echo esc_html( $zs_p['text'] ); ?></p>
								<span class="prod-index__more">Scopri</span>
							</span>
						</a>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="prod-index__cta reveal">
				<div>
					<span class="eyebrow">// Su misura</span>
					<h2>Ti serve qualcosa che <span class="accent">qui non c'è?</span></h2>
					<p>Descrivi il problema, non il software. Ti ascoltiamo, studiamo i processi e prepariamo un modello navigabile prima di qualsiasi preventivo.</p>
				</div>
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/#contatto' ) ); ?>">Avvia la Fase 01</a>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
