<?php
/**
 * Kanohost News Pro — Category, Post & Page Meta Boxes + Inheritance Resolver
 *
 * Implements clean inheritance: Global Theme Setting -> Category Setting -> Post Setting.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve an effective setting following inheritance:
 * Global Theme Option -> Category Term Meta -> Post Meta.
 *
 * @param string   $key     Logical setting key: sidebar_position | post_layout | archive_layout | show_author_box | show_share_buttons | show_related_posts | excerpt_length | featured_style.
 * @param int|null $post_id Optional post ID for single/page context.
 * @return mixed
 */
function kh_news_resolve_setting( $key, $post_id = null ) {
	// 1. Global defaults from theme options.
	$global_map = array(
		'sidebar_position'   => (string) kh_news_get_option( 'sidebar_position', 'right' ),
		'post_layout'        => (string) kh_news_get_option( 'post_layout', 'sidebar' ),
		'archive_layout'     => (string) kh_news_get_option( 'archive_layout', 'grid' ),
		'show_author_box'    => (int) kh_news_get_option( 'show_author_box', 1 ),
		'show_share_buttons' => (int) kh_news_get_option( 'show_share_buttons', 1 ),
		'show_related_posts' => (int) kh_news_get_option( 'show_related_posts', 1 ),
		'excerpt_length'     => absint( kh_news_get_option( 'archive_excerpt_length', 18 ) ),
		'featured_style'     => 'standard',
	);
	$value = array_key_exists( $key, $global_map ) ? $global_map[ $key ] : null;

	// 2. Category-level override.
	$term_id = 0;
	if ( is_category() ) {
		$term_id = absint( get_queried_object_id() );
	} elseif ( $post_id || is_single() ) {
		$pid  = $post_id ? absint( $post_id ) : absint( get_the_ID() );
		$cats = get_the_category( $pid );
		if ( ! empty( $cats ) ) {
			$term_id = absint( $cats[0]->term_id );
		}
	}

	if ( $term_id > 0 ) {
		if ( 'sidebar_position' === $key ) {
			$cat_sidebar = get_term_meta( $term_id, 'kh_cat_sidebar', true );
			if ( in_array( $cat_sidebar, array( 'right', 'left', 'none' ), true ) ) {
				$value = $cat_sidebar;
			}
		} elseif ( 'archive_layout' === $key ) {
			$cat_layout = get_term_meta( $term_id, 'kh_cat_layout', true );
			if ( in_array( $cat_layout, array( 'grid', 'list' ), true ) ) {
				$value = $cat_layout;
			}
		}
	}

	// 3. Post-level override (highest priority).
	$pid = $post_id ? absint( $post_id ) : ( is_singular() ? absint( get_the_ID() ) : 0 );
	if ( $pid > 0 && 'post' === get_post_type( $pid ) ) {
		$meta_map = array(
			'post_layout'        => array( 'key' => 'kh_post_layout', 'allowed' => array( 'sidebar', 'full-width' ) ),
			'sidebar_position'   => array( 'key' => 'kh_post_sidebar', 'allowed' => array( 'right', 'left', 'none' ) ),
			'featured_style'     => array( 'key' => 'kh_post_featured_style', 'allowed' => array( 'standard', 'wide', 'hidden' ) ),
			'show_author_box'    => array( 'key' => 'kh_post_show_author_box', 'allowed' => array( '1', '0' ) ),
			'show_share_buttons' => array( 'key' => 'kh_post_show_share', 'allowed' => array( '1', '0' ) ),
			'show_related_posts' => array( 'key' => 'kh_post_show_related', 'allowed' => array( '1', '0' ) ),
		);

		if ( isset( $meta_map[ $key ] ) ) {
			$raw = (string) get_post_meta( $pid, $meta_map[ $key ]['key'], true );
			if ( in_array( $raw, $meta_map[ $key ]['allowed'], true ) ) {
				$value = in_array( $key, array( 'show_author_box', 'show_share_buttons', 'show_related_posts' ), true )
					? (int) $raw
					: $raw;
			}
		}
	}

	return $value;
}

