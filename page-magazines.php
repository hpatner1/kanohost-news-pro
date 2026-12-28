<?php
/**
 * Template Name: Magazine Showcase
 *
 * Modern digital newsstand showcase for Kanohost News Pro.
 *
 * @package Kanohost News Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged       = max( 1, get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : absint( get_query_var( 'page' ) ) );
$search      = isset( $_GET['magazine_search'] ) ? sanitize_text_field( wp_unslash( $_GET['magazine_search'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort        = isset( $_GET['magazine_sort'] ) ? sanitize_key( wp_unslash( $_GET['magazine_sort'] ) ) : 'newest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort        = in_array( $sort, array( 'newest', 'oldest' ), true ) ? $sort : 'newest';
$count_obj   = wp_count_posts( 'kh_magazine' );
$total_count = isset( $count_obj->publish ) ? (int) $count_obj->publish : 0;

$latest_posts = ( 1 === $paged && 'newest' === $sort ) ? get_posts( array(
	'post_type'      => 'kh_magazine',
	'post_status'    => 'publish',
	'posts_per_page' => 1,
	'orderby'        => 'date',
	'order'          => ( 'oldest' === $sort ) ? 'ASC' : 'DESC',
	'no_found_rows'  => true,
	's'              => $search,
) ) : array();
$latest = ! empty( $latest_posts ) ? $latest_posts[0] : null;

$query_args = array(
	'post_type'      => 'kh_magazine',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => ( 'oldest' === $sort ) ? 'ASC' : 'DESC',
);
if ( $search ) {
	$query_args['s'] = $search;
}
if ( $latest ) {
	$query_args['post__not_in'] = array( (int) $latest->ID );
}
$magazines = new WP_Query( $query_args );
$library_count = (int) $magazines->found_posts + ( $latest ? 1 : 0 );
?>
<div class="kh-mag-showcase">
	<section class="kh-mag-hero">
		<div class="kh-container">
			<span class="kh-mag-eyebrow-pill">
				<span class="kh-pulse-dot" aria-hidden="true"></span>
				<?php esc_html_e( 'Digital Newsstand', 'kanohost-news-pro' ); ?>
			</span>
		<h1 class="kh-mag-hero-title"><?php esc_html_e( 'The Magazine Library', 'kanohost-news-pro' ); ?></h1>
			<p class="kh-mag-hero-desc"><?php esc_html_e( 'Explore our full library of digital magazines — crisp PDF editions ready to read in your browser or save offline.', 'kanohost-news-pro' ); ?></p>
			<?php if ( $total_count > 0 ) : ?>
				<div class="kh-mag-hero-stats">
					<span class="kh-mag-stat">
						<strong><?php echo esc_html( number_format_i18n( $total_count ) ); ?></strong>
						<?php echo esc_html( _n( 'Published Issue', 'Published Issues', $total_count, 'kanohost-news-pro' ) ); ?>
					</span>
					<span class="kh-mag-stat">
						<strong>PDF</strong>
						<?php esc_html_e( 'Browser & Offline Ready', 'kanohost-news-pro' ); ?>
					</span>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $latest ) :
		$latest_id = $latest->ID;
		$pdf_url   = kh_magazine_pdf_url( $latest_id );
		$issue     = kh_magazine_meta( $latest_id, 'issue' );
		$pub       = kh_magazine_meta( $latest_id, 'pub_date' );
		$pub_ts    = $pub ? strtotime( $pub ) : false;
		$pages     = kh_magazine_meta( $latest_id, 'pages' );
	?>
		<section class="kh-container kh-mag-featured">
			<div class="kh-mag-featured-card">
				<a href="<?php echo esc_url( get_permalink( $latest_id ) ); ?>" class="kh-mag-featured-cover">
					<?php if ( has_post_thumbnail( $latest_id ) ) : ?>
						<?php echo get_the_post_thumbnail( $latest_id, 'kh-hero', array( 'class' => 'kh-mag-featured-img', 'loading' => 'eager' ) ); ?>
					<?php else : ?>
						<div class="kh-mag-cover-placeholder kh-mag-cover-placeholder--lg" aria-hidden="true"><span><?php echo esc_html( get_the_title( $latest_id ) ); ?></span></div>
					<?php endif; ?>
					<span class="kh-mag-spine" aria-hidden="true"></span>
					<span class="kh-mag-cover-shine" aria-hidden="true"></span>
				</a>
				<div class="kh-mag-featured-info">
					<div class="kh-mag-tag-row">
						<span class="kh-mag-badge kh-mag-badge-inline"><?php esc_html_e( 'Latest Issue', 'kanohost-news-pro' ); ?></span>
						<?php if ( $issue ) : ?>
							<span class="kh-mag-issue-pill"><?php echo esc_html( $issue ); ?></span>
						<?php endif; ?>
						<?php if ( $pdf_url ) : ?>
							<span class="kh-mag-issue-pill kh-mag-pill-soft">PDF</span>
						<?php endif; ?>
					</div>
					<h2 class="kh-mag-featured-title">
						<a href="<?php echo esc_url( get_permalink( $latest_id ) ); ?>"><?php echo esc_html( get_the_title( $latest_id ) ); ?></a>
					</h2>
					<div class="kh-mag-single-meta">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
						<?php if ( $pub_ts ) : ?>
							<span><?php echo esc_html( date_i18n( get_option( 'date_format' ), $pub_ts ) ); ?></span>
						<?php else : ?>
							<span><?php echo esc_html( get_the_date( '', $latest_id ) ); ?></span>
						<?php endif; ?>
						<?php if ( $pages ) : ?>
							<span class="kh-mag-dot">&bull;</span>
							<span><?php echo esc_html( sprintf( _n( '%d page', '%d pages', (int) $pages, 'kanohost-news-pro' ), (int) $pages ) ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( has_excerpt( $latest_id ) ) : ?>
						<p class="kh-mag-single-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $latest_id ), 32, '…' ) ); ?></p>
					<?php endif; ?>
					<div class="kh-mag-actions">
			<a class="kh-mag-btn kh-mag-btn-primary" href="<?php echo esc_url( get_permalink( $latest_id ) ); ?>">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
							<span><?php esc_html_e( 'Read Issue', 'kanohost-news-pro' ); ?></span>
						</a>
						<?php if ( $pdf_url ) : ?>
							<a class="kh-mag-btn kh-mag-btn-ghost" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" download>
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
								<span><?php esc_html_e( 'Download PDF', 'kanohost-news-pro' ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="kh-container kh-mag-library">
		<div class="kh-mag-library-toolbar">
			<div class="kh-mag-toolbar-copy">
				<span class="kh-mag-toolbar-kicker"><?php esc_html_e( 'Browse the collection', 'kanohost-news-pro' ); ?></span>
				<p><?php echo esc_html( sprintf( _n( '%s issue found', '%s issues found', $library_count, 'kanohost-news-pro' ), number_format_i18n( $library_count ) ) ); ?></p>
			</div>
			<form class="kh-mag-filter-form" method="get" action="<?php echo esc_url( get_permalink() ); ?>" role="search">
				<label class="screen-reader-text" for="kh-magazine-search"><?php esc_html_e( 'Search magazines', 'kanohost-news-pro' ); ?></label>
				<input id="kh-magazine-search" type="search" name="magazine_search" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search issues…', 'kanohost-news-pro' ); ?>">
				<label class="screen-reader-text" for="kh-magazine-sort"><?php esc_html_e( 'Sort magazines', 'kanohost-news-pro' ); ?></label>
				<select id="kh-magazine-sort" name="magazine_sort">
					<option value="newest" <?php selected( $sort, 'newest' ); ?>><?php esc_html_e( 'Newest first', 'kanohost-news-pro' ); ?></option>
					<option value="oldest" <?php selected( $sort, 'oldest' ); ?>><?php esc_html_e( 'Oldest first', 'kanohost-news-pro' ); ?></option>
				</select>
				<button class="kh-mag-filter-submit" type="submit"><?php esc_html_e( 'Find issues', 'kanohost-news-pro' ); ?></button>
				<?php if ( $search || 'newest' !== $sort ) : ?><a class="kh-mag-filter-reset" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Clear', 'kanohost-news-pro' ); ?></a><?php endif; ?>
			</form>
		</div>
		<div class="kh-mag-section-head">
			<h2 class="kh-section-title"><?php echo esc_html( $latest ? __( 'Previous Issues', 'kanohost-news-pro' ) : __( 'All Issues', 'kanohost-news-pro' ) ); ?></h2>
			<a class="kh-block-more" href="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>">
				<?php esc_html_e( 'Full Archive', 'kanohost-news-pro' ); ?> &rarr;
			</a>
		</div>

		<?php if ( $magazines->have_posts() ) : ?>
			<div class="kh-mag-grid">
				<?php while ( $magazines->have_posts() ) : $magazines->the_post();
					$pdf_url = kh_magazine_pdf_url( get_the_ID() );
					$issue   = kh_magazine_meta( get_the_ID(), 'issue' );
					$pub     = kh_magazine_meta( get_the_ID(), 'pub_date' );
					$pub_ts  = $pub ? strtotime( $pub ) : false;
					$pages   = kh_magazine_meta( get_the_ID(), 'pages' );
				?>
					<article class="kh-mag-card">
						<a href="<?php the_permalink(); ?>" class="kh-mag-cover-link">
							<div class="kh-mag-cover">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'kh-card', array( 'class' => 'kh-mag-cover-img', 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<div class="kh-mag-cover-placeholder" aria-hidden="true"><span><?php echo esc_html( get_the_title() ); ?></span></div>
								<?php endif; ?>
								<span class="kh-mag-spine" aria-hidden="true"></span>
								<div class="kh-mag-cover-shine" aria-hidden="true"></div>
								<?php if ( $issue ) : ?><span class="kh-mag-badge"><?php echo esc_html( $issue ); ?></span><?php endif; ?>
								<span class="kh-mag-hover-pill" aria-hidden="true"><?php esc_html_e( 'Read Issue', 'kanohost-news-pro' ); ?> &rarr;</span>
							</div>
						</a>
						<div class="kh-mag-body">
							<h3 class="kh-mag-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
							<div class="kh-mag-meta">
								<?php if ( $pub_ts ) : ?>
									<time datetime="<?php echo esc_attr( $pub ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), $pub_ts ) ); ?></time>
								<?php else : ?>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<?php endif; ?>
								<?php if ( $pages ) : ?>
									<span class="kh-mag-dot">&bull;</span>
									<span><?php echo esc_html( sprintf( _n( '%d page', '%d pages', (int) $pages, 'kanohost-news-pro' ), (int) $pages ) ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( has_excerpt() ) : ?>
								<p class="kh-mag-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15, '…' ) ); ?></p>
							<?php endif; ?>
							<div class="kh-mag-actions">
								<a class="kh-mag-btn kh-mag-btn-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read', 'kanohost-news-pro' ); ?></a>
								<?php if ( $pdf_url ) : ?>
									<a class="kh-mag-btn kh-mag-btn-ghost" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" download>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
										<span><?php esc_html_e( 'PDF', 'kanohost-news-pro' ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>

			<?php if ( $magazines->max_num_pages > 1 ) : ?>
				<div class="kh-pagination">
					<?php
					echo wp_kses_post( paginate_links( array(
						'total'     => $magazines->max_num_pages,
						'current'   => $paged,
						'mid_size'  => 2,
						'add_args'  => array_filter( array( 'magazine_search' => $search, 'magazine_sort' => ( 'newest' !== $sort ) ? $sort : '' ) ),
						'prev_text' => esc_html__( '« Previous', 'kanohost-news-pro' ),
						'next_text' => esc_html__( 'Next »', 'kanohost-news-pro' ),
					) ) );
					?>
				</div>
			<?php endif; ?>
		<?php elseif ( $latest ) : ?>
			<div class="kh-mag-library-note" role="status">
				<strong><?php esc_html_e( 'You have reached the end of this search.', 'kanohost-news-pro' ); ?></strong>
				<span><?php esc_html_e( 'The matching issue is highlighted above.', 'kanohost-news-pro' ); ?></span>
			</div>
		<?php else : ?>
			<div class="kh-empty-box kh-empty-box--center">
				<h2><?php echo esc_html( $search ? __( 'No matching issues', 'kanohost-news-pro' ) : __( 'No magazines yet', 'kanohost-news-pro' ) ); ?></h2>
				<p><?php echo esc_html( $search ? __( 'Try another title or clear your search to see the full collection.', 'kanohost-news-pro' ) : __( 'Published issues will appear here.', 'kanohost-news-pro' ) ); ?></p>
				<a class="kh-btn-primary" href="<?php echo esc_url( $search ? get_permalink() : home_url( '/' ) ); ?>"><?php echo esc_html( $search ? __( 'Clear search', 'kanohost-news-pro' ) : __( 'Back to Home', 'kanohost-news-pro' ) ); ?></a>
			</div>
		<?php endif; ?>
	</section>
</div>
<?php get_footer(); ?>
