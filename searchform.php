<?php
/**
 * Custom Search Form
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kh_unique_id = wp_unique_id( 'kh-search-' );
?>
<form role="search" method="get" class="kh-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="skip-link" for="<?php echo esc_attr( $kh_unique_id ); ?>">
		<?php esc_html_e( 'Search articles:', 'kanohost-news-pro' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $kh_unique_id ); ?>"
		class="kh-search-input"
		placeholder="<?php esc_attr_e( 'Search news and articles...', 'kanohost-news-pro' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="kh-search-btn">
		<?php esc_html_e( 'Search', 'kanohost-news-pro' ); ?>
	</button>
</form>
