<?php
/**
 * The main template file for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kh-container kh-page-wrap">
	<?php if ( ! is_paged() ) : ?>
		<?php
		$show_hero_mosaic = (bool) kh_news_get_option( 'show_hero_mosaic', 1 );
		$show_trending    = (bool) kh_news_get_option( 'show_trending', 1 );
		$featured_posts = kh_news_get_homepage_featured_posts();
		if ( ! empty( $featured_posts ) ) {
			kh_news_add_displayed_ids( wp_list_pluck( $featured_posts, 'ID' ) );
		}

		if ( $show_hero_mosaic ) {
			$hero_post      = ! empty( $featured_posts[0] ) ? $featured_posts[0] : null;
			$tile_posts     = array_slice( $featured_posts, 1, 2 );
			$trending_posts = $show_trending ? array_slice( $featured_posts, 3, 4 ) : array();
		} else {
			$hero_post      = null;
			$tile_posts     = array();
			$trending_posts = $show_trending ? array_slice( $featured_posts, 0, 4 ) : array();
		}
		?>

		<?php if ( $hero_post ) : ?>
			<!-- 1. Jannah-Style Magazine Hero Mosaic -->
			<section class="kh-hero-mosaic" aria-label="<?php esc_attr_e( 'Featured Stories', 'kanohost-news-pro' ); ?>">
				<div class="kh-hero-main">
					<?php
					$post = $hero_post;
					setup_postdata( $post );
					$categories = get_the_category( $post->ID );
					?>
					<article class="kh-hero-card">
						<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="kh-hero-img-wrap">
							<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
								<?php echo get_the_post_thumbnail( $post->ID, 'kh-hero', array( 'class' => 'kh-hero-img', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
							<?php else : ?>
								<div class="kh-img-placeholder kh-hero-img" aria-hidden="true"></div>
							<?php endif; ?>
							<div class="kh-hero-overlay">
								<?php if ( ! empty( $categories ) ) : ?>
									<span class="kh-badge"><?php echo esc_html( $categories[0]->name ); ?></span>
								<?php endif; ?>
								<h1 class="kh-hero-title"><?php echo esc_html( kh_news_get_safe_title( $post->ID ) ); ?></h1>
								<div class="kh-meta kh-meta-light">
									<time datetime="<?php echo esc_attr( get_the_date( 'c', $post->ID ) ); ?>">
										<?php echo esc_html( get_the_date( '', $post->ID ) ); ?>
									</time>
									<span>&bull;</span>
									<span><?php echo esc_html( get_the_author_meta( 'display_name', (int) $post->post_author ) ); ?></span>
									<span>&bull;</span>
									<span><?php echo esc_html( kh_news_reading_time( $post->ID ) ); ?></span>
								</div>
							</div>
						</a>
					</article>
					<?php wp_reset_postdata(); ?>
				</div>

				<?php if ( ! empty( $tile_posts ) ) : ?>
					<div class="kh-hero-tiles">
						<?php
						foreach ( $tile_posts as $post ) :
							setup_postdata( $post );
							$cat = get_the_category( $post->ID );
							?>
							<article class="kh-hero-tile">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="kh-hero-img-wrap">
									<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
										<?php echo get_the_post_thumbnail( $post->ID, 'kh-card', array( 'class' => 'kh-hero-img', 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<div class="kh-img-placeholder kh-hero-img" aria-hidden="true"></div>
									<?php endif; ?>
									<div class="kh-hero-overlay">
										<?php if ( ! empty( $cat ) ) : ?>
											<span class="kh-badge kh-badge-primary"><?php echo esc_html( $cat[0]->name ); ?></span>
										<?php endif; ?>
										<h2 class="kh-hero-tile-title"><?php echo esc_html( kh_news_get_safe_title( $post->ID ) ); ?></h2>
										<time class="kh-meta kh-meta-light" datetime="<?php echo esc_attr( get_the_date( 'c', $post->ID ) ); ?>">
											<?php echo esc_html( get_the_date( '', $post->ID ) ); ?>
										</time>
									</div>
								</a>
							</article>
							<?php
						endforeach;
						wp_reset_postdata();
						?>
					</div>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<!-- 2. Trending Numbered Strip -->
		<?php if ( ! empty( $trending_posts ) ) : ?>
			<section class="kh-trending-strip" aria-label="<?php esc_attr_e( 'Trending Stories', 'kanohost-news-pro' ); ?>">
				<?php
				$kh_index = 1;
				foreach ( $trending_posts as $post ) :
					setup_postdata( $post );
					$cat = get_the_category( $post->ID );
					?>
					<article class="kh-trending-pill-card">
						<span class="kh-trending-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $kh_index ) ); ?></span>
						<div>
							<?php if ( ! empty( $cat ) ) : ?>
								<span class="kh-cat-text"><?php echo esc_html( $cat[0]->name ); ?></span>
							<?php endif; ?>
							<h3 class="kh-side-title">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
									<?php echo esc_html( kh_news_get_safe_title( $post->ID ) ); ?>
								</a>
							</h3>
						</div>
					</article>
					<?php
					$kh_index++;
				endforeach;
				wp_reset_postdata();
				?>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<!-- 3. Main News Feed + Sticky Sidebar -->
		<div class="kh-content-layout">
			<section class="kh-news-feed">
				<h2 class="kh-section-title"><?php esc_html_e( 'Latest News', 'kanohost-news-pro' ); ?></h2>
				<div class="kh-card-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<div class="kh-pagination">
					<?php
					the_posts_pagination( array(
						'mid_size'  => 2,
						'prev_text' => esc_html__( '« Previous', 'kanohost-news-pro' ),
						'next_text' => esc_html__( 'Next »', 'kanohost-news-pro' ),
					) );
					?>
				</div>
			</section>

			<?php get_sidebar(); ?>
		</div>
	<?php elseif ( is_paged() || empty( $featured_posts ) ) : ?>
		<div class="kh-empty-box kh-empty-box--center">
			<h2><?php esc_html_e( 'No articles found', 'kanohost-news-pro' ); ?></h2>
			<p><?php esc_html_e( 'Please check back soon for the latest updates.', 'kanohost-news-pro' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
