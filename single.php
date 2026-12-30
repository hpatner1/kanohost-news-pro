<?php
/**
 * Single Post template for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div id="kh-reading-progress" class="kh-reading-progress" aria-hidden="true"></div>

<div class="kh-container kh-page-wrap">
	<div class="kh-single-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'kh-article' ); ?> itemscope itemtype="https://schema.org/NewsArticle">
			<?php
			while ( have_posts() ) :
				the_post();
				$categories = get_the_category();
				$post_url   = rawurlencode( get_permalink() );
				$post_title = rawurlencode( get_the_title() );
				$publisher_logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : get_site_icon_url();
				?>
				<meta itemprop="url" content="<?php echo esc_url( get_permalink() ); ?>">
				<meta itemprop="mainEntityOfPage" content="<?php echo esc_url( get_permalink() ); ?>">
				<?php if ( kh_news_get_option( 'show_breadcrumbs', 1 ) ) : ?>
					<nav class="kh-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kanohost-news-pro' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kanohost-news-pro' ); ?></a>
						<?php if ( ! empty( $categories ) ) : ?>
							<span>&rsaquo;</span>
							<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>">
								<?php echo esc_html( $categories[0]->name ); ?>
							</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

				<header class="kh-article-header">
					<?php if ( ! empty( $categories ) ) : ?>
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" class="kh-badge kh-badge-primary">
							<?php echo esc_html( $categories[0]->name ); ?>
						</a>
					<?php endif; ?>

					<h1 class="kh-article-title" itemprop="headline"><?php echo esc_html( get_the_title() ); ?></h1>

					<div class="kh-article-meta">
						<span itemprop="author" itemscope itemtype="https://schema.org/Person">
							<?php esc_html_e( 'By:', 'kanohost-news-pro' ); ?> <strong itemprop="name"><?php echo esc_html( get_the_author() ); ?></strong>
						</span>
						<span>&bull;</span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished">
							<?php echo esc_html( get_the_date( 'F j, Y, g:i a' ) ); ?>
						</time>
						<meta itemprop="dateModified" content="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
						<span itemprop="publisher" itemscope itemtype="https://schema.org/Organization" class="kh-schema-publisher">
							<meta itemprop="name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
							<meta itemprop="url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php if ( $publisher_logo ) : ?>
								<span itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
									<meta itemprop="url" content="<?php echo esc_url( $publisher_logo ); ?>">
								</span>
							<?php endif; ?>
						</span>
						<?php if ( kh_news_get_option( 'show_reading_time', 1 ) ) : ?>
							<span>&bull;</span>
							<span><?php echo esc_html( kh_news_reading_time() ); ?></span>
						<?php endif; ?>
					</div>
				</header>

				<?php $kh_featured_style = kh_news_resolve_setting( 'featured_style', get_the_ID() ); ?>
				<?php if ( has_post_thumbnail() && 'hidden' !== $kh_featured_style ) : ?>
					<div class="kh-article-featured-img">
						<?php the_post_thumbnail( 'wide' === $kh_featured_style ? 'full' : 'large', array( 'itemprop' => 'image', 'fetchpriority' => 'high' ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( kh_news_get_option( 'enable_font_sizer', 1 ) || kh_news_get_option( 'enable_bookmarks_desktop', 1 ) || kh_news_get_option( 'enable_bookmarks_mobile', 1 ) ) : ?>
					<div class="kh-reading-toolbar" role="toolbar" aria-label="<?php esc_attr_e( 'Reading controls', 'kanohost-news-pro' ); ?>">
						<?php if ( kh_news_get_option( 'enable_font_sizer', 1 ) ) : ?>
							<div class="kh-font-sizer">
								<button type="button" class="kh-tool-btn" data-font-action="dec" aria-label="<?php esc_attr_e( 'Decrease text size', 'kanohost-news-pro' ); ?>">A&minus;</button>
								<button type="button" class="kh-tool-btn" data-font-action="reset" aria-label="<?php esc_attr_e( 'Reset text size', 'kanohost-news-pro' ); ?>">A</button>
								<button type="button" class="kh-tool-btn" data-font-action="inc" aria-label="<?php esc_attr_e( 'Increase text size', 'kanohost-news-pro' ); ?>">A+</button>
							</div>
						<?php endif; ?>

						<?php if ( kh_news_get_option( 'enable_bookmarks_desktop', 1 ) || kh_news_get_option( 'enable_bookmarks_mobile', 1 ) ) : ?>
							<button
								type="button"
								class="kh-tool-btn kh-bookmark-toggle"
								data-post-id="<?php echo esc_attr( (string) get_the_ID() ); ?>"
								data-post-title="<?php echo esc_attr( get_the_title() ); ?>"
								data-post-url="<?php echo esc_url( get_permalink() ); ?>"
								aria-pressed="false"
							>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
								<span class="kh-bm-label"><?php esc_html_e( 'Save', 'kanohost-news-pro' ); ?></span>
							</button>
						<?php endif; ?>

						<button type="button" class="kh-tool-btn" id="kh-print-article" aria-label="<?php esc_attr_e( 'Print article', 'kanohost-news-pro' ); ?>">
							<?php esc_html_e( 'Print', 'kanohost-news-pro' ); ?>
						</button>
					</div>
				<?php endif; ?>

				<?php kh_news_render_ad_slot( 'ad_post_top' ); ?>
				<?php if ( kh_news_get_option( 'enable_toc', 1 ) ) : ?>
					<nav id="kh-auto-toc" class="kh-auto-toc" aria-label="<?php esc_attr_e( 'Table of contents', 'kanohost-news-pro' ); ?>" hidden></nav>
				<?php endif; ?>
				<div class="kh-article-content <?php echo esc_attr( kh_news_get_option( 'enable_drop_cap', 0 ) ? 'has-drop-cap' : '' ); ?>" itemprop="articleBody" <?php echo kh_news_get_option( 'enable_image_lightbox', 1 ) ? 'data-lightbox="1"' : ''; ?>>
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<div class="kh-pagination">',
						'after'  => '</div>',
					) );
					?>
				</div>
				<?php kh_news_render_ad_slot( 'ad_post_bottom' ); ?>

				<?php if ( kh_news_resolve_setting( 'show_share_buttons', get_the_ID() ) ) : ?>
				<!-- Social Share Bar -->
				<div class="kh-share-bar" aria-label="<?php esc_attr_e( 'Share article', 'kanohost-news-pro' ); ?>">
					<span class="kh-share-label"><?php esc_html_e( 'Share:', 'kanohost-news-pro' ); ?></span>
					<a class="kh-share-btn kh-share-wa" href="<?php echo esc_url( 'https://wa.me/?text=' . $post_title . '%20' . $post_url ); ?>" target="_blank" rel="noopener noreferrer">
						WhatsApp
					</a>
					<a class="kh-share-btn kh-share-x" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . $post_title . '&url=' . $post_url ); ?>" target="_blank" rel="noopener noreferrer">
						X (Twitter)
					</a>
					<a class="kh-share-btn kh-share-fb" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $post_url ); ?>" target="_blank" rel="noopener noreferrer">
						Facebook
					</a>
					<a class="kh-share-btn kh-share-tg" href="<?php echo esc_url( 'https://t.me/share/url?url=' . $post_url . '&text=' . $post_title ); ?>" target="_blank" rel="noopener noreferrer">
						Telegram
					</a>
					<a class="kh-share-btn kh-share-li" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $post_url ); ?>" target="_blank" rel="noopener noreferrer">
						LinkedIn
					</a>
					<a class="kh-share-btn kh-share-em" href="<?php echo esc_url( 'mailto:?subject=' . $post_title . '&body=' . $post_url ); ?>" rel="noopener noreferrer">
						Email
					</a>
					<button
						id="kh-copy-link"
						type="button"
						class="kh-share-btn kh-share-cp"
						data-url="<?php echo esc_url( get_permalink() ); ?>"
						data-label-default="<?php esc_attr_e( 'Copy Link', 'kanohost-news-pro' ); ?>"
						data-label-copied="<?php esc_attr_e( 'Copied!', 'kanohost-news-pro' ); ?>"
					>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
						<span class="kh-copy-text" role="status" aria-live="polite"><?php esc_html_e( 'Copy Link', 'kanohost-news-pro' ); ?></span>
					</button>
				</div>
				<?php endif; ?>

				<?php the_tags( '<div class="kh-article-tags"><span>' . esc_html__( 'Tags:', 'kanohost-news-pro' ) . '</span> ', ' ', '</div>' ); ?>

				<?php if ( kh_news_resolve_setting( 'show_author_box', get_the_ID() ) ) : ?>
				<!-- Author Bio Box -->
				<div class="kh-author-box">
					<div class="kh-author-avatar">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 68, '', get_the_author(), array( 'loading' => 'lazy' ) ); ?>
					</div>
					<div>
						<h3 class="kh-author-name"><?php echo esc_html( get_the_author() ); ?></h3>
						<p class="kh-author-bio">
							<?php
							$bio = get_the_author_meta( 'description' );
							echo esc_html( $bio ? $bio : sprintf( __( 'Writer at %s.', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ) );
							?>
						</p>
					</div>
				</div>
				<?php endif; ?>

				<?php
				$prev_post = get_previous_post();
				$next_post = get_next_post();
				if ( $prev_post || $next_post ) :
					?>
					<nav class="kh-post-nav" aria-label="<?php esc_attr_e( 'Post Navigation', 'kanohost-news-pro' ); ?>">
						<div>
							<?php if ( $prev_post ) : ?>
								<a class="kh-post-nav-link" href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>">
									<span class="kh-post-nav-label">&laquo; <?php esc_html_e( 'Previous Article', 'kanohost-news-pro' ); ?></span>
									<strong><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></strong>
								</a>
							<?php endif; ?>
						</div>
						<div>
							<?php if ( $next_post ) : ?>
								<a class="kh-post-nav-link" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>">
									<span class="kh-post-nav-label"><?php esc_html_e( 'Next Article', 'kanohost-news-pro' ); ?> &raquo;</span>
									<strong><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></strong>
								</a>
							<?php endif; ?>
						</div>
					</nav>
				<?php endif; ?>

				<!-- Related Posts -->
				<?php
				if ( kh_news_resolve_setting( 'show_related_posts', get_the_ID() ) ) :
					$related_query = kh_news_get_related_posts( get_the_ID(), 3 );
					if ( $related_query->have_posts() ) :
						?>
						<section class="kh-related-section" aria-label="<?php esc_attr_e( 'Related Articles', 'kanohost-news-pro' ); ?>">
							<h2 class="kh-section-title"><?php esc_html_e( 'Related Articles', 'kanohost-news-pro' ); ?></h2>
							<div class="kh-related-grid">
								<?php
								while ( $related_query->have_posts() ) :
									$related_query->the_post();
									get_template_part( 'template-parts/content', 'card' );
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						</section>
						<?php
					endif;
				endif;
				?>

				<?php
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
				?>
			<?php endwhile; ?>
		</article>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php get_footer(); ?>
