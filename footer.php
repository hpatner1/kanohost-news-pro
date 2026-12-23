<?php
/**
 * Footer template for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kh_hide_footer = is_page() && '1' === get_post_meta( get_the_ID(), 'kh_page_hide_footer', true );
$show_cats      = (bool) kh_news_get_option( 'show_footer_cats', 1 );
$show_social    = (bool) kh_news_get_option( 'show_footer_social', 1 );
$show_top       = (bool) kh_news_get_option( 'show_back_to_top', 1 );
$footer_cols    = absint( kh_news_get_option( 'footer_columns', 3 ) );

$footer_cats = ( ! $kh_hide_footer && $show_cats ) ? get_categories( array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => 8,
	'hide_empty' => true,
) ) : array();
?>
</main><!-- #primary -->

<?php if ( ! $kh_hide_footer ) : ?>
<footer class="kh-footer">
	<div class="kh-container">
		<div class="kh-footer-grid">
			<div class="kh-footer-column">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
				<h3 class="kh-footer-title">
					<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				</h3>
				<p class="kh-footer-desc">
					<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
				</p>
				<?php if ( $show_social ) : ?>
					<?php kh_news_render_social_links( 'kh-footer-social' ); ?>
				<?php endif; ?>
				<?php endif; ?>
			</div>

			<?php if ( $footer_cols >= 2 ) : ?>
				<div class="kh-footer-column">
					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<?php dynamic_sidebar( 'footer-2' ); ?>
					<?php elseif ( 3 === $footer_cols && $show_cats ) : ?>
						<h4 class="kh-footer-heading"><?php esc_html_e( 'Categories', 'kanohost-news-pro' ); ?></h4>
						<?php if ( ! empty( $footer_cats ) ) : ?>
							<ul class="kh-footer-cat-list">
								<?php foreach ( $footer_cats as $cat ) : ?>
									<li>
										<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
											<?php echo esc_html( $cat->name ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					<?php else : ?>
						<h4 class="kh-footer-heading"><?php esc_html_e( 'Quick Links', 'kanohost-news-pro' ); ?></h4>
						<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'kanohost-news-pro' ); ?>">
							<?php
							wp_nav_menu( array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'kh-footer-menu',
								'fallback_cb'    => false,
							) );
							?>
						</nav>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( 3 === $footer_cols ) : ?>
				<div class="kh-footer-column">
					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<?php dynamic_sidebar( 'footer-3' ); ?>
					<?php elseif ( $show_cats ) : ?>
					<h4 class="kh-footer-heading"><?php esc_html_e( 'Quick Links', 'kanohost-news-pro' ); ?></h4>
					<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'kanohost-news-pro' ); ?>">
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'kh-footer-menu',
							'fallback_cb'    => false,
						) );
						?>
					</nav>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="kh-footer-bottom">
			<span class="kh-footer-copyright" data-site="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php echo esc_html( kh_news_get_copyright_text() ); ?>
			</span>
			<?php if ( $show_top ) : ?>
				<button id="kh-back-to-top" class="kh-back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to Top', 'kanohost-news-pro' ); ?>">
					&uarr; <?php esc_html_e( 'Back to Top', 'kanohost-news-pro' ); ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php if ( kh_news_get_option( 'enable_bookmarks', 1 ) ) : ?>
	<!-- Client-Side Saved Articles Drawer -->
	<div id="kh-bookmarks-backdrop" class="kh-drawer-backdrop" hidden></div>
	<aside id="kh-bookmarks-drawer" class="kh-side-drawer" aria-label="<?php esc_attr_e( 'Saved Articles', 'kanohost-news-pro' ); ?>" hidden>
		<div class="kh-drawer-head">
			<strong><?php esc_html_e( 'Saved Articles', 'kanohost-news-pro' ); ?></strong>
			<button type="button" class="kh-icon-btn" id="kh-bookmarks-close" aria-label="<?php esc_attr_e( 'Close saved articles', 'kanohost-news-pro' ); ?>">&times;</button>
		</div>
		<div id="kh-bookmarks-list" class="kh-bookmarks-list"></div>
	</aside>
<?php endif; ?>

<?php if ( kh_news_get_option( 'enable_mobile_bottom_bar', 1 ) ) : ?>
	<!-- Thumb-Friendly Mobile Bottom Quick Bar -->
	<nav class="kh-mobile-bottom-bar" aria-label="<?php esc_attr_e( 'Mobile quick navigation', 'kanohost-news-pro' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mb-item <?php echo esc_attr( is_front_page() || is_home() ? 'is-active' : '' ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
			<span><?php esc_html_e( 'Home', 'kanohost-news-pro' ); ?></span>
		</a>
		<?php if ( kh_news_get_option( 'show_header_search', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-search-toggle">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				<span><?php esc_html_e( 'Search', 'kanohost-news-pro' ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'enable_bookmarks', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-bookmarks-toggle">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
				<span><?php esc_html_e( 'Saved', 'kanohost-news-pro' ); ?></span>
			</button>
		<?php endif; ?>
		<button type="button" class="kh-mb-item" data-trigger="kh-mobile-toggle">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			<span><?php esc_html_e( 'Menu', 'kanohost-news-pro' ); ?></span>
		</button>
		<button type="button" class="kh-mb-item" data-trigger="kh-back-to-top">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
			<span><?php esc_html_e( 'Top', 'kanohost-news-pro' ); ?></span>
		</button>
	</nav>
<?php endif; ?>

<!-- Toast Notification & Image Lightbox -->
<div id="kh-toast" class="kh-toast" role="status" aria-live="polite" hidden></div>
<div id="kh-lightbox" class="kh-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image preview', 'kanohost-news-pro' ); ?>" hidden>
	<button type="button" class="kh-lightbox-close" id="kh-lightbox-close" aria-label="<?php esc_attr_e( 'Close image', 'kanohost-news-pro' ); ?>">&times;</button>
	<img id="kh-lightbox-img" src="" alt="">
</div>

<?php wp_footer(); ?>
</body>
</html>
