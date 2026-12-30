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
	$site_name = get_bloginfo( 'name' );
	add_theme_page(
		sprintf( esc_html__( '%s Theme Settings', 'kanohost-news-pro' ), esc_html( $site_name ) ),
		sprintf( esc_html__( '%s Settings', 'kanohost-news-pro' ), esc_html( $site_name ) ),
		'manage_options',
		'kanohost-news-settings',
		'kh_news_render_settings_page'
	);
}
add_action( 'admin_menu', 'kh_news_add_admin_menu' );

/** Load the media picker only on the theme's settings screen. */
function kh_news_admin_settings_assets( $hook_suffix ) {
	if ( 'appearance_page_kanohost-news-settings' !== $hook_suffix ) {
		return;
	}
	wp_enqueue_media();
	$path = get_template_directory() . '/assets/js/admin-media.js';
	if ( file_exists( $path ) ) {
		wp_enqueue_script( 'kh-news-admin-media', get_template_directory_uri() . '/assets/js/admin-media.js', array( 'jquery' ), (string) filemtime( $path ), true );
	}
}
add_action( 'admin_enqueue_scripts', 'kh_news_admin_settings_assets' );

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

/** Render a media-library picker for an attachment ID option. */
function kh_news_field_media( $key, $label, $description = '' ) {
	$attachment_id = absint( kh_news_get_option( $key, 0 ) );
	$preview_id = $attachment_id;
	if ( ! $preview_id && 'logo_light_id' === $key ) {
		$preview_id = absint( get_theme_mod( 'custom_logo' ) );
	}
	$image_url = $preview_id ? wp_get_attachment_image_url( $preview_id, 'medium' ) : '';
	$metadata = $preview_id ? wp_get_attachment_metadata( $preview_id ) : array();
	$actual_size = ( ! empty( $metadata['width'] ) && ! empty( $metadata['height'] ) ) ? sprintf( '%1$d × %2$d px', absint( $metadata['width'] ), absint( $metadata['height'] ) ) : __( 'No image selected', 'kanohost-news-pro' );
	$recommended_size = in_array( $key, array( 'logo_mobile_id', 'logo_mobile_dark_id' ), true ) ? __( 'Recommended upload: 300 × 64 px. Displays up to 150 × 32 px on phones.', 'kanohost-news-pro' ) : ( 0 === strpos( $key, 'logo_footer_' ) ? __( 'Recommended upload: 400 × 96 px. Displays up to 200 × 48 px in the footer.', 'kanohost-news-pro' ) : __( 'Recommended upload: 440 × 96 px. Displays up to 220 × 48 px on desktop and 190 × 40 px on phones.', 'kanohost-news-pro' ) );
	$name = KH_NEWS_OPTION_KEY . '[' . $key . ']';
	?>
	<tr>
		<th scope="row"><label for="kh_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input class="regular-text kh-media-id" id="kh_<?php echo esc_attr( $key ); ?>" type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $attachment_id ); ?>">
			<div class="kh-media-preview" aria-live="polite">
				<?php if ( $image_url ) : ?><img src="<?php echo esc_url( $image_url ); ?>" alt="" style="display:block;max-width:240px;max-height:72px;object-fit:contain;margin:0 0 8px;"><?php endif; ?>
			</div>
			<p class="description kh-logo-size-guide"><strong><?php echo esc_html( $recommended_size ); ?></strong><br><?php esc_html_e( 'Selected image size:', 'kanohost-news-pro' ); ?> <span class="kh-media-dimensions"><?php echo esc_html( $actual_size ); ?></span></p>
			<button type="button" class="button kh-media-select"><?php esc_html_e( 'Choose Image', 'kanohost-news-pro' ); ?></button>
			<button type="button" class="button kh-media-clear" <?php disabled( ! $attachment_id ); ?>><?php esc_html_e( 'Remove', 'kanohost-news-pro' ); ?></button>
			<?php if ( $description ) : ?><p class="description"><?php echo esc_html( $description ); ?></p><?php endif; ?>
		</td>
	</tr>
	<?php
}

