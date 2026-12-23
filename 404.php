<?php
/**
 * 404 Error Page template (v2.0 Rich Recovery Page)
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$kh_404_cats = get_categories( array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => 6,
	'hide_empty' => true,
) );
?>

<div class="kh-container kh-404-wrap">
	<div class="kh-404-box">
		<h1 class="kh-404-code">404</h1>
		<h2 style="margin: 14px 0 10px; font-size: var(--kh-text-xl);">
			<?php esc_html_e( 'Page not found!', 'kanohost-news-pro' ); ?>
		</h2>
		<p style="color: var(--kh-text-muted); margin-bottom: 24px;">
			<?php esc_html_e( 'The page you are looking for may have been moved or deleted. Search below or explore trending stories.', 'kanohost-news-pro' ); ?>
		</p>
		<div style="margin-bottom: 20px; display: flex; justify-content: center;">
			<?php get_search_form(); ?>
		</div>
		<?php if ( ! empty( $kh_404_cats ) ) : ?>
			<div class="kh-cat-chips" style="justify-content: center; margin-bottom: 24px;">
				<?php foreach ( $kh_404_cats as $cat ) : ?>
					<a class="kh-cat-chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-btn-primary">
			<?php esc_html_e( 'Back to Home', 'kanohost-news-pro' ); ?>
		</a>
	</div>

	<div style="margin-top: 40px;">
		<?php
		echo kh_news_render_section( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'title'  => __( 'Trending Now', 'kanohost-news-pro' ),
			'layout' => 'grid-3col',
			'count'  => 3,
			'dedupe' => false,
		) );
		?>
	</div>
</div>

<?php get_footer(); ?>
