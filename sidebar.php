<?php
/**
 * Sidebar template for Kanohost News Pro
 * Provides a consistent sidebar fallback across all templates.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="kh-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'kanohost-news-pro' ); ?>">
	<?php
	$context_sidebar = 'sidebar-1';
	if ( is_front_page() || is_home() ) {
		$context_sidebar = 'sidebar-home';
	} elseif ( is_single() ) {
		$context_sidebar = 'sidebar-single';
	} elseif ( is_archive() || is_search() ) {
		$context_sidebar = 'sidebar-archive';
	} elseif ( is_page() ) {
		$context_sidebar = 'sidebar-page';
	}

	if ( is_active_sidebar( $context_sidebar ) ) {
		dynamic_sidebar( $context_sidebar );
	} elseif ( is_active_sidebar( 'sidebar-1' ) ) {
		dynamic_sidebar( 'sidebar-1' );
	} else {
		get_template_part( 'template-parts/sidebar', 'default' );
	}
	?>
</aside>
