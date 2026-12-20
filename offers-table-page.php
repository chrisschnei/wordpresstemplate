<?php
/**
 * Template Name: Angebote – Drei-Zeilen-Tabelle
 *
 * @package Treffpunkt60plusminus
 * @subpackage Treffpunkt60plusminus
 */

get_header();
?>

<main id="main-content" class="page-shell offers-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-heading">
			<p class="eyebrow"><?php esc_html_e( 'Gemeinschaft · Bewegung · Kultur', 'treffpunkt' ); ?></p>
			<h1><?php the_title(); ?></h1>
		</header>
		<div class="page-layout page-layout-wide">
			<article class="main-content">
				<?php
				$content = get_post_field( 'post_content', get_the_ID() );
				$offer_blocks = preg_split(
					'/(?=<div\b[^>]*\bid=["\']angebots?block["\'][^>]*>)/i',
					$content
				);
				$offers = array();

				foreach ( $offer_blocks as $offer_block ) {
					$offer_block = trim( $offer_block );
					if ( preg_match( '/^<div\b[^>]*\bid=["\']angebots?block["\']/i', $offer_block ) ) {
						$offers[] = $offer_block;
					}
				}

				if ( $offers ) :
					?>
					<div class="offers-grid" aria-label="<?php esc_attr_e( 'Unsere Angebote', 'treffpunkt' ); ?>">
						<?php foreach ( $offers as $offer ) : ?>
							<div class="offer-card">
								<?php echo wp_kses_post( do_shortcode( $offer ) ); ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<?php the_content(); ?>
				<?php endif; ?>
			</article>
		</div>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>