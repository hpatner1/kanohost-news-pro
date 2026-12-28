<?php
/**
 * Kanohost News Pro v2.0 — Dynamic Grid Templates, Gutenberg Blocks & Patterns
 *
 * Zero-build, server-rendered news blocks and reusable editorial layouts
 * supporting deduplication across sections, dark spotlight bands, and 13+ grid styles.
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Track displayed post IDs within the current request to prevent duplicates.
 *
 * @param int[] $ids Post IDs to record.
 */
function kh_news_add_displayed_ids( $ids ) {
	if ( empty( $ids ) || ! is_array( $ids ) ) {
		return;
	}
	if ( ! isset( $GLOBALS['kh_news_displayed_ids'] ) || ! is_array( $GLOBALS['kh_news_displayed_ids'] ) ) {
		$GLOBALS['kh_news_displayed_ids'] = array();
	}
	foreach ( $ids as $id ) {
		$id = absint( $id );
		if ( $id > 0 && ! in_array( $id, $GLOBALS['kh_news_displayed_ids'], true ) ) {
			$GLOBALS['kh_news_displayed_ids'][] = $id;
		}
	}
}

/**
 * Retrieve all post IDs already displayed on this page.
 *
 * @return int[]
 */
function kh_news_get_displayed_ids() {
	if ( ! isset( $GLOBALS['kh_news_displayed_ids'] ) || ! is_array( $GLOBALS['kh_news_displayed_ids'] ) ) {
		return array();
	}
	return $GLOBALS['kh_news_displayed_ids'];
}

/**
 * Render a compact thumbnail helper for editorial layouts.
 */
function kh_news_render_thumb( $post_id, $size = 'kh-card', $class = 'kh-hero-img', $loading = 'lazy', $decoding = 'async' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( $post_id, $size, array( 'class' => $class, 'loading' => $loading, 'decoding' => $decoding ) );
	} else {
		echo '<div class="kh-img-placeholder ' . esc_attr( $class ) . '" aria-hidden="true"></div>';
	}
}

/**
 * Core renderer for News Sections (`kanohost/news-section` & `[kh_news_section]`).
 *
 * Supported layouts:
 * bento | magazine-3col | featured | grid | grid-3col | grid-4col | overlay |
 * list | masonry | carousel | compact | timeline | opinion
 *
 * @param array<string, mixed> $atts Section attributes.
 * @return string Rendered HTML.
 */
