<?php
/**
 * Kanohost News Pro functions and definitions
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KH_THEME_VERSION', '2.8.2' );

// Load modular theme architecture.
require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/admin-settings.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/news-blocks.php';
require_once get_template_directory() . '/inc/rest-and-blocks-plus.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/widgets.php';
require_once get_template_directory() . '/inc/tools.php';
require_once get_template_directory() . '/inc/seo-schema.php';
require_once get_template_directory() . '/inc/magazines.php';
/**
 * 1. Core Theme Setup & Plugin Support
 */
function kh_news_setup() {
	load_theme_textdomain( 'kanohost-news-pro', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'kh-hero', 860, 480, true );
	add_image_size( 'kh-card', 420, 260, true );
	add_image_size( 'kh-thumb', 160, 110, true );

	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary'           => esc_html__( 'Primary Menu (Header)', 'kanohost-news-pro' ),
		'primary_secondary' => esc_html__( 'Secondary Header Menu', 'kanohost-news-pro' ),
		'mobile'            => esc_html__( 'Mobile Menu (Drawer)', 'kanohost-news-pro' ),
		'footer'            => esc_html__( 'Footer Menu', 'kanohost-news-pro' ),
		'footer_secondary'  => esc_html__( 'Secondary Footer Menu', 'kanohost-news-pro' ),
	) );

	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'widgets-block-editor' );
}
add_action( 'after_setup_theme', 'kh_news_setup' );

/**
 * 2. Enqueue Styles and Scripts
 */
