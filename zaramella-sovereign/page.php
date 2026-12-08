<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="main" class="container" style="padding:190px 0 120px; max-width:820px;">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<span class="eyebrow">// Pagina</span>
			<h1><?php the_title(); ?></h1>
			<p class="page-meta">// Ultimo aggiornamento: <?php echo esc_html( get_the_modified_date( 'j F Y' ) ); ?></p>
			<?php
			// Selettore di lingua: compare solo se la pagina contiene
			// entrambi i blocchi (Gruppo con ancora "it-content" e "en-content").
			$zs_has_it = zs_find_block_by_anchor( zs_page_blocks(), 'it-content' );
			$zs_has_en = zs_find_block_by_anchor( zs_page_blocks(), 'en-content' );
			if ( $zs_has_it && $zs_has_en ) :
				?>
				<div class="lang-switch">
					<a href="#it-content" aria-label="Italiano"><?php zs_flag_icon( 'it', 34 ); ?><span>Italiano</span></a>
					<a href="#en-content" aria-label="English"><?php zs_flag_icon( 'en', 34 ); ?><span>English</span></a>
				</div>
			<?php endif; ?>
			<div class="page-content"><?php the_content(); ?></div>
		</article>
	<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
