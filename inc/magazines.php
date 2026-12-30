<?php
/**
 * Kanohost News Pro — Magazines (PDF softcopies)
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Magazine custom post type.
 */
function kh_magazine_register_post_type() {
	$magazine_caps = array();
	if ( 'admins_only' === kh_news_get_option( 'magazine_access_mode', 'inherit_posts' ) ) {
		$magazine_caps = array(
			'edit_post'              => 'manage_options',
			'read_post'              => 'read',
			'delete_post'            => 'manage_options',
			'edit_posts'             => 'manage_options',
			'edit_others_posts'      => 'manage_options',
			'publish_posts'          => 'manage_options',
			'read_private_posts'     => 'manage_options',
			'delete_posts'           => 'manage_options',
			'delete_private_posts'   => 'manage_options',
			'delete_published_posts' => 'manage_options',
			'delete_others_posts'    => 'manage_options',
			'edit_private_posts'     => 'manage_options',
			'edit_published_posts'   => 'manage_options',
			'create_posts'           => 'manage_options',
		);
	}
	$labels = array(
		'name'               => esc_html__( 'Magazines', 'kanohost-news-pro' ),
		'singular_name'      => esc_html__( 'Magazine', 'kanohost-news-pro' ),
		'add_new'            => esc_html__( 'Add New', 'kanohost-news-pro' ),
		'add_new_item'       => esc_html__( 'Add New Magazine', 'kanohost-news-pro' ),
		'edit_item'          => esc_html__( 'Edit Magazine', 'kanohost-news-pro' ),
		'new_item'           => esc_html__( 'New Magazine', 'kanohost-news-pro' ),
		'view_item'          => esc_html__( 'View Magazine', 'kanohost-news-pro' ),
		'search_items'       => esc_html__( 'Search Magazines', 'kanohost-news-pro' ),
		'not_found'          => esc_html__( 'No magazines found.', 'kanohost-news-pro' ),
		'not_found_in_trash' => esc_html__( 'No magazines found in Trash.', 'kanohost-news-pro' ),
		'menu_name'          => esc_html__( 'Magazines', 'kanohost-news-pro' ),
	);
	register_post_type( 'kh_magazine', array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'magazines', 'with_front' => false ),
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
		'menu_icon'          => 'dashicons-book-alt',
		'show_in_rest'       => true,
		// By default, inherit post capabilities for shared editorial teams. Theme Settings can restrict publishing to administrators.
		'capability_type'    => apply_filters( 'kh_magazine_capability_type', 'post' ),
		'capabilities'       => $magazine_caps,
		'map_meta_cap'       => true,
	) );
}
add_action( 'init', 'kh_magazine_register_post_type' );

// Flush rewrite rules once per theme version so magazine URLs resolve.
add_action( 'init', function () {
	if ( get_option( 'kh_magazine_rewrite_version' ) !== KH_THEME_VERSION ) {
		flush_rewrite_rules();
		update_option( 'kh_magazine_rewrite_version', KH_THEME_VERSION );
	}
}, 20 );

/**
 * Flush rewrite rules on theme activation.
 */