/**
 * Apply category-level posts_per_page override on category archives.
 *
 * @param WP_Query $query Main query.
 */
function kh_news_category_query_override( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( $term && isset( $term->term_id ) ) {
		$count = absint( get_term_meta( (int) $term->term_id, 'kh_cat_posts_count', true ) );
		if ( $count >= 2 && $count <= 30 ) {
			$query->set( 'posts_per_page', $count );
		}
	}
}
add_action( 'pre_get_posts', 'kh_news_category_query_override' );

/**
 * Add body classes for per-post, per-page, and per-category overrides.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function kh_news_override_body_classes( $classes ) {
	if ( is_category() || is_archive() || is_search() ) {
		$archive_layout = kh_news_resolve_setting( 'archive_layout' );
		if ( 'list' === $archive_layout ) {
			$classes[] = 'kh-archive-list';
		}
		if ( is_category() ) {
			$sidebar = kh_news_resolve_setting( 'sidebar_position' );
			$classes = array_values( array_diff( $classes, array( 'kh-sidebar-right', 'kh-sidebar-left', 'kh-sidebar-none' ) ) );
			$classes[] = 'kh-sidebar-' . sanitize_html_class( (string) $sidebar );
		}
	}

	if ( is_single() ) {
		$pid     = absint( get_the_ID() );
		$layout  = kh_news_resolve_setting( 'post_layout', $pid );
		$sidebar = kh_news_resolve_setting( 'sidebar_position', $pid );
		$fstyle  = kh_news_resolve_setting( 'featured_style', $pid );

		$classes = array_values( array_diff( $classes, array( 'kh-sidebar-right', 'kh-sidebar-left', 'kh-sidebar-none', 'kh-post-full-width' ) ) );
		$classes[] = 'kh-sidebar-' . sanitize_html_class( (string) $sidebar );
		if ( 'full-width' === $layout ) {
			$classes[] = 'kh-post-full-width';
		}
		if ( 'wide' === $fstyle ) {
			$classes[] = 'kh-featured-wide';
		} elseif ( 'hidden' === $fstyle ) {
			$classes[] = 'kh-featured-hidden';
		}
	}

	if ( is_page() ) {
		$pid = absint( get_the_ID() );
		if ( '1' === get_post_meta( $pid, 'kh_page_full_width', true ) ) {
			$classes[] = 'kh-page-full-width';
		}
		if ( '1' === get_post_meta( $pid, 'kh_page_hide_header', true ) ) {
			$classes[] = 'kh-hide-header';
		}
		if ( '1' === get_post_meta( $pid, 'kh_page_hide_footer', true ) ) {
			$classes[] = 'kh-hide-footer';
		}
	}

	return $classes;
}
add_filter( 'body_class', 'kh_news_override_body_classes', 20 );

/**
 * Output optional category accent color variable on category archives.
 */
function kh_news_category_accent_css() {
	if ( ! is_category() ) {
		return;
	}
	$color = sanitize_hex_color( (string) get_term_meta( absint( get_queried_object_id() ), 'kh_cat_color', true ) );
	if ( $color ) {
		$handle = wp_style_is( 'kanohost-news-main', 'enqueued' ) ? 'kanohost-news-main' : 'kanohost-news-style';
		wp_add_inline_style( $handle, '.kh-archive-header { border-left-color: ' . $color . '; }' );
	}
}
add_action( 'wp_enqueue_scripts', 'kh_news_category_accent_css', 20 );

/* =========================================================
   Category Term Meta Fields (Add & Edit Screens)
   ========================================================= */