function kh_news_render_section( $atts = array() ) {
	$args = wp_parse_args(
		is_array( $atts ) ? $atts : array(),
		array(
			'title'        => '',
			'layout'       => 'grid',
			'tone'         => 'default', // default | subtle | dark
			'width'        => 'contained', // contained | full-width
			'sidebar'      => 'none', // none | right | left
			'category'     => '',
			'tag'          => '',
			'count'        => 4,
			'offset'       => 0,
			'orderby'      => 'date', // date | comment_count | modified | rand
			'exclude'      => '',
			'dedupe'       => true,
			'pagination'   => false,
			'show_excerpt' => true,
			'show_author'  => true,
			'show_date'    => true,
			'lead_heading' => 'h3',
		)
	);
	$lead_tag = in_array( $args['lead_heading'], array( 'h1', 'h2', 'h3' ), true ) ? $args['lead_heading'] : 'h3';

	$allowed_layouts = array(
		'bento',
		'magazine-3col',
		'featured',
		'grid',
		'grid-3col',
		'grid-4col',
		'overlay',
		'list',
		'masonry',
		'carousel',
		'compact',
		'timeline',
		'opinion',
	);
	$layout          = in_array( $args['layout'], $allowed_layouts, true ) ? $args['layout'] : 'grid';
	$tone            = in_array( $args['tone'], array( 'default', 'subtle', 'dark' ), true ) ? $args['tone'] : 'default';
	$width           = ( 'full-width' === $args['width'] ) ? 'full-width' : 'contained';
	$sidebar         = in_array( $args['sidebar'], array( 'none', 'right', 'left' ), true ) ? $args['sidebar'] : 'none';
	$count           = min( 20, max( 1, absint( $args['count'] ) ) );
	$offset          = absint( $args['offset'] );
	$allowed_orderby = array( 'date', 'comment_count', 'modified', 'rand' );
	$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'date';
	$dedupe          = filter_var( $args['dedupe'], FILTER_VALIDATE_BOOLEAN );
	$show_pagination = filter_var( $args['pagination'], FILTER_VALIDATE_BOOLEAN );
	$paged           = $show_pagination ? max( 1, get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : absint( get_query_var( 'page' ) ) ) : 1;

	$exclude_ids = array();
	if ( is_string( $args['exclude'] ) && '' !== trim( $args['exclude'] ) ) {
		foreach ( explode( ',', $args['exclude'] ) as $raw_id ) {
			$cid = absint( trim( $raw_id ) );
			if ( $cid > 0 ) {
				$exclude_ids[] = $cid;
			}
		}
	}
	if ( $dedupe && ! is_admin() ) {
		$exclude_ids = array_values( array_unique( array_merge( $exclude_ids, kh_news_get_displayed_ids() ) ) );
	}

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'orderby'             => $orderby,
		'order'               => 'DESC',
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => ! $show_pagination,
	);

	if ( $offset > 0 && ! $show_pagination ) {
		$query_args['offset'] = $offset;
	}
	if ( $show_pagination ) {
		$query_args['paged'] = $paged;
	}
	if ( ! empty( $exclude_ids ) ) {
		$query_args['post__not_in'] = $exclude_ids;
	}
	if ( '' !== trim( (string) $args['category'] ) ) {
		$query_args['category_name'] = sanitize_title( (string) $args['category'] );
	}
	if ( '' !== trim( (string) $args['tag'] ) ) {
		$query_args['tag'] = sanitize_title( (string) $args['tag'] );
	}

	$query = new WP_Query( $query_args );
	if ( ! $query->have_posts() ) {
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return '<div class="kh-empty-box"><p style="margin:0;">' . esc_html__( 'No articles matched this block filter.', 'kanohost-news-pro' ) . '</p></div>';
		}
		return '';
	}

	$posts = $query->posts;
	$ids   = wp_list_pluck( $posts, 'ID' );
	if ( ! is_admin() ) {
		kh_news_add_displayed_ids( $ids );
	}

	$section_classes = array(
		'kh-block-section',
		'kh-block-width-' . $width,
		'kh-block-layout-' . $layout,
		'kh-tone-' . $tone,
	);
	$layout_wrap_class = ( 'none' !== $sidebar ) ? 'kh-block-with-sidebar kh-block-sidebar-' . $sidebar : 'kh-block-no-sidebar';

	ob_start();
	?>
	<section class="<?php echo esc_attr( implode( ' ', $section_classes ) ); ?>">
		<div class="<?php echo esc_attr( 'contained' === $width ? 'kh-container' : 'kh-full-wrap' ); ?>">
			<?php if ( '' !== trim( (string) $args['title'] ) ) : ?>
				<div class="kh-block-header">
					<h2 class="kh-section-title"><?php echo esc_html( (string) $args['title'] ); ?></h2>
					<?php if ( '' !== trim( (string) $args['category'] ) ) : ?>
						<?php $term = get_category_by_slug( sanitize_title( (string) $args['category'] ) ); ?>
						<?php if ( $term && ! is_wp_error( $term ) ) : ?>
							<a class="kh-block-more" href="<?php echo esc_url( get_category_link( $term->term_id ) ); ?>">
								<?php esc_html_e( 'View All', 'kanohost-news-pro' ); ?> &rarr;
							</a>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="<?php echo esc_attr( $layout_wrap_class ); ?>">
				<div class="kh-block-main">
					<?php if ( 'bento' === $layout ) : ?>
						<?php
						$lead  = $posts[0];
						$tiles = array_slice( $posts, 1, 3 );
						?>
						<div class="kh-bento-grid">
							<?php
							$lead_cats = get_the_category( $lead->ID );
							?>
							<article class="kh-bento-lead kh-hero-tile">
								<a href="<?php echo esc_url( get_permalink( $lead->ID ) ); ?>" class="kh-hero-img-wrap">
									<?php kh_news_render_thumb( $lead->ID, 'kh-hero', 'kh-hero-img', 'eager', 'sync' ); ?>
									<div class="kh-hero-overlay">
										<?php if ( ! empty( $lead_cats ) ) : ?>
											<span class="kh-badge"><?php echo esc_html( $lead_cats[0]->name ); ?></span>
										<?php endif; ?>
										<<?php echo $lead_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="kh-hero-title"><?php echo esc_html( kh_news_get_safe_title( $lead->ID ) ); ?></<?php echo $lead_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<?php if ( ! empty( $args['show_excerpt'] ) ) : ?>
											<p class="kh-hero-excerpt"><?php echo esc_html( kh_news_get_clean_excerpt( $lead->ID, 16 ) ); ?></p>
										<?php endif; ?>
										<div class="kh-meta kh-meta-light">
											<span><?php echo esc_html( get_the_author_meta( 'display_name', (int) $lead->post_author ) ); ?></span>
											<span>&bull;</span>
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $lead->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $lead->ID ) ); ?></time>
											<?php if ( ! empty( $args['show_excerpt'] ) ) : ?>
												<span>&bull;</span>
												<span><?php echo esc_html( kh_news_reading_time( $lead->ID ) ); ?></span>
											<?php endif; ?>
										</div>
									</div>
								</a>
							</article>
							<?php foreach ( $tiles as $idx => $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-hero-tile <?php echo 0 === $idx ? 'kh-bento-wide' : 'kh-bento-small'; ?>">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-hero-img-wrap">
										<?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-hero-img', 'lazy' ); ?>
										<div class="kh-hero-overlay">
											<?php if ( ! empty( $cats ) ) : ?>
												<span class="kh-badge kh-badge-primary"><?php echo esc_html( $cats[0]->name ); ?></span>
											<?php endif; ?>
											<h3 class="kh-hero-tile-title"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></h3>
											<time class="kh-meta kh-meta-light" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
										</div>
									</a>
								</article>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'magazine-3col' === $layout ) : ?>
						<?php
						$lead  = $posts[0];
						$left  = array_slice( $posts, 1, 2 );
						$right = array_slice( $posts, 3, 4 );
						?>
						<div class="kh-mag-3col">
							<div class="kh-mag-col-side">
								<?php foreach ( $left as $item ) : ?>
									<?php $cats = get_the_category( $item->ID ); ?>
									<article class="kh-card kh-card--briefing">
										<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-card-img-link">
											<?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-card-img', 'lazy' ); ?>
										</a>
										<div class="kh-card-body">
											<?php if ( ! empty( $cats ) ) : ?>
												<span class="kh-cat-text"><?php echo esc_html( $cats[0]->name ); ?></span>
											<?php endif; ?>
											<h3 class="kh-card-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h3>
										</div>
									</article>
								<?php endforeach; ?>
							</div>

							<article class="kh-hero-tile kh-mag-col-center">
								<?php $lcats = get_the_category( $lead->ID ); ?>
								<a href="<?php echo esc_url( get_permalink( $lead->ID ) ); ?>" class="kh-hero-img-wrap">
									<?php kh_news_render_thumb( $lead->ID, 'kh-hero', 'kh-hero-img', 'lazy' ); ?>
									<div class="kh-hero-overlay">
										<?php if ( ! empty( $lcats ) ) : ?>
											<span class="kh-badge"><?php echo esc_html( $lcats[0]->name ); ?></span>
										<?php endif; ?>
										<<?php echo $lead_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="kh-hero-title"><?php echo esc_html( kh_news_get_safe_title( $lead->ID ) ); ?></<?php echo $lead_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<p class="kh-hero-excerpt"><?php echo esc_html( kh_news_get_clean_excerpt( $lead->ID ) ); ?></p>
									</div>
								</a>
							</article>

							<div class="kh-mag-col-ranked">
								<ol class="kh-ranked-list">
									<?php foreach ( $right as $item ) : ?>
										<li class="kh-ranked-item">
											<div>
												<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a>
												<div class="kh-meta">
													<time datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
												</div>
											</div>
										</li>
									<?php endforeach; ?>
								</ol>
							</div>
						</div>

					<?php elseif ( 'featured' === $layout ) : ?>
						<?php
						$lead = $posts[0];
						$rest = array_slice( $posts, 1 );
						$cats = get_the_category( $lead->ID );
						?>
						<div class="kh-featured-split">
							<article class="kh-featured-lead">
								<a href="<?php echo esc_url( get_permalink( $lead->ID ) ); ?>" class="kh-hero-img-wrap">
									<?php kh_news_render_thumb( $lead->ID, 'kh-hero', 'kh-hero-img', 'lazy' ); ?>
									<div class="kh-hero-overlay">
										<?php if ( ! empty( $cats ) ) : ?>
											<span class="kh-badge"><?php echo esc_html( $cats[0]->name ); ?></span>
										<?php endif; ?>
										<h3 class="kh-hero-tile-title kh-lead-title"><?php echo esc_html( kh_news_get_safe_title( $lead->ID ) ); ?></h3>
										<time class="kh-meta kh-meta-light" datetime="<?php echo esc_attr( get_the_date( 'c', $lead->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $lead->ID ) ); ?></time>
									</div>
								</a>
							</article>

							<?php if ( ! empty( $rest ) ) : ?>
								<div class="kh-side-list">
									<?php foreach ( $rest as $item ) : ?>
										<?php $rcats = get_the_category( $item->ID ); ?>
										<article class="kh-side-card">
											<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-side-thumb" aria-label="<?php echo esc_attr( kh_news_get_safe_title( $item->ID ) ); ?>">
												<?php kh_news_render_thumb( $item->ID, 'kh-thumb', '', 'lazy' ); ?>
											</a>
											<div>
												<?php if ( ! empty( $rcats ) ) : ?>
													<span class="kh-cat-text"><?php echo esc_html( $rcats[0]->name ); ?></span>
												<?php endif; ?>
												<h4 class="kh-side-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h4>
												<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
											</div>
										</article>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

					<?php elseif ( 'overlay' === $layout ) : ?>
						<div class="kh-overlay-grid">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-hero-tile">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-hero-img-wrap">
										<?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-hero-img', 'lazy' ); ?>
										<div class="kh-hero-overlay">
											<?php if ( ! empty( $cats ) ) : ?>
												<span class="kh-badge kh-badge-primary"><?php echo esc_html( $cats[0]->name ); ?></span>
											<?php endif; ?>
											<h3 class="kh-hero-tile-title"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></h3>
											<time class="kh-meta kh-meta-light" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
										</div>
									</a>
								</article>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'timeline' === $layout ) : ?>
						<ol class="kh-live-timeline">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<li class="kh-timeline-item">
									<span class="kh-timeline-dot" aria-hidden="true"></span>
									<div class="kh-timeline-card">
										<div class="kh-meta">
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( 'M j, g:i a', $item->ID ) ); ?></time>
											<?php if ( ! empty( $cats ) ) : ?>
												<span>&bull;</span>
												<span class="kh-cat-text" style="margin:0;"><?php echo esc_html( $cats[0]->name ); ?></span>
											<?php endif; ?>
										</div>
										<h3 class="kh-card-title" style="margin:4px 0;"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h3>
										<p class="kh-card-excerpt" style="margin:0;"><?php echo esc_html( kh_news_get_clean_excerpt( $item->ID ) ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>

					<?php elseif ( 'opinion' === $layout ) : ?>
						<div class="kh-opinion-grid">
							<?php foreach ( $posts as $item ) : ?>
								<article class="kh-card kh-card--opinion">
									<div class="kh-opinion-head">
										<?php echo get_avatar( (int) $item->post_author, 56, '', get_the_author_meta( 'display_name', (int) $item->post_author ) ); ?>
										<div>
											<span class="kh-cat-text" style="margin:0;"><?php esc_html_e( 'Opinion', 'kanohost-news-pro' ); ?></span>
											<strong class="kh-opinion-author"><?php echo esc_html( get_the_author_meta( 'display_name', (int) $item->post_author ) ); ?></strong>
										</div>
									</div>
									<h3 class="kh-card-title kh-opinion-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>">&ldquo;<?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?>&rdquo;</a></h3>
									<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
								</article>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'compact' === $layout ) : ?>
						<ol class="kh-ranked-list kh-compact-block-list">
							<?php foreach ( $posts as $item ) : ?>
								<li class="kh-ranked-item">
									<div>
										<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a>
										<div class="kh-meta">
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
										</div>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>

					<?php elseif ( 'grid-4col' === $layout ) : ?>
						<div class="kh-grid-4col">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-card kh-card--briefing">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-card-img-link">
										<?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-card-img', 'lazy' ); ?>
									</a>
									<div class="kh-card-body">
										<?php if ( ! empty( $cats ) ) : ?>
											<span class="kh-cat-text"><?php echo esc_html( $cats[0]->name ); ?></span>
										<?php endif; ?>
										<h3 class="kh-card-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h3>
										<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
									</div>
								</article>
							<?php endforeach; ?>
						</div>

					<?php else : ?>
						<?php
						$grid_map = array(
							'list'      => 'kh-block-list',
							'grid-3col' => 'kh-grid-3col',
							'masonry'   => 'kh-masonry-grid',
							'carousel'  => 'kh-carousel-rail',
							'grid'      => 'kh-card-grid',
						);
						$grid_cls = isset( $grid_map[ $layout ] ) ? $grid_map[ $layout ] : 'kh-card-grid';
						?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php
							global $post;
							foreach ( $posts as $post ) {
								setup_postdata( $post );
								get_template_part( 'template-parts/content', 'card' );
							}
							wp_reset_postdata();
							?>
						</div>
					<?php endif; ?>

					<?php if ( $show_pagination && $query->max_num_pages > 1 ) : ?>
						<div class="kh-pagination">
							<?php
							echo wp_kses_post(
								paginate_links(
									array(
										'total'     => $query->max_num_pages,
										'current'   => $paged,
										'mid_size'  => 2,
										'prev_text' => esc_html__( '« Previous', 'kanohost-news-pro' ),
										'next_text' => esc_html__( 'Next »', 'kanohost-news-pro' ),
									)
								)
							);
							?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( 'none' !== $sidebar ) : ?>
					<?php get_sidebar(); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return (string) ob_get_clean();
}
add_shortcode( 'kh_news_section', 'kh_news_render_section' );

