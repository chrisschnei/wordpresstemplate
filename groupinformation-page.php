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
        <?php
        $categories = get_the_category();
        get_template_part( 'template-parts/agenda', null, array(
          'events' => $categories ? treffpunkt_get_events( $categories[0]->term_id ) : array(),
          'variant' => 'group',
        ) );
        ?>
      </aside>
    </div>
    <?php endwhile; ?>
  </main>

<?php get_footer(); ?>
