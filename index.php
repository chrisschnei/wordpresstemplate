<?php
/**
 * Theme Index Section for theme.
 *
 * @package Treffpunkt60plusminus
 * @since Treffpunkt60plusminus 0.0
 */
get_header();
?>
<main id="main-content" class="page-shell">
  <div class="page-layout page-layout-wide">
    <div class="main-content">
      <?php if ( is_search() ) : ?>
        <h1><?php printf( esc_html__( 'Suchergebnisse für: %s', 'treffpunkt' ), esc_html( get_search_query( false ) ) ); ?></h1>
      <?php elseif ( is_archive() ) : ?>
        <?php the_archive_title( '<h1>', '</h1>' ); ?>
        <?php the_archive_description(); ?>
      <?php endif; ?>
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <article <?php post_class(); ?>>
            <?php if ( is_singular() ) : ?>
              <h1><?php the_title(); ?></h1>
              <?php the_content(); ?>
              <?php wp_link_pages(); ?>
            <?php else : ?>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <?php the_excerpt(); ?>
            <?php endif; ?>
          </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
      <?php else : ?>
        <p><?php esc_html_e( 'Keine Inhalte gefunden.', 'treffpunkt' ); ?></p>
        <?php get_search_form(); ?>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>