/**
 * Newsletter CTA renderer (`kanohost/newsletter-cta` & `[kh_newsletter_cta]`).
 */
function kh_news_render_newsletter_cta( $atts = array() ) {
	$args = wp_parse_args(
		is_array( $atts ) ? $atts : array(),
		array(
			'badge_text'  => __( 'Daily Briefing', 'kanohost-news-pro' ),
			'headline'    => __( 'Stay ahead of the headlines', 'kanohost-news-pro' ),
			'description' => __( 'Get our crisp daily news briefing delivered straight to your inbox.', 'kanohost-news-pro' ),
			'button_text' => __( 'Subscribe', 'kanohost-news-pro' ),
			'action_url'  => '#',
			'style'       => 'dark', // dark | card | gradient
		)
	);
	$style = in_array( $args['style'], array( 'dark', 'card', 'gradient' ), true ) ? $args['style'] : 'dark';
	static $instance = 0;
	$instance++;
	$email_id = 'kh-nl-email-' . $instance;
	ob_start();
	?>
	<section class="kh-newsletter-cta kh-newsletter--<?php echo esc_attr( $style ); ?>">
		<div class="kh-newsletter-copy">
			<?php if ( '' !== trim( (string) $args['badge_text'] ) ) : ?><span class="kh-badge"><?php echo esc_html( $args['badge_text'] ); ?></span><?php endif; ?>
			<h3><?php echo esc_html( $args['headline'] ); ?></h3>
			<p><?php echo esc_html( $args['description'] ); ?></p>
		</div>
		<form class="kh-newsletter-form" method="post" action="<?php echo esc_url( $args['action_url'] ); ?>">
			<label class="skip-link" for="<?php echo esc_attr( $email_id ); ?>"><?php esc_html_e( 'Email address', 'kanohost-news-pro' ); ?></label>
			<input id="<?php echo esc_attr( $email_id ); ?>" type="email" name="email" placeholder="<?php esc_attr_e( 'you@example.com', 'kanohost-news-pro' ); ?>" required>
			<button type="submit" class="kh-btn-primary"><?php echo esc_html( $args['button_text'] ); ?></button>
		</form>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'kh_newsletter_cta', 'kh_news_render_newsletter_cta' );

