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
$footer_cols    = min( 4, max( 1, absint( kh_news_get_option( 'footer_columns', 3 ) ) ) );
$footer_layout  = kh_news_get_option( 'footer_layout', 'columns' );
if ( ! in_array( $footer_layout, array( 'columns', 'classic', 'minimal', 'brand' ), true ) ) {
	$footer_layout = 'columns';
}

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
		<?php if ( 'brand' === $footer_layout ) : ?>
			<div class="kh-footer-grid kh-footer-brand-grid">
				<div class="kh-footer-column kh-footer-brand">
					<h3 class="kh-footer-title"><?php kh_news_render_brand( 'footer' ); ?></h3>
					<p class="kh-footer-desc">
						<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
					</p>
					<?php if ( $show_social ) : ?>
						<?php kh_news_render_social_links( 'kh-footer-social' ); ?>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ( 'minimal' === $footer_layout ) : ?>
			<div class="kh-footer-grid kh-footer-minimal-grid">
				<div class="kh-footer-column">
					<h3 class="kh-footer-title"><?php kh_news_render_brand( 'footer' ); ?></h3>
					<p class="kh-footer-desc">
						<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
					</p>
					<?php if ( $show_social ) : ?>
						<?php kh_news_render_social_links( 'kh-footer-social' ); ?>
					<?php endif; ?>
				</div>
				<div class="kh-footer-column">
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
					<?php else : ?>
						<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'kanohost-news-pro' ); ?>">
							<?php
							wp_nav_menu( array(
								'theme_location' => kh_news_get_option( 'footer_menu_location', 'footer' ),
								'container'      => false,
								'menu_class'     => 'kh-footer-menu',
								'fallback_cb'    => false,
							) );
							?>
						</nav>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ( 'classic' === $footer_layout ) : ?>
			<div class="kh-footer-grid kh-footer-classic-grid">
				<div class="kh-footer-column">
					<h3 class="kh-footer-title">
						<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
					</h3>
					<p class="kh-footer-desc">
						<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
					</p>
					<?php if ( $show_social ) : ?>
						<?php kh_news_render_social_links( 'kh-footer-social' ); ?>
					<?php endif; ?>
				</div>
				<div class="kh-footer-column">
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
				</div>
				<div class="kh-footer-column">
					<h4 class="kh-footer-heading"><?php esc_html_e( 'Quick Links', 'kanohost-news-pro' ); ?></h4>
					<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'kanohost-news-pro' ); ?>">
						<?php
						wp_nav_menu( array(
							'theme_location' => kh_news_get_option( 'footer_menu_location', 'footer' ),
							'container'      => false,
							'menu_class'     => 'kh-footer-menu',
							'fallback_cb'    => false,
						) );
						?>
					</nav>
				</div>
			</div>
		<?php else : ?>
			<div class="kh-footer-grid">
				<div class="kh-footer-column">
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php else : ?>
						<h3 class="kh-footer-title"><?php kh_news_render_brand( 'footer' ); ?></h3>
						<p class="kh-footer-desc">
							<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
						</p>
						<?php if ( $show_social ) : ?>
							<?php kh_news_render_social_links( 'kh-footer-social' ); ?>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<?php for ( $col = 2; $col <= $footer_cols; $col++ ) : ?>
					<div class="kh-footer-column">
						<?php if ( is_active_sidebar( 'footer-' . $col ) ) : ?>
							<?php dynamic_sidebar( 'footer-' . $col ); ?>
						<?php elseif ( 2 === $col ) : ?>
							<?php if ( $show_cats ) : ?>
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
										'theme_location' => kh_news_get_option( 'footer_menu_location', 'footer' ),
										'container'      => false,
										'menu_class'     => 'kh-footer-menu',
										'fallback_cb'    => false,
									) );
									?>
								</nav>
							<?php endif; ?>
						<?php elseif ( 3 === $col || 4 === $col ) : ?>
							<?php if ( 3 === $col ) : ?>
								<h4 class="kh-footer-heading"><?php esc_html_e( 'Quick Links', 'kanohost-news-pro' ); ?></h4>
								<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'kanohost-news-pro' ); ?>">
									<?php
									wp_nav_menu( array(
										'theme_location' => kh_news_get_option( 'footer_menu_location', 'footer' ),
										'container'      => false,
										'menu_class'     => 'kh-footer-menu',
										'fallback_cb'    => false,
									) );
									?>
								</nav>
							<?php else : ?>
								<?php echo kh_news_render_newsletter_cta( array( 'style' => 'dark' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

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

<?php if ( kh_news_get_option( 'enable_bookmarks_desktop', 1 ) || kh_news_get_option( 'enable_bookmarks_mobile', 1 ) ) : ?>
	<!-- Client-Side Saved Articles Drawer -->
	<div id="kh-bookmarks-backdrop" class="kh-drawer-backdrop" hidden></div>
	<aside id="kh-bookmarks-drawer" class="kh-side-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Saved Articles', 'kanohost-news-pro' ); ?>" tabindex="-1" inert hidden>
		<div class="kh-drawer-head">
			<strong><?php esc_html_e( 'Saved Articles', 'kanohost-news-pro' ); ?></strong>
			<button type="button" class="kh-icon-btn" id="kh-bookmarks-close" aria-label="<?php esc_attr_e( 'Close saved articles', 'kanohost-news-pro' ); ?>">&times;</button>
		</div>
		<div id="kh-bookmarks-list" class="kh-bookmarks-list"></div>
	</aside>
<?php endif; ?>

<?php if ( kh_news_get_option( 'enable_mobile_bottom_bar', 1 ) ) : ?>
	<?php
	$kh_mb_cats     = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 1, 'hide_empty' => true ) );
	$kh_mb_cat_url  = ! empty( $kh_mb_cats ) ? get_category_link( $kh_mb_cats[0]->term_id ) : home_url( '/' );
	?>
	<!-- Thumb-Friendly Mobile Bottom Quick Bar -->
	<nav class="kh-mobile-bottom-bar" aria-label="<?php esc_attr_e( 'Mobile quick navigation', 'kanohost-news-pro' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mb-item <?php echo esc_attr( is_front_page() || is_home() ? 'is-active' : '' ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
			<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_home', __( 'Home', 'kanohost-news-pro' ) ) ); ?></span>
		</a>
		<?php if ( kh_news_get_option( 'show_header_search_mobile', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-search-toggle">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_search', __( 'Search', 'kanohost-news-pro' ) ) ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'mobile_bar_categories', 1 ) ) : ?>
			<a href="<?php echo esc_url( $kh_mb_cat_url ); ?>" class="kh-mb-item">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
				<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_topics', __( 'Topics', 'kanohost-news-pro' ) ) ); ?></span>
			</a>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'enable_bookmarks_mobile', 1 ) && kh_news_get_option( 'mobile_bar_saved', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-bookmarks-toggle">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
				<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_saved', __( 'Saved', 'kanohost-news-pro' ) ) ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'show_mobile_menu', 1 ) && kh_news_get_option( 'mobile_bar_menu', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-mobile-toggle">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_menu', __( 'Menu', 'kanohost-news-pro' ) ) ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( kh_news_get_option( 'mobile_bar_top', 1 ) ) : ?>
			<button type="button" class="kh-mb-item" data-trigger="kh-back-to-top">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
				<span><?php echo esc_html( (string) kh_news_get_option( 'mobile_bar_label_top', __( 'Top', 'kanohost-news-pro' ) ) ); ?></span>
			</button>
		<?php endif; ?>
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
