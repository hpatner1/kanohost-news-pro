<?php
/**
 * Front page template (v2.0 Flagship Editorial Showcase).
 *
 * Works whether WordPress is configured to show latest posts or a static Home page.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Show editor-authored page content above the news sections on a static front page.
if ( is_page() && have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$page_content = trim( (string) get_the_content() );
		if ( '' !== $page_content ) :
			?>
			<section class="kh-container kh-front-page-content">
				<div class="kh-article-content">
					<?php the_content(); ?>
				</div>
			</section>
			<?php
		endif;
	endwhile;
endif;

$home_posts_count = absint( kh_news_get_option( 'home_posts_count', 0 ) );
if ( 0 === $home_posts_count ) {
	$home_posts_count = 8;
}

$featured_category = absint( kh_news_get_option( 'featured_category', 0 ) );
$featured_term     = $featured_category ? get_category( $featured_category ) : null;
$featured_slug     = ( $featured_term && ! is_wp_error( $featured_term ) ) ? $featured_term->slug : '';
?>

<div class="kh-page-wrap kh-front-page">
	<?php if ( kh_news_get_option( 'show_hero_mosaic', 1 ) ) : ?>
		<?php
		echo kh_news_render_section( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'title'        => __( 'Top Stories', 'kanohost-news-pro' ),
			'layout'       => 'bento',
			'count'        => 4,
			'category'     => $featured_slug,
			'dedupe'       => true,
			'lead_heading' => 'h1',
		) );
		?>
	<?php endif; ?>

	<?php if ( kh_news_get_option( 'show_trending', 1 ) ) : ?>
		<?php
		echo kh_news_render_section( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'title'  => __( 'Quick Briefings', 'kanohost-news-pro' ),
			'layout' => 'grid-4col',
			'tone'   => 'subtle',
			'count'  => 4,
			'dedupe' => true,
		) );
		?>
	<?php endif; ?>

	<?php
	echo kh_news_render_section( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		'title'      => __( 'Latest News', 'kanohost-news-pro' ),
		'layout'     => kh_news_get_option( 'home_layout', 'grid' ),
		'sidebar'    => kh_news_get_option( 'sidebar_position', 'right' ),
		'count'      => $home_posts_count,
		'orderby'    => 'date',
		'dedupe'     => true,
		'pagination' => true,
	) );
	?>

	<?php if ( (bool) kh_news_get_option( 'show_home_newsletter', 1 ) ) : ?>
		<div class="kh-container">
			<?php echo kh_news_render_newsletter_cta( array( 'style' => 'gradient' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