/**
 * Register dynamic Gutenberg blocks (zero build step).
 */
function kh_news_register_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	$editor_js_path = get_template_directory() . '/assets/js/news-block-editor.js';
	if ( file_exists( $editor_js_path ) ) {
		wp_register_script(
			'kh-news-block-editor',
			get_template_directory_uri() . '/assets/js/news-block-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ),
			(string) filemtime( $editor_js_path ),
			true
		);
	}

	register_block_type(
		'kanohost/news-section',
		array(
			'api_version'     => 2,
			'editor_script'   => 'kh-news-block-editor',
			'render_callback' => 'kh_news_render_section',
			'attributes'      => array(
				'title'      => array( 'type' => 'string', 'default' => '' ),
				'layout'     => array( 'type' => 'string', 'default' => 'grid' ),
				'tone'       => array( 'type' => 'string', 'default' => 'default' ),
				'width'      => array( 'type' => 'string', 'default' => 'contained' ),
				'sidebar'    => array( 'type' => 'string', 'default' => 'none' ),
				'category'   => array( 'type' => 'string', 'default' => '' ),
				'tag'        => array( 'type' => 'string', 'default' => '' ),
				'count'      => array( 'type' => 'number', 'default' => 4 ),
				'offset'     => array( 'type' => 'number', 'default' => 0 ),
				'orderby'    => array( 'type' => 'string', 'default' => 'date' ),
				'exclude'    => array( 'type' => 'string', 'default' => '' ),
				'dedupe'     => array( 'type' => 'boolean', 'default' => true ),
				'pagination' => array( 'type' => 'boolean', 'default' => false ),
			),
		)
	);

	register_block_type(
		'kanohost/newsletter-cta',
		array(
			'api_version'     => 2,
			'editor_script'   => 'kh-news-block-editor',
			'render_callback' => 'kh_news_render_newsletter_cta',
			'attributes'      => array(
				'headline'    => array( 'type' => 'string', 'default' => 'Stay ahead of the headlines' ),
				'description' => array( 'type' => 'string', 'default' => 'Get our crisp daily news briefing delivered straight to your inbox.' ),
				'button_text' => array( 'type' => 'string', 'default' => 'Subscribe' ),
				'action_url'  => array( 'type' => 'string', 'default' => '#' ),
				'style'       => array( 'type' => 'string', 'default' => 'dark' ),
			),
		)
	);
}
add_action( 'init', 'kh_news_register_blocks' );

