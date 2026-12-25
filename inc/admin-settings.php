<?php
/**
 * Kanohost News Pro — Tabbed WordPress Settings API Dashboard
 *
 * Registers Appearance -> Kanohost Settings with clean English tabs:
 * General, Header, Homepage, Posts, Archives, Styling & Typography, Footer, Ads, and Tools.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme options page under Appearance.
 */
function kh_news_add_admin_menu() {
	add_theme_page(
		esc_html__( 'Kanohost News Settings', 'kanohost-news-pro' ),
		esc_html__( 'Kanohost Settings', 'kanohost-news-pro' ),
		'manage_options',
		'kanohost-news-settings',
		'kh_news_render_settings_page'
	);
}
add_action( 'admin_menu', 'kh_news_add_admin_menu' );

/**
 * Register the single settings option via Settings API.
 */
function kh_news_register_settings() {
	register_setting(
		'kh_news_settings_group',
		KH_NEWS_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_news_sanitize_options',
			'default'           => kh_news_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_news_register_settings' );

/**
 * Available tabs in the dashboard settings page.
 *
 * @return array<string, string>
 */
function kh_news_admin_tabs() {
	return array(
		'general'  => __( 'General', 'kanohost-news-pro' ),
		'header'   => __( 'Header', 'kanohost-news-pro' ),
		'mobile'   => __( 'Mobile', 'kanohost-news-pro' ),
		'homepage' => __( 'Homepage', 'kanohost-news-pro' ),
		'posts'    => __( 'Posts', 'kanohost-news-pro' ),
		'archives' => __( 'Archives', 'kanohost-news-pro' ),
		'styling'  => __( 'Styling & Typography', 'kanohost-news-pro' ),
		'footer'   => __( 'Footer', 'kanohost-news-pro' ),
		'ads'      => __( 'Ads', 'kanohost-news-pro' ),
		'tools'    => __( 'Tools', 'kanohost-news-pro' ),
	);
}

/**
 * Render a checkbox field.
 */
function kh_news_field_checkbox( $key, $label, $desc = '' ) {
	$val  = (int) kh_news_get_option( $key, 0 );
	$name = KH_NEWS_OPTION_KEY . '[' . $key . ']';
	?>
	<tr>
		<th scope="row"><?php echo esc_html( $label ); ?></th>
		<td>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
			<label>
				<input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $val, 1 ); ?>>
				<?php echo esc_html( $desc ? $desc : __( 'Enable this option', 'kanohost-news-pro' ) ); ?>
			</label>
		</td>
	</tr>
	<?php
}

/**
 * Render a select field.
 */
function kh_news_field_select( $key, $label, $choices, $desc = '' ) {
	$val  = (string) kh_news_get_option( $key, '' );
	$name = KH_NEWS_OPTION_KEY . '[' . $key . ']';
	?>
	<tr>
		<th scope="row"><label for="kh_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<select id="kh_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>">
				<?php foreach ( $choices as $opt_val => $opt_label ) : ?>
					<option value="<?php echo esc_attr( $opt_val ); ?>" <?php selected( $val, (string) $opt_val ); ?>>
						<?php echo esc_html( $opt_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php if ( $desc ) : ?>
				<p class="description"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Render the tabbed Settings API page.
 */
function kh_news_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs       = kh_news_admin_tabs();
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! array_key_exists( $active_tab, $tabs ) ) {
		$active_tab = 'general';
	}
	$opts = kh_news_get_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Kanohost News Pro — Theme Settings', 'kanohost-news-pro' ); ?></h1>
		<p>
			<?php esc_html_e( 'Manage header, homepage, posts, archives, colors, typography, footer, ads, and starter layouts. You can also preview live changes in the', 'kanohost-news-pro' ); ?>
			<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'WordPress Customizer', 'kanohost-news-pro' ); ?></a>.
		</p>

		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Settings Tabs', 'kanohost-news-pro' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<?php
				$url   = add_query_arg( array( 'page' => 'kanohost-news-settings', 'tab' => $slug ), admin_url( 'themes.php' ) );
				$class = ( $active_tab === $slug ) ? 'nav-tab nav-tab-active' : 'nav-tab';
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $class ); ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div style="background:#fff;border:1px solid #dcdcde;border-top:none;padding:18px 24px;">
			<?php if ( 'tools' === $active_tab ) : ?>
				<?php kh_news_render_tools_tab(); ?>
			<?php else : ?>
				<form method="post" action="options.php">
					<?php settings_fields( 'kh_news_settings_group' ); ?>

					<table class="form-table" role="presentation">
						<?php if ( 'general' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'site_layout',
								__( 'Site Layout', 'kanohost-news-pro' ),
								array(
									'full-width' => __( 'Full Width', 'kanohost-news-pro' ),
									'boxed'      => __( 'Boxed', 'kanohost-news-pro' ),
								)
							);
							?>
							<tr>
								<th scope="row"><label for="kh_container_width"><?php esc_html_e( 'Container Width', 'kanohost-news-pro' ); ?></label></th>
								<td>
									<input id="kh_container_width" type="number" min="1040" max="1520" step="10" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[container_width]" value="<?php echo esc_attr( (string) $opts['container_width'] ); ?>" class="small-text"> px
									<p class="description"><?php esc_html_e( 'Default: 1280px (range: 1040–1520).', 'kanohost-news-pro' ); ?></p>
								</td>
							</tr>
							<?php
							kh_news_field_select(
								'sidebar_position',
								__( 'Default Sidebar Position', 'kanohost-news-pro' ),
								array(
									'right' => __( 'Right', 'kanohost-news-pro' ),
									'left'  => __( 'Left', 'kanohost-news-pro' ),
									'none'  => __( 'No Sidebar (Full Width)', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'sticky_sidebar', __( 'Sticky Sidebar', 'kanohost-news-pro' ), __( 'Keep sidebar pinned while scrolling', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_breadcrumbs', __( 'Breadcrumbs', 'kanohost-news-pro' ), __( 'Display breadcrumb trail on single posts', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_back_to_top', __( 'Back to Top Button', 'kanohost-news-pro' ), __( 'Display Back to Top button in the footer', 'kanohost-news-pro' ) );
							?>

						<?php elseif ( 'header' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'header_layout',
								__( 'Header Layout', 'kanohost-news-pro' ),
								array(
									'default'  => __( 'Default (Logo left, menu right)', 'kanohost-news-pro' ),
									'centered' => __( 'Centered Logo', 'kanohost-news-pro' ),
									'compact'  => __( 'Compact', 'kanohost-news-pro' ),
									'split'    => __( 'Split (Menu centered between logo & actions)', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'sticky_header', __( 'Sticky Header', 'kanohost-news-pro' ), __( 'Pin header to the top while scrolling', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_breaking_news', __( 'Breaking News Bar', 'kanohost-news-pro' ), __( 'Show breaking news ticker in the top bar', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'breaking_ticker_mode',
								__( 'Breaking Ticker Mode', 'kanohost-news-pro' ),
								array(
									'static'       => __( 'Static Custom Text', 'kanohost-news-pro' ),
									'latest_posts' => __( 'Cycling Latest 5 Headlines', 'kanohost-news-pro' ),
								)
							);
							?>
							<tr>
								<th scope="row"><label for="kh_breaking_text"><?php esc_html_e( 'Breaking News Text', 'kanohost-news-pro' ); ?></label></th>
								<td>
									<input id="kh_breaking_text" type="text" class="large-text" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[breaking_text]" value="<?php echo esc_attr( (string) $opts['breaking_text'] ); ?>">
								</td>
							</tr>
							<?php
							kh_news_field_checkbox( 'show_header_date', __( 'Show Current Date', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_header_search', __( 'Show Search Toggle', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_category_rail', __( 'Category Rail (Sub-Nav)', 'kanohost-news-pro' ), __( 'Show scrollable category pill bar below the header', 'kanohost-news-pro' ) );
							foreach ( array(
								'social_facebook'  => 'Facebook URL',
								'social_x'         => 'X (Twitter) URL',
								'social_whatsapp'  => 'WhatsApp Channel URL',
								'social_instagram' => 'Instagram URL',
								'social_youtube'   => 'YouTube URL',
							) as $key => $label ) :
								?>
								<tr>
									<th scope="row"><label for="kh_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
									<td>
										<input id="kh_<?php echo esc_attr( $key ); ?>" type="url" class="regular-text" placeholder="https://" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $opts[ $key ] ); ?>">
									</td>
								</tr>
							<?php endforeach; ?>

						<?php elseif ( 'mobile' === $active_tab ) : ?>
							<?php
							kh_news_field_checkbox( 'enable_mobile_bottom_bar', __( 'Mobile Bottom Quick Bar', 'kanohost-news-pro' ), __( 'Show thumb-friendly Home, Search, Saved, Menu & Top bar on phones', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'mobile_drawer_style',
								__( 'Mobile Drawer Width', 'kanohost-news-pro' ),
								array(
									'full-width' => __( 'Full Width', 'kanohost-news-pro' ),
									'compact'    => __( 'Compact Slide-Over', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_select(
								'mobile_drawer_side',
								__( 'Mobile Drawer Side', 'kanohost-news-pro' ),
								array(
									'right' => __( 'Slide from Right', 'kanohost-news-pro' ),
									'left'  => __( 'Slide from Left', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'mobile_show_topbar', __( 'Show Breaking Top Bar on Mobile', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_show_cat_rail', __( 'Show Category Rail on Mobile', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_hide_excerpt', __( 'Compact Mobile Cards', 'kanohost-news-pro' ), __( 'Hide card excerpts on small phone screens for tighter scrolling', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_drawer_show_search', __( 'Search Box in Mobile Drawer', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_drawer_show_categories', __( 'Category Chips in Mobile Drawer', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_drawer_show_newsletter', __( 'Newsletter Box in Mobile Drawer', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_bar_categories', __( 'Bottom Bar: Categories', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_bar_saved', __( 'Bottom Bar: Saved', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_bar_menu', __( 'Bottom Bar: Menu', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'mobile_bar_top', __( 'Bottom Bar: Back to Top', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'mobile_card_img_ratio',
								__( 'Mobile Card Image Ratio', 'kanohost-news-pro' ),
								array(
									'16-10' => __( 'Widescreen (16:10)', 'kanohost-news-pro' ),
									'4-3'   => __( 'Standard (4:3)', 'kanohost-news-pro' ),
									'1-1'   => __( 'Square (1:1)', 'kanohost-news-pro' ),
								)
							);
							?>

						<?php elseif ( 'homepage' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'home_layout',
								__( 'Main Feed Layout', 'kanohost-news-pro' ),
								array(
									'grid' => __( 'Grid (2 columns)', 'kanohost-news-pro' ),
									'list' => __( 'List (1 column horizontal)', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'show_hero_mosaic', __( 'Hero Mosaic Section', 'kanohost-news-pro' ), __( 'Display lead story and 2 side tiles at the top', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_trending', __( 'Trending Strip (01–04)', 'kanohost-news-pro' ), __( 'Display numbered trending row below the hero', 'kanohost-news-pro' ) );
							$cat_choices = array( '0' => __( 'All Latest Posts', 'kanohost-news-pro' ) );
							foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
								$cat_choices[ (string) $cat->term_id ] = $cat->name;
							}
							kh_news_field_select( 'featured_category', __( 'Featured Category (Hero & Trending)', 'kanohost-news-pro' ), $cat_choices );
							?>
							<tr>
								<th scope="row"><label for="kh_home_posts_count"><?php esc_html_e( 'Posts Per Page (Homepage Feed)', 'kanohost-news-pro' ); ?></label></th>
								<td>
									<input id="kh_home_posts_count" type="number" min="0" max="24" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[home_posts_count]" value="<?php echo esc_attr( (string) $opts['home_posts_count'] ); ?>" class="small-text">
									<p class="description"><?php esc_html_e( 'Set to 0 to use WordPress Reading settings.', 'kanohost-news-pro' ); ?></p>
								</td>
							</tr>

						<?php elseif ( 'posts' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'post_layout',
								__( 'Default Post Layout', 'kanohost-news-pro' ),
								array(
									'sidebar'    => __( 'With Sidebar', 'kanohost-news-pro' ),
									'full-width' => __( 'Full Width (No Sidebar)', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'show_reading_time', __( 'Reading Time', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_share_buttons', __( 'Social Share Buttons', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_author_box', __( 'Author Bio Box', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_related_posts', __( 'Related Posts', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_toc', __( 'Auto Table of Contents', 'kanohost-news-pro' ), __( 'Generate collapsible TOC when an article has 3+ H2 headings', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_font_sizer', __( 'Font Size Controls (A-/A/A+)', 'kanohost-news-pro' ), __( 'Allow readers to adjust article text size', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_bookmarks', __( 'Save / Bookmark Articles', 'kanohost-news-pro' ), __( 'Client-side reading list stored in the reader browser', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_drop_cap', __( 'Editorial Drop Cap', 'kanohost-news-pro' ), __( 'Style the first letter of the lead paragraph', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_image_lightbox', __( 'Image Lightbox', 'kanohost-news-pro' ), __( 'Click article images to enlarge in a clean modal', 'kanohost-news-pro' ) );
							?>

						<?php elseif ( 'archives' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'archive_layout',
								__( 'Default Archive & Search Layout', 'kanohost-news-pro' ),
								array(
									'grid' => __( 'Grid (2 columns)', 'kanohost-news-pro' ),
									'list' => __( 'List (1 column horizontal)', 'kanohost-news-pro' ),
								)
							);
							?>
							<tr>
								<th scope="row"><label for="kh_archive_excerpt_length"><?php esc_html_e( 'Excerpt Length', 'kanohost-news-pro' ); ?></label></th>
								<td>
									<input id="kh_archive_excerpt_length" type="number" min="8" max="45" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[archive_excerpt_length]" value="<?php echo esc_attr( (string) $opts['archive_excerpt_length'] ); ?>" class="small-text"> <?php esc_html_e( 'words', 'kanohost-news-pro' ); ?>
								</td>
							</tr>
							<?php kh_news_field_checkbox( 'archive_show_pagination', __( 'Show Pagination on Archives & Search', 'kanohost-news-pro' ) ); ?>

						<?php elseif ( 'styling' === $active_tab ) : ?>
							<?php
							foreach ( array(
								'primary_color' => __( 'Primary Brand Color', 'kanohost-news-pro' ),
								'accent_color'  => __( 'Accent / Breaking Color', 'kanohost-news-pro' ),
								'navy_color'    => __( 'Topbar & Footer Color', 'kanohost-news-pro' ),
								'bg_color'      => __( 'Body Background (Light Mode)', 'kanohost-news-pro' ),
							) as $key => $label ) :
								?>
								<tr>
									<th scope="row"><label for="kh_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
									<td>
										<input id="kh_<?php echo esc_attr( $key ); ?>" type="color" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $opts[ $key ] ); ?>">
										<code><?php echo esc_html( (string) $opts[ $key ] ); ?></code>
									</td>
								</tr>
							<?php endforeach; ?>
							<?php
							kh_news_field_select(
								'dark_mode_default',
								__( 'Default Dark Mode', 'kanohost-news-pro' ),
								array(
									'system' => __( 'Match System Preference', 'kanohost-news-pro' ),
									'light'  => __( 'Light Mode', 'kanohost-news-pro' ),
									'dark'   => __( 'Dark Mode', 'kanohost-news-pro' ),
								)
							);
							$font_options = array();
							foreach ( kh_news_font_choices() as $fk => $fv ) {
								$font_options[ $fk ] = $fv['label'];
							}
							kh_news_field_select( 'body_font', __( 'Body Font', 'kanohost-news-pro' ), $font_options );
							kh_news_field_select( 'heading_font', __( 'Heading Font', 'kanohost-news-pro' ), $font_options );
							?>
							<tr>
								<th scope="row"><label for="kh_body_font_size"><?php esc_html_e( 'Body Font Size', 'kanohost-news-pro' ); ?></label></th>
								<td><input id="kh_body_font_size" type="number" min="14" max="20" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[body_font_size]" value="<?php echo esc_attr( (string) $opts['body_font_size'] ); ?>" class="small-text"> px</td>
							</tr>
							<tr>
								<th scope="row"><label for="kh_body_line_height"><?php esc_html_e( 'Body Line Height', 'kanohost-news-pro' ); ?></label></th>
								<td><input id="kh_body_line_height" type="number" min="1.35" max="2.1" step="0.05" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[body_line_height]" value="<?php echo esc_attr( (string) $opts['body_line_height'] ); ?>" class="small-text"></td>
							</tr>
							<tr>
								<th scope="row"><label for="kh_heading_font_size"><?php esc_html_e( 'Article Title Size (H1)', 'kanohost-news-pro' ); ?></label></th>
								<td><input id="kh_heading_font_size" type="number" min="24" max="46" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[heading_font_size]" value="<?php echo esc_attr( (string) $opts['heading_font_size'] ); ?>" class="small-text"> px</td>
							</tr>

						<?php elseif ( 'footer' === $active_tab ) : ?>
							<?php
							kh_news_field_select(
								'footer_columns',
								__( 'Footer Columns', 'kanohost-news-pro' ),
								array(
									'4' => __( '4 Columns', 'kanohost-news-pro' ),
									'3' => __( '3 Columns', 'kanohost-news-pro' ),
									'2' => __( '2 Columns', 'kanohost-news-pro' ),
									'1' => __( '1 Column', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_select(
								'footer_layout',
								__( 'Footer Layout Style', 'kanohost-news-pro' ),
								array(
									'columns' => __( 'Widget Columns (uses footer widget areas)', 'kanohost-news-pro' ),
									'classic' => __( 'Classic (About, Categories, Quick Links)', 'kanohost-news-pro' ),
									'minimal' => __( 'Minimal (About + Categories)', 'kanohost-news-pro' ),
									'brand'   => __( 'Brand (Centered single column)', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_checkbox( 'show_footer_cats', __( 'Show Categories Column', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_footer_social', __( 'Show Social Links in Footer', 'kanohost-news-pro' ) );
							?>
							<tr>
								<th scope="row"><label for="kh_footer_copyright"><?php esc_html_e( 'Copyright Text', 'kanohost-news-pro' ); ?></label></th>
								<td>
									<input id="kh_footer_copyright" type="text" class="large-text" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[footer_copyright]" value="<?php echo esc_attr( (string) $opts['footer_copyright'] ); ?>">
									<p class="description"><?php esc_html_e( 'Use {year} for the current year and {site} for your site name.', 'kanohost-news-pro' ); ?></p>
								</td>
							</tr>

						<?php elseif ( 'ads' === $active_tab ) : ?>
							<?php
							foreach ( array(
								'ad_header_below' => __( 'Below Header Ad Slot', 'kanohost-news-pro' ),
								'ad_post_top'     => __( 'Top of Article Ad Slot', 'kanohost-news-pro' ),
								'ad_post_bottom'  => __( 'Bottom of Article Ad Slot', 'kanohost-news-pro' ),
							) as $ad_key => $ad_label ) :
								?>
								<tr>
									<th scope="row"><label for="kh_<?php echo esc_attr( $ad_key ); ?>"><?php echo esc_html( $ad_label ); ?></label></th>
									<td>
										<textarea id="kh_<?php echo esc_attr( $ad_key ); ?>" name="<?php echo esc_attr( KH_NEWS_OPTION_KEY ); ?>[<?php echo esc_attr( $ad_key ); ?>]" rows="4" class="large-text code"><?php echo esc_textarea( (string) $opts[ $ad_key ] ); ?></textarea>
										<p class="description"><?php esc_html_e( 'Optional HTML banner or ad snippet. Leave empty to hide.', 'kanohost-news-pro' ); ?></p>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</table>

					<?php submit_button( __( 'Save Settings', 'kanohost-news-pro' ) ); ?>
				</form>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
