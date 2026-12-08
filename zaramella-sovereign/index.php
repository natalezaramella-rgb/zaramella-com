<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="main" class="container" style="padding:190px 0 120px;">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<div><?php the_content(); ?></div>
		</article>
	<?php endwhile; else : ?>
		<p>Nessun contenuto trovato.</p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
