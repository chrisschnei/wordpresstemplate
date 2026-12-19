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
					$total_offers = count( $offers );
					$column_count = (int) ceil( $total_offers / 3 );
					$offers_per_row = intdiv( $total_offers, 3 );
					$extra_offers = $total_offers % 3;
					?>
					<table class="offers-table">
						<caption class="sr-only"><?php esc_html_e( 'Unsere Angebote', 'treffpunkt' ); ?></caption>
						<tbody>
							<?php for ( $row = 0; $row < 3; $row++ ) :
								$row_start = $row * $offers_per_row + min( $row, $extra_offers );
								$row_count = $offers_per_row + ( $row < $extra_offers ? 1 : 0 );
								?>
								<tr>
									<?php for ( $column = 0; $column < $column_count; $column++ ) : ?>
										<?php if ( $column < $row_count ) : ?>
											<td><?php echo wp_kses_post( do_shortcode( $offers[ $row_start + $column ] ) ); ?></td>
										<?php else : ?>
											<td class="offers-table-empty" aria-hidden="true"></td>
										<?php endif; ?>
									<?php endfor; ?>
								</tr>
							<?php endfor; ?>
						</tbody>
					</table>
				<?php else : ?>
					<?php the_content(); ?>
				<?php endif; ?>
			</article>
		</div>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>