function kh_magazine_flush_rewrite() {
	kh_magazine_register_post_type();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kh_magazine_flush_rewrite' );

/**
 * Magazine meta box registration.
 */
function kh_magazine_register_meta_boxes() {
	add_meta_box(
		'kh_magazine_details',
		__( 'Magazine Details', 'kanohost-news-pro' ),
		'kh_magazine_render_meta_box',
		'kh_magazine',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'kh_magazine_register_meta_boxes' );

function kh_magazine_render_meta_box( $post ) {
	wp_nonce_field( 'kh_magazine_save_meta', 'kh_magazine_nonce' );
	$pdf_id     = absint( get_post_meta( $post->ID, '_kh_magazine_pdf_id', true ) );
	$issue      = (string) get_post_meta( $post->ID, '_kh_magazine_issue', true );
	$pub_date   = (string) get_post_meta( $post->ID, '_kh_magazine_pub_date', true );
	$pages      = (string) get_post_meta( $post->ID, '_kh_magazine_pages', true );
	$pdf_url    = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
	?>
	<p>
		<label for="kh_magazine_pdf"><strong><?php esc_html_e( 'PDF File:', 'kanohost-news-pro' ); ?></strong></label><br>
		<input type="hidden" id="kh_magazine_pdf_id" name="kh_magazine_pdf_id" value="<?php echo esc_attr( (string) $pdf_id ); ?>">
		<button type="button" class="button" id="kh_magazine_pdf_button"><?php esc_html_e( 'Select / Upload PDF', 'kanohost-news-pro' ); ?></button>
		<span id="kh_magazine_pdf_name" style="display:block;margin-top:6px;font-size:12px;color:#475569;"><?php echo esc_html( $pdf_url ? basename( $pdf_url ) : __( 'No PDF selected', 'kanohost-news-pro' ) ); ?></span>
		<?php if ( $pdf_url ) : ?>
			<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener" style="font-size:12px;"><?php esc_html_e( 'View current PDF', 'kanohost-news-pro' ); ?></a>
		<?php endif; ?>
	</p>
	<p>
		<label for="kh_magazine_issue"><strong><?php esc_html_e( 'Issue / Volume:', 'kanohost-news-pro' ); ?></strong></label><br>
		<input type="text" id="kh_magazine_issue" name="kh_magazine_issue" value="<?php echo esc_attr( $issue ); ?>" class="widefat" placeholder="Vol. 12, Issue 04">
	</p>
	<p>
		<label for="kh_magazine_pub_date"><strong><?php esc_html_e( 'Publication Date:', 'kanohost-news-pro' ); ?></strong></label><br>
		<input type="date" id="kh_magazine_pub_date" name="kh_magazine_pub_date" value="<?php echo esc_attr( $pub_date ); ?>" class="widefat">
	</p>
	<p>
		<label for="kh_magazine_pages"><strong><?php esc_html_e( 'Page Count:', 'kanohost-news-pro' ); ?></strong></label><br>
		<input type="number" min="0" id="kh_magazine_pages" name="kh_magazine_pages" value="<?php echo esc_attr( $pages ); ?>" class="widefat">
	</p>
	<?php
}

function kh_magazine_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['kh_magazine_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_magazine_nonce'] ) ), 'kh_magazine_save_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['kh_magazine_pdf_id'] ) ) {
		$pdf_id = absint( wp_unslash( $_POST['kh_magazine_pdf_id'] ) );
		if ( 0 === $pdf_id || 'application/pdf' === get_post_mime_type( $pdf_id ) ) {
			update_post_meta( $post_id, '_kh_magazine_pdf_id', $pdf_id );
		}
	}
	if ( isset( $_POST['kh_magazine_issue'] ) ) {
		update_post_meta( $post_id, '_kh_magazine_issue', sanitize_text_field( wp_unslash( $_POST['kh_magazine_issue'] ) ) );
	}
	if ( isset( $_POST['kh_magazine_pub_date'] ) ) {
		update_post_meta( $post_id, '_kh_magazine_pub_date', sanitize_text_field( wp_unslash( $_POST['kh_magazine_pub_date'] ) ) );
	}
	if ( isset( $_POST['kh_magazine_pages'] ) ) {
		update_post_meta( $post_id, '_kh_magazine_pages', absint( wp_unslash( $_POST['kh_magazine_pages'] ) ) );
	}
}
add_action( 'save_post_kh_magazine', 'kh_magazine_save_meta' );

/**
 * Enqueue media uploader on magazine edit screen.
 */
function kh_magazine_admin_assets( $hook ) {
	global $post_type;
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'kh_magazine' !== $post_type ) {
		return;
	}
	wp_enqueue_media();
	$js = "jQuery(function($){var frame;$('#kh_magazine_pdf_button').on('click',function(e){e.preventDefault();if(frame){frame.open();return;}frame=wp.media({title:'Select Magazine PDF',button:{text:'Use this PDF'},library:{type:'application/pdf'},multiple:false});frame.on('select',function(){var a=frame.state().get('selection').first().toJSON();$('#kh_magazine_pdf_id').val(a.id);$('#kh_magazine_pdf_name').text(a.filename||a.url);});frame.open();});});";
	wp_add_inline_script( 'jquery', $js );
}
add_action( 'admin_enqueue_scripts', 'kh_magazine_admin_assets' );

/**
 * Helper: PDF URL for a magazine.
 */
function kh_magazine_pdf_url( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$pdf_id  = absint( get_post_meta( $post_id, '_kh_magazine_pdf_id', true ) );
	return $pdf_id ? (string) wp_get_attachment_url( $pdf_id ) : '';
}

/**
 * Helper: magazine meta summary.
 */
function kh_magazine_meta( $post_id = null, $key = '' ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	return (string) get_post_meta( $post_id, '_kh_magazine_' . $key, true );
}
