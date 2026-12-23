<?php
/**
 * Comments template for Kanohost News Pro
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="kh-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="kh-section-title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( 'Comment (%s)', 'Comments (%s)', get_comments_number(), 'kanohost-news-pro' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="kh-comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 42,
			) );
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="kh-meta"><?php esc_html_e( 'Comments are closed for this article.', 'kanohost-news-pro' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
