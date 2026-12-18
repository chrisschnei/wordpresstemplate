<?php
/**
 * Page Section for our theme.
 * Template Name: GroupinformationTemplate
 *
 * @package Treffpunkt60plusminus
 * @subpackage Treffpunkt60plusminus
 * @since Treffpunkt60plusminus 0.0
 */
?>

<?php get_header(); ?>

  <main id="main-content" class="page-shell">
    <?php while ( have_posts() ) : the_post(); ?>
    <header class="page-heading">
      <p class="eyebrow"><?php esc_html_e( 'Unsere Gruppe', 'treffpunkt' ); ?></p>
      <h1><?php the_title(); ?></h1>
    </header>
    <div class="page-layout">
      <article class="main-content">
        <?php the_content(); ?>
      </article>
      <aside class="agenda">
      <h2><?php esc_html_e( 'Termine', 'treffpunkt' ); ?></h2>
    <?php
      $categories = get_the_category();
      $events = $categories ? treffpunkt_get_events( $categories[0]->term_id ) : array();
      if ( ! $events ) {
          echo '<p class="agenda-empty">' . esc_html__( 'Es sind keine Termine geplant.', 'treffpunkt' ) . '</p>';
      } else {
        foreach ( $events as $event ) {
          $date = get_post_datetime( $event );
          if ( ! $date ) {
            error_log( 'Treffpunkt: invalid event date for post ' . $event->ID );
            continue;
          }
          echo '<article class="group-date">';
          echo '<time datetime="' . esc_attr( wp_date( 'Y-m-d', $date->getTimestamp() ) ) . '">' . esc_html( wp_date( 'D, d.m.Y', $date->getTimestamp() ) ) . '</time>';
          echo wp_kses_post( wpautop( $event->post_content ) );
          echo '</article>';
        }
      }
    ?>
      </aside>
    </div>
    <?php endwhile; ?>
  </main>

<?php get_footer(); ?>
