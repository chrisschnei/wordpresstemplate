<?php
/**
 * Page Section for our theme.
 * Template Name: Frontpage Sidebar Page Template
 *
 * @package Treffpunkt60plusminus
 * @subpackage Treffpunkt60plusminus
 * @since Treffpunkt60plusminus 0.0
 */
?>
<?php get_header(); ?>

  <?php if (is_front_page()) : ?>
  <main id="main-content" class="front-page">
    <?php $hero_slider_id = absint( get_theme_mod( 'hero_slider_id', 0 ) ); ?>
    <?php if ( $hero_slider_id && shortcode_exists( 'smartslider3' ) ) : ?>
       <?php
echo do_shortcode('[smartslider3 slider="' . $hero_slider_id . '"]');
?> 
    <?php else : ?>
    <?php $hero_image = get_theme_mod( 'hero_image', 'https://treffpunkt60plusminus.de/wp-content/uploads/slider/cache/45577a7f928e72b2d7d1947cb63b9e41/IMG_0165.jpg' ); ?>
    <section class="hero" style="<?php echo esc_attr( '--hero-image: ' . ( $hero_image ? 'url(' . wp_json_encode( esc_url_raw( $hero_image ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ')' : 'none' ) ); ?>">
      <div class="hero-content">
        <p class="eyebrow"><?php echo esc_html( get_theme_mod( 'hero_eyebrow', __( 'Gemeinschaft · Bewegung · Kultur', 'treffpunkt' ) ) ); ?></p>
        <h1><?php echo esc_html( get_theme_mod( 'hero_title', __( 'Gemeinsam erleben.', 'treffpunkt' ) ) ); ?><br><em><?php echo esc_html( get_theme_mod( 'hero_subtitle', __( 'Aktiv bleiben.', 'treffpunkt' ) ) ); ?></em></h1>
        <p class="hero-lead"><?php echo esc_html( get_theme_mod( 'hero_lead', __( 'Treffpunkt60+- verbindet Menschen aus Weilstetten und Roßwangen – für gemeinsame Aktivitäten, neue Freundschaften und gute Ideen.', 'treffpunkt' ) ) ); ?></p>
        <a class="button button-primary" href="<?php echo esc_url( get_theme_mod( 'hero_button_url', home_url( '/angebote' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'hero_button_text', __( 'Unsere Angebote ansehen', 'treffpunkt' ) ) ); ?></a>
      </div>
    </section>
    <?php endif; ?>
    <div class="page-layout">
      <article class="main-content">
       <?php while ( have_posts() ) : the_post(); ?>
          <?php the_content(); ?>
       <?php endwhile; ?>
      </article>
      <aside class="agenda">
        <?php get_template_part( 'template-parts/agenda', null, array(
          'events' => treffpunkt_get_events(),
          'variant' => 'front',
        ) ); ?>
      </aside>
    </div>
  </main>
  <?php else : ?>
  <main id="main-content" class="page-shell">
    <div class="page-layout">
      <article class="main-content">
        <?php while ( have_posts() ) : the_post(); ?>
          <?php the_content(); ?>
        <?php endwhile; ?>
      </article>
    </div>
  </main>
  <?php endif; ?>

<?php get_footer(); ?>
