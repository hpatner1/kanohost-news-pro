<?php
/**
 * Kanohost News Pro — Automated JSON-LD SEO Schema
 *
 * Outputs WebSite (with SearchAction), BreadcrumbList, and NewsArticle
 * structured data via wp_head for Google News & Rich Results.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kh_news_yoast_active() {
	$plugins = (array) get_option( 'active_plugins', array() );
	return in_array( 'yoast-seo/yoast-seo.php', $plugins, true );
}

/**
 * Output JSON-LD WebSite schema with SearchAction on the homepage.
 */
function kh_news_schema_website() {
	if ( ! ( is_front_page() || is_home() ) ) {
		return;
	}

	if ( kh_news_yoast_active() ) {
		return;
	}
	$home_url   = home_url( '/' );
	$site_name  = get_bloginfo( 'name' );
	$schema     = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'WebSite',
		'@id'       => esc_url( $home_url ) . '#website',
		'url'       => esc_url( $home_url ),
		'name'      => esc_html( $site_name ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => esc_url( $home_url ) . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'kh_news_schema_website', 5 );

function kh_news_archive_url() {
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$url = get_term_link( $term );
			if ( ! is_wp_error( $url ) ) {
				return $url;
			}
		}
	}

	if ( is_author() ) {
		$author_id = absint( get_queried_object_id() );
		if ( $author_id ) {
			return get_author_posts_url( $author_id );
		}
	}

	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		if ( $post_type ) {
			$url = get_post_type_archive_link( $post_type );
			if ( $url ) {
				return $url;
			}
		}
	}

	if ( is_date() ) {
		$year  = absint( get_query_var( 'year' ) );
		$month = absint( get_query_var( 'monthnum' ) );
		$day   = absint( get_query_var( 'day' ) );
		if ( $year && $month && $day ) {
			return get_day_link( $year, $month, $day );
		}
		if ( $year && $month ) {
			return get_month_link( $year, $month );
		}
	}

	return home_url( '/' );
}

/**
 * Output JSON-LD BreadcrumbList schema on singular and archive pages.
 */
function kh_news_schema_breadcrumb() {
	if ( ! ( is_singular() || is_archive() || is_front_page() || is_home() ) ) {
		return;
	}

	if ( kh_news_yoast_active() ) {
		return;
	}

	$items = array();
	$items[] = array(
		'@type'   => 'ListItem',
		'position'=> 1,
		'name'    => esc_html__( 'Home', 'kanohost-news-pro' ),
		'item'    => esc_url( home_url( '/' ) ),
	);
	$position = 2;

	if ( is_singular() ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$cat = $categories[0];
			$items[] = array(
				'@type'   => 'ListItem',
				'position'=> $position,
				'name'    => esc_html( wp_strip_all_tags( $cat->name ) ),
				'item'    => esc_url( get_category_link( $cat->term_id ) ),
			);
			$position++;
		}
		$items[] = array(
			'@type'   => 'ListItem',
			'position'=> $position,
			'name'    => esc_html( wp_strip_all_tags( get_the_title() ) ),
			'item'    => esc_url( get_permalink() ),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'@type'   => 'ListItem',
			'position'=> $position,
			'name'    => esc_html( wp_strip_all_tags( get_the_archive_title() ) ),
			'item'    => esc_url( kh_news_archive_url() ),
		);
	}

	$schema = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'BreadcrumbList',
		'itemListElement'    => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'kh_news_schema_breadcrumb', 10 );

/**
 * Output JSON-LD NewsArticle schema on single post pages.
 */
function kh_news_schema_news_article() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	if ( kh_news_yoast_active() ) {
		return;
	}

	global $post;
	$post_id = absint( $post->ID );
	$title   = get_the_title( $post_id );
	$excerpt = get_the_excerpt( $post_id );
	$image   = '';
	if ( has_post_thumbnail( $post_id ) ) {
		$image = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'full' );
	}
	$categories = get_the_category( $post_id );
	$cat_name   = ! empty( $categories ) ? esc_html( $categories[0]->name ) : '';
	$author_id  = absint( $post->post_author );
	$author_name = get_the_author_meta( 'display_name', $author_id );
	$site_name  = get_bloginfo( 'name' );
	$site_url   = home_url( '/' );
	$logo       = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : get_site_icon_url();

	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'NewsArticle',
		'@id'           => esc_url( get_permalink( $post_id ) ) . '#article',
		'headline'      => esc_html( $title ),
		'description'   => esc_html( wp_trim_words( $excerpt, 30 ) ),
		'url'           => esc_url( get_permalink( $post_id ) ),
		'datePublished' => esc_html( get_the_date( 'c', $post_id ) ),
		'dateModified'  => esc_html( get_the_modified_date( 'c', $post_id ) ),
		'author'        => array(
			'@type' => 'Person',
			'name'  => esc_html( $author_name ),
		),
		'publisher' => array(
			'@type' => 'Organization',
			'name'  => esc_html( $site_name ),
			'url'   => esc_url( $site_url ),
		),
	);
	if ( $logo ) {
		$schema['publisher']['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => esc_url( $logo ),
		);
	}
	if ( $image ) {
		$schema['image'] = esc_url( $image );
	}
	if ( $cat_name ) {
		$schema['keywords'] = esc_html( $cat_name );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'kh_news_schema_news_article', 15 );
