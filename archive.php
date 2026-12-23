<?php
/**
 * Archive template (Categories, Tags, Dates, Authors) for Kanohost News Pro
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
		<?php the_archive_title( '<h1 class="kh-archive-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="kh-archive-desc">', '</div>' ); ?>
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
				<div class="kh-empty-box">
					<p style="margin: 0;"><?php esc_html_e( 'No articles found in this archive yet.', 'kanohost-news-pro' ); ?></p>
				</div>
			<?php endif; ?>
		</section>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php get_footer(); ?>
