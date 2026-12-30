<?php
/**
 * Kanohost News Pro — Tools: Starter Presets, Reset-to-Default, Export & Import
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter layout presets for twenty distinct editorial starting points.
 *
 * @return array<string, array{label:string, description:string, settings:array<string,mixed>}>
 */
function kh_news_starter_presets() {
	return array(
		'news'     => array(
			'label'       => __( 'News (Default)', 'kanohost-news-pro' ),
			'description' => __( 'Bold breaking-news layout with Hero Mosaic, Trending strip, 2-column grid, right sidebar, and 3-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-flagship-editorial',
			'settings'    => array(
				'site_layout'        => 'full-width',
				'header_layout'      => 'default',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#2563eb',
				'accent_color'       => '#dc2626',
				'navy_color'         => '#0f172a',
				'bg_color'           => '#f8fafc',
				'body_font'          => 'system',
				'heading_font'       => 'system',
				'footer_columns'     => 3,
			),
		),
		'magazine' => array(
			'label'       => __( 'Magazine', 'kanohost-news-pro' ),
			'description' => __( 'Editorial magazine feel with boxed layout, serif headlines, rich deep accent tones, and full Hero Mosaic.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-magazine-newsstand',
			'settings'    => array(
				'site_layout'        => 'boxed',
				'header_layout'      => 'centered',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#0f766e',
				'accent_color'       => '#b91c1c',
				'navy_color'         => '#111827',
				'bg_color'           => '#f1f5f9',
				'body_font'          => 'inter',
				'heading_font'       => 'georgia',
				'footer_columns'     => 3,
			),
		),
		'minimal'  => array(
			'label'       => __( 'Minimal', 'kanohost-news-pro' ),
			'description' => __( 'Clean distraction-free reading with compact header, no breaking ticker, list feed, full-width posts, and 2-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-minimal-daily',
			'settings'    => array(
				'site_layout'        => 'full-width',
				'header_layout'      => 'compact',
				'sticky_header'      => 1,
				'show_breaking_news' => 0,
				'show_hero_mosaic'   => 0,
				'show_trending'      => 0,
				'home_layout'        => 'list',
				'sidebar_position'   => 'none',
				'post_layout'        => 'full-width',
				'primary_color'      => '#111827',
				'accent_color'       => '#374151',
				'navy_color'         => '#030712',
				'bg_color'           => '#ffffff',
				'body_font'          => 'system',
				'heading_font'       => 'system',
				'footer_columns'     => 2,
			),
		),
		'sports'   => array(
			'label'       => __( 'Sports', 'kanohost-news-pro' ),
			'description' => __( 'High-energy sports layout: boxed, centered header, breaking ticker + hero mosaic, grid feed, right sidebar, bold red accent, 3-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-sports-wire',
			'settings'    => array(
				'site_layout'        => 'boxed',
				'header_layout'      => 'centered',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#dc2626',
				'accent_color'       => '#f59e0b',
				'navy_color'         => '#0f172a',
				'bg_color'           => '#fef2f2',
				'body_font'          => 'inter',
				'heading_font'       => 'inter',
				'footer_columns'     => 3,
			),
		),
		'tech'     => array(
			'label'       => __( 'Tech', 'kanohost-news-pro' ),
			'description' => __( 'Modern tech publication: dark navy header, full-width, compact header, hero mosaic, grid feed, left sidebar, cyan accent, 4-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-tech-radar',
			'settings'    => array(
				'site_layout'        => 'full-width',
				'header_layout'      => 'compact',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'left',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#0ea5e9',
				'accent_color'       => '#22d3ee',
				'navy_color'         => '#020617',
				'bg_color'           => '#f0f9ff',
				'body_font'          => 'inter',
				'heading_font'       => 'inter',
				'footer_columns'     => 4,
			),
		),
		'elegant'  => array(
			'label'       => __( 'Elegant', 'kanohost-news-pro' ),
			'description' => __( 'Premium editorial: boxed, serif headlines, Georgia body, soft rose accent, hero mosaic, list feed, right sidebar, 3-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-culture-weekend',
			'settings'    => array(
				'site_layout'        => 'boxed',
				'header_layout'      => 'default',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'list',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#be185d',
				'accent_color'       => '#9333ea',
				'navy_color'         => '#1e1b4b',
				'bg_color'           => '#fdf2f8',
				'body_font'          => 'georgia',
				'heading_font'       => 'georgia',
				'footer_columns'     => 3,
			),
		),
		'civic-journal' => array(
			'label'       => __( 'Civic Journal', 'kanohost-news-pro' ),
			'description' => __( 'A warm, community-first broadsheet with an ink-and-forest palette, centered masthead, serif headlines, spacious story list, and quiet footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-local-pulse',
			'settings'    => array(
				'site_layout' => 'boxed',
				'header_layout' => 'centered',
				'mobile_header_layout' => 'centered',
				'footer_layout' => 'classic',
				'mobile_footer_layout' => 'centered',
				'show_breaking_news' => 0,
				'show_hero_mosaic' => 1,
				'show_trending' => 0,
				'home_layout' => 'list',
				'sidebar_position' => 'right',
				'post_layout' => 'sidebar',
				'primary_color' => '#166534',
				'accent_color' => '#b7791f',
				'navy_color' => '#17231d',
				'bg_color' => '#f6f3eb',
				'body_font' => 'georgia',
				'heading_font' => 'georgia',
				'footer_columns' => 2,
			),
		),
		'midnight-wire' => array(
			'label'       => __( 'Midnight Wire', 'kanohost-news-pro' ),
			'description' => __( 'A high-contrast after-hours newsroom with an OLED canvas, electric cyan signals, compact navigation, left rail, and dense four-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-investigations',
			'settings'    => array(
				'site_layout' => 'full-width',
				'header_layout' => 'compact',
				'mobile_header_layout' => 'compact',
				'footer_layout' => 'brand',
				'mobile_footer_layout' => 'banded',
				'show_breaking_news' => 1,
				'show_hero_mosaic' => 1,
				'show_trending' => 1,
				'home_layout' => 'grid',
				'sidebar_position' => 'left',
				'post_layout' => 'sidebar',
				'dark_mode_default' => 'dark',
				'primary_color' => '#38bdf8',
				'accent_color' => '#f97316',
				'navy_color' => '#050b18',
				'bg_color' => '#0b1220',
				'body_font' => 'inter',
				'heading_font' => 'inter',
				'footer_columns' => 4,
			),
		),
		'visual-desk' => array(
			'label'       => __( 'Visual Desk', 'kanohost-news-pro' ),
			'description' => __( 'A gallery-led feature desk with split navigation, large image-first stories, open full-width reading, and a restrained slate-and-coral identity.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-visual-stories',
			'settings'    => array(
				'site_layout' => 'full-width',
				'header_layout' => 'split',
				'mobile_header_layout' => 'stacked',
				'footer_layout' => 'minimal',
				'mobile_footer_layout' => 'compact',
				'show_breaking_news' => 0,
				'show_hero_mosaic' => 1,
				'show_trending' => 0,
				'home_layout' => 'grid',
				'sidebar_position' => 'none',
				'post_layout' => 'full-width',
				'primary_color' => '#334155',
				'accent_color' => '#e76f51',
				'navy_color' => '#17212b',
				'bg_color' => '#f4f6f7',
				'body_font' => 'inter',
				'heading_font' => 'georgia',
				'footer_columns' => 1,
			),
		),
		'ledger' => array(
			'label'       => __( 'The Ledger', 'kanohost-news-pro' ),
			'description' => __( 'A polished business and markets briefing with a crisp blue masthead, focused list feed, practical right sidebar, and structured footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-business-markets',
			'settings'    => array(
				'site_layout' => 'boxed',
				'header_layout' => 'default',
				'mobile_header_layout' => 'standard',
				'footer_layout' => 'columns',
				'mobile_footer_layout' => 'stacked',
				'show_breaking_news' => 1,
				'show_hero_mosaic' => 0,
				'show_trending' => 1,
				'home_layout' => 'list',
				'sidebar_position' => 'right',
				'post_layout' => 'sidebar',
				'primary_color' => '#1d4ed8',
				'accent_color' => '#059669',
				'navy_color' => '#10233f',
				'bg_color' => '#f3f7fb',
				'body_font' => 'system',
				'heading_font' => 'inter',
				'footer_columns' => 4,
			),
		),
		'sahara-dispatch' => array(
			'label'       => __( 'Sahara Dispatch', 'kanohost-news-pro' ),
			'description' => __( 'Warm terracotta and espresso investigative journal with split masthead, sandstone canvas, left rail, serif headlines, and editorial drop caps.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-global-dispatch',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'split',
				'mobile_header_layout' => 'centered',
				'footer_layout'        => 'classic',
				'mobile_footer_layout' => 'centered',
				'sticky_header'        => 1,
				'show_breaking_news'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 1,
				'home_layout'          => 'list',
				'sidebar_position'     => 'left',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'light',
				'enable_drop_cap'      => 1,
				'enable_toc'           => 1,
				'primary_color'        => '#c2410c',
				'accent_color'         => '#d97706',
				'navy_color'           => '#291c15',
				'bg_color'             => '#fbf7f2',
				'body_font'            => 'inter',
				'heading_font'         => 'georgia',
				'footer_columns'       => 3,
			),
		),
		'pulse-daily' => array(
			'label'       => __( 'Pulse Daily', 'kanohost-news-pro' ),
			'description' => __( 'Vibrant culture, music, and lifestyle edition featuring electric violet and magenta accents, centered masthead, sidebar-free grid, and square mobile cards.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-pulse-culture',
			'settings'    => array(
				'site_layout'           => 'full-width',
				'header_layout'         => 'centered',
				'mobile_header_layout'  => 'compact',
				'footer_layout'         => 'brand',
				'mobile_footer_layout'  => 'compact',
				'sticky_header'         => 1,
				'show_breaking_news'    => 1,
				'show_hero_mosaic'      => 1,
				'show_trending'         => 1,
				'home_layout'           => 'grid',
				'sidebar_position'      => 'none',
				'post_layout'           => 'full-width',
				'dark_mode_default'     => 'light',
				'mobile_hide_excerpt'   => 1,
				'mobile_card_img_ratio' => '1-1',
				'primary_color'         => '#7c3aed',
				'accent_color'          => '#ec4899',
				'navy_color'            => '#18102b',
				'bg_color'              => '#faf5ff',
				'body_font'             => 'inter',
				'heading_font'          => 'inter',
				'footer_columns'        => 3,
			),
		),
		'harvest-earth' => array(
			'label'       => __( 'Harvest & Earth', 'kanohost-news-pro' ),
			'description' => __( 'Calm botanical design for climate, agriculture, health, and science reporting with olive-and-lime accents, soft sage background, and balanced right sidebar.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-health-living',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'default',
				'mobile_header_layout' => 'stacked',
				'footer_layout'        => 'columns',
				'mobile_footer_layout' => 'stacked',
				'sticky_header'        => 1,
				'show_breaking_news'   => 0,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 1,
				'home_layout'          => 'grid',
				'sidebar_position'     => 'right',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'light',
				'primary_color'        => '#3f6212',
				'accent_color'         => '#65a30d',
				'navy_color'           => '#14210f',
				'bg_color'             => '#f7fee7',
				'body_font'            => 'system',
				'heading_font'         => 'georgia',
				'footer_columns'       => 3,
			),
		),
		'nordic-brief' => array(
			'label'       => __( 'Nordic Brief', 'kanohost-news-pro' ),
			'description' => __( 'Crisp Swiss-inspired minimal broadsheet with ink-and-crimson palette, compact header, alabaster surface, left sidebar, full-width reading, and editorial drop caps.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-nordic-digest',
			'settings'    => array(
				'site_layout'          => 'full-width',
				'header_layout'        => 'compact',
				'mobile_header_layout' => 'compact',
				'footer_layout'        => 'minimal',
				'mobile_footer_layout' => 'compact',
				'sticky_header'        => 1,
				'show_breaking_news'   => 0,
				'show_category_rail'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 0,
				'home_layout'          => 'list',
				'sidebar_position'     => 'left',
				'post_layout'          => 'full-width',
				'dark_mode_default'    => 'light',
				'enable_drop_cap'      => 1,
				'primary_color'        => '#0f172a',
				'accent_color'         => '#e11d48',
				'navy_color'           => '#1e293b',
				'bg_color'             => '#fafafa',
				'body_font'            => 'roboto',
				'heading_font'         => 'serif',
				'footer_columns'       => 2,
			),
		),
		'aurora-night' => array(
			'label'       => __( 'Aurora Night', 'kanohost-news-pro' ),
			'description' => __( 'Luxury dark-mode magazine pairing deep obsidian-teal surfaces with emerald and champagne-gold accents, split header, serif headlines, and 4-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-after-hours',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'split',
				'mobile_header_layout' => 'centered',
				'footer_layout'        => 'brand',
				'mobile_footer_layout' => 'banded',
				'sticky_header'        => 1,
				'show_breaking_news'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 1,
				'home_layout'          => 'grid',
				'sidebar_position'     => 'right',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'dark',
				'enable_drop_cap'      => 1,
				'enable_toc'           => 1,
				'primary_color'        => '#10b981',
				'accent_color'         => '#fbbf24',
				'navy_color'           => '#061311',
				'bg_color'             => '#071614',
				'body_font'            => 'inter',
				'heading_font'         => 'georgia',
				'footer_columns'       => 4,
			),
		),
		'royal-cobalt' => array(
			'label'       => __( 'Royal Cobalt', 'kanohost-news-pro' ),
			'description' => __( 'Flagship global broadsheet pairing midnight sapphire and royal cobalt with crisp editorial gold accents, split masthead, drop caps, TOC, and 4-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-royal-broadsheet',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'split',
				'mobile_header_layout' => 'centered',
				'footer_layout'        => 'columns',
				'mobile_footer_layout' => 'banded',
				'sticky_header'        => 1,
				'show_breaking_news'   => 1,
				'show_category_rail'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 1,
				'home_layout'          => 'grid',
				'sidebar_position'     => 'right',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'light',
				'enable_drop_cap'      => 1,
				'enable_toc'           => 1,
				'primary_color'        => '#1e3a8a',
				'accent_color'         => '#eab308',
				'navy_color'           => '#0a192f',
				'bg_color'             => '#f5f7fb',
				'body_font'            => 'inter',
				'heading_font'         => 'georgia',
				'footer_columns'       => 4,
			),
		),
		'vermilion-press' => array(
			'label'       => __( 'Vermilion Press', 'kanohost-news-pro' ),
			'description' => __( 'Iconic literary & opinion journal on warm cotton-paper stock with bold vermilion headlines, centered masthead, spacious list feed, and classic serif reading.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-voices-opinion',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'centered',
				'mobile_header_layout' => 'centered',
				'footer_layout'        => 'classic',
				'mobile_footer_layout' => 'centered',
				'sticky_header'        => 1,
				'show_breaking_news'   => 0,
				'show_category_rail'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 0,
				'home_layout'          => 'list',
				'sidebar_position'     => 'right',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'light',
				'enable_drop_cap'      => 1,
				'enable_toc'           => 1,
				'primary_color'        => '#b91c1c',
				'accent_color'         => '#0f172a',
				'navy_color'           => '#1c1412',
				'bg_color'             => '#f9f6f0',
				'body_font'            => 'georgia',
				'heading_font'         => 'serif',
				'footer_columns'       => 3,
			),
		),
		'pacific-horizon' => array(
			'label'       => __( 'Pacific Horizon', 'kanohost-news-pro' ),
			'description' => __( 'Ultra-fresh AI, startup, and innovation daily with oceanic blue and teal accents, left rail navigation, mint-mist canvas, full-width reading, and 4-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-innovation-desk',
			'settings'    => array(
				'site_layout'           => 'full-width',
				'header_layout'         => 'default',
				'mobile_header_layout'  => 'compact',
				'footer_layout'         => 'brand',
				'mobile_footer_layout'  => 'compact',
				'sticky_header'         => 1,
				'show_breaking_news'    => 1,
				'show_category_rail'    => 1,
				'show_hero_mosaic'      => 1,
				'show_trending'         => 1,
				'home_layout'           => 'grid',
				'sidebar_position'      => 'left',
				'post_layout'           => 'full-width',
				'dark_mode_default'     => 'light',
				'enable_toc'            => 1,
				'mobile_card_img_ratio' => '16-10',
				'primary_color'         => '#0284c7',
				'accent_color'          => '#14b8a6',
				'navy_color'            => '#082f49',
				'bg_color'              => '#f0fdfa',
				'body_font'             => 'inter',
				'heading_font'          => 'inter',
				'footer_columns'        => 4,
			),
		),
		'amber-atelier' => array(
			'label'       => __( 'Amber Atelier', 'kanohost-news-pro' ),
			'description' => __( 'Gallery-grade architecture, design, and travel showcase with limestone canvas, burnished bronze accents, sidebar-free grid, minimal footer, and clean mobile cards.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-design-atelier',
			'settings'    => array(
				'site_layout'          => 'full-width',
				'header_layout'        => 'split',
				'mobile_header_layout' => 'stacked',
				'footer_layout'        => 'minimal',
				'mobile_footer_layout' => 'compact',
				'sticky_header'        => 1,
				'show_breaking_news'   => 0,
				'show_category_rail'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 0,
				'home_layout'          => 'grid',
				'sidebar_position'     => 'none',
				'post_layout'          => 'full-width',
				'dark_mode_default'    => 'light',
				'enable_drop_cap'      => 1,
				'mobile_hide_excerpt'  => 1,
				'primary_color'        => '#92400e',
				'accent_color'         => '#d97706',
				'navy_color'           => '#1c1917',
				'bg_color'             => '#fafaf9',
				'body_font'            => 'inter',
				'heading_font'         => 'georgia',
				'footer_columns'       => 2,
			),
		),
		'obsidian-gold' => array(
			'label'       => __( 'Obsidian Gold', 'kanohost-news-pro' ),
			'description' => __( 'Premier dark executive edition with true obsidian velvet canvas, brushed gold accents, centered masthead, list feed, editorial drop caps, TOC, and 4-column footer.', 'kanohost-news-pro' ),
			'pattern'     => 'kanohost-news/landing-executive-edition',
			'settings'    => array(
				'site_layout'          => 'boxed',
				'header_layout'        => 'centered',
				'mobile_header_layout' => 'compact',
				'footer_layout'        => 'brand',
				'mobile_footer_layout' => 'banded',
				'sticky_header'        => 1,
				'show_breaking_news'   => 1,
				'show_category_rail'   => 1,
				'show_hero_mosaic'     => 1,
				'show_trending'        => 1,
				'home_layout'          => 'list',
				'sidebar_position'     => 'right',
				'post_layout'          => 'sidebar',
				'dark_mode_default'    => 'dark',
				'enable_drop_cap'      => 1,
				'enable_toc'           => 1,
				'primary_color'        => '#d4a017',
				'accent_color'         => '#f59e0b',
				'navy_color'           => '#09090b',
				'bg_color'             => '#0c0a09',
				'body_font'            => 'inter',
				'heading_font'         => 'serif',
				'footer_columns'       => 4,
			),
		),
	);
}

/**
 * Handle Tools actions: Apply Preset, Reset to Default, Export JSON, Import JSON.
 */
function kh_news_handle_tools_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Export settings JSON.
	if ( isset( $_POST['kh_news_action'] ) && 'export' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_export_nonce' );
		$data = kh_news_get_options();
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=kanohost-news-pro-settings-' . gmdate( 'Y-m-d' ) . '.json' );
		echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
		exit;
	}

	// Apply starter preset.
	if ( isset( $_POST['kh_news_action'] ) && 'apply_preset' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_preset_nonce' );
		$preset_key = isset( $_POST['kh_preset'] ) ? sanitize_key( wp_unslash( $_POST['kh_preset'] ) ) : '';
		$presets    = kh_news_starter_presets();
		if ( isset( $presets[ $preset_key ] ) ) {
			$merged = wp_parse_args( $presets[ $preset_key ]['settings'], kh_news_get_options() );
			update_option( KH_NEWS_OPTION_KEY, kh_news_sanitize_options( $merged ) );
			add_settings_error(
				'kh_news_settings_group',
				'kh_preset_applied',
				sprintf(
					/* translators: %s: preset name. */
					__( 'Starter layout "%s" applied successfully.', 'kanohost-news-pro' ),
					$presets[ $preset_key ]['label']
				),
				'updated'
			);
		}
	}

	// Reset to defaults.
	if ( isset( $_POST['kh_news_action'] ) && 'reset' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_reset_nonce' );
		update_option( KH_NEWS_OPTION_KEY, kh_news_defaults() );
		add_settings_error(
			'kh_news_settings_group',
			'kh_settings_reset',
			__( 'All theme settings have been reset to defaults.', 'kanohost-news-pro' ),
			'updated'
		);
	}

	// Import settings JSON (capped at 1 MiB to prevent unnecessary memory/CPU use).
	if ( isset( $_POST['kh_news_action'] ) && 'import' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_import_nonce' );
		$raw_json = isset( $_POST['kh_import_json'] ) ? (string) wp_unslash( $_POST['kh_import_json'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$max_bytes = 1048576; // 1 MiB.
		if ( strlen( $raw_json ) > $max_bytes ) {
			add_settings_error(
				'kh_news_settings_group',
				'kh_settings_import_too_large',
				__( 'Import rejected: JSON payload exceeds the 1 MB maximum size limit.', 'kanohost-news-pro' ),
				'error'
			);
		} else {
			$decoded = json_decode( $raw_json, true );
			if ( JSON_ERROR_NONE === json_last_error() && is_array( $decoded ) ) {
				update_option( KH_NEWS_OPTION_KEY, kh_news_sanitize_options( $decoded ) );
				add_settings_error(
					'kh_news_settings_group',
					'kh_settings_imported',
					__( 'Theme settings imported successfully.', 'kanohost-news-pro' ),
					'updated'
				);
			} else {
				add_settings_error(
					'kh_news_settings_group',
					'kh_settings_import_error',
					sprintf(
						/* translators: %s: JSON error message. */
						__( 'Invalid JSON format (%s). Please check your exported settings file.', 'kanohost-news-pro' ),
						json_last_error_msg()
					),
					'error'
				);
			}
		}
	}

	// Create a Draft WordPress Page pre-filled with the layout's paired Landing Page pattern.
	if ( isset( $_POST['kh_news_action'] ) && 'create_landing_page' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_create_page_nonce' );
		if ( ! current_user_can( 'publish_pages' ) ) {
			return;
		}
		$preset_key = isset( $_POST['kh_preset'] ) ? sanitize_key( wp_unslash( $_POST['kh_preset'] ) ) : '';
		$presets    = kh_news_starter_presets();
		if ( isset( $presets[ $preset_key ]['pattern'] ) && class_exists( 'WP_Block_Patterns_Registry' ) ) {
			$pattern_slug = $presets[ $preset_key ]['pattern'];
			$registry     = WP_Block_Patterns_Registry::get_instance();
			if ( $registry->is_registered( $pattern_slug ) ) {
				$pattern = $registry->get_registered( $pattern_slug );
				$page_id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'draft',
						'post_title'   => sprintf(
							/* translators: %s: starter layout label. */
							__( '%s — Landing Page', 'kanohost-news-pro' ),
							$presets[ $preset_key ]['label']
						),
						'post_content' => isset( $pattern['content'] ) ? (string) $pattern['content'] : '',
					),
					true
				);

				if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
					update_post_meta( $page_id, 'kh_page_full_width', '1' );
					update_post_meta( $page_id, 'kh_page_hide_title', '1' );
					$edit_url = get_edit_post_link( $page_id, 'raw' );
					$message  = sprintf(
						/* translators: 1: preset name, 2: edit URL. */
						__( 'Draft landing page created for "%1$s". <a href="%2$s">Edit in Block Editor &rarr;</a>', 'kanohost-news-pro' ),
						esc_html( $presets[ $preset_key ]['label'] ),
						esc_url( $edit_url ? $edit_url : admin_url( 'edit.php?post_type=page' ) )
					);
					add_settings_error( 'kh_news_settings_group', 'kh_landing_page_created', $message, 'updated' );
				} else {
					add_settings_error( 'kh_news_settings_group', 'kh_landing_page_error', __( 'Could not create landing page draft. Please try again.', 'kanohost-news-pro' ), 'error' );
				}
			}
		}
	}

	// Clear theme transients cache.
	if ( isset( $_POST['kh_news_action'] ) && 'clear_transients' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_clear_transients_nonce' );
		delete_transient( 'kh_breaking_ticker_posts' );
		delete_transient( 'kh_category_rail_cats' );
		add_settings_error(
			'kh_news_settings_group',
			'kh_transients_cleared',
			__( 'Theme transients cache cleared successfully.', 'kanohost-news-pro' ),
			'updated'
		);
	}
}
add_action( 'admin_init', 'kh_news_handle_tools_actions' );

/**
 * Render the Tools tab content inside Appearance -> Kanohost Settings.
 */
function kh_news_render_tools_tab() {
	$presets = kh_news_starter_presets();
	?>
	<div class="kh-tools-wrap">
		<h2><?php esc_html_e( 'Starter Layouts', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Apply a pre-configured layout preset in one click. You can customize any option afterward.', 'kanohost-news-pro' ); ?></p>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin:16px 0 28px;">
			<?php
			$registry = class_exists( 'WP_Block_Patterns_Registry' ) ? WP_Block_Patterns_Registry::get_instance() : null;
			foreach ( $presets as $slug => $preset ) :
				$is_dark      = isset( $preset['settings']['dark_mode_default'] ) && 'dark' === $preset['settings']['dark_mode_default'];
				$card_text    = $is_dark ? '#f1f5f9' : '#0f172a';
				$card_muted   = $is_dark ? '#cbd5e1' : '#475569';
				$pattern_slug = isset( $preset['pattern'] ) ? $preset['pattern'] : '';
				$pattern_info = ( $registry && $pattern_slug && $registry->is_registered( $pattern_slug ) ) ? $registry->get_registered( $pattern_slug ) : null;
				?>
				<div style="border:1px solid <?php echo esc_attr( $is_dark ? '#334155' : '#dcdcde' ); ?>;border-radius:10px;padding:16px;background:<?php echo esc_attr( $preset['settings']['bg_color'] ); ?>;color:<?php echo esc_attr( $card_text ); ?>;display:flex;flex-direction:column;">
					<div aria-hidden="true" style="display:flex;gap:6px;margin-bottom:12px;">
						<span style="display:block;width:42px;height:12px;border-radius:99px;background:<?php echo esc_attr( $preset['settings']['primary_color'] ); ?>;"></span>
						<span style="display:block;width:24px;height:12px;border-radius:99px;background:<?php echo esc_attr( $preset['settings']['accent_color'] ); ?>;"></span>
						<span style="display:block;width:16px;height:12px;border-radius:99px;background:<?php echo esc_attr( $preset['settings']['navy_color'] ); ?>;"></span>
					</div>
					<h3 style="margin:0 0 6px;color:<?php echo esc_attr( $card_text ); ?>;"><?php echo esc_html( $preset['label'] ); ?></h3>
					<p style="margin:0 0 10px;color:<?php echo esc_attr( $card_muted ); ?>;flex:1;"><?php echo esc_html( $preset['description'] ); ?></p>
					<?php if ( $pattern_info && ! empty( $pattern_info['title'] ) ) : ?>
						<p style="margin:0 0 12px;font-size:11px;font-weight:600;color:<?php echo esc_attr( $card_muted ); ?>;">
							<?php echo esc_html( str_replace( 'Landing Page: ', 'Pattern: ', (string) $pattern_info['title'] ) ); ?>
						</p>
					<?php endif; ?>
					<div style="display:flex;flex-wrap:wrap;gap:8px;">
						<form method="post">
							<?php wp_nonce_field( 'kh_news_preset_nonce' ); ?>
							<input type="hidden" name="kh_news_action" value="apply_preset">
							<input type="hidden" name="kh_preset" value="<?php echo esc_attr( $slug ); ?>">
							<button type="submit" class="button button-primary"><?php esc_html_e( 'Apply Layout', 'kanohost-news-pro' ); ?></button>
						</form>
						<?php if ( $pattern_info ) : ?>
							<form method="post">
								<?php wp_nonce_field( 'kh_news_create_page_nonce' ); ?>
								<input type="hidden" name="kh_news_action" value="create_landing_page">
								<input type="hidden" name="kh_preset" value="<?php echo esc_attr( $slug ); ?>">
								<button type="submit" class="button button-secondary"><?php esc_html_e( 'Create Page', 'kanohost-news-pro' ); ?></button>
							</form>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<hr>
		<h2><?php esc_html_e( 'Export Settings', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php printf( esc_html__( 'Download a JSON backup of the current settings for %s.', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
		<form method="post" style="margin:12px 0 24px;">
			<?php wp_nonce_field( 'kh_news_export_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="export">
			<button type="submit" class="button button-secondary"><?php esc_html_e( 'Download JSON Backup', 'kanohost-news-pro' ); ?></button>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Import Settings', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Paste exported JSON settings below to restore or migrate settings between sites.', 'kanohost-news-pro' ); ?></p>
		<form method="post" style="margin:12px 0 24px;">
			<?php wp_nonce_field( 'kh_news_import_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="import">
			<textarea name="kh_import_json" rows="6" class="large-text code" placeholder='{"primary_color":"#2563eb"}'></textarea>
			<p><button type="submit" class="button button-secondary"><?php esc_html_e( 'Import Settings', 'kanohost-news-pro' ); ?></button></p>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Reset to Defaults', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php printf( esc_html__( 'Restore all settings for %s back to their defaults.', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
		<form method="post" style="margin:12px 0;">
			<?php wp_nonce_field( 'kh_news_reset_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="reset">
			<button type="submit" class="button" style="color:#b91c1c;border-color:#b91c1c;" onclick="return confirm('Reset all theme settings to defaults?');">
				<?php esc_html_e( 'Reset All Settings', 'kanohost-news-pro' ); ?>
			</button>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Clear Transients Cache', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Flush theme transients (Breaking Ticker, Category Rail) to force a fresh fetch on next page load.', 'kanohost-news-pro' ); ?></p>
		<form method="post" style="margin:12px 0;">
			<?php wp_nonce_field( 'kh_news_clear_transients_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="clear_transients">
			<button type="submit" class="button"><?php esc_html_e( 'Clear Transients Cache', 'kanohost-news-pro' ); ?></button>
		</form>
	</div>
	<?php
}
