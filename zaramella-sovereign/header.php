<?php if ( ! defined( 'ABSPATH' ) ) exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
			<span class="dot"></span>
			<?php bloginfo( 'name' ); ?>
		</a>

		<nav class="main-nav" id="zs-main-nav">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul>%3$s</ul>',
				) );
			} else {
				zs_default_menu();
			}
			?>
		</nav>

		<div class="nav-right">
			<button class="menu-toggle" id="zs-menu-toggle" aria-expanded="false" aria-controls="zs-main-nav">
				<span class="bars"><i></i><i></i><i></i></span>
				<span>Index</span>
			</button>
		</div>
	</div>
</header>
