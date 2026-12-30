<?php
/**
 * Kanohost News Pro — WordPress Customizer Integration (Live Preview)
 *
 * Mirrors the key settings from Appearance -> Kanohost Settings inside
 * the native Customizer: Header, Mobile, Layout, Reading, Styling, Typography, and Footer.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kh_news_customizer_add_option( $wp_customize, $key, $sanitize, $transport = 'refresh' ) {
	$defaults = kh_news_defaults();
	$wp_customize->add_setting(
		KH_NEWS_OPTION_KEY . '[' . $key . ']',
		array(
			'type'              => 'option',
			'capability'        => 'manage_options',
			'default'           => kh_news_get_option( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' ),
			'sanitize_callback' => $sanitize,
			'transport'         => $transport,
		)
	);
}

function kh_news_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'kh_news_panel',
		array(
			'title'    => sprintf( esc_html__( '%s Settings', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ),
			'priority' => 30,
		)
	);

	// 1. Header & Breaking News.
	$wp_customize->add_section( 'kh_sec_header', array(
		'title' => esc_html__( 'Header & Breaking News', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	kh_news_customizer_add_option( $wp_customize, 'header_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[header_layout]', array(
		'label'   => esc_html__( 'Header Layout', 'kanohost-news-pro' ),
		'section' => 'kh_sec_header',
		'type'    => 'select',
		'choices' => array(
			'default'  => __( 'Default (Logo left, menu right)', 'kanohost-news-pro' ),
			'centered' => __( 'Centered Logo', 'kanohost-news-pro' ),
			'compact'  => __( 'Compact', 'kanohost-news-pro' ),
			'split'    => __( 'Split (Menu centered)', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'header_menu_location', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[header_menu_location]', array(
		'label' => __( 'Desktop Menu Location', 'kanohost-news-pro' ), 'section' => 'kh_sec_header', 'type' => 'select',
		'choices' => array( 'primary' => __( 'Primary Header Menu', 'kanohost-news-pro' ), 'primary_secondary' => __( 'Secondary Header Menu', 'kanohost-news-pro' ) ),
	) );
	foreach ( array( 'logo_light_id' => __( 'Light Mode Logo', 'kanohost-news-pro' ), 'logo_dark_id' => __( 'Dark Mode Logo', 'kanohost-news-pro' ) ) as $logo_key => $logo_label ) {
		kh_news_customizer_add_option( $wp_customize, $logo_key, 'absint' );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, KH_NEWS_OPTION_KEY . '[' . $logo_key . ']', array(
			'label' => $logo_label, 'description' => __( 'Recommended: 440 × 96 px. Display size: up to 220 × 48 px on desktop and 190 × 40 px on phones.', 'kanohost-news-pro' ), 'section' => 'kh_sec_header', 'mime_type' => 'image',
		) ) );
	}
	foreach ( array(
		'show_desktop_menu'  => __( 'Show Desktop Header Menu', 'kanohost-news-pro' ),
		'show_desktop_drawer' => __( 'Show Mobile Drawer Menu on Desktop', 'kanohost-news-pro' ),
		'show_breaking_news' => __( 'Show Breaking News Bar', 'kanohost-news-pro' ),
		'sticky_header'      => __( 'Sticky Header', 'kanohost-news-pro' ),
		'show_category_rail' => __( 'Show Category Rail', 'kanohost-news-pro' ),
		'show_header_search_desktop' => __( 'Show Desktop Header Search Button', 'kanohost-news-pro' ),
		'show_header_date'   => __( 'Show Current Date', 'kanohost-news-pro' ),
	) as $bkey => $blabel ) {
		kh_news_customizer_add_option( $wp_customize, $bkey, 'absint' );
		$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[' . $bkey . ']', array(
			'label'   => esc_html( $blabel ),
			'section' => 'kh_sec_header',
			'type'    => 'checkbox',
		) );
	}
	kh_news_customizer_add_option( $wp_customize, 'breaking_ticker_mode', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[breaking_ticker_mode]', array(
		'label'   => esc_html__( 'Breaking Ticker Mode', 'kanohost-news-pro' ),
		'section' => 'kh_sec_header',
		'type'    => 'select',
		'choices' => array(
			'static'       => __( 'Static Custom Text', 'kanohost-news-pro' ),
			'latest_posts' => __( 'Cycling Latest 5 Headlines', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'breaking_text', 'sanitize_text_field', 'postMessage' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[breaking_text]', array(
		'label'   => esc_html__( 'Breaking News Text', 'kanohost-news-pro' ),
		'section' => 'kh_sec_header',
		'type'    => 'text',
	) );
	kh_news_customizer_add_option( $wp_customize, 'breaking_label', 'sanitize_text_field' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[breaking_label]', array(
		'label' => __( 'Breaking Badge Text', 'kanohost-news-pro' ), 'section' => 'kh_sec_header', 'type' => 'text',
	) );

	// 2. Mobile Settings.
	$wp_customize->add_section( 'kh_sec_mobile', array(
		'title' => esc_html__( 'Mobile Settings', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_header_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_header_layout]', array(
		'label' => __( 'Mobile Header Template', 'kanohost-news-pro' ), 'section' => 'kh_sec_mobile', 'type' => 'select',
		'choices' => array( 'standard' => __( '1. Standard', 'kanohost-news-pro' ), 'centered' => __( '2. Centered', 'kanohost-news-pro' ), 'stacked' => __( '3. Stacked', 'kanohost-news-pro' ), 'compact' => __( '4. Compact', 'kanohost-news-pro' ) ),
	) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_menu_location', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_menu_location]', array(
		'label' => __( 'Mobile Drawer Menu', 'kanohost-news-pro' ), 'section' => 'kh_sec_mobile', 'type' => 'select',
		'choices' => array( 'mobile' => __( 'Mobile Menu', 'kanohost-news-pro' ), 'primary' => __( 'Primary Header Menu', 'kanohost-news-pro' ), 'primary_secondary' => __( 'Secondary Header Menu', 'kanohost-news-pro' ) ),
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_mobile_menu', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_mobile_menu]', array(
		'label'       => __( 'Show Mobile Menu and Drawer', 'kanohost-news-pro' ),
		'description' => __( 'Controls the mobile menu button, drawer, and bottom-bar menu shortcut.', 'kanohost-news-pro' ),
		'section'     => 'kh_sec_mobile',
		'type'        => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'logo_mobile_id', 'absint' );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, KH_NEWS_OPTION_KEY . '[logo_mobile_id]', array(
		'label' => __( 'Mobile Logo', 'kanohost-news-pro' ), 'description' => __( 'Recommended: 300 × 64 px. Display size: up to 150 × 32 px on phones.', 'kanohost-news-pro' ), 'section' => 'kh_sec_mobile', 'mime_type' => 'image',
	) ) );
	kh_news_customizer_add_option( $wp_customize, 'logo_mobile_dark_id', 'absint' );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, KH_NEWS_OPTION_KEY . '[logo_mobile_dark_id]', array(
		'label' => __( 'Mobile Dark Mode Logo', 'kanohost-news-pro' ),
		'description' => __( 'Optional compact artwork shown on phones in dark mode. If empty, the Mobile Logo is reused. Recommended: 300 × 64 px.', 'kanohost-news-pro' ),
		'section' => 'kh_sec_mobile',
		'mime_type' => 'image',
	) ) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_drawer_widgets_position', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_drawer_widgets_position]', array(
		'label' => __( 'Mobile Drawer Widget Position', 'kanohost-news-pro' ), 'section' => 'kh_sec_mobile', 'type' => 'select',
		'choices' => array( 'before_newsletter' => __( 'Before Daily Briefing', 'kanohost-news-pro' ), 'after_newsletter' => __( 'After Daily Briefing', 'kanohost-news-pro' ) ),
	) );
	foreach ( array(
		'show_header_search_mobile' => __( 'Show Mobile Header Search Button', 'kanohost-news-pro' ),
		'mobile_drawer_show_search' => __( 'Show Search in Mobile Drawer', 'kanohost-news-pro' ),
		'mobile_drawer_show_categories' => __( 'Show Categories in Mobile Drawer', 'kanohost-news-pro' ),
		'mobile_drawer_show_newsletter' => __( 'Show Newsletter in Mobile Drawer', 'kanohost-news-pro' ),
		'mobile_drawer_show_widgets' => __( 'Show Mobile Drawer Widgets', 'kanohost-news-pro' ),
	) as $drawer_key => $drawer_label ) {
		kh_news_customizer_add_option( $wp_customize, $drawer_key, 'absint' );
		$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[' . $drawer_key . ']', array( 'label' => $drawer_label, 'section' => 'kh_sec_mobile', 'type' => 'checkbox' ) );
	}
	foreach ( array(
		'mobile_drawer_widgets_title' => __( 'Widget Area Heading (optional)', 'kanohost-news-pro' ),
		'mobile_drawer_search_placeholder' => __( 'Drawer Search Placeholder', 'kanohost-news-pro' ),
		'mobile_drawer_search_button' => __( 'Drawer Search Button Text', 'kanohost-news-pro' ),
		'mobile_drawer_categories_title' => __( 'Drawer Categories Heading', 'kanohost-news-pro' ),
		'mobile_drawer_menu_title' => __( 'Drawer Menu Heading (optional)', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_section_title' => __( 'Newsletter Badge / Section Label', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_title' => __( 'Newsletter Title', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_description' => __( 'Newsletter Description', 'kanohost-news-pro' ),
		'mobile_drawer_newsletter_button' => __( 'Newsletter Button Text', 'kanohost-news-pro' ),
		'mobile_bar_label_home' => __( 'Bottom Bar: Home', 'kanohost-news-pro' ),
		'mobile_bar_label_search' => __( 'Bottom Bar: Search', 'kanohost-news-pro' ),
		'mobile_bar_label_topics' => __( 'Bottom Bar: Topics', 'kanohost-news-pro' ),
		'mobile_bar_label_saved' => __( 'Bottom Bar: Saved', 'kanohost-news-pro' ),
		'mobile_bar_label_menu' => __( 'Bottom Bar: Menu', 'kanohost-news-pro' ),
		'mobile_bar_label_top' => __( 'Bottom Bar: Back to Top', 'kanohost-news-pro' ),
	) as $drawer_text_key => $drawer_text_label ) {
		kh_news_customizer_add_option( $wp_customize, $drawer_text_key, 'sanitize_text_field' );
		$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[' . $drawer_text_key . ']', array( 'label' => $drawer_text_label, 'section' => 'kh_sec_mobile', 'type' => 'text' ) );
	}
	kh_news_customizer_add_option( $wp_customize, 'enable_mobile_bottom_bar', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[enable_mobile_bottom_bar]', array(
		'label'   => esc_html__( 'Enable Mobile Bottom Quick Bar', 'kanohost-news-pro' ),
		'section' => 'kh_sec_mobile',
		'type'    => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_drawer_side', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_drawer_side]', array(
		'label'   => esc_html__( 'Mobile Drawer Side', 'kanohost-news-pro' ),
		'section' => 'kh_sec_mobile',
		'type'    => 'select',
		'choices' => array(
			'right' => __( 'Right', 'kanohost-news-pro' ),
			'left'  => __( 'Left', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_card_img_ratio', 'sanitize_text_field' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_card_img_ratio]', array(
		'label'   => esc_html__( 'Mobile Card Image Ratio', 'kanohost-news-pro' ),
		'section' => 'kh_sec_mobile',
		'type'    => 'select',
		'choices' => array(
			'16-10' => __( 'Widescreen (16:10)', 'kanohost-news-pro' ),
			'4-3'   => __( 'Standard (4:3)', 'kanohost-news-pro' ),
			'1-1'   => __( 'Square (1:1)', 'kanohost-news-pro' ),
		),
	) );
	foreach ( array(
		'mobile_show_topbar'   => __( 'Show Top Bar on Mobile', 'kanohost-news-pro' ),
		'mobile_show_cat_rail' => __( 'Show Category Rail on Mobile', 'kanohost-news-pro' ),
		'mobile_hide_excerpt'  => __( 'Hide Card Excerpts on Mobile', 'kanohost-news-pro' ),
	) as $mkey => $mlabel ) {
		kh_news_customizer_add_option( $wp_customize, $mkey, 'absint' );
		$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[' . $mkey . ']', array(
			'label'   => esc_html( $mlabel ),
			'section' => 'kh_sec_mobile',
			'type'    => 'checkbox',
		) );
	}

	// 3. Layout & Homepage.
	$wp_customize->add_section( 'kh_sec_layout', array(
		'title' => esc_html__( 'Layout & Homepage', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	kh_news_customizer_add_option( $wp_customize, 'site_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[site_layout]', array(
		'label'   => esc_html__( 'Site Layout', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'select',
		'choices' => array(
			'full-width' => __( 'Full Width', 'kanohost-news-pro' ),
			'boxed'      => __( 'Boxed', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'sidebar_position', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[sidebar_position]', array(
		'label'   => esc_html__( 'Sidebar Position', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'select',
		'choices' => array(
			'right' => __( 'Right', 'kanohost-news-pro' ),
			'left'  => __( 'Left', 'kanohost-news-pro' ),
			'none'  => __( 'No Sidebar', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_desktop_sidebar', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_desktop_sidebar]', array(
		'label'       => __( 'Show Sidebar on Desktop', 'kanohost-news-pro' ),
		'description' => __( 'Hide the sidebar and expand content on desktop screens.', 'kanohost-news-pro' ),
		'section'     => 'kh_sec_layout',
		'type'        => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'home_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[home_layout]', array(
		'label'   => esc_html__( 'Homepage Feed Layout', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'select',
		'choices' => array(
			'grid' => __( 'Grid (2 columns)', 'kanohost-news-pro' ),
			'list' => __( 'List (1 column)', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_hero_mosaic', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_hero_mosaic]', array(
		'label'   => esc_html__( 'Show Hero Bento Section', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_trending', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_trending]', array(
		'label'   => esc_html__( 'Show Quick Briefings Strip', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_home_newsletter', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_home_newsletter]', array(
		'label'   => esc_html__( 'Show Homepage Newsletter Box', 'kanohost-news-pro' ),
		'section' => 'kh_sec_layout',
		'type'    => 'checkbox',
	) );

	// 4. Reading & Articles.
	$wp_customize->add_section( 'kh_sec_reading', array(
		'title' => esc_html__( 'Reading & Articles', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	foreach ( array(
		'enable_toc'            => __( 'Auto Table of Contents', 'kanohost-news-pro' ),
		'enable_font_sizer'     => __( 'Font Size Controls (A-/A/A+)', 'kanohost-news-pro' ),
		'enable_bookmarks_desktop' => __( 'Save / Bookmark Articles on Desktop', 'kanohost-news-pro' ),
		'enable_bookmarks_mobile'  => __( 'Save / Bookmark Articles on Mobile', 'kanohost-news-pro' ),
		'enable_drop_cap'       => __( 'Editorial Drop Cap', 'kanohost-news-pro' ),
		'enable_image_lightbox' => __( 'Image Lightbox', 'kanohost-news-pro' ),
		'show_author_box'       => __( 'Show Author Box', 'kanohost-news-pro' ),
		'show_share_buttons'    => __( 'Show Share Buttons', 'kanohost-news-pro' ),
		'show_related_posts'    => __( 'Show Related Posts', 'kanohost-news-pro' ),
		'show_reading_time'     => __( 'Show Reading Time', 'kanohost-news-pro' ),
	) as $rkey => $rlabel ) {
		kh_news_customizer_add_option( $wp_customize, $rkey, 'absint' );
		$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[' . $rkey . ']', array(
			'label'   => esc_html( $rlabel ),
			'section' => 'kh_sec_reading',
			'type'    => 'checkbox',
		) );
	}
	kh_news_customizer_add_option( $wp_customize, 'magazine_access_mode', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[magazine_access_mode]', array(
		'label'       => __( 'Magazine Publishing Access', 'kanohost-news-pro' ),
		'description' => __( 'Choose whether magazine publishing follows post roles or is limited to administrators. Existing roles are not changed.', 'kanohost-news-pro' ),
		'section'     => 'kh_sec_reading',
		'type'        => 'select',
		'choices'     => array(
			'inherit_posts' => __( 'Use the same roles that can publish posts', 'kanohost-news-pro' ),
			'admins_only'   => __( 'Administrators only', 'kanohost-news-pro' ),
		),
	) );

	// 5. Styling & Typography.
	$wp_customize->add_section( 'kh_sec_styling', array(
		'title' => esc_html__( 'Styling & Typography', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	foreach ( array(
		'primary_color' => __( 'Primary Brand Color', 'kanohost-news-pro' ),
		'accent_color'  => __( 'Accent / Breaking Color', 'kanohost-news-pro' ),
		'navy_color'    => __( 'Topbar & Footer Color', 'kanohost-news-pro' ),
		'bg_color'      => __( 'Body Background (Light Mode)', 'kanohost-news-pro' ),
	) as $ckey => $clabel ) {
		kh_news_customizer_add_option( $wp_customize, $ckey, 'sanitize_hex_color', 'postMessage' );
		$wp_customize->add_control( new WP_Customize_Color_Control(
			$wp_customize,
			KH_NEWS_OPTION_KEY . '[' . $ckey . ']',
			array(
				'label'   => esc_html( $clabel ),
				'section' => 'kh_sec_styling',
			)
		) );
	}
	kh_news_customizer_add_option( $wp_customize, 'dark_mode_default', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[dark_mode_default]', array(
		'label'   => esc_html__( 'Default Dark Mode', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'select',
		'choices' => array(
			'system' => __( 'Match System', 'kanohost-news-pro' ),
			'light'  => __( 'Light Mode', 'kanohost-news-pro' ),
			'dark'   => __( 'Dark Mode', 'kanohost-news-pro' ),
		),
	) );
	$font_choices = array();
	foreach ( kh_news_font_choices() as $fk => $fv ) {
		$font_choices[ $fk ] = $fv['label'];
	}
	kh_news_customizer_add_option( $wp_customize, 'body_font', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[body_font]', array(
		'label'   => esc_html__( 'Body Font', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'select',
		'choices' => $font_choices,
	) );
	kh_news_customizer_add_option( $wp_customize, 'heading_font', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[heading_font]', array(
		'label'   => esc_html__( 'Heading Font', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'select',
		'choices' => $font_choices,
	) );
	kh_news_customizer_add_option( $wp_customize, 'body_font_size', 'absint', 'postMessage' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[body_font_size]', array(
		'label'   => esc_html__( 'Body Font Size', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'number',
		'input_attrs' => array(
			'min' => 14,
			'max' => 20,
			'step' => 1,
			'unit' => 'px',
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'body_line_height', null, 'postMessage' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[body_line_height]', array(
		'label'   => esc_html__( 'Body Line Height', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'number',
		'input_attrs' => array(
			'min' => 1.35,
			'max' => 2.1,
			'step' => 0.05,
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'heading_font_size', 'absint', 'postMessage' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[heading_font_size]', array(
		'label'   => esc_html__( 'Article Title Size (H1)', 'kanohost-news-pro' ),
		'section' => 'kh_sec_styling',
		'type'    => 'number',
		'input_attrs' => array(
			'min' => 24,
			'max' => 46,
			'step' => 1,
			'unit' => 'px',
		),
	) );

	// 6. Footer.
	$wp_customize->add_section( 'kh_sec_footer', array(
		'title' => esc_html__( 'Footer', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	foreach ( array(
		'logo_footer_light_id' => __( 'Footer Light Mode Logo', 'kanohost-news-pro' ),
		'logo_footer_dark_id'  => __( 'Footer Dark Mode Logo', 'kanohost-news-pro' ),
	) as $footer_logo_key => $footer_logo_label ) {
		kh_news_customizer_add_option( $wp_customize, $footer_logo_key, 'absint' );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, KH_NEWS_OPTION_KEY . '[' . $footer_logo_key . ']', array(
			'label'       => $footer_logo_label,
			'description' => __( 'Optional footer artwork. Recommended: 400 × 96 px; display size up to 200 × 48 px. Empty uses the matching regular logo.', 'kanohost-news-pro' ),
			'section'     => 'kh_sec_footer',
			'mime_type'   => 'image',
		) ) );
	}
	kh_news_customizer_add_option( $wp_customize, 'footer_columns', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[footer_columns]', array(
		'label'   => esc_html__( 'Footer Columns', 'kanohost-news-pro' ),
		'section' => 'kh_sec_footer',
		'type'    => 'select',
		'choices' => array(
			4 => __( '4 Columns', 'kanohost-news-pro' ),
			3 => __( '3 Columns', 'kanohost-news-pro' ),
			2 => __( '2 Columns', 'kanohost-news-pro' ),
			1 => __( '1 Column', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'footer_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[footer_layout]', array(
		'label'   => esc_html__( 'Footer Layout Style', 'kanohost-news-pro' ),
		'section' => 'kh_sec_footer',
		'type'    => 'select',
		'choices' => array(
			'columns' => __( 'Widget Columns', 'kanohost-news-pro' ),
			'classic' => __( 'Classic', 'kanohost-news-pro' ),
			'minimal' => __( 'Minimal', 'kanohost-news-pro' ),
			'brand'   => __( 'Brand', 'kanohost-news-pro' ),
		),
	) );
	kh_news_customizer_add_option( $wp_customize, 'mobile_footer_layout', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[mobile_footer_layout]', array(
		'label' => __( 'Mobile Footer Template', 'kanohost-news-pro' ), 'section' => 'kh_sec_footer', 'type' => 'select',
		'choices' => array( 'stacked' => __( '1. Stacked Columns', 'kanohost-news-pro' ), 'centered' => __( '2. Centered Brand', 'kanohost-news-pro' ), 'compact' => __( '3. Compact Links', 'kanohost-news-pro' ), 'banded' => __( '4. Banded Sections', 'kanohost-news-pro' ) ),
	) );
	kh_news_customizer_add_option( $wp_customize, 'footer_menu_location', 'sanitize_key' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[footer_menu_location]', array(
		'label' => __( 'Footer Menu Location', 'kanohost-news-pro' ), 'section' => 'kh_sec_footer', 'type' => 'select',
		'choices' => array( 'footer' => __( 'Footer Menu', 'kanohost-news-pro' ), 'footer_secondary' => __( 'Secondary Footer Menu', 'kanohost-news-pro' ) ),
	) );
	kh_news_customizer_add_option( $wp_customize, 'show_footer_social', 'absint' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[show_footer_social]', array(
		'label'   => esc_html__( 'Show Social Links', 'kanohost-news-pro' ),
		'section' => 'kh_sec_footer',
		'type'    => 'checkbox',
	) );
	kh_news_customizer_add_option( $wp_customize, 'footer_copyright', 'sanitize_text_field', 'postMessage' );
	$wp_customize->add_control( KH_NEWS_OPTION_KEY . '[footer_copyright]', array(
		'label'   => esc_html__( 'Copyright Text ({year}, {site})', 'kanohost-news-pro' ),
		'section' => 'kh_sec_footer',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'kh_news_customize_register' );

function kh_news_customizer_preview_js() {
	$path = get_template_directory() . '/assets/js/customizer-preview.js';
	if ( file_exists( $path ) ) {
		wp_enqueue_script(
			'kanohost-customizer-preview',
			get_template_directory_uri() . '/assets/js/customizer-preview.js',
			array( 'customize-preview' ),
			(string) filemtime( $path ),
			true
		);
	}
}
add_action( 'customize_preview_init', 'kh_news_customizer_preview_js' );