function kh_news_cat_edit_fields( $term ) {
	$term_id = is_object( $term ) ? absint( $term->term_id ) : 0;
	$layout  = $term_id ? (string) get_term_meta( $term_id, 'kh_cat_layout', true ) : '';
	$sidebar = $term_id ? (string) get_term_meta( $term_id, 'kh_cat_sidebar', true ) : '';
	$count   = $term_id ? absint( get_term_meta( $term_id, 'kh_cat_posts_count', true ) ) : 0;
	$color   = $term_id ? (string) get_term_meta( $term_id, 'kh_cat_color', true ) : '';
	wp_nonce_field( 'kh_news_save_cat_meta', 'kh_news_cat_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="kh_cat_layout"><?php printf( esc_html__( '%s Layout', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?></label></th>
		<td>
			<select name="kh_cat_layout" id="kh_cat_layout">
				<option value="inherit" <?php selected( $layout, 'inherit' ); ?>><?php esc_html_e( 'Inherit Global Setting', 'kanohost-news-pro' ); ?></option>
				<option value="grid" <?php selected( $layout, 'grid' ); ?>><?php esc_html_e( 'Grid (2 columns)', 'kanohost-news-pro' ); ?></option>
				<option value="list" <?php selected( $layout, 'list' ); ?>><?php esc_html_e( 'List (1 column)', 'kanohost-news-pro' ); ?></option>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="kh_cat_sidebar"><?php printf( esc_html__( '%s Sidebar', 'kanohost-news-pro' ), esc_html( get_bloginfo( 'name' ) ) ); ?></label></th>
		<td>
			<select name="kh_cat_sidebar" id="kh_cat_sidebar">
				<option value="inherit" <?php selected( $sidebar, 'inherit' ); ?>><?php esc_html_e( 'Inherit Global Setting', 'kanohost-news-pro' ); ?></option>
				<option value="right" <?php selected( $sidebar, 'right' ); ?>><?php esc_html_e( 'Right', 'kanohost-news-pro' ); ?></option>
				<option value="left" <?php selected( $sidebar, 'left' ); ?>><?php esc_html_e( 'Left', 'kanohost-news-pro' ); ?></option>
				<option value="none" <?php selected( $sidebar, 'none' ); ?>><?php esc_html_e( 'No Sidebar', 'kanohost-news-pro' ); ?></option>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="kh_cat_posts_count"><?php esc_html_e( 'Posts Per Page', 'kanohost-news-pro' ); ?></label></th>
		<td>
			<input type="number" min="0" max="30" name="kh_cat_posts_count" id="kh_cat_posts_count" value="<?php echo esc_attr( (string) $count ); ?>" class="small-text">
			<p class="description"><?php esc_html_e( 'Set to 0 to inherit WordPress default.', 'kanohost-news-pro' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="kh_cat_color"><?php esc_html_e( 'Category Accent Color', 'kanohost-news-pro' ); ?></label></th>
		<td>
			<input type="color" name="kh_cat_color" id="kh_cat_color" value="<?php echo esc_attr( $color ? $color : '#2563eb' ); ?>">
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'kh_news_cat_edit_fields' );

function kh_news_save_cat_meta( $term_id ) {
	if ( ! isset( $_POST['kh_news_cat_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_news_cat_nonce'] ) ), 'kh_news_save_cat_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( isset( $_POST['kh_cat_layout'] ) ) {
		$layout = sanitize_key( wp_unslash( $_POST['kh_cat_layout'] ) );
		update_term_meta( $term_id, 'kh_cat_layout', in_array( $layout, array( 'grid', 'list' ), true ) ? $layout : 'inherit' );
	}
	if ( isset( $_POST['kh_cat_sidebar'] ) ) {
		$sidebar = sanitize_key( wp_unslash( $_POST['kh_cat_sidebar'] ) );
		update_term_meta( $term_id, 'kh_cat_sidebar', in_array( $sidebar, array( 'right', 'left', 'none' ), true ) ? $sidebar : 'inherit' );
	}
	if ( isset( $_POST['kh_cat_posts_count'] ) ) {
		$count = absint( wp_unslash( $_POST['kh_cat_posts_count'] ) );
		update_term_meta( $term_id, 'kh_cat_posts_count', $count > 30 ? 30 : $count );
	}
	if ( isset( $_POST['kh_cat_color'] ) ) {
		$color = sanitize_hex_color( wp_unslash( $_POST['kh_cat_color'] ) );
		update_term_meta( $term_id, 'kh_cat_color', $color ? $color : '' );
	}
}
add_action( 'edited_category', 'kh_news_save_cat_meta' );

/* =========================================================
   Post & Page Meta Boxes
   ========================================================= */
function kh_news_register_meta_boxes() {
	add_meta_box(
		'kh_post_settings',
		sprintf( __( '%s — Post Settings', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ),
		'kh_news_render_post_meta_box',
		'post',
		'side',
		'default'
	);

	add_meta_box(
		'kh_page_settings',
		sprintf( __( '%s — Page Settings', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ),
		'kh_news_render_page_meta_box',
		'page',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'kh_news_register_meta_boxes' );

function kh_news_render_post_meta_box( $post ) {
	wp_nonce_field( 'kh_news_save_post_meta', 'kh_news_post_nonce' );
	$layout  = (string) get_post_meta( $post->ID, 'kh_post_layout', true );
	$sidebar = (string) get_post_meta( $post->ID, 'kh_post_sidebar', true );
	$fstyle  = (string) get_post_meta( $post->ID, 'kh_post_featured_style', true );
	$author  = (string) get_post_meta( $post->ID, 'kh_post_show_author_box', true );
	$share   = (string) get_post_meta( $post->ID, 'kh_post_show_share', true );
	$related = (string) get_post_meta( $post->ID, 'kh_post_show_related', true );
	?>
	<p><label for="kh_post_layout"><strong><?php esc_html_e( 'Post Layout:', 'kanohost-news-pro' ); ?></strong></label><br>
		<select id="kh_post_layout" name="kh_post_layout" style="width:100%;">
			<option value="inherit" <?php selected( $layout, 'inherit' ); ?>><?php esc_html_e( 'Inherit Default', 'kanohost-news-pro' ); ?></option>
			<option value="sidebar" <?php selected( $layout, 'sidebar' ); ?>><?php esc_html_e( 'With Sidebar', 'kanohost-news-pro' ); ?></option>
			<option value="full-width" <?php selected( $layout, 'full-width' ); ?>><?php esc_html_e( 'Full Width', 'kanohost-news-pro' ); ?></option>
		</select>
	</p>
	<p><label for="kh_post_sidebar"><strong><?php esc_html_e( 'Sidebar:', 'kanohost-news-pro' ); ?></strong></label><br>
		<select id="kh_post_sidebar" name="kh_post_sidebar" style="width:100%;">
			<option value="inherit" <?php selected( $sidebar, 'inherit' ); ?>><?php esc_html_e( 'Inherit Category/Global', 'kanohost-news-pro' ); ?></option>
			<option value="right" <?php selected( $sidebar, 'right' ); ?>><?php esc_html_e( 'Right', 'kanohost-news-pro' ); ?></option>
			<option value="left" <?php selected( $sidebar, 'left' ); ?>><?php esc_html_e( 'Left', 'kanohost-news-pro' ); ?></option>
			<option value="none" <?php selected( $sidebar, 'none' ); ?>><?php esc_html_e( 'None', 'kanohost-news-pro' ); ?></option>
		</select>
	</p>
	<p><label for="kh_post_featured_style"><strong><?php esc_html_e( 'Featured Image Style:', 'kanohost-news-pro' ); ?></strong></label><br>
		<select id="kh_post_featured_style" name="kh_post_featured_style" style="width:100%;">
			<option value="standard" <?php selected( $fstyle, 'standard' ); ?>><?php esc_html_e( 'Standard', 'kanohost-news-pro' ); ?></option>
			<option value="wide" <?php selected( $fstyle, 'wide' ); ?>><?php esc_html_e( 'Wide', 'kanohost-news-pro' ); ?></option>
			<option value="hidden" <?php selected( $fstyle, 'hidden' ); ?>><?php esc_html_e( 'Hide Image', 'kanohost-news-pro' ); ?></option>
		</select>
	</p>
	<?php
	foreach ( array(
		'kh_post_show_author_box' => array( 'label' => __( 'Author Box:', 'kanohost-news-pro' ), 'val' => $author ),
		'kh_post_show_share'      => array( 'label' => __( 'Share Buttons:', 'kanohost-news-pro' ), 'val' => $share ),
		'kh_post_show_related'    => array( 'label' => __( 'Related Posts:', 'kanohost-news-pro' ), 'val' => $related ),
	) as $field => $info ) :
		?>
		<p><label for="<?php echo esc_attr( $field ); ?>"><strong><?php echo esc_html( $info['label'] ); ?></strong></label><br>
			<select id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $field ); ?>" style="width:100%;">
				<option value="inherit" <?php selected( $info['val'], 'inherit' ); ?>><?php esc_html_e( 'Inherit Default', 'kanohost-news-pro' ); ?></option>
				<option value="1" <?php selected( $info['val'], '1' ); ?>><?php esc_html_e( 'Show', 'kanohost-news-pro' ); ?></option>
				<option value="0" <?php selected( $info['val'], '0' ); ?>><?php esc_html_e( 'Hide', 'kanohost-news-pro' ); ?></option>
			</select>
		</p>
	<?php endforeach;
}

function kh_news_render_page_meta_box( $post ) {
	wp_nonce_field( 'kh_news_save_page_meta', 'kh_news_page_nonce' );
	$fields = array(
		'kh_page_full_width'  => __( 'Full Width (No Sidebar)', 'kanohost-news-pro' ),
		'kh_page_hide_title'  => __( 'Hide Page Title', 'kanohost-news-pro' ),
		'kh_page_hide_header' => __( 'Hide Header', 'kanohost-news-pro' ),
		'kh_page_hide_footer' => __( 'Hide Footer', 'kanohost-news-pro' ),
	);
	foreach ( $fields as $key => $label ) :
		$checked = '1' === get_post_meta( $post->ID, $key, true );
		?>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( $checked ); ?>>
				<?php echo esc_html( $label ); ?>
			</label>
		</p>
	<?php endforeach;
}

function kh_news_save_post_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['kh_news_post_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_news_post_nonce'] ) ), 'kh_news_save_post_meta' ) ) {
		$rules = array(
			'kh_post_layout'          => array( 'sidebar', 'full-width' ),
			'kh_post_sidebar'         => array( 'right', 'left', 'none' ),
			'kh_post_featured_style'  => array( 'standard', 'wide', 'hidden' ),
			'kh_post_show_author_box' => array( '1', '0' ),
			'kh_post_show_share'      => array( '1', '0' ),
			'kh_post_show_related'    => array( '1', '0' ),
		);
		foreach ( $rules as $key => $allowed ) {
			if ( isset( $_POST[ $key ] ) ) {
				$raw = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				update_post_meta( $post_id, $key, in_array( $raw, $allowed, true ) ? $raw : 'inherit' );
			}
		}
	}

	if ( isset( $_POST['kh_news_page_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_news_page_nonce'] ) ), 'kh_news_save_page_meta' ) ) {
		foreach ( array( 'kh_page_full_width', 'kh_page_hide_title', 'kh_page_hide_header', 'kh_page_hide_footer' ) as $key ) {
			update_post_meta( $post_id, $key, ! empty( $_POST[ $key ] ) ? '1' : '0' );
		}
	}
}
add_action( 'save_post', 'kh_news_save_post_meta' );
