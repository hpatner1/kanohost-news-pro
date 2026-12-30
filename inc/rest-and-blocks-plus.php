<?php
/**
 * Kanohost News Pro v2.2 — REST Endpoint, Category Tabs & Author Strip Blocks
 *
 * Powers:
 * - GET /wp-json/kanohost/v1/posts (read-only endpoint for Category Tabs & Mega-Dropdown)
 * - `kanohost/category-tabs` block + `[kh_category_tabs]` shortcode
 * - `kanohost/author-strip` block + `[kh_author_strip]` shortcode
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register lightweight read-only REST endpoint for category tabs & mega menu previews.
 */
function kh_news_register_rest_routes() {
	register_rest_route(
		'kanohost/v1',
		'/posts',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => 'kh_news_rest_get_posts',
			'args'                => array(
				'category' => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_title',
					'validate_callback' => 'kh_news_validate_category',
					'default'           => '',
				),
				'count'    => array(
					'type'              => 'integer',
					'sanitize_callback' => 'absint',
					'validate_callback' => 'kh_news_validate_count',
					'default'           => 4,
				),
				'format'   => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_key',
					'validate_callback' => 'kh_news_validate_format',
					'default'           => 'cards',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'kh_news_register_rest_routes' );

function kh_news_validate_category( $value, $request, $param ) {
	return is_string( $value ) || '' === $value;
}

function kh_news_validate_count( $value, $request, $param ) {
	if ( is_int( $value ) ) {
		return $value >= 1 && $value <= 8;
	}

	$value = is_string( $value ) ? trim( $value ) : '';

	return false !== filter_var( $value, FILTER_VALIDATE_INT, array(
		'options' => array(
			'min_range' => 1,
			'max_range' => 8,
		),
	) );
}

function kh_news_validate_format( $value, $request, $param ) {
	return in_array( $value, array( 'cards', 'mini' ), true );
}

/**
 * REST callback returning sanitized HTML for Category Tabs or Mega-Dropdown.
 *
 * @param WP_REST_Request $request Incoming request.
 * @return WP_REST_Response
 */
function kh_news_rest_get_posts( WP_REST_Request $request ) {
	$cat_param = $request->get_param( 'category' );
	$cat_slug  = is_string( $cat_param ) ? sanitize_title( $cat_param ) : '';
	$count     = min( 8, max( 1, absint( $request->get_param( 'count' ) ) ) );
	$format    = ( 'mini' === $request->get_param( 'format' ) ) ? 'mini' : 'cards';

	$q_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	);
	if ( '' !== $cat_slug && 'all' !== $cat_slug ) {
		$q_args['category_name'] = $cat_slug;
	}

	$query = new WP_Query( $q_args );
	if ( ! $query->have_posts() ) {
		return rest_ensure_response( array(
			'html'  => '<p class="kh-meta" style="margin:0;">' . esc_html__( 'No articles found in this topic yet.', 'kanohost-news-pro' ) . '</p>',
			'count' => 0,
		) );
	}

	ob_start();
	if ( 'mini' === $format ) {
		echo '<div class="kh-mega-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			?>
			<article class="kh-mega-item">
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="kh-mega-thumb">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'kh-thumb', array( 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<div class="kh-img-placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</a>
				<h4 class="kh-mega-title">
					<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
				</h4>
				<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</article>
			<?php
		}
		echo '</div>';
	} else {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/content', 'card' );
		}
	}
	wp_reset_postdata();

	return rest_ensure_response( array(
		'html'  => (string) ob_get_clean(),
		'count' => (int) $query->post_count,
	), 200, array( 'Cache-Control' => 'public, max-age=120' ) );
}

/**
 * Render Interactive Category Tabs Block (`kanohost/category-tabs` & `[kh_category_tabs]`).
 */
