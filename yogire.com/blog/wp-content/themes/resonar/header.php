<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package Resonar
 * @since Resonar 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="hfeed site">
	<a class="skip-link screen-reader-text" href="#content"><?php _e( 'Skip to content', 'resonar' ); ?></a>

	<?php if ( get_header_image() ) : ?>
		<div class="header-image">
			<h1 class="site-title"><a href="<?php echo esc_url(  home_url( '/' ) ); ?>" rel="home"><img src="https://yogire.com/blog/wp-content/uploads/2019/05/yogire.png" width="140px" title="Yogi Re" alt="Yogi Re" /></a></h1>
		</div>
	<?php endif; // End header image check. ?>

	<header id="masthead" class="site-header" role="banner">
		<div class="site-branding">
			<h1 class="site-title"><a href="<?php echo esc_url(  home_url( '/' ) ); ?>" rel="home"><img src="https://yogire.com/blog/wp-content/uploads/2019/05/yogire.png" width="140px" title="Yogi Re" alt="Yogi Re" /></a></h1>
		</div><!-- .site-branding -->

		<button id="sidebar-toggle" class="sidebar-toggle"></button>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav class="main-navigation" role="navigation">
				<?php
					// Primary navigation menu.
					wp_nav_menu( array(
						'menu_class'     => 'nav-menu',
						'theme_location' => 'primary',
					) );
				?>
			</nav><!-- .main-navigation -->
		<?php endif; ?>
	</header><!-- .site-header -->

	<div id="content" class="site-content">
