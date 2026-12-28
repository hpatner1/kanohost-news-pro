<?php
/**
 * Magazine archive template (Modern Digital Newsstand).
 *
 * @package Kanohost News Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$search = isset( $_GET['magazine_search'] ) ? sanitize_text_field( wp_unslash( $_GET['magazine_search'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort   = isset( $_GET['magazine_sort'] ) ? sanitize_key( wp_unslash( $_GET['magazine_sort'] ) ) : 'newest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort   = in_array( $sort, array( 'newest', 'oldest' ), true ) ? $sort : 'newest';
$paged  = max( 1, absint( get_query_var( 'paged' ) ) );
$archive_args = array(
	'post_type'      => 'kh_magazine',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => ( 'oldest' === $sort ) ? 'ASC' : 'DESC',
);
if ( $search ) {
	$archive_args['s'] = $search;
}
$magazines = new WP_Query( $archive_args );
$total_issues = (int) $magazines->found_posts;
?>
<div class="kh-mag-showcase">
	<section class="kh-mag-hero kh-mag-hero--compact">
		<div class="kh-container">
			<span class="kh-mag-eyebrow-pill">
				<span class="kh-pulse-dot" aria-hidden="true"></span>
				<?php esc_html_e( 'Digital Issues', 'kanohost-news-pro' ); ?>
			</span>
			<h1 class="kh-mag-hero-title"><?php post_type_archive_title(); ?></h1>
			<p class="kh-mag-hero-desc"><?php esc_html_e( 'Browse and read every published issue. Open the PDF right in your browser or download a copy for offline reading.', 'kanohost-news-pro' ); ?></p>
			<?php if ( $total_issues > 0 ) : ?>
				<div class="kh-mag-hero-stats">
					<span class="kh-mag-stat">
						<strong><?php echo esc_html( number_format_i18n( $total_issues ) ); ?></strong>
						<?php echo esc_html( _n( 'Issue in Archive', 'Issues in Archive', $total_issues, 'kanohost-news-pro' ) ); ?>
					</span>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<div class="kh-container kh-mag-library">
		<div class="kh-mag-library-toolbar">
			<div class="kh-mag-toolbar-copy">
				<span class="kh-mag-toolbar-kicker"><?php esc_html_e( 'Digital editions', 'kanohost-news-pro' ); ?></span>
				<p><?php echo esc_html( sprintf( _n( '%s issue found', '%s issues found', $total_issues, 'kanohost-news-pro' ), number_format_i18n( $total_issues ) ) ); ?></p>
			</div>
			<form class="kh-mag-filter-form" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>" role="search">
				<label class="screen-reader-text" for="kh-magazine-search"><?php esc_html_e( 'Search magazines', 'kanohost-news-pro' ); ?></label>
				<input id="kh-magazine-search" type="search" name="magazine_search" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search issues…', 'kanohost-news-pro' ); ?>">
				<label class="screen-reader-text" for="kh-magazine-sort"><?php esc_html_e( 'Sort magazines', 'kanohost-news-pro' ); ?></label>
				<select id="kh-magazine-sort" name="magazine_sort">
					<option value="newest" <?php selected( $sort, 'newest' ); ?>><?php esc_html_e( 'Newest first', 'kanohost-news-pro' ); ?></option>
					<option value="oldest" <?php selected( $sort, 'oldest' ); ?>><?php esc_html_e( 'Oldest first', 'kanohost-news-pro' ); ?></option>
				</select>
				<button class="kh-mag-filter-submit" type="submit"><?php esc_html_e( 'Find issues', 'kanohost-news-pro' ); ?></button>
				<?php if ( $search || 'newest' !== $sort ) : ?><a class="kh-mag-filter-reset" href="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>"><?php esc_html_e( 'Clear', 'kanohost-news-pro' ); ?></a><?php endif; ?>
			</form>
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
									<div class="kh-mag-cover-placeholder" aria-hidden="true">
										<span><?php echo esc_html( get_the_title() ); ?></span>
									</div>
								<?php endif; ?>
								<span class="kh-mag-spine" aria-hidden="true"></span>
								<div class="kh-mag-cover-shine" aria-hidden="true"></div>
								<?php if ( $issue ) : ?>
									<span class="kh-mag-badge"><?php echo esc_html( $issue ); ?></span>
								<?php endif; ?>
								<span class="kh-mag-hover-pill" aria-hidden="true"><?php esc_html_e( 'Read Issue', 'kanohost-news-pro' ); ?> &rarr;</span>
							</div>
						</a>
						<div class="kh-mag-body">
							<h2 class="kh-mag-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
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
								<p class="kh-mag-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '…' ) ); ?></p>
							<?php endif; ?>
							<div class="kh-mag-actions">
								<a class="kh-mag-btn kh-mag-btn-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read Online', 'kanohost-news-pro' ); ?></a>
								<?php if ( $pdf_url ) : ?>
									<a class="kh-mag-btn kh-mag-btn-ghost" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" download>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
										<span><?php esc_html_e( 'PDF', 'kanohost-news-pro' ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="kh-pagination">
				<?php
				echo wp_kses_post( paginate_links( array(
					'total'     => $magazines->max_num_pages,
					'current'   => $paged,
					'mid_size'  => 2,
					'prev_text' => esc_html__( 'Previous', 'kanohost-news-pro' ),
					'next_text' => esc_html__( 'Next', 'kanohost-news-pro' ),
					'add_args'  => array_filter( array( 'magazine_search' => $search, 'magazine_sort' => ( 'newest' !== $sort ) ? $sort : '' ) ),
				) ) );
				?>
			</div>
		<?php else : ?>
			<div class="kh-empty-box kh-empty-box--center">
				<h2><?php echo esc_html( $search ? __( 'No matching issues', 'kanohost-news-pro' ) : __( 'No magazines yet', 'kanohost-news-pro' ) ); ?></h2>
				<p><?php echo esc_html( $search ? __( 'Try another title or clear your search to see the full collection.', 'kanohost-news-pro' ) : __( 'Published issues will appear here.', 'kanohost-news-pro' ) ); ?></p>
				<a class="kh-btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>"><?php esc_html_e( 'Clear filters', 'kanohost-news-pro' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php wp_reset_postdata(); ?>
<?php get_footer(); ?>
