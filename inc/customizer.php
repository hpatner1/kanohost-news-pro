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
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => $sanitize,
			'transport'         => $transport,
		)
	);
}

function kh_news_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'kh_news_panel',
		array(
			'title'    => esc_html__( 'Kanohost News Settings', 'kanohost-news-pro' ),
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
	foreach ( array(
		'show_breaking_news' => __( 'Show Breaking News Bar', 'kanohost-news-pro' ),
		'sticky_header'      => __( 'Sticky Header', 'kanohost-news-pro' ),
		'show_category_rail' => __( 'Show Category Rail', 'kanohost-news-pro' ),
		'show_header_search' => __( 'Show Search Button', 'kanohost-news-pro' ),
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

	// 2. Mobile Settings.
	$wp_customize->add_section( 'kh_sec_mobile', array(
		'title' => esc_html__( 'Mobile Settings', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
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

	// 4. Reading & Articles.
	$wp_customize->add_section( 'kh_sec_reading', array(
		'title' => esc_html__( 'Reading & Articles', 'kanohost-news-pro' ),
		'panel' => 'kh_news_panel',
	) );
	foreach ( array(
		'enable_toc'            => __( 'Auto Table of Contents', 'kanohost-news-pro' ),
		'enable_font_sizer'     => __( 'Font Size Controls (A-/A/A+)', 'kanohost-news-pro' ),
		'enable_bookmarks'      => __( 'Save / Bookmark Articles', 'kanohost-news-pro' ),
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