function kh_news_scripts() {
	wp_enqueue_style( 'kanohost-news-style', get_stylesheet_uri(), array(), KH_THEME_VERSION );

	$min_css_path    = get_template_directory() . '/assets/css/theme.min.css';
	$bundle_css_path = get_template_directory() . '/assets/css/theme.css';
	if ( file_exists( $min_css_path ) && ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG ) ) {
		wp_enqueue_style(
			'kanohost-news-main',
			get_template_directory_uri() . '/assets/css/theme.min.css',
			array( 'kanohost-news-style' ),
			(string) filemtime( $min_css_path )
		);
	} elseif ( file_exists( $bundle_css_path ) ) {
		wp_enqueue_style(
			'kanohost-news-main',
			get_template_directory_uri() . '/assets/css/theme.css',
			array( 'kanohost-news-style' ),
			(string) filemtime( $bundle_css_path )
		);
	}

	// Inject sanitized dynamic CSS variables from Dashboard / Customizer settings.
	$handle = wp_style_is( 'kanohost-news-main', 'enqueued' ) ? 'kanohost-news-main' : 'kanohost-news-style';
	wp_add_inline_style( $handle, kh_news_build_dynamic_css() );

	$min_js_path  = get_template_directory() . '/assets/js/main.min.js';
	$main_js_path = get_template_directory() . '/assets/js/main.js';
	if ( file_exists( $min_js_path ) && ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG ) ) {
		wp_enqueue_script(
			'kanohost-news-js',
			get_template_directory_uri() . '/assets/js/main.min.js',
			array(),
			(string) filemtime( $min_js_path ),
			true
		);
	} elseif ( file_exists( $main_js_path ) ) {
		wp_enqueue_script(
			'kanohost-news-js',
			get_template_directory_uri() . '/assets/js/main.js',
			array(),
			(string) filemtime( $main_js_path ),
			true
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kh_news_scripts' );

/**
 * Prevent Dark Mode Flash of Unstyled Content (FOUC) before CSS paints.
 * Respects Dashboard `dark_mode_default` setting (`system`, `light`, `dark`).
 */
function kh_news_theme_init_script() {
	$default_mode = kh_news_get_option( 'dark_mode_default', 'system' );
	?>
	<script>
	(function() {
		try {
			var saved = localStorage.getItem('kh-theme');
			var def = <?php echo wp_json_encode( $default_mode ); ?>;
			var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
			var useDark = (saved === 'dark') || (!saved && (def === 'dark' || (def === 'system' && prefersDark)));
			if (useDark) {
				document.documentElement.setAttribute('data-theme', 'dark');
			}
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'kh_news_theme_init_script', 1 );

/**
 * 3. Register Sidebar Widgets
 */
function kh_news_widgets_init() {
	$sidebars = array(
		'sidebar-1'      => esc_html__( 'Main Sidebar (Fallback)', 'kanohost-news-pro' ),
		'sidebar-home'   => esc_html__( 'Homepage Sidebar', 'kanohost-news-pro' ),
		'sidebar-single' => esc_html__( 'Single Article Sidebar', 'kanohost-news-pro' ),
		'sidebar-archive'=> esc_html__( 'Archive and Search Sidebar', 'kanohost-news-pro' ),
		'sidebar-page'   => esc_html__( 'Page Sidebar', 'kanohost-news-pro' ),
		'sidebar-mobile' => esc_html__( 'Mobile Drawer Widgets', 'kanohost-news-pro' ),
	);

	foreach ( $sidebars as $sidebar_id => $sidebar_name ) {
		register_sidebar( array(
			'name'          => $sidebar_name,
			'id'            => $sidebar_id,
			'description'   => ( 'sidebar-mobile' === $sidebar_id )
				? sprintf( esc_html__( 'Widgets and blocks shown inside the mobile navigation drawer. Configure visibility and placement in %s Settings → Mobile.', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) )
				: esc_html__( 'Widgets in this area replace the theme fallback for the matching page type.', 'kanohost-news-pro' ),
			'before_widget' => '<section id="%1$s" class="kh-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="kh-widget-title">',
			'after_title'   => '</h3>',
		) );
	}

	for ( $column = 1; $column <= 4; $column++ ) {
		register_sidebar( array(
			'name'          => sprintf( esc_html__( 'Footer Column %d', 'kanohost-news-pro' ), $column ),
			'id'            => 'footer-' . $column,
			'description'   => esc_html__( 'Add blocks or widgets for this footer column. The built-in footer content appears when this area is empty.', 'kanohost-news-pro' ),
			'before_widget' => '<section id="%1$s" class="kh-footer-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="kh-footer-heading">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'kh_news_widgets_init' );

/**
 * 4. Security Hardening
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'xmlrpc_enabled', '__return_false' );

function kh_news_strip_wp_version_query( $src ) {
	if ( is_string( $src ) && strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) !== false ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'kh_news_strip_wp_version_query', 9999 );
add_filter( 'script_loader_src', 'kh_news_strip_wp_version_query', 9999 );

function kh_news_security_headers() {
	if ( headers_sent() || is_admin() ) {
		return;
	}
	header( 'Content-Security-Policy: upgrade-insecure-requests' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
}
add_action( 'send_headers', 'kh_news_security_headers' );

/**
 * 5. Helper: Estimated Reading Time
 */
function kh_news_reading_time( $post_id = null ) {
	$content    = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$word_count = str_word_count( wp_strip_all_tags( (string) $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );
	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'kanohost-news-pro' ), $minutes );
}

/**
 * 6. Helper: Related Posts Query by Primary Category
 */
function kh_news_get_related_posts( $post_id = null, $limit = 3 ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$categories = get_the_category( $post_id );
	$args       = array(
		'posts_per_page'      => absint( $limit ),
		'post__not_in'        => array( absint( $post_id ) ),
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	);

	if ( ! empty( $categories ) ) {
		$args['cat'] = absint( $categories[0]->term_id );
	}

	return new WP_Query( $args );
}

/**
 * 7. Helper: Homepage Featured Posts (Hero + Tiles + Trending)
 * Single lightweight query cached per request and reused by the homepage template.
 */
function kh_news_get_homepage_featured_posts() {
	static $featured_posts = null;

	if ( null !== $featured_posts ) {
		return $featured_posts;
	}

	$show_hero     = (bool) kh_news_get_option( 'show_hero_mosaic', 1 );
	$show_trending = (bool) kh_news_get_option( 'show_trending', 1 );
	$needed        = ( $show_hero ? 3 : 0 ) + ( $show_trending ? 4 : 0 );

	if ( 0 === $needed ) {
		$featured_posts = array();
		return $featured_posts;
	}

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $needed,
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	);

	$featured_cat = absint( kh_news_get_option( 'featured_category', 0 ) );
	if ( $featured_cat > 0 ) {
		$args['cat'] = $featured_cat;
	}

	$featured_posts = get_posts( $args );
	$featured_posts = is_array( $featured_posts ) ? $featured_posts : array();

	return $featured_posts;
}

/**
 * Configure homepage main query: exclude featured posts & respect custom posts count.
 */
function kh_news_modify_homepage_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}

	$custom_count = absint( kh_news_get_option( 'home_posts_count', 0 ) );
	if ( $custom_count > 0 ) {
		$query->set( 'posts_per_page', $custom_count );
	}

	$featured_posts = kh_news_get_homepage_featured_posts();
	if ( empty( $featured_posts ) ) {
		return;
	}

	$featured_ids = wp_list_pluck( $featured_posts, 'ID' );
	$query->set( 'post__not_in', array_map( 'absint', $featured_ids ) );
}
add_action( 'pre_get_posts', 'kh_news_modify_homepage_query' );

/**
 * Clear theme transients when posts or categories are updated.
 *
 * @since 2.3.0
 */
function kh_news_clear_transients() {
	delete_transient( 'kh_breaking_ticker_posts' );
	delete_transient( 'kh_category_rail_cats' );
}
add_action( 'save_post', 'kh_news_clear_transients', 999 );
add_action( 'deleted_post', 'kh_news_clear_transients', 999 );
add_action( 'edited_term', 'kh_news_clear_transients', 999 );
add_action( 'delete_term', 'kh_news_clear_transients', 999 );

/**
 * 9. Helper: Safe post title with fallback for empty titles.
 * Prevents empty accessible names in links and headings.
 *
 * @param int|null $post_id Post ID. Defaults to current post.
 * @return string Safe title string, never empty.
 */
function kh_news_get_safe_title( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$title   = get_the_title( $post_id );
	if ( '' === trim( (string) $title ) ) {
		return __( 'Untitled Article', 'kanohost-news-pro' );
	}
	return (string) $title;
}

/**
 * 10. Helper: Clean excerpt stripped of leading entities/whitespace.
 * Removes stray &nbsp;, author names, and empty results.
 *
 * @param int|null $post_id Post ID. Defaults to current post.
 * @param int      $length  Max number of words.
 * @return string Clean excerpt string.
 */
function kh_news_get_clean_excerpt( $post_id = null, $length = 18 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$excerpt = get_the_excerpt( $post_id );
	if ( '' === trim( (string) $excerpt ) ) {
		$excerpt = get_post_field( 'post_content', $post_id );
	}
	$excerpt = wp_strip_all_tags( (string) $excerpt );
	$excerpt = str_replace( '&nbsp;', '', $excerpt );
	$excerpt = html_entity_decode( $excerpt, ENT_QUOTES, 'UTF-8' );
	$title = get_the_title( $post_id );
	if ( '' !== trim( (string) $title ) && 0 === strpos( $excerpt, $title ) ) {
		$excerpt = substr( $excerpt, strlen( $title ) );
	}
	$excerpt = preg_replace( '/^[\s&]+/', '', $excerpt );
	$excerpt = trim( $excerpt );
	if ( '' === $excerpt ) {
		return __( 'No excerpt available.', 'kanohost-news-pro' );
	}
	return wp_trim_words( $excerpt, absint( $length ), '…' );
}
