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

global $wp_query;
$total_issues = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;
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
		<?php if ( have_posts() ) : ?>
			<div class="kh-mag-grid">
				<?php while ( have_posts() ) : the_post();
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
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => esc_html__( '« Previous', 'kanohost-news-pro' ),
					'next_text' => esc_html__( 'Next »', 'kanohost-news-pro' ),
				) );
				?>
			</div>
		<?php else : ?>
			<div class="kh-empty-box kh-empty-box--center">
				<h2><?php esc_html_e( 'No magazines yet', 'kanohost-news-pro' ); ?></h2>
				<p><?php esc_html_e( 'Published issues will appear here.', 'kanohost-news-pro' ); ?></p>
				<a class="kh-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'kanohost-news-pro' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php get_footer(); ?>
