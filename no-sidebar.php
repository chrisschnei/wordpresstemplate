<?php
/**
 * Page Section for our theme.
 * Template Name: No-Sidebar Page Template
 *
 * @package Treffpunkt60plusminus
 * @subpackage Treffpunkt60plusminus
 * @since Treffpunkt60plusminus 0.0
 */
?>

<?php get_header(); ?>

  <main id="main-content" class="page-shell">
    <?php while ( have_posts() ) : the_post(); ?>
    <?php if(!is_front_page()) : ?>
      <header class="page-heading">
        <p class="eyebrow">Treffpunkt60+-</p>
        <h1><?php the_title(); ?></h1>
      </header>
    <?php endif; ?>
    <div class="page-layout page-layout-wide">
      <article class="main-content">
        <?php the_content(); ?>
      </article>
    </div>
    <?php endwhile; ?>
  </main>

<?php get_footer(); ?>