/** Render a short editable theme text option. */
function kh_news_field_text( $key, $label, $description = '' ) {
	$value = (string) kh_news_get_option( $key, '' );
	$name  = KH_NEWS_OPTION_KEY . '[' . $key . ']';
	?>
	<tr>
		<th scope="row"><label for="kh_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input id="kh_<?php echo esc_attr( $key ); ?>" type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<?php if ( $description ) : ?><p class="description"><?php echo esc_html( $description ); ?></p><?php endif; ?>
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
		<h1><?php printf( esc_html__( '%s Theme Settings', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?></h1>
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
			kh_news_field_checkbox( 'show_desktop_sidebar', __( 'Show Sidebar on Desktop', 'kanohost-news-pro' ), __( 'Hide the sidebar and expand content on desktop screens. Mobile behavior follows the selected layout.', 'kanohost-news-pro' ) );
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
							kh_news_field_select(
								'header_menu_location',
								__( 'Desktop Header Menu', 'kanohost-news-pro' ),
								array( 'primary' => __( 'Primary Header Menu', 'kanohost-news-pro' ), 'primary_secondary' => __( 'Secondary Header Menu', 'kanohost-news-pro' ) ),
								__( 'Assign each menu under Appearance → Menus → Manage Locations.', 'kanohost-news-pro' )
							);
							kh_news_field_checkbox( 'show_desktop_menu', __( 'Desktop Header Menu', 'kanohost-news-pro' ), __( 'Show or hide the desktop navigation menu.', 'kanohost-news-pro' ) );
			kh_news_field_checkbox( 'show_desktop_drawer', __( 'Mobile Drawer Menu on Desktop', 'kanohost-news-pro' ), __( 'Turn the slide-over hamburger drawer menu ON or OFF on desktop screens.', 'kanohost-news-pro' ) );
							kh_news_field_media( 'logo_light_id', __( 'Light Mode Logo', 'kanohost-news-pro' ), __( 'Used in light mode and as a fallback when no custom logo is set.', 'kanohost-news-pro' ) );
							kh_news_field_media( 'logo_dark_id', __( 'Dark Mode Logo', 'kanohost-news-pro' ), __( 'Optional alternate artwork for dark mode. Leave empty to reuse the light logo.', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'sticky_header', __( 'Sticky Header', 'kanohost-news-pro' ), __( 'Pin header to the top while scrolling', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_breaking_news', __( 'Breaking News Bar', 'kanohost-news-pro' ), __( 'Show breaking news ticker in the top bar', 'kanohost-news-pro' ) );
							kh_news_field_text( 'breaking_label', __( 'Breaking News Badge Text', 'kanohost-news-pro' ) );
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
			kh_news_field_checkbox( 'show_header_search_desktop', __( 'Desktop Header Search Button', 'kanohost-news-pro' ), __( 'Show or hide the search button in the desktop header.', 'kanohost-news-pro' ) );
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
							kh_news_field_select(
								'mobile_header_layout',
								__( 'Mobile Header Template', 'kanohost-news-pro' ),
								array(
									'standard' => __( '1. Standard — logo left, actions right', 'kanohost-news-pro' ),
									'centered' => __( '2. Centered — logo centered, actions at edges', 'kanohost-news-pro' ),
									'stacked'  => __( '3. Stacked — brand row with separate action row', 'kanohost-news-pro' ),
									'compact'  => __( '4. Compact — small brand and tight controls', 'kanohost-news-pro' ),
								)
							);
							kh_news_field_media( 'logo_mobile_id', __( 'Mobile Logo', 'kanohost-news-pro' ), __( 'Optional compact logo used by all mobile header templates.', 'kanohost-news-pro' ) );
							kh_news_field_media( 'logo_mobile_dark_id', __( 'Mobile Dark Mode Logo', 'kanohost-news-pro' ), __( 'Optional compact logo shown on phones while dark mode is active. If empty, the Mobile Logo is reused.', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'mobile_menu_location',
								__( 'Mobile Drawer Menu', 'kanohost-news-pro' ),
								array( 'mobile' => __( 'Mobile Menu', 'kanohost-news-pro' ), 'primary' => __( 'Primary Header Menu', 'kanohost-news-pro' ), 'primary_secondary' => __( 'Secondary Header Menu', 'kanohost-news-pro' ) )
							);
							kh_news_field_checkbox( 'show_mobile_menu', __( 'Mobile Menu and Drawer', 'kanohost-news-pro' ), __( 'Show or hide the mobile menu button, drawer, and bottom-bar menu button.', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'show_desktop_drawer', __( 'Mobile Drawer Menu on Desktop', 'kanohost-news-pro' ), __( 'Turn the slide-over hamburger drawer menu ON or OFF on desktop screens.', 'kanohost-news-pro' ) );
			kh_news_field_checkbox( 'show_header_search_mobile', __( 'Mobile Header Search Button', 'kanohost-news-pro' ), __( 'Show or hide the mobile header and quick-bar search button.', 'kanohost-news-pro' ) );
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
							kh_news_field_checkbox( 'mobile_drawer_show_widgets', __( 'Mobile Drawer Widgets', 'kanohost-news-pro' ), __( 'Show the widget area managed under Appearance → Widgets → Mobile Drawer Widgets.', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'mobile_drawer_widgets_position',
								__( 'Widget Area Position', 'kanohost-news-pro' ),
								array( 'before_newsletter' => __( 'Before Daily Briefing', 'kanohost-news-pro' ), 'after_newsletter' => __( 'After Daily Briefing', 'kanohost-news-pro' ) )
							);
							kh_news_field_text( 'mobile_drawer_widgets_title', __( 'Widget Area Heading', 'kanohost-news-pro' ), __( 'Optional heading above all widgets in the mobile drawer.', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_search_placeholder', __( 'Drawer Search Placeholder', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_search_button', __( 'Drawer Search Button Text', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_categories_title', __( 'Drawer Categories Heading', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_menu_title', __( 'Drawer Menu Heading', 'kanohost-news-pro' ), __( 'Leave empty to show the menu without an extra heading.', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_newsletter_section_title', __( 'Newsletter Badge / Section Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_newsletter_title', __( 'Newsletter Title', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_newsletter_description', __( 'Newsletter Description', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_drawer_newsletter_button', __( 'Newsletter Button Text', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_home', __( 'Bottom Bar: Home Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_search', __( 'Bottom Bar: Search Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_topics', __( 'Bottom Bar: Topics Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_saved', __( 'Bottom Bar: Saved Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_menu', __( 'Bottom Bar: Menu Label', 'kanohost-news-pro' ) );
							kh_news_field_text( 'mobile_bar_label_top', __( 'Bottom Bar: Back to Top Label', 'kanohost-news-pro' ) );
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
							kh_news_field_checkbox( 'show_home_newsletter', __( 'Homepage Newsletter Box', 'kanohost-news-pro' ), __( 'Show the newsletter signup banner below the homepage news feed.', 'kanohost-news-pro' ) );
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
			kh_news_field_checkbox( 'enable_bookmarks_desktop', __( 'Save / Bookmark Articles on Desktop', 'kanohost-news-pro' ), __( 'Show the article bookmark control and saved-articles button on desktop.', 'kanohost-news-pro' ) );
			kh_news_field_checkbox( 'enable_bookmarks_mobile', __( 'Save / Bookmark Articles on Mobile', 'kanohost-news-pro' ), __( 'Show article bookmark controls and the mobile Saved shortcut on phones and tablets.', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_drop_cap', __( 'Editorial Drop Cap', 'kanohost-news-pro' ), __( 'Style the first letter of the lead paragraph', 'kanohost-news-pro' ) );
							kh_news_field_checkbox( 'enable_image_lightbox', __( 'Image Lightbox', 'kanohost-news-pro' ), __( 'Click article images to enlarge in a clean modal', 'kanohost-news-pro' ) );
			kh_news_field_select(
				'magazine_access_mode',
				__( 'Magazine Publishing Access', 'kanohost-news-pro' ),
				array(
					'inherit_posts' => __( 'Use the same roles that can publish posts', 'kanohost-news-pro' ),
					'admins_only'   => __( 'Administrators only', 'kanohost-news-pro' ),
				),
				__( 'Controls who can create and publish Magazine entries. Existing roles are not changed.', 'kanohost-news-pro' )
			);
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
								'footer_menu_location',
								__( 'Footer Menu', 'kanohost-news-pro' ),
								array( 'footer' => __( 'Footer Menu', 'kanohost-news-pro' ), 'footer_secondary' => __( 'Secondary Footer Menu', 'kanohost-news-pro' ) )
							);
				kh_news_field_media( 'logo_footer_light_id', __( 'Footer Light Mode Logo', 'kanohost-news-pro' ), __( 'Optional logo used in the footer in light mode. If empty, the regular light mode logo is used.', 'kanohost-news-pro' ) );
				kh_news_field_media( 'logo_footer_dark_id', __( 'Footer Dark Mode Logo', 'kanohost-news-pro' ), __( 'Optional logo used in the footer in dark mode. If empty, the regular dark mode logo is used.', 'kanohost-news-pro' ) );
							kh_news_field_select(
								'mobile_footer_layout',
								__( 'Mobile Footer Template', 'kanohost-news-pro' ),
								array( 'stacked' => __( '1. Stacked Columns', 'kanohost-news-pro' ), 'centered' => __( '2. Centered Brand', 'kanohost-news-pro' ), 'compact' => __( '3. Compact Links', 'kanohost-news-pro' ), 'banded' => __( '4. Banded Sections', 'kanohost-news-pro' ) )
							);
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
								'ad_mobile_header' => __( 'Mobile Header Ad Slot', 'kanohost-news-pro' ),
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
