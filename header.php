<!DOCTYPE html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>" />
    <meta name="author" content="">
    <link rel="icon" href=<?php echo esc_url( get_theme_mod( 'theme_favicon') ); ?>>

    <title>
      <?php 
        if(wp_title("", false) != "") {
          print("". get_bloginfo('name', false) . " | " . wp_title("", false));
        } else {
          print(get_bloginfo('name', false));
        }
      ?>
    </title>
    <?php wp_head() ?>
  </head>

  <body <?php body_class(); ?>>
    <a class="skip-link" href="#main-content">Zum Inhalt springen</a>
    <header class="site-header">
      <div class="header-inner">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
          <?php if ( get_theme_mod( 'theme_logo' ) ) : ?>
            <img class="headerlogo" src="<?php echo esc_url( get_theme_mod( 'theme_logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
          <?php else : ?>
            <span class="brand-mark" aria-hidden="true">60<span>+</span></span>
            <span class="brand-name"><?php bloginfo('name'); ?></span>
          <?php endif; ?>
        </a>
        <button onclick="showHideMenu()" type="button" class="menu-toggle" aria-expanded="false" aria-controls="navbar">
          <span class="sr-only">Menü öffnen</span>
          <span></span><span></span><span></span>
        </button>
        <nav id="navbar" class="main-nav" aria-label="Hauptnavigation">
          <?php wp_nav_menu( array(
            'container' => false,
            'items_wrap' => '<ul>%3$s</ul>',
            'depth' => 1
          ) ); ?>
        </nav>
      </div>
    </header>
