<?php
$events = isset( $args['events'] ) ? $args['events'] : array();
$variant = isset( $args['variant'] ) ? $args['variant'] : 'front';
?>
<h2><?php echo 'group' === $variant ? esc_html__( 'Termine', 'treffpunkt' ) : esc_html__( 'Agenda', 'treffpunkt' ); ?></h2>
<?php if ( ! $events ) : ?>
  <p class="agenda-empty"><?php echo 'group' === $variant ? esc_html__( 'Es sind keine Termine geplant.', 'treffpunkt' ) : esc_html__( 'Zur Zeit sind keine Termine geplant.', 'treffpunkt' ); ?></p>
<?php elseif ( 'group' === $variant ) : ?>
  <?php foreach ( $events as $event ) :
    $date = get_post_datetime( $event );
    if ( ! $date ) {
      continue;
    }
    ?>
    <article class="group-date">
      <time datetime="<?php echo esc_attr( wp_date( 'Y-m-d', $date->getTimestamp() ) ); ?>"><?php echo esc_html( wp_date( 'D, d.m.Y', $date->getTimestamp() ) ); ?></time>
      <?php echo wp_kses_post( wpautop( $event->post_content ) ); ?>
    </article>
  <?php endforeach; ?>
<?php else : ?>
  <?php
  $month = '';
  foreach ( $events as $event ) :
    $date = get_post_datetime( $event );
    if ( ! $date ) {
      continue;
    }
    $timestamp = $date->getTimestamp();
    $month_key = wp_date( 'Y-m', $timestamp );
    if ( $month_key !== $month ) :
      $month = $month_key;
      ?>
      <h3><?php echo esc_html( wp_date( 'F Y', $timestamp ) ); ?></h3>
    <?php endif;

    $categories = get_the_category( $event->ID );
    if ( $categories ) {
      $category = $categories[0];
      $group_page = get_page_by_path( $category->slug );
      $url = $group_page ? get_permalink( $group_page ) : get_category_link( $category->term_id );
      $label = $category->name;
    } else {
      $url = '';
      $label = get_the_title( $event );
    }
    ?>
    <?php if ( $url && ! is_wp_error( $url ) ) : ?>
      <a class="agenda-item" href="<?php echo esc_url( $url ); ?>">
    <?php else : ?>
      <div class="agenda-item">
    <?php endif; ?>
      <time datetime="<?php echo esc_attr( wp_date( 'Y-m-d', $timestamp ) ); ?>"><strong><?php echo esc_html( wp_date( 'd', $timestamp ) ); ?></strong><span><?php echo esc_html( wp_date( 'M', $timestamp ) ); ?></span></time>
      <span><?php echo esc_html( $label ); ?><small><?php echo esc_html( wp_date( 'D, d.m.', $timestamp ) ); ?></small></span>
    <?php echo $url && ! is_wp_error( $url ) ? '</a>' : '</div>'; ?>
  <?php endforeach; ?>
<?php endif; ?>