function kh_news_render_category_tabs( $atts = array() ) {
	$args = wp_parse_args(
		is_array( $atts ) ? $atts : array(),
		array(
			'title'      => __( 'Browse by Topic', 'kanohost-news-pro' ),
			'categories' => '', // comma-separated slugs; empty = auto top 4
			'count'      => 3,
			'columns'    => 3, // 2 | 3 | 4
		)
	);
	$count   = min( 8, max( 1, absint( $args['count'] ) ) );
	$columns = in_array( absint( $args['columns'] ), array( 2, 3, 4 ), true ) ? absint( $args['columns'] ) : 3;

	$terms = array();
	if ( is_string( $args['categories'] ) && '' !== trim( $args['categories'] ) ) {
		foreach ( array_slice( explode( ',', $args['categories'] ), 0, 5 ) as $raw_slug ) {
			$t = get_category_by_slug( sanitize_title( trim( $raw_slug ) ) );
			if ( $t && ! is_wp_error( $t ) ) {
				$terms[] = $t;
			}
		}
	} else {
		$auto = get_categories( array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 4,
			'hide_empty' => true,
		) );
		if ( is_array( $auto ) ) {
			$terms = $auto;
		}
	}

	$grid_cls = ( 4 === $columns ) ? 'kh-grid-4col' : ( 2 === $columns ? 'kh-card-grid' : 'kh-grid-3col' );
	$endpoint = rest_url( 'kanohost/v1/posts' );
	$uid      = wp_unique_id( 'kh-tabs-' );

	ob_start();
	?>
	<section class="kh-block-section kh-cat-tabs-block" data-endpoint="<?php echo esc_url( $endpoint ); ?>" data-count="<?php echo esc_attr( (string) $count ); ?>">
		<div class="kh-container">
			<div class="kh-tabs-header">
				<?php if ( '' !== trim( (string) $args['title'] ) ) : ?>
					<h2 class="kh-section-title"><?php echo esc_html( (string) $args['title'] ); ?></h2>
				<?php endif; ?>

				<div class="kh-tabs-bar" role="tablist" aria-label="<?php esc_attr_e( 'Topic filter tabs', 'kanohost-news-pro' ); ?>">
					<button
						type="button"
						role="tab"
						class="kh-tab-btn is-active"
						aria-selected="true"
						aria-controls="<?php echo esc_attr( $uid ); ?>-panel"
						data-cat="all"
					>
						<?php esc_html_e( 'All', 'kanohost-news-pro' ); ?>
					</button>
					<?php foreach ( $terms as $term ) : ?>
						<button
							type="button"
							role="tab"
							class="kh-tab-btn"
							aria-selected="false"
							aria-controls="<?php echo esc_attr( $uid ); ?>-panel"
							data-cat="<?php echo esc_attr( $term->slug ); ?>"
						>
							<?php echo esc_html( $term->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div id="<?php echo esc_attr( $uid ); ?>-panel" class="kh-tabs-panel <?php echo esc_attr( $grid_cls ); ?>" role="tabpanel">
				<?php
				$initial = new WP_Query( array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $count,
					'ignore_sticky_posts' => 1,
					'no_found_rows'       => true,
				) );
				if ( $initial->have_posts() ) {
					while ( $initial->have_posts() ) {
						$initial->the_post();
						get_template_part( 'template-parts/content', 'card' );
					}
					wp_reset_postdata();
				} else {
					?>
					<div class="kh-empty-box kh-empty-box--center" role="status"><p><?php esc_html_e( 'No articles are available yet. Published stories will appear here.', 'kanohost-news-pro' ); ?></p></div>
					<?php
				}
				?>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'kh_category_tabs', 'kh_news_render_category_tabs' );

/**
 * Render Author / Columnist Strip (`kanohost/author-strip` & `[kh_author_strip]`).
 */
