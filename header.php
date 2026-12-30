<?php
/**
 * Header template for Kanohost News Pro v2.0
 *
 * Includes frosted-glass sticky header, optional category rail,
 * Ctrl+K Command Search Spotlight modal, Saved Bookmarks trigger,
 * and smooth slide-over mobile drawer with backdrop.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
	// Avoid duplicating Open Graph / Twitter tags when major SEO plugins are active.
	if ( ! defined( 'WPSEO_VERSION' ) && ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'AIOSEO_VERSION' ) && is_single() && has_post_thumbnail() ) :
		?>
		<?php
		$kh_og_image = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		$kh_og_desc  = wp_strip_all_tags( (string) get_the_excerpt() );
		?>
		<meta property="og:type" content="article">
		<meta property="og:title" content="<?php echo esc_attr( get_the_title() ); ?>">
		<meta property="og:description" content="<?php echo esc_attr( $kh_og_desc ); ?>">
		<meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
		<meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<?php if ( $kh_og_image ) : ?>
			<meta property="og:image" content="<?php echo esc_url( $kh_og_image[0] ); ?>">
			<meta property="og:image:width" content="<?php echo esc_attr( (string) $kh_og_image[1] ); ?>">
			<meta property="og:image:height" content="<?php echo esc_attr( (string) $kh_og_image[2] ); ?>">
		<?php endif; ?>
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:title" content="<?php echo esc_attr( get_the_title() ); ?>">
		<meta name="twitter:description" content="<?php echo esc_attr( $kh_og_desc ); ?>">
		<?php if ( $kh_og_image ) : ?>
			<meta name="twitter:image" content="<?php echo esc_url( $kh_og_image[0] ); ?>">
		<?php endif; ?>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary">
	<?php esc_html_e( 'Skip to content', 'kanohost-news-pro' ); ?>
</a>

<?php
$kh_hide_header      = is_page() && '1' === get_post_meta( get_the_ID(), 'kh_page_hide_header', true );
$kh_show_breaking    = (bool) kh_news_get_option( 'show_breaking_news', 1 );
$kh_show_date        = (bool) kh_news_get_option( 'show_header_date', 1 );
$kh_show_search_desktop = (bool) kh_news_get_option( 'show_header_search_desktop', 1 );
$kh_show_search_mobile  = (bool) kh_news_get_option( 'show_header_search_mobile', 1 );
$kh_show_search         = $kh_show_search_desktop || $kh_show_search_mobile;
$kh_show_desktop_menu = (bool) kh_news_get_option( 'show_desktop_menu', 1 );
$kh_show_desktop_drawer = (bool) kh_news_get_option( 'show_desktop_drawer', 0 );
$kh_show_mobile_menu = (bool) kh_news_get_option( 'show_mobile_menu', 1 );
$kh_show_cat_rail    = (bool) kh_news_get_option( 'show_category_rail', 1 );
$kh_enable_bookmarks_desktop = (bool) kh_news_get_option( 'enable_bookmarks_desktop', 1 );
$kh_enable_bookmarks_mobile  = (bool) kh_news_get_option( 'enable_bookmarks_mobile', 1 );
$kh_has_social       = ! empty( kh_news_get_social_links() );
$kh_rail_cats        = array();
if ( ! $kh_hide_header ) :
	if ( $kh_show_cat_rail ) {
		$kh_rail_cats = get_transient( 'kh_category_rail_cats' );
		if ( false === $kh_rail_cats ) {
			$kh_rail_cats = get_categories( array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 10,
				'hide_empty' => true,
			) );
			set_transient( 'kh_category_rail_cats', $kh_rail_cats, 30 * MINUTE_IN_SECONDS );
		}
	}
	?>
<div class="kh-topbar">
	<div class="kh-container kh-topbar-inner">
		<div class="kh-breaking">
			<?php if ( $kh_show_breaking ) : ?>
				<span class="kh-breaking-pill">
					<span class="kh-pulse-dot" aria-hidden="true"></span>
					<?php echo esc_html( (string) kh_news_get_option( 'breaking_label', __( 'Breaking News', 'kanohost-news-pro' ) ) ); ?>
				</span>
				<?php if ( 'latest_posts' === kh_news_get_option( 'breaking_ticker_mode', 'static' ) ) : ?>
				<?php
				$kh_ticker_posts = get_transient( 'kh_breaking_ticker_posts' );
				if ( false === $kh_ticker_posts ) {
					$kh_ticker_posts = get_posts( array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 5,
						'ignore_sticky_posts' => 1,
						'no_found_rows'       => true,
					) );
					set_transient( 'kh_breaking_ticker_posts', $kh_ticker_posts, 15 * MINUTE_IN_SECONDS );
				}
				?>
					<?php if ( ! empty( $kh_ticker_posts ) ) : ?>
						<div class="kh-ticker-wrap" data-ticker-auto="1" aria-live="off">
							<div class="kh-ticker-items">
								<?php foreach ( $kh_ticker_posts as $ti => $tp ) : ?>
									<a class="kh-ticker-item <?php echo 0 === $ti ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_permalink( $tp->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $tp->ID ) ); ?>
									</a>
								<?php endforeach; ?>
							</div>
							<div class="kh-ticker-controls">
								<button type="button" class="kh-ticker-btn" data-ticker-dir="-1" aria-label="<?php esc_attr_e( 'Previous headline', 'kanohost-news-pro' ); ?>">&lsaquo;</button>
								<button type="button" class="kh-ticker-btn" data-ticker-dir="1" aria-label="<?php esc_attr_e( 'Next headline', 'kanohost-news-pro' ); ?>">&rsaquo;</button>
							</div>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<span class="kh-breaking-text">
						<?php echo esc_html( str_replace( 'Kanohost News Pro', get_bloginfo( 'name' ), (string) kh_news_get_option( 'breaking_text' ) ) ); ?>
					</span>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="kh-topbar-right">
			<?php if ( $kh_has_social ) : ?>
				<?php kh_news_render_social_links( 'kh-topbar-social' ); ?>
			<?php endif; ?>
			<?php if ( $kh_show_date ) : ?>
				<span class="kh-date">
					<?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?>
				</span>
			<?php endif; ?>
			<button
				id="kh-theme-toggle"
				class="kh-theme-toggle"
				type="button"
				aria-label="<?php esc_attr_e( 'Switch to dark mode', 'kanohost-news-pro' ); ?>"
				aria-pressed="false"
				data-label-dark="<?php esc_attr_e( 'Dark Mode', 'kanohost-news-pro' ); ?>"
				data-label-light="<?php esc_attr_e( 'Light Mode', 'kanohost-news-pro' ); ?>"
				data-aria-dark="<?php esc_attr_e( 'Switch to dark mode', 'kanohost-news-pro' ); ?>"
				data-aria-light="<?php esc_attr_e( 'Switch to light mode', 'kanohost-news-pro' ); ?>"
			>
				<svg class="kh-icon-moon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
				<svg class="kh-icon-sun" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
				<span class="kh-theme-label"><?php esc_html_e( 'Dark Mode', 'kanohost-news-pro' ); ?></span>
			</button>
		</div>
	</div>
</div>

<header id="kh-header" class="kh-header">
	<div class="kh-container kh-header-inner">
		<div class="kh-brand"><?php kh_news_render_brand( 'header' ); ?></div>

		<div class="kh-header-actions">
			<?php if ( $kh_show_desktop_menu ) : ?>
			<nav class="kh-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'kanohost-news-pro' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => kh_news_get_option( 'header_menu_location', 'primary' ),
					'container'      => false,
					'menu_class'     => 'kh-menu-list',
					'fallback_cb'    => false,
				) );
				?>
			</nav>
			<?php endif; ?>

			<?php if ( $kh_enable_bookmarks_desktop || $kh_enable_bookmarks_mobile ) : ?>
				<button
					id="kh-bookmarks-toggle"
					class="kh-icon-btn kh-bookmarks-btn kh-bookmarks-header-toggle"
					type="button"
					aria-expanded="false"
					aria-controls="kh-bookmarks-drawer"
					aria-label="<?php esc_attr_e( 'Saved articles', 'kanohost-news-pro' ); ?>"
					title="<?php esc_attr_e( 'Saved articles', 'kanohost-news-pro' ); ?>"
				>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
					<span id="kh-bookmark-count" class="kh-bookmark-count" hidden>0</span>
				</button>
			<?php endif; ?>

			<?php if ( $kh_show_search ) : ?>
				<button
					id="kh-search-toggle"
					class="kh-icon-btn kh-header-search-toggle"
					type="button"
					aria-expanded="false"
					aria-controls="kh-search-modal"
					aria-label="<?php esc_attr_e( 'Open search (Ctrl+K)', 'kanohost-news-pro' ); ?>"
					title="<?php esc_attr_e( 'Search (Ctrl+K)', 'kanohost-news-pro' ); ?>"
				>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				</button>
			<?php endif; ?>

			<?php if ( $kh_show_desktop_drawer ) : ?>
			<button
				id="kh-desktop-drawer-toggle"
				class="kh-icon-btn kh-desktop-drawer-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="kh-mobile-drawer"
				aria-label="<?php esc_attr_e( 'Open desktop menu drawer', 'kanohost-news-pro' ); ?>"
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
			<?php endif; ?>
			<?php if ( $kh_show_mobile_menu ) : ?>
			<button
				id="kh-mobile-toggle"
				class="kh-icon-btn kh-mobile-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="kh-mobile-drawer"
				aria-label="<?php esc_attr_e( 'Open menu', 'kanohost-news-pro' ); ?>"
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( ! empty( $kh_rail_cats ) ) : ?>
		<nav class="kh-category-rail" aria-label="<?php esc_attr_e( 'Categories', 'kanohost-news-pro' ); ?>" data-mega-endpoint="<?php echo esc_url( rest_url( 'kanohost/v1/posts' ) ); ?>">
			<div class="kh-container kh-category-rail-inner">
				<a class="kh-rail-pill <?php echo esc_attr( is_front_page() || is_home() ? 'is-active' : '' ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Latest', 'kanohost-news-pro' ); ?>
				</a>
				<?php foreach ( $kh_rail_cats as $kh_cat ) : ?>
					<a
						class="kh-rail-pill <?php echo esc_attr( is_category( $kh_cat->term_id ) ? 'is-active' : '' ); ?>"
						href="<?php echo esc_url( get_category_link( $kh_cat->term_id ) ); ?>"
						data-mega-cat="<?php echo esc_attr( $kh_cat->slug ); ?>"
						data-mega-name="<?php echo esc_attr( $kh_cat->name ); ?>"
					>
						<?php echo esc_html( $kh_cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
			<div id="kh-mega-panel" class="kh-mega-panel" hidden>
				<div class="kh-container">
					<div class="kh-mega-head">
						<strong id="kh-mega-title"></strong>
						<a id="kh-mega-all" href="#"><?php esc_html_e( 'View All', 'kanohost-news-pro' ); ?> &rarr;</a>
					</div>
					<div id="kh-mega-body"></div>
				</div>
			</div>
		</nav>
	<?php endif; ?>
</header>

<?php if ( $kh_show_search ) : ?>
	<!-- Ctrl+K Command Search Spotlight Modal -->
	<div id="kh-search-modal" class="kh-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search articles', 'kanohost-news-pro' ); ?>" hidden>
		<div class="kh-modal-backdrop" data-close-modal="kh-search-modal"></div>
		<div class="kh-modal-panel">
			<div class="kh-modal-head">
				<span class="kh-modal-title"><?php printf( esc_html__( 'Search %s', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?> <kbd class="kh-kbd">ESC</kbd></span>
				<button type="button" class="kh-icon-btn kh-modal-close" data-close-modal="kh-search-modal" aria-label="<?php esc_attr_e( 'Close search', 'kanohost-news-pro' ); ?>">&times;</button>
			</div>
			<?php get_search_form(); ?>
			<?php if ( ! empty( $kh_rail_cats ) ) : ?>
				<div class="kh-modal-cats">
					<span class="kh-cat-text"><?php esc_html_e( 'Popular Topics', 'kanohost-news-pro' ); ?></span>
					<div class="kh-cat-chips">
						<?php foreach ( array_slice( $kh_rail_cats, 0, 6 ) as $kh_mcat ) : ?>
							<a class="kh-cat-chip" href="<?php echo esc_url( get_category_link( $kh_mcat->term_id ) ); ?>">
								<?php echo esc_html( $kh_mcat->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>
<?php endif; ?>

<!-- Slide-Over Navigation Drawer (renders even when the header is hidden) -->
<?php if ( $kh_show_mobile_menu || $kh_show_desktop_drawer ) : ?>
<div id="kh-drawer-backdrop" class="kh-drawer-backdrop" hidden></div>
<div id="kh-mobile-drawer" class="kh-mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Navigation menu', 'kanohost-news-pro' ); ?>" aria-hidden="true" inert tabindex="-1">
	<div class="kh-drawer-head">
		<strong class="kh-brand-link"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong>
		<button id="kh-mobile-close" type="button" class="kh-icon-btn" aria-label="<?php esc_attr_e( 'Close menu', 'kanohost-news-pro' ); ?>">&times;</button>
	</div>
	<div class="kh-drawer-appearance">
		<span class="kh-drawer-appearance-label"><?php esc_html_e( 'Appearance', 'kanohost-news-pro' ); ?></span>
		<button
			class="kh-theme-toggle kh-drawer-theme-toggle"
			type="button"
			aria-label="<?php esc_attr_e( 'Switch to dark mode', 'kanohost-news-pro' ); ?>"
			aria-pressed="false"
			data-label-dark="<?php esc_attr_e( 'Dark Mode', 'kanohost-news-pro' ); ?>"
			data-label-light="<?php esc_attr_e( 'Light Mode', 'kanohost-news-pro' ); ?>"
			data-aria-dark="<?php esc_attr_e( 'Switch to dark mode', 'kanohost-news-pro' ); ?>"
			data-aria-light="<?php esc_attr_e( 'Switch to light mode', 'kanohost-news-pro' ); ?>"
		>
			<svg class="kh-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
			<svg class="kh-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
			<span class="kh-theme-label"><?php esc_html_e( 'Dark Mode', 'kanohost-news-pro' ); ?></span>
			<span class="kh-drawer-appearance-hint"><?php esc_html_e( 'Change site colors', 'kanohost-news-pro' ); ?></span>
		</button>
	</div>

	<?php if ( (bool) kh_news_get_option( 'mobile_drawer_show_search', 1 ) ) : ?>
		<form class="kh-drawer-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="skip-link" for="kh-drawer-q"><?php esc_html_e( 'Search articles', 'kanohost-news-pro' ); ?></label>
			<input id="kh-drawer-q" type="search" name="s" placeholder="<?php echo esc_attr( (string) kh_news_get_option( 'mobile_drawer_search_placeholder', __( 'Search headlines…', 'kanohost-news-pro' ) ) ); ?>">
			<button type="submit" class="kh-btn-primary"><?php echo esc_html( (string) kh_news_get_option( 'mobile_drawer_search_button', __( 'Search', 'kanohost-news-pro' ) ) ); ?></button>
		</form>
	<?php endif; ?>

	<?php if ( (bool) kh_news_get_option( 'mobile_drawer_show_categories', 1 ) && ! empty( $kh_rail_cats ) ) : ?>
		<div class="kh-drawer-section">
			<h4 class="kh-drawer-title"><?php echo esc_html( (string) kh_news_get_option( 'mobile_drawer_categories_title', __( 'Categories', 'kanohost-news-pro' ) ) ); ?></h4>
			<div class="kh-cat-chips">
				<a class="kh-cat-chip" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Latest', 'kanohost-news-pro' ); ?></a>
				<?php foreach ( array_slice( $kh_rail_cats, 0, 12 ) as $kh_dcat ) : ?>
					<a class="kh-cat-chip" href="<?php echo esc_url( get_category_link( $kh_dcat->term_id ) ); ?>">
						<?php echo esc_html( $kh_dcat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( '' !== trim( (string) kh_news_get_option( 'mobile_drawer_menu_title', '' ) ) ) : ?>
		<h4 class="kh-drawer-title kh-drawer-menu-title"><?php echo esc_html( (string) kh_news_get_option( 'mobile_drawer_menu_title', '' ) ); ?></h4>
	<?php endif; ?>
	<nav class="kh-drawer-nav" aria-label="<?php esc_attr_e( 'Mobile Menu', 'kanohost-news-pro' ); ?>">
		<?php
		wp_nav_menu( array(
			'theme_location' => kh_news_get_option( 'mobile_menu_location', 'mobile' ),
			'container'      => false,
			'menu_class'     => 'kh-mobile-menu-list',
			'fallback_cb'    => false,
		) );
		?>
	</nav>

	<?php if ( 'before_newsletter' === kh_news_get_option( 'mobile_drawer_widgets_position', 'after_newsletter' ) ) : ?>
		<?php kh_news_render_mobile_drawer_widgets(); ?>
	<?php endif; ?>

	<?php if ( (bool) kh_news_get_option( 'mobile_drawer_show_newsletter', 1 ) ) : ?>
		<div class="kh-drawer-section">
			<?php echo kh_news_render_newsletter_cta( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				'style'       => 'card',
				'badge_text'  => (string) kh_news_get_option( 'mobile_drawer_newsletter_section_title', __( 'Daily Briefing', 'kanohost-news-pro' ) ),
				'headline'    => (string) kh_news_get_option( 'mobile_drawer_newsletter_title', __( 'Get top headlines in your inbox', 'kanohost-news-pro' ) ),
				'description' => (string) kh_news_get_option( 'mobile_drawer_newsletter_description', __( 'A short, fast read — every morning.', 'kanohost-news-pro' ) ),
				'button_text' => (string) kh_news_get_option( 'mobile_drawer_newsletter_button', __( 'Subscribe', 'kanohost-news-pro' ) ),
			) ); ?>
		</div>
	<?php endif; ?>

	<?php if ( 'before_newsletter' !== kh_news_get_option( 'mobile_drawer_widgets_position', 'after_newsletter' ) ) : ?>
		<?php kh_news_render_mobile_drawer_widgets(); ?>
	<?php endif; ?>
</div>
<?php endif; ?>

<main id="primary" class="kh-main">
	<div class="kh-container">
		<?php kh_news_render_ad_slot( 'ad_header_below' ); ?>
		<?php kh_news_render_ad_slot( 'ad_mobile_header' ); ?>
	</div>
