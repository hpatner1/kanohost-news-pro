<?php
/**
 * Reusable News Card Template Part (Jannah-Style Editorial Card)
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories  = get_the_category();
$heading_tag = ( is_home() || is_front_page() ) ? 'h3' : 'h2';
$kh_title    = kh_news_get_safe_title();
$kh_excerpt  = kh_news_get_clean_excerpt( null, ( is_archive() || is_search() ) ? absint( kh_news_get_option( 'archive_excerpt_length', 18 ) ) : 18 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kh-card' ); ?>>
	<div class="kh-card-img-link">
		<a href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( $kh_title ); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'kh-card', array( 'class' => 'kh-card-img', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
			<?php else : ?>
				<div class="kh-img-placeholder kh-card-img" aria-hidden="true"></div>
			<?php endif; ?>
		</a>
		<?php if ( ! empty( $categories ) ) : ?>
			<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" class="kh-card-badge">
				<?php echo esc_html( $categories[0]->name ); ?>
			</a>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'enable_bookmarks', 1 ) ) : ?>
			<button
				type="button"
				class="kh-card-bm kh-bookmark-toggle"
				data-post-id="<?php echo esc_attr( (string) get_the_ID() ); ?>"
				data-post-title="<?php echo esc_attr( $kh_title ); ?>"
				data-post-url="<?php echo esc_url( get_permalink() ); ?>"
				aria-pressed="false"
				aria-label="<?php esc_attr_e( 'Save article', 'kanohost-news-pro' ); ?>"
				title="<?php esc_attr_e( 'Save article', 'kanohost-news-pro' ); ?>"
			>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
			</button>
		<?php endif; ?>
	</div>

	<div class="kh-card-body">
		<<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="kh-card-title">
			<a href="<?php echo esc_url( get_permalink() ); ?>">
				<?php echo esc_html( $kh_title ); ?>
			</a>
		</<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

		<p class="kh-card-excerpt">
			<?php echo esc_html( $kh_excerpt ); ?>
		</p>

		<div class="kh-card-footer-meta">
			<span class="kh-author-mini">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 22, '', get_the_author(), array( 'loading' => 'lazy' ) ); ?>
				<span><?php echo esc_html( get_the_author() ); ?></span>
			</span>
			<span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
				<?php if ( kh_news_get_option( 'show_reading_time', 1 ) ) : ?>
					&bull;
					<?php echo esc_html( kh_news_reading_time() ); ?>
				<?php endif; ?>
			</span>
		</div>
	</div>
</article>
