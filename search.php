<?php
/**
 * Search results template for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kh-container kh-page-wrap">
	<header class="kh-archive-header">
		<h1 class="kh-archive-title">
			<?php esc_html_e( 'Search results for:', 'kanohost-news-pro' ); ?>
			<span class="kh-search-term">&ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</span>
		</h1>
		<?php get_search_form(); ?>
	</header>

	<div class="kh-content-layout">
		<section class="kh-news-feed">
			<?php if ( have_posts() ) : ?>
				<div class="kh-card-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<?php if ( kh_news_get_option( 'archive_show_pagination', 1 ) ) : ?>
					<div class="kh-pagination">
						<?php
						the_posts_pagination( array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( '« Previous', 'kanohost-news-pro' ),
							'next_text' => esc_html__( 'Next »', 'kanohost-news-pro' ),
						) );
						?>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<div class="kh-empty-box" style="text-align: center;">
					<h2 style="margin-top: 0;"><?php esc_html_e( 'No results found', 'kanohost-news-pro' ); ?></h2>
					<p class="kh-meta" style="justify-content: center;">
						<?php esc_html_e( 'Please try again with different keywords.', 'kanohost-news-pro' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</section>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php get_footer(); ?>
