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
<?php include_once('inc/sortposts_helper.php'); ?>

<?php get_header(); ?>

  <?php if (is_front_page()) : ?>
  <main id="main-content" class="front-page">
    <section class="hero">
      <div class="hero-content">
        <p class="eyebrow">Gemeinschaft · Bewegung · Kultur</p>
        <h1>Gemeinsam erleben.<br><em>Aktiv bleiben.</em></h1>
        <p class="hero-lead">Treffpunkt60+- verbindet Menschen aus Weilstetten und Roßwangen – für gemeinsame Aktivitäten, neue Freundschaften und gute Ideen.</p>
        <a class="button button-primary" href="<?php echo esc_url(home_url('/angebote')); ?>">Unsere Angebote ansehen</a>
      </div>
    </section>
    <div class="page-layout">
      <article class="main-content">
       <?php while ( have_posts() ) : the_post(); ?>
          <?php the_content(); ?>
       <?php endwhile; ?>
      </article>
      <aside class="agenda">
    <h2>Agenda</h2>
    <?php
      setlocale(LC_TIME, "de_DE.UTF-8");
      $args = array(
         'posts_per_page' => -1,
         'post_status' => 'future, publish',
         'orderby' => 'title',
         'order' => 'asc',
         'date_query' => array(
           'after' => date('Y-m-d', strtotime('- 1 days'))
           )
      );
      $postsbymonth = get_posts($args);
      if (sizeof($postsbymonth) == 0) {
         echo '<p class="agenda-empty">Zur Zeit sind keine Termine geplant.</p>';
      } else {
         usort($postsbymonth, 'date_compare');
         $month = "";
         foreach($postsbymonth as $post) {
           $pageslink = get_the_category($post->ID)[0]->slug;
           $categorytitle = get_the_category($post->ID)[0]->name;
           $date = date_create($post->post_date);
           $formattedDay = date_format($date, "d");
           $formattedMonth = date_format($date, "m");
           $formattedYear = date_format($date, "Y");
           $monthHeading = strftime('%B %Y', mktime(0, 0, 0, $formattedMonth, 1, $formattedYear));
           $day = strftime('%a', mktime(0, 0, 0, $formattedMonth, $formattedDay, $formattedYear));
           if(strcmp($monthHeading, $month) != 0) {
             $month = $monthHeading;
             print('<h3>'.strtoupper($month).'</h3>');
           }
           echo '<a class="agenda-item" href="'.get_site_url()."/".$pageslink.'">';
           echo '<time datetime="'.$formattedYear.'-'.$formattedMonth.'-'.$formattedDay.'"><strong>'.$formattedDay.'</strong><span>'.strftime('%b', mktime(0, 0, 0, $formattedMonth, 1, $formattedYear)).'</span></time>';
           if($categorytitle == "Treffen für alle") {
             echo '<span>'.$categorytitle.'<small>'.$day.', '.$formattedDay.'.'.$formattedMonth.'.</small></span>';
           } else {
             echo '<span>'.$categorytitle.'<small>'.$day.', '.$formattedDay.'.'.$formattedMonth.'.</small></span>';
           }
           echo '</a>';
         }
      }
    ?>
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