function kh_news_render_author_strip( $atts = array() ) {
	$args = wp_parse_args(
		is_array( $atts ) ? $atts : array(),
		array(
			'title' => __( 'Meet Our Writers', 'kanohost-news-pro' ),
			'count' => 4,
		)
	);
	$count = min( 8, max( 1, absint( $args['count'] ) ) );

	$authors = get_users( array(
		'who'                 => 'authors',
		'has_published_posts' => array( 'post' ),
		'orderby'             => 'post_count',
		'order'               => 'DESC',
		'number'              => $count,
	) );
	if ( empty( $authors ) ) {
		return '<section class="kh-block-section kh-author-strip-section"><div class="kh-container"><div class="kh-empty-box kh-empty-box--center" role="status"><p>' . esc_html__( 'Writer profiles will appear here once authors have published articles.', 'kanohost-news-pro' ) . '</p></div></div></section>';
	}

	ob_start();
	?>
	<section class="kh-block-section kh-author-strip-section">
		<div class="kh-container">
			<?php if ( '' !== trim( (string) $args['title'] ) ) : ?>
				<h2 class="kh-section-title"><?php echo esc_html( (string) $args['title'] ); ?></h2>
			<?php endif; ?>
			<div class="kh-author-strip-grid">
				<?php foreach ( $authors as $author ) : ?>
					<?php
					$post_count = count_user_posts( $author->ID, 'post', true );
					$bio        = trim( (string) get_user_meta( $author->ID, 'description', true ) );
					?>
					<article class="kh-card kh-author-card">
						<div class="kh-author-card-avatar">
							<?php echo get_avatar( $author->ID, 72, '', $author->display_name, array( 'loading' => 'lazy' ) ); ?>
						</div>
						<h3 class="kh-author-card-name">
							<a href="<?php echo esc_url( get_author_posts_url( $author->ID ) ); ?>">
								<?php echo esc_html( $author->display_name ); ?>
							</a>
						</h3>
						<span class="kh-cat-text">
							<?php
							printf(
								/* translators: %s: number of published articles. */
								esc_html( _n( '%s Article', '%s Articles', $post_count, 'kanohost-news-pro' ) ),
								esc_html( number_format_i18n( $post_count ) )
							);
							?>
						</span>
						<?php if ( '' !== $bio ) : ?>
							<p class="kh-card-excerpt"><?php echo esc_html( wp_trim_words( $bio, 14, '...' ) ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'kh_author_strip', 'kh_news_render_author_strip' );

/**
 * Register the new dynamic Gutenberg blocks & patterns.
 */
function kh_news_register_extra_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	register_block_type(
		'kanohost/category-tabs',
		array(
			'api_version'     => 2,
			'editor_script'   => 'kh-news-block-editor',
			'render_callback' => 'kh_news_render_category_tabs',
			'attributes'      => array(
				'title'      => array( 'type' => 'string', 'default' => 'Browse by Topic' ),
				'categories' => array( 'type' => 'string', 'default' => '' ),
				'count'      => array( 'type' => 'number', 'default' => 3 ),
				'columns'    => array( 'type' => 'number', 'default' => 3 ),
			),
		)
	);

	register_block_type(
		'kanohost/author-strip',
		array(
			'api_version'     => 2,
			'editor_script'   => 'kh-news-block-editor',
			'render_callback' => 'kh_news_render_author_strip',
			'attributes'      => array(
				'title' => array( 'type' => 'string', 'default' => 'Meet Our Writers' ),
				'count' => array( 'type' => 'number', 'default' => 4 ),
			),
		)
	);

	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'kanohost-news/category-tabs',
			array(
				'title'       => __( 'Interactive Category Tabs', 'kanohost-news-pro' ),
				'description' => __( 'Filter latest stories by topic without reloading the page.', 'kanohost-news-pro' ),
				'categories'  => array( 'kanohost-news' ),
				'content'     => '<!-- wp:kanohost/category-tabs {"title":"Browse by Topic","count":3,"columns":3} /-->',
			)
		);

		register_block_pattern(
			'kanohost-news/author-strip',
			array(
				'title'       => __( 'Writers & Columnists Strip', 'kanohost-news-pro' ),
				'description' => __( 'Showcase top authors with avatars, article counts, and bios.', 'kanohost-news-pro' ),
				'categories'  => array( 'kanohost-news' ),
				'content'     => '<!-- wp:kanohost/author-strip {"title":"Meet Our Writers","count":4} /-->',
			)
		);
	}
}
add_action( 'init', 'kh_news_register_extra_blocks', 20 );
