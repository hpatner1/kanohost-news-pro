<?php
/**
 * Kanohost News Pro — Centralized Theme Options, Defaults & Sanitization
 *
 * Shared by both the Settings API dashboard page and the WordPress Customizer
 * so every setting is stored in a single upgrade-safe option (`kh_news_settings`).
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KH_NEWS_OPTION_KEY', 'kh_news_settings' );

/**
 * Default values for all theme options.
 *
 * @return array<string, mixed>
 */
function kh_news_defaults() {
	return array(
		// General.
		'site_layout'        => 'full-width', // full-width | boxed
		'container_width'    => 1280,
		'sidebar_position'   => 'right', // right | left | none
		'show_desktop_sidebar' => 1,
		'sticky_sidebar'     => 1,
		'show_breadcrumbs'   => 1,
		'show_back_to_top'   => 1,

		// Header.
		'header_layout'      => 'default', // desktop: default | centered | compact | split
		'mobile_header_layout' => 'standard', // standard | centered | stacked | compact
		'header_menu_location' => 'primary', // primary | primary_secondary
		'show_desktop_menu' => 1,
		'show_desktop_drawer' => 0,
		'show_mobile_menu' => 1,
		'mobile_menu_location' => 'mobile', // mobile | primary | primary_secondary
		'logo_light_id'      => 0,
		'logo_dark_id'       => 0,
		'logo_mobile_id'     => 0,
		'logo_mobile_dark_id' => 0,
		'logo_footer_light_id' => 0,
		'logo_footer_dark_id'  => 0,
		'mobile_drawer_style' => 'full-width', // full-width | compact
		'sticky_header'      => 1,
		'show_breaking_news' => 1,
		'breaking_label'     => __( 'Breaking News', 'kanohost-news-pro' ),
		'breaking_ticker_mode' => 'static', // static | latest_posts
		'breaking_text'      => sprintf( __( 'Welcome to %s — Trusted news and insights every day.', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ),
		'show_header_date'   => 1,
		'show_header_search' => 1,
		'show_header_search_desktop' => 1,
		'show_header_search_mobile'  => 1,
		'show_category_rail' => 1,
		'social_facebook'    => '',
		'social_x'           => '',
		'social_whatsapp'    => '',
		'social_instagram'   => '',
		'social_youtube'     => '',

		// Homepage.
		'home_layout'        => 'grid', // grid | list
		'show_hero_mosaic'   => 1,
		'show_trending'      => 1,
		'show_home_newsletter' => 1,
		'featured_category'  => 0,
		'home_posts_count'   => 0, // 0 = use WordPress Reading setting.

		// Posts.
		'post_layout'             => 'sidebar', // sidebar | full-width
		'show_author_box'         => 1,
		'show_share_buttons'      => 1,
		'show_related_posts'      => 1,
		'show_reading_time'       => 1,
		'enable_toc'              => 1,
		'enable_font_sizer'       => 1,
		'enable_bookmarks'        => 1,
		'enable_bookmarks_desktop' => 1,
		'enable_bookmarks_mobile'  => 1,
		'enable_drop_cap'         => 0,
		'enable_image_lightbox'   => 1,
		'magazine_access_mode'    => 'inherit_posts', // inherit_posts | admins_only

		// Archives & Search.
		'archive_layout'          => 'grid', // grid | list
		'archive_excerpt_length'  => 18,
		'archive_show_pagination' => 1,

		// Styling & Typography.
		'primary_color'      => '#2563eb',
		'accent_color'       => '#dc2626',
		'navy_color'         => '#0f172a',
		'bg_color'           => '#f8fafc',
		'dark_mode_default'  => 'system', // system | light | dark
		'body_font'          => 'system', // system | inter | roboto | georgia | serif
		'heading_font'       => 'system', // system | inter | roboto | georgia | serif
		'body_font_size'     => 16,
		'body_line_height'   => 1.65,
		'heading_font_size'  => 32,

		// Mobile Settings.
		'enable_mobile_bottom_bar' => 1,
		'mobile_drawer_side'       => 'right', // right | left
		'mobile_show_topbar'       => 1,
		'mobile_show_cat_rail'     => 1,
		'mobile_hide_excerpt'      => 0,
		'mobile_card_img_ratio'    => '16-10', // 16-10 | 4-3 | 1-1
		'mobile_drawer_show_categories' => 1,
		'mobile_drawer_show_search'     => 1,
		'mobile_drawer_show_newsletter' => 1,
		'mobile_drawer_show_widgets'    => 1,
		'mobile_drawer_widgets_position' => 'after_newsletter', // before_newsletter | after_newsletter
		'mobile_drawer_widgets_title' => '',
		'mobile_drawer_search_placeholder' => __( 'Search headlines…', 'kanohost-news-pro' ),
		'mobile_drawer_search_button' => __( 'Search', 'kanohost-news-pro' ),
		'mobile_drawer_categories_title' => __( 'Categories', 'kanohost-news-pro' ),
		'mobile_drawer_menu_title' => '',
		'mobile_drawer_newsletter_section_title' => __( 'Daily Briefing', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_title' => __( 'Get top headlines in your inbox', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_description' => __( 'A short, fast read — every morning.', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_button' => __( 'Subscribe', 'kanohost-news-pro' ),
		'mobile_bar_label_home' => __( 'Home', 'kanohost-news-pro' ),
		'mobile_bar_label_search' => __( 'Search', 'kanohost-news-pro' ),
		'mobile_bar_label_topics' => __( 'Topics', 'kanohost-news-pro' ),
		'mobile_bar_label_saved' => __( 'Saved', 'kanohost-news-pro' ),
		'mobile_bar_label_menu' => __( 'Menu', 'kanohost-news-pro' ),
		'mobile_bar_label_top' => __( 'Top', 'kanohost-news-pro' ),
		'mobile_bar_categories'         => 1,
		'mobile_bar_saved'              => 1,
		'mobile_bar_menu'               => 1,
		'mobile_bar_top'                => 1,

		// Footer.
		'footer_columns'     => 3, // 1 | 2 | 3 | 4
		'footer_layout'      => 'columns', // columns | classic | minimal | brand
		'mobile_footer_layout' => 'stacked', // stacked | centered | compact | banded
		'footer_menu_location' => 'footer', // footer | footer_secondary
		'show_footer_cats'   => 1,
		'show_footer_social' => 1,
		'footer_copyright'   => '© {year} {site}. All rights reserved.',

		// Ad Slots.
		'ad_header_below'    => '',
		'ad_mobile_header'   => '',
		'ad_post_top'        => '',
		'ad_post_bottom'     => '',
	);
}

/**
 * Available font stacks.
 *
 * @return array<string, array{label:string, stack:string}>
 */
function kh_news_font_choices() {
	return array(
		'system'  => array(
			'label' => __( 'System Sans (Default - Mafi Sauri)', 'kanohost-news-pro' ),
			'stack' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
		),
		'inter'   => array(
			'label' => 'Inter / Modern Sans',
			'stack' => '"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
		),
		'roboto'  => array(
			'label' => 'Roboto / Clean UI',
			'stack' => '"Roboto", "Segoe UI", Arial, sans-serif',
		),
		'georgia' => array(
			'label' => 'Georgia / Editorial Serif',
			'stack' => 'Georgia, "Times New Roman", serif',
		),
		'serif'   => array(
			'label' => 'Classic News Serif',
			'stack' => '"Palatino Linotype", "Book Antiqua", Palatino, Georgia, serif',
		),
	);
}

/**
 * Retrieve all theme options merged with defaults.
 * Preserves legacy Customizer `theme_mod` values on upgrade.
 *
 * @return array<string, mixed>
 */
function kh_news_get_options() {
	$defaults = kh_news_defaults();
	$saved    = get_option( KH_NEWS_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	// Backward compatibility with v1.0–1.2.1 theme_mods if new option isn't set yet.
	if ( ! array_key_exists( 'primary_color', $saved ) ) {
		$legacy_primary = get_theme_mod( 'kh_primary_color', '' );
		if ( $legacy_primary && sanitize_hex_color( $legacy_primary ) ) {
			$saved['primary_color'] = sanitize_hex_color( $legacy_primary );
		}
	}
	if ( ! array_key_exists( 'breaking_text', $saved ) ) {
		$legacy_breaking = get_theme_mod( 'kh_breaking_text', '' );
		if ( is_string( $legacy_breaking ) && '' !== $legacy_breaking ) {
			$saved['breaking_text'] = sanitize_text_field( $legacy_breaking );
		}
	}
	// Split legacy shared controls into independent desktop and mobile settings.
	if ( ! array_key_exists( 'enable_bookmarks_desktop', $saved ) ) {
		$saved['enable_bookmarks_desktop'] = array_key_exists( 'enable_bookmarks', $saved ) ? (int) ! empty( $saved['enable_bookmarks'] ) : 1;
	}
	if ( ! array_key_exists( 'enable_bookmarks_mobile', $saved ) ) {
		$saved['enable_bookmarks_mobile'] = array_key_exists( 'enable_bookmarks', $saved ) ? (int) ! empty( $saved['enable_bookmarks'] ) : 1;
	}
	if ( ! array_key_exists( 'show_header_search_desktop', $saved ) ) {
		$saved['show_header_search_desktop'] = array_key_exists( 'show_header_search', $saved ) ? (int) ! empty( $saved['show_header_search'] ) : 1;
	}
	if ( ! array_key_exists( 'show_header_search_mobile', $saved ) ) {
		$saved['show_header_search_mobile'] = array_key_exists( 'show_header_search', $saved ) ? (int) ! empty( $saved['show_header_search'] ) : 1;
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Retrieve a single theme option value.
 *
 * @param string $key     Option key.
 * @param mixed  $default Optional fallback override.
 * @return mixed
 */
function kh_news_get_option( $key, $default = null ) {
	$options = kh_news_get_options();
	if ( array_key_exists( $key, $options ) ) {
		return $options[ $key ];
	}
	return $default;
}

/**
 * Render a site mark with dedicated light, dark, and optional mobile artwork.
 *
 * @param string $context Brand placement: header or footer.
 */
function kh_news_render_brand( $context = 'header' ) {
	$context  = ( 'footer' === $context ) ? 'footer' : 'header';
	$light_id = absint( kh_news_get_option( 'footer' === $context ? 'logo_footer_light_id' : 'logo_light_id', 0 ) );
	$dark_id  = absint( kh_news_get_option( 'footer' === $context ? 'logo_footer_dark_id' : 'logo_dark_id', 0 ) );
	if ( 'footer' === $context ) {
		$light_id = $light_id ? $light_id : absint( kh_news_get_option( 'logo_light_id', 0 ) );
		$dark_id  = $dark_id ? $dark_id : absint( kh_news_get_option( 'logo_dark_id', 0 ) );
	}
	$mobile_id = ( 'header' === $context ) ? absint( kh_news_get_option( 'logo_mobile_id', 0 ) ) : 0;
	$mobile_dark_id = ( 'header' === $context ) ? absint( kh_news_get_option( 'logo_mobile_dark_id', 0 ) ) : 0;
	$custom_id = absint( get_theme_mod( 'custom_logo' ) );
	$light_id = $light_id ? $light_id : $custom_id;
	$light_id = $light_id ? $light_id : $dark_id;
	$dark_id  = $dark_id ? $dark_id : $light_id;
	$brand_name = get_bloginfo( 'name' );
	$classes = 'kh-brand-link kh-brand-mark kh-brand-mark--' . $context;
	if ( $mobile_id ) {
		$classes .= ' has-mobile-logo';
	}
	if ( $mobile_dark_id ) {
		$classes .= ' has-mobile-dark-logo';
	}
	?>
	<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $brand_name ); ?>">
		<?php if ( $light_id || $mobile_id || $mobile_dark_id ) : ?>
			<?php if ( $light_id ) : ?>
				<?php echo wp_get_attachment_image( $light_id, 'full', false, array( 'class' => 'kh-brand-logo kh-brand-logo--light', 'alt' => $brand_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( $dark_id ) : ?>
				<?php echo wp_get_attachment_image( $dark_id, 'full', false, array( 'class' => 'kh-brand-logo kh-brand-logo--dark', 'alt' => $brand_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( $mobile_id ) : ?>
				<?php echo wp_get_attachment_image( $mobile_id, 'full', false, array( 'class' => 'kh-brand-logo kh-brand-logo--mobile', 'alt' => $brand_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( $mobile_dark_id ) : ?>
				<?php echo wp_get_attachment_image( $mobile_dark_id, 'full', false, array( 'class' => 'kh-brand-logo kh-brand-logo--mobile-dark', 'alt' => $brand_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		<?php else : ?>
			<span class="kh-brand-text"><?php echo esc_html( $brand_name ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Sanitize enum values against an allow-list.
 *
 * @param mixed    $value    Input value.
 * @param string[] $allowed  Allowed values.
 * @param string   $fallback Fallback value.
 * @return string
 */
function kh_news_sanitize_choice( $value, $allowed, $fallback ) {
	$value = is_string( $value ) ? $value : '';
	return in_array( $value, $allowed, true ) ? $value : $fallback;
}

/**
 * Sanitize the entire `kh_news_settings` option array.
 *
 * @param mixed $input Raw submitted values.
 * @return array<string, mixed>
 */
function kh_news_sanitize_options( $input ) {
	$defaults = kh_news_defaults();
	$existing = kh_news_get_options();
	$input    = is_array( $input ) ? $input : array();
	$output   = $existing;

	$bool_keys = array(
		'sticky_sidebar',
		'show_breadcrumbs',
		'show_back_to_top',
		'sticky_header',
		'show_breaking_news',
		'show_header_date',
		'show_header_search',
		'show_desktop_sidebar',
		'show_header_search_desktop',
		'show_header_search_mobile',
		'show_desktop_menu',
		'show_desktop_drawer',
		'show_mobile_menu',
		'show_category_rail',
		'show_hero_mosaic',
		'show_trending',
		'show_author_box',
		'show_share_buttons',
		'show_related_posts',
		'show_reading_time',
		'enable_toc',
		'enable_font_sizer',
		'enable_bookmarks',
		'enable_bookmarks_desktop',
		'enable_bookmarks_mobile',
		'enable_drop_cap',
		'enable_image_lightbox',
		'enable_mobile_bottom_bar',
		'mobile_show_topbar',
		'mobile_show_cat_rail',
		'mobile_hide_excerpt',
		'show_footer_cats',
		'show_footer_social',
		'mobile_drawer_show_categories',
		'mobile_drawer_show_search',
		'mobile_drawer_show_newsletter',
		'mobile_drawer_show_widgets',
		'show_home_newsletter',
		'mobile_bar_categories',
		'mobile_bar_saved',
		'mobile_bar_menu',
		'mobile_bar_top',
		'archive_show_pagination',
	);

	foreach ( $bool_keys as $key ) {
		if ( array_key_exists( $key, $input ) ) {
			$output[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
		}
	}
	if ( array_key_exists( 'enable_bookmarks', $input ) ) {
		foreach ( array( 'enable_bookmarks_desktop', 'enable_bookmarks_mobile' ) as $bookmark_key ) {
			if ( ! array_key_exists( $bookmark_key, $input ) ) {
				$output[ $bookmark_key ] = ! empty( $input['enable_bookmarks'] ) ? 1 : 0;
			}
		}
	}
	if ( array_key_exists( 'show_header_search', $input ) ) {
		foreach ( array( 'show_header_search_desktop', 'show_header_search_mobile' ) as $search_key ) {
			if ( ! array_key_exists( $search_key, $input ) ) {
				$output[ $search_key ] = ! empty( $input['show_header_search'] ) ? 1 : 0;
			}
		}
	}

	// Enums.
	$fonts = array_keys( kh_news_font_choices() );
	$enums = array(
		'site_layout'       => array( 'full-width', 'boxed' ),
		'sidebar_position'  => array( 'right', 'left', 'none' ),
		'header_layout'        => array( 'default', 'centered', 'compact', 'split' ),
		'mobile_header_layout' => array( 'standard', 'centered', 'stacked', 'compact' ),
		'header_menu_location' => array( 'primary', 'primary_secondary' ),
		'mobile_menu_location' => array( 'mobile', 'primary', 'primary_secondary' ),
		'footer_layout'        => array( 'columns', 'classic', 'minimal', 'brand' ),
		'mobile_footer_layout' => array( 'stacked', 'centered', 'compact', 'banded' ),
		'footer_menu_location' => array( 'footer', 'footer_secondary' ),
		'breaking_ticker_mode' => array( 'static', 'latest_posts' ),
		'mobile_drawer_style' => array( 'full-width', 'compact' ),
		'mobile_drawer_side'  => array( 'right', 'left' ),
		'mobile_drawer_widgets_position' => array( 'before_newsletter', 'after_newsletter' ),
		'mobile_card_img_ratio' => array( '16-10', '4-3', '1-1' ),
		'home_layout'       => array( 'grid', 'list' ),
		'archive_layout'    => array( 'grid', 'list' ),
		'post_layout'       => array( 'sidebar', 'full-width' ),
		'magazine_access_mode' => array( 'inherit_posts', 'admins_only' ),
		'dark_mode_default' => array( 'system', 'light', 'dark' ),
		'body_font'         => $fonts,
		'heading_font'      => $fonts,
	);
	foreach ( $enums as $key => $allowed ) {
		if ( array_key_exists( $key, $input ) ) {
			$output[ $key ] = kh_news_sanitize_choice( $input[ $key ], $allowed, (string) $defaults[ $key ] );
		}
	}

	foreach ( array( 'logo_light_id', 'logo_dark_id', 'logo_mobile_id', 'logo_mobile_dark_id', 'logo_footer_light_id', 'logo_footer_dark_id' ) as $media_key ) {
		if ( array_key_exists( $media_key, $input ) ) {
			$output[ $media_key ] = absint( $input[ $media_key ] );
		}
	}

	// Integers with sensible bounds.
	if ( array_key_exists( 'container_width', $input ) ) {
		$output['container_width'] = min( 1520, max( 1040, absint( $input['container_width'] ) ) );
	}
	if ( array_key_exists( 'featured_category', $input ) ) {
		$output['featured_category'] = absint( $input['featured_category'] );
	}
	if ( array_key_exists( 'home_posts_count', $input ) ) {
		$count = absint( $input['home_posts_count'] );
		$output['home_posts_count'] = ( 0 === $count ) ? 0 : min( 24, max( 4, $count ) );
	}
	if ( array_key_exists( 'body_font_size', $input ) ) {
		$output['body_font_size'] = min( 20, max( 14, absint( $input['body_font_size'] ) ) );
	}
	if ( array_key_exists( 'heading_font_size', $input ) ) {
		$output['heading_font_size'] = min( 46, max( 24, absint( $input['heading_font_size'] ) ) );
	}
	if ( array_key_exists( 'archive_excerpt_length', $input ) ) {
		$output['archive_excerpt_length'] = min( 45, max( 8, absint( $input['archive_excerpt_length'] ) ) );
	}
	if ( array_key_exists( 'footer_columns', $input ) ) {
		$cols = absint( $input['footer_columns'] );
		$output['footer_columns'] = in_array( $cols, array( 1, 2, 3, 4 ), true ) ? $cols : 3;
	}
	if ( array_key_exists( 'body_line_height', $input ) ) {
		$lh = (float) $input['body_line_height'];
		$output['body_line_height'] = min( 2.1, max( 1.35, round( $lh, 2 ) ) );
	}

	// Colors.
	foreach ( array( 'primary_color', 'accent_color', 'navy_color', 'bg_color' ) as $color_key ) {
		if ( array_key_exists( $color_key, $input ) ) {
			$color = sanitize_hex_color( (string) $input[ $color_key ] );
			$output[ $color_key ] = $color ? $color : (string) $defaults[ $color_key ];
		}
	}

	// Text fields.
	if ( array_key_exists( 'breaking_text', $input ) ) {
		$output['breaking_text'] = sanitize_text_field( (string) $input['breaking_text'] );
	}
	foreach ( array(
		'breaking_label',
		'mobile_drawer_search_placeholder',
		'mobile_drawer_search_button',
		'mobile_drawer_categories_title',
		'mobile_drawer_menu_title',
		'mobile_drawer_widgets_title',
		'mobile_drawer_newsletter_section_title',
		'mobile_drawer_newsletter_title',
		'mobile_drawer_newsletter_description',
		'mobile_drawer_newsletter_button',
		'mobile_bar_label_home',
		'mobile_bar_label_search',
		'mobile_bar_label_topics',
		'mobile_bar_label_saved',
		'mobile_bar_label_menu',
		'mobile_bar_label_top',
	) as $text_key ) {
		if ( array_key_exists( $text_key, $input ) ) {
			$output[ $text_key ] = sanitize_text_field( (string) $input[ $text_key ] );
		}
	}
	if ( array_key_exists( 'footer_copyright', $input ) ) {
		$output['footer_copyright'] = sanitize_text_field( (string) $input['footer_copyright'] );
	}

	// URLs.
	foreach ( array( 'social_facebook', 'social_x', 'social_whatsapp', 'social_instagram', 'social_youtube' ) as $url_key ) {
		if ( array_key_exists( $url_key, $input ) ) {
			$output[ $url_key ] = esc_url_raw( trim( (string) $input[ $url_key ] ) );
		}
	}

	// Ad slots (allowed safe HTML for non-unfiltered users, raw only for admins with unfiltered_html).
	foreach ( array( 'ad_header_below', 'ad_mobile_header', 'ad_post_top', 'ad_post_bottom' ) as $ad_key ) {
		if ( array_key_exists( $ad_key, $input ) ) {
			$raw = (string) $input[ $ad_key ];
			$output[ $ad_key ] = current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );
		}
	}

	return $output;
}

/**
 * Helper: configured social links that are non-empty.
 *
 * @return array<string, array{label:string, url:string}>
 */
function kh_news_get_social_links() {
	$map = array(
		'social_facebook'  => 'Facebook',
		'social_x'         => 'X',
		'social_whatsapp'  => 'WhatsApp',
		'social_instagram' => 'Instagram',
		'social_youtube'   => 'YouTube',
	);
	$links = array();
	foreach ( $map as $key => $label ) {
		$url = (string) kh_news_get_option( $key, '' );
		if ( '' !== $url ) {
			$links[ $key ] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}
	return $links;
}

/**
 * Render social links list with crisp inline SVG brand icons.
 *
 * @param string $class Extra CSS class.
 */
function kh_news_render_social_links( $class = '' ) {
	$links = kh_news_get_social_links();
	if ( empty( $links ) ) {
		return;
	}
	$icons = array(
		'social_facebook'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>',
		'social_x'         => '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
		'social_whatsapp'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.264 8.264 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 0 1 2.41 5.83c.02 4.54-3.68 8.23-8.22 8.23z"/></svg>',
		'social_instagram' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
		'social_youtube'   => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
	);
	echo '<div class="kh-social-links ' . esc_attr( $class ) . '" aria-label="' . esc_attr__( 'Social Links', 'kanohost-news-pro' ) . '">';
	foreach ( $links as $key => $item ) {
		$svg = isset( $icons[ $key ] ) ? $icons[ $key ] : '';
		echo '<a class="kh-social-link kh-social-icon-pill" href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $item['label'] ) . '" title="' . esc_attr( $item['label'] ) . '">';
		echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<span class="kh-social-text">' . esc_html( $item['label'] ) . '</span>';
		echo '</a>';
	}
	echo '</div>';
}

/**
 * Build sanitized dynamic CSS variables from theme options.
 *
 * @return string
 */
function kh_news_build_dynamic_css() {
	$opts    = kh_news_get_options();
	$fonts   = kh_news_font_choices();
	$primary = sanitize_hex_color( $opts['primary_color'] ) ?: '#2563eb';
	$accent  = sanitize_hex_color( $opts['accent_color'] ) ?: '#dc2626';
	$navy    = sanitize_hex_color( $opts['navy_color'] ) ?: '#0f172a';
	$bg      = sanitize_hex_color( $opts['bg_color'] ) ?: '#f8fafc';
	$width   = min( 1520, max( 1040, absint( $opts['container_width'] ) ) );

	$body_font_key    = isset( $fonts[ $opts['body_font'] ] ) ? $opts['body_font'] : 'system';
	$heading_font_key = isset( $fonts[ $opts['heading_font'] ] ) ? $opts['heading_font'] : 'system';
	$body_size        = min( 20, max( 14, absint( $opts['body_font_size'] ) ) );
	$line_height      = min( 2.1, max( 1.35, (float) $opts['body_line_height'] ) );
	$heading_size     = min( 46, max( 24, absint( $opts['heading_font_size'] ) ) );

	$css = sprintf(
		':root { --kh-primary: %1$s; --kh-primary-dark: color-mix(in srgb, %1$s 82%%, #000); --kh-accent: %2$s; --kh-navy: %3$s; --kh-bg: %4$s; --kh-container-width: %5$dpx; --kh-font-body: %6$s; --kh-font-heading: %7$s; --kh-body-size: %8$dpx; --kh-line-height: %9$s; --kh-h1-size: %10$dpx; }',
		$primary,
		$accent,
		$navy,
		$bg,
		$width,
		$fonts[ $body_font_key ]['stack'],
		$fonts[ $heading_font_key ]['stack'],
		$body_size,
		$line_height,
		$heading_size
	);

	return $css;
}

/**
 * Add layout modifier classes to `<body>` for CSS styling.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function kh_news_body_classes( $classes ) {
	$opts = kh_news_get_options();

	$classes[] = 'kh-layout-' . sanitize_html_class( (string) $opts['site_layout'] );
	$classes[] = 'kh-header-' . sanitize_html_class( (string) $opts['header_layout'] );
	$classes[] = 'kh-mobile-header-' . sanitize_html_class( (string) $opts['mobile_header_layout'] );
	$classes[] = 'kh-drawer-' . sanitize_html_class( (string) $opts['mobile_drawer_style'] );
	$classes[] = 'kh-sidebar-' . sanitize_html_class( (string) $opts['sidebar_position'] );
	if ( empty( $opts['show_desktop_sidebar'] ) ) {
		$classes[] = 'kh-desktop-sidebar-off';
	}
	if ( empty( $opts['enable_bookmarks_desktop'] ) ) {
		$classes[] = 'kh-bookmarks-desktop-off';
	}
	if ( empty( $opts['enable_bookmarks_mobile'] ) ) {
		$classes[] = 'kh-bookmarks-mobile-off';
	}
	if ( empty( $opts['show_header_search_desktop'] ) ) {
		$classes[] = 'kh-header-search-desktop-off';
	}
	if ( empty( $opts['show_header_search_mobile'] ) ) {
		$classes[] = 'kh-header-search-mobile-off';
	}
	$classes[] = ! empty( $opts['show_desktop_drawer'] ) ? 'kh-desktop-drawer-on' : 'kh-desktop-drawer-off';
	$classes[] = ! empty( $opts['show_mobile_menu'] ) ? 'kh-mobile-drawer-on' : 'kh-mobile-drawer-off';
	$classes[] = 'kh-home-' . sanitize_html_class( (string) $opts['home_layout'] );
	$classes[] = 'kh-footer-cols-' . absint( $opts['footer_columns'] );
	$classes[] = 'kh-footer-layout-' . sanitize_html_class( (string) $opts['footer_layout'] );
	$classes[] = 'kh-mobile-footer-' . sanitize_html_class( (string) $opts['mobile_footer_layout'] );

	if ( empty( $opts['sticky_header'] ) ) {
		$classes[] = 'kh-no-sticky-header';
	}
	if ( empty( $opts['sticky_sidebar'] ) ) {
		$classes[] = 'kh-no-sticky-sidebar';
	}
	if ( is_single() && 'full-width' === $opts['post_layout'] ) {
		$classes[] = 'kh-post-full-width';
	}
	if ( ! empty( $opts['enable_mobile_bottom_bar'] ) ) {
		$classes[] = 'kh-has-mobile-bar';
	}
	if ( 'left' === $opts['mobile_drawer_side'] ) {
		$classes[] = 'kh-drawer-left';
	}
	if ( empty( $opts['mobile_show_topbar'] ) ) {
		$classes[] = 'kh-mobile-hide-topbar';
	}
	if ( empty( $opts['mobile_show_cat_rail'] ) ) {
		$classes[] = 'kh-mobile-hide-rail';
	}
	if ( ! empty( $opts['mobile_hide_excerpt'] ) ) {
		$classes[] = 'kh-mobile-hide-excerpt';
	}
	$classes[] = 'kh-mobile-ratio-' . sanitize_html_class( (string) $opts['mobile_card_img_ratio'] );

	return $classes;
}
add_filter( 'body_class', 'kh_news_body_classes' );

/**
 * Render formatted copyright line supporting `{year}` and `{site}` placeholders.
 *
 * @return string
 */
function kh_news_get_copyright_text() {
	$raw = (string) kh_news_get_option( 'footer_copyright', '© {year} {site}. All rights reserved.' );
	return str_replace(
		array( '{year}', '{site}' ),
		array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
		$raw
	);
}

/**
 * Render an optional non-intrusive ad slot if configured.
 *
 * @param string $slot_key One of ad_header_below | ad_post_top | ad_post_bottom.
 */
function kh_news_render_ad_slot( $slot_key ) {
	$code = trim( (string) kh_news_get_option( $slot_key, '' ) );
	if ( '' === $code ) {
		return;
	}
	echo '<div class="kh-ad-slot kh-' . esc_attr( str_replace( '_', '-', $slot_key ) ) . '" role="complementary" aria-label="' . esc_attr__( 'Advertisement', 'kanohost-news-pro' ) . '">';
	// Note: ad HTML is sanitized on save via wp_kses_post() for users without unfiltered_html.
	echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
}
