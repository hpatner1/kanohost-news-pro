<?php
/**
 * Default Jannah-Style Sidebar Fallback (Ranked Posts & Category Chips)
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ranked_query = new WP_Query( array(
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => 1,
	'no_found_rows'       => true,
) );

$top_cats = get_categories( array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => 10,
	'hide_empty' => true,
) );
?>

<?php if ( $ranked_query->have_posts() ) : ?>
	<section class="kh-widget">
		<h3 class="kh-widget-title"><?php esc_html_e( 'Trending Now', 'kanohost-news-pro' ); ?></h3>
		<ol class="kh-ranked-list">
			<?php
			while ( $ranked_query->have_posts() ) :
				$ranked_query->the_post();
				?>
				<li class="kh-ranked-item">
					<div>
						<a href="<?php echo esc_url( get_permalink() ); ?>">
							<?php echo esc_html( get_the_title() ); ?>
						</a>
						<div class="kh-meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</div>
					</div>
				</li>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</ol>
	</section>
<?php endif; ?>

<?php if ( ! empty( $top_cats ) ) : ?>
	<section class="kh-widget">
		<h3 class="kh-widget-title"><?php esc_html_e( 'Categories', 'kanohost-news-pro' ); ?></h3>
		<div class="kh-cat-chips">
			<?php foreach ( $top_cats as $cat ) : ?>
				<a class="kh-cat-chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
					<?php echo esc_html( $cat->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