/**
 * Register reusable Gutenberg Block Patterns & Full-Page Starter Templates.
 */
function kh_news_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'kanohost-news',
		array( 'label' => __( 'Kanohost News Sections', 'kanohost-news-pro' ) )
	);

	$patterns = array(
		'bento-hero' => array(
			'title'       => __( 'Bento Hero Showcase (1 Lead + 3 Tiles)', 'kanohost-news-pro' ),
			'description' => __( 'Modern asymmetric bento grid hero for front pages.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Top Stories","layout":"bento","count":4,"dedupe":true} /-->',
		),
		'magazine-3col' => array(
			'title'       => __( 'Asymmetric 3-Column Magazine', 'kanohost-news-pro' ),
			'description' => __( 'Center feature story flanked by briefing cards and ranked list.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Featured Magazine","layout":"magazine-3col","count":7,"dedupe":true} /-->',
		),
		'spotlight-dark' => array(
			'title'       => __( 'Dark Spotlight Band (Special Reports)', 'kanohost-news-pro' ),
			'description' => __( 'High-contrast OLED-dark section with 3 overlay poster cards.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Special Reports","layout":"overlay","tone":"dark","count":3,"dedupe":true} /-->',
		),
		'briefings-4col' => array(
			'title'       => __( '4-Column Quick Briefings', 'kanohost-news-pro' ),
			'description' => __( 'Compact 4-column newsroom cards ideal for Tech, Sports, or Business.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Quick Briefings","layout":"grid-4col","count":4,"dedupe":true} /-->',
		),
		'carousel-rail' => array(
			'title'       => __( 'Horizontal Snap-Scroll Carousel Rail', 'kanohost-news-pro' ),
			'description' => __( 'Swipe-friendly horizontal card strip for Must-Read stories.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Must Read","layout":"carousel","count":6,"dedupe":true} /-->',
		),
		'live-timeline' => array(
			'title'       => __( 'Live Coverage Timeline', 'kanohost-news-pro' ),
			'description' => __( 'Vertical breaking news timeline with timestamp dots.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Live Updates","layout":"timeline","count":5,"dedupe":true} /-->',
		),
		'opinion-row' => array(
			'title'       => __( 'Opinion & Columnists Row', 'kanohost-news-pro' ),
			'description' => __( 'Avatar-led editorial opinion cards.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Opinion & Analysis","layout":"opinion","count":4,"dedupe":true} /-->',
		),
		'newsletter-cta' => array(
			'title'       => __( 'Newsletter Briefing Banner', 'kanohost-news-pro' ),
			'description' => __( 'Modern high-contrast email subscription banner.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/newsletter-cta {"style":"gradient"} /-->',
		),
		'full-flagship-newsroom' => array(
			'title'       => __( 'Full Page: Modern Flagship Newsroom', 'kanohost-news-pro' ),
			'description' => __( 'Complete front page with Bento Hero, 4-Col Briefings, Dark Spotlight, List+Sidebar, and Newsletter.', 'kanohost-news-pro' ),
			'content'     => '<!-- wp:kanohost/news-section {"title":"Top Stories","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Quick Briefings","layout":"grid-4col","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Special Reports","layout":"overlay","tone":"dark","count":3,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Latest News","layout":"list","sidebar":"right","count":6,"dedupe":true,"pagination":true} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient"} /-->',
		),
	);

	foreach ( $patterns as $slug => $data ) {
		register_block_pattern(
			'kanohost-news/' . $slug,
			array(
				'title'       => $data['title'],
				'description' => $data['description'],
				'categories'  => array( 'kanohost-news' ),
				'content'     => $data['content'],
			)
		);
	}
}
add_action( 'init', 'kh_news_register_block_patterns' );
