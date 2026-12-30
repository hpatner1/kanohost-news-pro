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
 * list | masonry | carousel | compact | timeline | opinion | split-wide |
 * cards-2 | hero-list | photo-grid | magazine-mini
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
		'split-wide',
		'cards-2',
		'hero-list',
		'photo-grid',
		'magazine-mini',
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

					<?php elseif ( 'split-wide' === $layout ) : ?>
						<div class="kh-split-wide">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-split-wide-card">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-split-wide-img"><?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-card-img', 'lazy' ); ?></a>
									<div class="kh-split-wide-body">
										<?php if ( ! empty( $cats ) ) : ?><span class="kh-cat-text"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
										<h3 class="kh-card-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h3>
										<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
									</div>
								</article>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'cards-2' === $layout ) : ?>
						<div class="kh-cards-2">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-card">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-card-img-link"><?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-card-img', 'lazy' ); ?></a>
									<div class="kh-card-body">
										<?php if ( ! empty( $cats ) ) : ?><span class="kh-cat-text"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
										<h3 class="kh-card-title"><a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a></h3>
									</div>
								</article>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'hero-list' === $layout ) : ?>
						<?php $lead = $posts[0]; $rest = array_slice( $posts, 1 ); ?>
						<div class="kh-hero-list">
							<article class="kh-hero-list-lead">
								<a href="<?php echo esc_url( get_permalink( $lead->ID ) ); ?>" class="kh-hero-img-wrap"><?php kh_news_render_thumb( $lead->ID, 'kh-hero', 'kh-hero-img', 'lazy' ); ?>
									<div class="kh-hero-overlay"><h3 class="kh-hero-tile-title"><?php echo esc_html( kh_news_get_safe_title( $lead->ID ) ); ?></h3></div>
								</a>
							</article>
							<div class="kh-hero-list-items">
								<?php foreach ( $rest as $item ) : ?>
									<a class="kh-hero-list-item" href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>"><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>

					<?php elseif ( 'photo-grid' === $layout ) : ?>
						<div class="kh-photo-grid">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="kh-photo-grid-item" aria-label="<?php echo esc_attr( kh_news_get_safe_title( $item->ID ) ); ?>">
									<?php kh_news_render_thumb( $item->ID, 'kh-card', 'kh-photo-grid-img', 'lazy' ); ?>
									<span class="kh-photo-grid-overlay">
										<?php if ( ! empty( $cats ) ) : ?><span class="kh-badge"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
										<strong><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></strong>
									</span>
								</a>
							<?php endforeach; ?>
						</div>

					<?php elseif ( 'magazine-mini' === $layout ) : ?>
						<div class="kh-magazine-mini">
							<?php foreach ( $posts as $item ) : ?>
								<?php $cats = get_the_category( $item->ID ); ?>
								<article class="kh-magazine-mini-card">
									<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>">
										<?php if ( ! empty( $cats ) ) : ?><span class="kh-cat-text"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
										<strong><?php echo esc_html( kh_news_get_safe_title( $item->ID ) ); ?></strong>
										<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $item->ID ) ); ?></time>
									</a>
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
		array( 'label' => sprintf( __( '%s News Sections', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ) )
	);
	register_block_pattern_category(
		'kanohost-landing-pages',
		array( 'label' => sprintf( __( '%s Landing Pages', 'kanohost-news-pro' ), get_bloginfo( 'name' ) ) )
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
		'landing-local-pulse' => array(
			'title' => __( 'Landing Page: Local Pulse', 'kanohost-news-pro' ),
			'description' => __( 'A community front page with a lead story, topic discovery, two-column local updates, and writer profiles.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Around Our Community","layout":"hero-list","count":5,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Explore Local Topics","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"More from the Neighbourhood","layout":"cards-2","count":4,"dedupe":true} /--><!-- wp:kanohost/author-strip {"title":"Local Voices","count":4} /-->',
		),
		'landing-election-desk' => array(
			'title' => __( 'Landing Page: Election Desk', 'kanohost-news-pro' ),
			'description' => __( 'A campaign coverage landing page with broad story cards, a live timeline, and a reader briefing signup.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Election Headlines","layout":"split-wide","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Campaign Updates","layout":"timeline","count":6,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"card","headline":"Get the Election Briefing"} /-->',
		),
		'landing-matchday-center' => array(
			'title' => __( 'Landing Page: Matchday Center', 'kanohost-news-pro' ),
			'description' => __( 'A high-energy sports desk combining a bento lead, visual highlights, and a live match timeline.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Matchday Headlines","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"The Best Moments","layout":"photo-grid","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Live Match Updates","layout":"timeline","count":6,"dedupe":true} /-->',
		),
		'landing-business-markets' => array(
			'title' => __( 'Landing Page: Business & Markets', 'kanohost-news-pro' ),
			'description' => __( 'A concise markets landing page with a headline digest, two-column analysis, quick briefs, and newsletter signup.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Market Brief","layout":"magazine-mini","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Business Analysis","layout":"cards-2","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Latest Signals","layout":"grid-4col","count":4,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient","headline":"Start Your Day Informed"} /-->',
		),
		'landing-culture-weekend' => array(
			'title' => __( 'Landing Page: Culture Weekend', 'kanohost-news-pro' ),
			'description' => __( 'A visual culture and lifestyle page with a photo wall, feature cards, and a columnist strip.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"The Weekend in Pictures","layout":"photo-grid","count":8,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Culture Features","layout":"split-wide","count":4,"dedupe":true} /--><!-- wp:kanohost/author-strip {"title":"Culture Writers","count":4} /-->',
		),
		'landing-health-living' => array(
			'title' => __( 'Landing Page: Health & Living', 'kanohost-news-pro' ),
			'description' => __( 'A calm, scannable health desk with a feature lead, topic tabs, and a compact advice digest.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Featured Health Story","layout":"featured","count":5,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Browse Health Topics","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"Practical Reads","layout":"magazine-mini","count":6,"dedupe":true} /-->',
		),
		'landing-tech-radar' => array(
			'title' => __( 'Landing Page: Tech Radar', 'kanohost-news-pro' ),
			'description' => __( 'A fast tech publication layout with lead and side stories, four-column briefs, and a swipeable must-read rail.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"The Tech Radar","layout":"hero-list","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Quick Takes","layout":"grid-4col","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Worth Your Time","layout":"carousel","count":6,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"dark","headline":"The Tech Briefing"} /-->',
		),
		'landing-investigations' => array(
			'title' => __( 'Landing Page: Investigations', 'kanohost-news-pro' ),
			'description' => __( 'A high-contrast investigative reports page with immersive covers, deep-dive cards, and reporter profiles.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Special Investigations","layout":"overlay","tone":"dark","count":3,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"In-Depth Reporting","layout":"split-wide","count":4,"dedupe":true} /--><!-- wp:kanohost/author-strip {"title":"Our Investigative Team","count":4} /-->',
		),
		'landing-voices-opinion' => array(
			'title' => __( 'Landing Page: Voices & Opinion', 'kanohost-news-pro' ),
			'description' => __( 'An author-forward opinion page with columnist cards, topic discovery, and a weekly reader briefing.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Voices & Analysis","layout":"opinion","count":6,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Explore the Debate","count":3,"columns":3} /--><!-- wp:kanohost/author-strip {"title":"Columnists","count":5} /--><!-- wp:kanohost/newsletter-cta {"style":"card","headline":"The Opinion Briefing"} /-->',
		),
		'landing-global-dispatch' => array(
			'title' => __( 'Landing Page: Global Dispatch', 'kanohost-news-pro' ),
			'description' => __( 'An international desk with an asymmetric lead feature, developing-story timeline, and full-width report list.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Across the World","layout":"magazine-3col","count":7,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Developing Stories","layout":"timeline","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Latest Dispatches","layout":"list","count":6,"dedupe":true} /-->',
		),
		'landing-magazine-newsstand' => array(
			'title' => __( 'Landing Page: Magazine Newsstand', 'kanohost-news-pro' ),
			'description' => __( 'A magazine-like front page with a concise digest, a centerpiece feature, and a subscriber callout.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"From the Editors","layout":"magazine-mini","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"This Issue’s Features","layout":"magazine-3col","count":7,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient","headline":"The Weekly Edition"} /-->',
		),
		'landing-minimal-daily' => array(
			'title' => __( 'Landing Page: Minimal Daily Brief', 'kanohost-news-pro' ),
			'description' => __( 'A clean reading-first landing page with a simple lead list, numbered updates, and a compact signup.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Today’s Essential Reads","layout":"list","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"In Brief","layout":"compact","count":5,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"card","headline":"A Better Daily Briefing"} /-->',
		),
		'landing-visual-stories' => array(
			'title' => __( 'Landing Page: Visual Stories', 'kanohost-news-pro' ),
			'description' => __( 'A photography-forward landing page balanced by a large lead story and a curated visual digest.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Stories in Focus","layout":"photo-grid","count":8,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"The Lead & The Latest","layout":"hero-list","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"More to Explore","layout":"cards-2","count":4,"dedupe":true} /-->',
		),
		'landing-sports-wire' => array(
			'title' => __( 'Landing Page: Sports Wire', 'kanohost-news-pro' ),
			'description' => __( 'A fast sports front page with a bold hero, topic switcher, and compact score-side headlines.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"The Sports Lead","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Follow Your Sport","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"Latest from the Field","layout":"hero-list","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"The Matchday Brief","layout":"timeline","count":5,"dedupe":true} /-->',
		),
		'landing-flagship-editorial' => array(
			'title' => __( 'Landing Page: Flagship Editorial', 'kanohost-news-pro' ),
			'description' => __( 'A complete premium newsroom landing page with hero, topic navigation, quick briefs, spotlight, authors, and newsletter.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Top Stories","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Explore the Newsroom","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"The Latest Briefing","layout":"grid-4col","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Editors’ Picks","layout":"overlay","tone":"dark","count":3,"dedupe":true} /--><!-- wp:kanohost/author-strip {"title":"Meet the Newsroom","count":4} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient","headline":"Stay Informed Every Day"} /-->',
		),
		'landing-pulse-culture' => array(
			'title' => __( 'Landing Page: Pulse Culture', 'kanohost-news-pro' ),
			'description' => __( 'A vibrant culture and entertainment front page with a photo wall, swipeable carousel, opinion voices, and newsletter CTA.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Trending Culture","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Hot Right Now","layout":"carousel","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Visual Feed","layout":"photo-grid","count":8,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Fresh Takes","layout":"opinion","count":4,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient","headline":"Never Miss the Pulse"} /-->',
		),
		'landing-nordic-digest' => array(
			'title' => __( 'Landing Page: Nordic Digest', 'kanohost-news-pro' ),
			'description' => __( 'A crisp, Swiss-minimal reading page with split-wide features, a clean story list, ranked digest, and calm signup card.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Selected Stories","layout":"split-wide","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Latest Reading","layout":"list","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Essential Index","layout":"compact","count":5,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"card","headline":"The Nordic Brief"} /-->',
		),
		'landing-after-hours' => array(
			'title' => __( 'Landing Page: After Hours', 'kanohost-news-pro' ),
			'description' => __( 'A moody dark-mode magazine showcase with a dark spotlight band, photo grid, swipeable rail, and subscriber banner.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Tonight’s Spotlight","layout":"overlay","tone":"dark","count":3,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"In the Frame","layout":"photo-grid","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Late Reads","layout":"carousel","count":6,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"dark","headline":"The Nightly Edition"} /-->',
		),
		'landing-royal-broadsheet' => array(
			'title' => __( 'Landing Page: Royal Broadsheet', 'kanohost-news-pro' ),
			'description' => __( 'A flagship broadsheet landing page combining bento hero, 3-column magazine, topic tabs, opinion row, and newsletter.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Front Page","layout":"bento","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"World & Policy","layout":"magazine-3col","count":7,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Browse Sections","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"Editorial Opinion","layout":"opinion","count":4,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"gradient","headline":"The Morning Broadsheet"} /-->',
		),
		'landing-innovation-desk' => array(
			'title' => __( 'Landing Page: Innovation Desk', 'kanohost-news-pro' ),
			'description' => __( 'An AI, startup, and tech landing page with hero-list lead, 4-column signals, topic tabs, carousel, and dark briefing CTA.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Lead Signals","layout":"hero-list","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Tech & AI Briefs","layout":"grid-4col","count":4,"dedupe":true} /--><!-- wp:kanohost/category-tabs {"title":"Explore Tech Beats","count":3,"columns":3} /--><!-- wp:kanohost/news-section {"title":"Deep Dives","layout":"carousel","count":6,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"dark","headline":"Innovation Daily"} /-->',
		),
		'landing-design-atelier' => array(
			'title' => __( 'Landing Page: Design Atelier', 'kanohost-news-pro' ),
			'description' => __( 'A gallery-grade architecture, design, and travel showcase with photography grid, wide features, carousel, and writer strip.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Curated Spaces","layout":"photo-grid","count":6,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Feature Essays","layout":"split-wide","count":4,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Travel & Craft","layout":"carousel","count":6,"dedupe":true} /--><!-- wp:kanohost/author-strip {"title":"Editors & Curators","count":4} /-->',
		),
		'landing-executive-edition' => array(
			'title' => __( 'Landing Page: Executive Edition', 'kanohost-news-pro' ),
			'description' => __( 'A premier dark executive page with spotlight covers, 3-column magazine, live timeline, numbered digest, and dark newsletter.', 'kanohost-news-pro' ),
			'categories' => array( 'kanohost-landing-pages' ),
			'content' => '<!-- wp:kanohost/news-section {"title":"Executive Spotlight","layout":"overlay","tone":"dark","count":3,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Markets & Strategy","layout":"magazine-3col","count":7,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Live Briefing","layout":"timeline","count":5,"dedupe":true} /--><!-- wp:kanohost/news-section {"title":"Top Priorities","layout":"compact","count":5,"dedupe":true} /--><!-- wp:kanohost/newsletter-cta {"style":"dark","headline":"The Executive Brief"} /-->',
		),
	);

	foreach ( $patterns as $slug => $data ) {
		register_block_pattern(
			'kanohost-news/' . $slug,
			array(
				'title'       => $data['title'],
				'description' => $data['description'],
				'categories'  => ! empty( $data['categories'] ) ? $data['categories'] : array( 'kanohost-news' ),
				'content'     => $data['content'],
			)
		);
	}
}
add_action( 'init', 'kh_news_register_block_patterns' );
