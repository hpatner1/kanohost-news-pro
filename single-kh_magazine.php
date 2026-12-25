<?php
/**
 * Single magazine template (Modern Editorial PDF Reader).
 *
 * @package Kanohost News Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

the_post();

$current_id = get_the_ID();
$pdf_url    = kh_magazine_pdf_url( $current_id );
$issue      = kh_magazine_meta( $current_id, 'issue' );
$pub        = kh_magazine_meta( $current_id, 'pub_date' );
$pub_ts     = $pub ? strtotime( $pub ) : false;
$pages      = kh_magazine_meta( $current_id, 'pages' );
$content    = (string) get_post_field( 'post_content', $current_id );

$more_issues = new WP_Query( array(
	'post_type'           => 'kh_magazine',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $current_id ),
	'ignore_sticky_posts' => 1,
	'no_found_rows'       => true,
) );
?>
<div class="kh-container kh-page-wrap">
	<nav class="kh-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kanohost-news-pro' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kanohost-news-pro' ); ?></a>
		<span>&rsaquo;</span>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>"><?php esc_html_e( 'Magazines', 'kanohost-news-pro' ); ?></a>
		<span>&rsaquo;</span>
		<span><?php echo esc_html( get_the_title() ); ?></span>
	</nav>

	<article class="kh-mag-single">
		<div class="kh-mag-single-hero">
			<div class="kh-mag-single-cover">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'kh-hero', array( 'class' => 'kh-mag-single-cover-img', 'loading' => 'eager' ) ); ?>
				<?php else : ?>
					<div class="kh-mag-cover-placeholder kh-mag-cover-placeholder--lg" aria-hidden="true"><span><?php echo esc_html( get_the_title() ); ?></span></div>
				<?php endif; ?>
				<span class="kh-mag-spine" aria-hidden="true"></span>
			</div>

			<div class="kh-mag-single-info">
				<div class="kh-mag-tag-row">
					<span class="kh-mag-eyebrow"><?php esc_html_e( 'Magazine Issue', 'kanohost-news-pro' ); ?></span>
					<?php if ( $issue ) : ?>
						<span class="kh-mag-issue-pill"><?php echo esc_html( $issue ); ?></span>
					<?php endif; ?>
					<?php if ( $pdf_url ) : ?>
						<span class="kh-mag-issue-pill kh-mag-pill-soft"><?php esc_html_e( 'PDF Ready', 'kanohost-news-pro' ); ?></span>
					<?php endif; ?>
				</div>

				<h1 class="kh-mag-single-title"><?php echo esc_html( get_the_title() ); ?></h1>

				<div class="kh-mag-single-meta">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
					<?php if ( $pub_ts ) : ?>
						<span><?php echo esc_html( date_i18n( get_option( 'date_format' ), $pub_ts ) ); ?></span>
					<?php else : ?>
						<span><?php echo esc_html( get_the_date() ); ?></span>
					<?php endif; ?>
					<?php if ( $pages ) : ?>
						<span class="kh-mag-dot">&bull;</span>
						<span><?php echo esc_html( sprintf( _n( '%d page', '%d pages', (int) $pages, 'kanohost-news-pro' ), (int) $pages ) ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( has_excerpt() ) : ?>
					<p class="kh-mag-single-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="kh-mag-actions kh-mag-actions--single">
					<?php if ( $pdf_url ) : ?>
						<a class="kh-mag-btn kh-mag-btn-primary" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
							<span><?php esc_html_e( 'Open PDF', 'kanohost-news-pro' ); ?></span>
						</a>
						<a class="kh-mag-btn kh-mag-btn-ghost" href="<?php echo esc_url( $pdf_url ); ?>" download>
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
							<span><?php esc_html_e( 'Download PDF', 'kanohost-news-pro' ); ?></span>
						</a>
					<?php endif; ?>
					<button
						id="kh-copy-link"
						type="button"
						class="kh-mag-btn kh-mag-btn-ghost"
						data-url="<?php echo esc_url( get_permalink() ); ?>"
						data-label-copied="<?php esc_attr_e( 'Link copied!', 'kanohost-news-pro' ); ?>"
					>
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
						<span><?php esc_html_e( 'Copy Link', 'kanohost-news-pro' ); ?></span>
					</button>
				</div>

				<?php if ( '' !== trim( $content ) ) : ?>
					<div class="kh-mag-single-content kh-mag-flipbook-wrap">
						<?php echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $pdf_url ) : ?>
			<div class="kh-mag-viewer">
				<div class="kh-mag-viewer-bar">
					<div class="kh-mag-viewer-title">
						<span class="kh-mag-viewer-dot" aria-hidden="true"></span>
						<span><?php echo esc_html( basename( $pdf_url ) ); ?></span>
					</div>
					<div class="kh-mag-viewer-actions">
						<a class="kh-mag-viewer-link" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Open Fullscreen', 'kanohost-news-pro' ); ?> &nearr;
						</a>
					</div>
				</div>
				<iframe src="<?php echo esc_url( $pdf_url ); ?>#view=FitH" class="kh-mag-iframe" title="<?php echo esc_attr( get_the_title() ); ?>"></iframe>
			</div>
		<?php else : ?>
			<div class="kh-empty-box kh-empty-box--center">
				<h2><?php esc_html_e( 'No PDF attached', 'kanohost-news-pro' ); ?></h2>
				<p><?php esc_html_e( 'This issue does not have a PDF attached yet.', 'kanohost-news-pro' ); ?></p>
			</div>
		<?php endif; ?>
	</article>

	<?php if ( $more_issues->have_posts() ) : ?>
		<section class="kh-mag-more-section">
			<div class="kh-mag-section-head">
				<h2 class="kh-section-title"><?php esc_html_e( 'More Issues', 'kanohost-news-pro' ); ?></h2>
				<a class="kh-block-more" href="<?php echo esc_url( get_post_type_archive_link( 'kh_magazine' ) ); ?>">
					<?php esc_html_e( 'View All', 'kanohost-news-pro' ); ?> &rarr;
				</a>
			</div>
			<div class="kh-mag-grid kh-mag-grid--3">
				<?php while ( $more_issues->have_posts() ) : $more_issues->the_post();
					$m_issue = kh_magazine_meta( get_the_ID(), 'issue' );
					$m_pages = kh_magazine_meta( get_the_ID(), 'pages' );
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
								<?php if ( $m_issue ) : ?><span class="kh-mag-badge"><?php echo esc_html( $m_issue ); ?></span><?php endif; ?>
								<span class="kh-mag-hover-pill" aria-hidden="true"><?php esc_html_e( 'Read Issue', 'kanohost-news-pro' ); ?> &rarr;</span>
							</div>
						</a>
						<div class="kh-mag-body">
							<h3 class="kh-mag-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
							<div class="kh-mag-meta">
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<?php if ( $m_pages ) : ?>
									<span class="kh-mag-dot">&bull;</span>
									<span><?php echo esc_html( sprintf( _n( '%d page', '%d pages', (int) $m_pages, 'kanohost-news-pro' ), (int) $m_pages ) ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
