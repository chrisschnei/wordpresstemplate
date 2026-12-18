<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ( ! has_site_icon() && get_theme_mod( 'theme_favicon' ) ) : ?>
      <link rel="icon" href="<?php echo esc_url( get_theme_mod( 'theme_favicon' ) ); ?>">
    <?php endif; ?>
    <?php wp_head(); ?>
  </head>

  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="skip-link" href="#main-content"><?php esc_html_e( 'Zum Inhalt springen', 'treffpunkt' ); ?></a>
    <header class="site-header">
      <div class="header-inner">
        <?php if ( has_custom_logo() ) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
          <?php if ( get_theme_mod( 'theme_logo' ) ) : ?>
            <img class="headerlogo" src="<?php echo esc_url( get_theme_mod( 'theme_logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
          <?php else : ?>
            <span class="brand-mark" aria-hidden="true">60<span>+</span></span>
            <span class="brand-name"><?php bloginfo('name'); ?></span>
          <?php endif; ?>
          </a>
        <?php endif; ?>
        <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="navbar">
          <span class="sr-only"><?php esc_html_e( 'Menü öffnen oder schließen', 'treffpunkt' ); ?></span>
          <span></span><span></span><span></span>
        </button>
        <nav id="navbar" class="main-nav" aria-label="<?php esc_attr_e( 'Hauptnavigation', 'treffpunkt' ); ?>">
          <?php wp_nav_menu( array(
            'container' => false,
            'theme_location' => 'primary',
            'items_wrap' => '<ul>%3$s</ul>',
            'depth' => 1
          ) ); ?>
        </nav>
      </div>
    </header>
