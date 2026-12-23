<?php
/**
 * Page template for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kh-container kh-page-wrap">
	<div class="kh-single-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'kh-article' ); ?>>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<?php if ( '1' !== get_post_meta( get_the_ID(), 'kh_page_hide_title', true ) ) : ?>
					<header class="kh-article-header">
						<h1 class="kh-article-title"><?php echo esc_html( get_the_title() ); ?></h1>
					</header>
				<?php endif; ?>

				<div class="kh-article-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<div class="kh-pagination">',
						'after'  => '</div>',
					) );
					?>
				</div>
			<?php endwhile; ?>
		</article>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php get_footer(); ?>
