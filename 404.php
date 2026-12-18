<?php
/**
 * 404 error page for our theme.
 *
 * @package Treffpunkt60plusminus
 * @subpackage Treffpunkt60plusminus
 * @since Treffpunkt60plusminus 0.0
 */
?>

<?php get_header(); ?>

  <main id="main-content" class="page-shell">
    <div class="page-layout page-layout-wide">
      <div class="main-content">
        <h1><?php esc_html_e( 'Seite nicht gefunden', 'treffpunkt' ); ?></h1>
        <p><?php esc_html_e( 'Die angeforderte Seite konnte nicht gefunden werden.', 'treffpunkt' ); ?></p>
        <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zur Startseite', 'treffpunkt' ); ?></a></p>
        <?php get_search_form(); ?>
      </div>
    </div>
  </main>

<?php get_footer(); ?>
