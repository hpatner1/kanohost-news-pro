<?php
/**
 * Kanohost News Pro — Custom WordPress Widgets
 *
 * Registers 4 lightweight, modern editorial widgets:
 * 1. Trending / Latest Posts (ranked list or thumbnail stack)
 * 2. Category Topics (modern pill chips with optional counts)
 * 3. Social Links (crisp SVG brand icons synced with theme settings)
 * 4. Newsletter Signup (compact sidebar / footer card)
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Render the optional, widget-managed mobile drawer region. */
function kh_news_render_mobile_drawer_widgets() {
	if ( ! kh_news_get_option( 'mobile_drawer_show_widgets', 1 ) || ! is_active_sidebar( 'sidebar-mobile' ) ) {
		return;
	}
	$title = trim( (string) kh_news_get_option( 'mobile_drawer_widgets_title', '' ) );
	?>
	<div class="kh-drawer-section kh-drawer-widgets">
		<?php if ( '' !== $title ) : ?><h4 class="kh-drawer-title"><?php echo esc_html( $title ); ?></h4><?php endif; ?>
		<?php dynamic_sidebar( 'sidebar-mobile' ); ?>
	</div>
	<?php
}

/**
 * 1. Kanohost: Posts Widget (Ranked or Thumbnail List)
 */
class KH_News_Widget_Posts extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_posts',
			__( 'Kanohost: News Posts', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display latest, most commented, or category-filtered posts as a ranked or thumbnail list.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title    = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Trending Now', 'kanohost-news-pro' );
		$count    = ! empty( $instance['count'] ) ? min( 12, max( 1, absint( $instance['count'] ) ) ) : 5;
		$style    = ( isset( $instance['style'] ) && 'thumbs' === $instance['style'] ) ? 'thumbs' : 'ranked';
		$orderby  = ( isset( $instance['orderby'] ) && in_array( $instance['orderby'], array( 'date', 'comment_count', 'modified' ), true ) ) ? $instance['orderby'] : 'date';
		$category = ! empty( $instance['category'] ) ? absint( $instance['category'] ) : 0;

		$q_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'orderby'             => $orderby,
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
		);
		if ( $category > 0 ) {
			$q_args['cat'] = $category;
		}
		$query = new WP_Query( $q_args );
		if ( ! $query->have_posts() ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( 'thumbs' === $style ) {
			echo '<div class="kh-side-list kh-widget-thumbs">';
			while ( $query->have_posts() ) {
				$query->the_post();
				?>
				<article class="kh-side-card kh-widget-thumb-card">
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="kh-side-thumb" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'kh-thumb', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<div class="kh-img-placeholder" aria-hidden="true"></div>
						<?php endif; ?>
					</a>
					<div>
						<h4 class="kh-side-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h4>
						<time class="kh-meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</div>
				</article>
				<?php
			}
			echo '</div>';
		} else {
			echo '<ol class="kh-ranked-list">';
			while ( $query->have_posts() ) {
				$query->the_post();
				?>
				<li class="kh-ranked-item">
					<div>
						<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
						<div class="kh-meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						</div>
					</div>
				</li>
				<?php
			}
			echo '</ol>';
		}

		wp_reset_postdata();
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title    = isset( $instance['title'] ) ? $instance['title'] : __( 'Trending Now', 'kanohost-news-pro' );
		$count    = isset( $instance['count'] ) ? absint( $instance['count'] ) : 5;
		$style    = isset( $instance['style'] ) ? $instance['style'] : 'ranked';
		$orderby  = isset( $instance['orderby'] ) ? $instance['orderby'] : 'date';
		$category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'style' ) ); ?>"><?php esc_html_e( 'Display Style:', 'kanohost-news-pro' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'style' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'style' ) ); ?>">
				<option value="ranked" <?php selected( $style, 'ranked' ); ?>><?php esc_html_e( 'Numbered Ranked List', 'kanohost-news-pro' ); ?></option>
				<option value="thumbs" <?php selected( $style, 'thumbs' ); ?>><?php esc_html_e( 'Thumbnail Cards', 'kanohost-news-pro' ); ?></option>
			</select></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>"><?php esc_html_e( 'Sort By:', 'kanohost-news-pro' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>">
				<option value="date" <?php selected( $orderby, 'date' ); ?>><?php esc_html_e( 'Latest', 'kanohost-news-pro' ); ?></option>
				<option value="comment_count" <?php selected( $orderby, 'comment_count' ); ?>><?php esc_html_e( 'Most Commented', 'kanohost-news-pro' ); ?></option>
				<option value="modified" <?php selected( $orderby, 'modified' ); ?>><?php esc_html_e( 'Recently Updated', 'kanohost-news-pro' ); ?></option>
			</select></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"><?php esc_html_e( 'Number of Posts:', 'kanohost-news-pro' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" type="number" min="1" max="12" value="<?php echo esc_attr( (string) $count ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>"><?php esc_html_e( 'Category:', 'kanohost-news-pro' ); ?></label>
			<?php
			wp_dropdown_categories( array(
				'show_option_all' => __( 'All Categories', 'kanohost-news-pro' ),
				'name'            => $this->get_field_name( 'category' ),
				'id'              => $this->get_field_id( 'category' ),
				'selected'        => $category,
				'class'           => 'widefat',
				'hide_empty'      => false,
			) );
			?></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'    => sanitize_text_field( $new_instance['title'] ?? '' ),
			'style'    => ( isset( $new_instance['style'] ) && 'thumbs' === $new_instance['style'] ) ? 'thumbs' : 'ranked',
			'orderby'  => ( isset( $new_instance['orderby'] ) && in_array( $new_instance['orderby'], array( 'date', 'comment_count', 'modified' ), true ) ) ? $new_instance['orderby'] : 'date',
			'count'    => min( 12, max( 1, absint( $new_instance['count'] ?? 5 ) ) ),
			'category' => absint( $new_instance['category'] ?? 0 ),
		);
	}
}

/**
 * 2. Kanohost: Category Pills Widget
 */
class KH_News_Widget_Categories extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_categories',
			__( 'Kanohost: Topic Pills', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display top categories as modern rounded pill chips.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title      = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Topics', 'kanohost-news-pro' );
		$limit      = ! empty( $instance['limit'] ) ? min( 24, max( 2, absint( $instance['limit'] ) ) ) : 10;
		$show_count = ! empty( $instance['show_count'] );

		$cats = get_categories( array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => $limit,
			'hide_empty' => true,
		) );
		if ( empty( $cats ) ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '<div class="kh-cat-chips">';
		foreach ( $cats as $cat ) {
			echo '<a class="kh-cat-chip" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">';
			echo esc_html( $cat->name );
			if ( $show_count ) {
				echo ' <span class="kh-chip-count">' . esc_html( number_format_i18n( $cat->count ) ) . '</span>';
			}
			echo '</a>';
		}
		echo '</div>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title      = isset( $instance['title'] ) ? $instance['title'] : __( 'Topics', 'kanohost-news-pro' );
		$limit      = isset( $instance['limit'] ) ? absint( $instance['limit'] ) : 10;
		$show_count = ! empty( $instance['show_count'] );
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>"><?php esc_html_e( 'Max Topics:', 'kanohost-news-pro' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'limit' ) ); ?>" type="number" min="2" max="24" value="<?php echo esc_attr( (string) $limit ); ?>"></p>
		<p><label><input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'show_count' ) ); ?>" value="1" <?php checked( $show_count ); ?>> <?php esc_html_e( 'Show post counts', 'kanohost-news-pro' ); ?></label></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'      => sanitize_text_field( $new_instance['title'] ?? '' ),
			'limit'      => min( 24, max( 2, absint( $new_instance['limit'] ?? 10 ) ) ),
			'show_count' => ! empty( $new_instance['show_count'] ) ? 1 : 0,
		);
	}
}

/**
 * 3. Kanohost: Social Links Widget
 */
class KH_News_Widget_Social extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_social',
			__( 'Kanohost: Social Links', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display SVG social icon buttons configured in Appearance → Kanohost Settings.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$links = kh_news_get_social_links();
		if ( empty( $links ) ) {
			return;
		}
		$title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Follow Us', 'kanohost-news-pro' );
		$desc  = ! empty( $instance['description'] ) ? $instance['description'] : '';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $desc ) {
			echo '<p class="kh-meta" style="margin:0 0 12px;">' . esc_html( $desc ) . '</p>';
		}
		kh_news_render_social_links( 'kh-widget-social' );
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : __( 'Follow Us', 'kanohost-news-pro' );
		$desc  = isset( $instance['description'] ) ? $instance['description'] : '';
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"><?php esc_html_e( 'Short Description:', 'kanohost-news-pro' ); ?></label>
			<textarea class="widefat" rows="2" id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>"><?php echo esc_textarea( $desc ); ?></textarea></p>
		<p class="description"><?php esc_html_e( 'Set URLs under Appearance → Kanohost Settings → Header.', 'kanohost-news-pro' ); ?></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'       => sanitize_text_field( $new_instance['title'] ?? '' ),
			'description' => sanitize_text_field( $new_instance['description'] ?? '' ),
		);
	}
}

/**
 * 4. Kanohost: Newsletter Signup Widget
 */
class KH_News_Widget_Newsletter extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_newsletter',
			__( 'Kanohost: Newsletter Box', 'kanohost-news-pro' ),
			array( 'description' => __( 'Compact daily briefing signup card for sidebars and footer columns.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title       = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Daily Briefing', 'kanohost-news-pro' );
		$description = ! empty( $instance['description'] ) ? $instance['description'] : __( 'Get top headlines straight to your inbox.', 'kanohost-news-pro' );
		$button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : __( 'Subscribe', 'kanohost-news-pro' );
		$action_url  = ! empty( $instance['action_url'] ) ? $instance['action_url'] : '#';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
		<div class="kh-widget-newsletter">
			<p class="kh-meta" style="margin:0 0 12px;"><?php echo esc_html( $description ); ?></p>
			<form class="kh-widget-nl-form" method="post" action="<?php echo esc_url( $action_url ); ?>">
				<input type="email" name="email" class="kh-search-input" placeholder="<?php esc_attr_e( 'you@example.com', 'kanohost-news-pro' ); ?>" required>
				<button type="submit" class="kh-btn-primary" style="width:100%;margin-top:8px;"><?php echo esc_html( $button_text ); ?></button>
			</form>
		</div>
		<?php
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title       = isset( $instance['title'] ) ? $instance['title'] : __( 'Daily Briefing', 'kanohost-news-pro' );
		$description = isset( $instance['description'] ) ? $instance['description'] : __( 'Get top headlines straight to your inbox.', 'kanohost-news-pro' );
		$button_text = isset( $instance['button_text'] ) ? $instance['button_text'] : __( 'Subscribe', 'kanohost-news-pro' );
		$action_url  = isset( $instance['action_url'] ) ? $instance['action_url'] : '#';
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"><?php esc_html_e( 'Description:', 'kanohost-news-pro' ); ?></label>
			<textarea class="widefat" rows="2" id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>"><?php esc_html_e( 'Button Label:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button_text' ) ); ?>" type="text" value="<?php echo esc_attr( $button_text ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>"><?php esc_html_e( 'Form Action URL:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'action_url' ) ); ?>" type="url" value="<?php echo esc_attr( $action_url ); ?>"></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'       => sanitize_text_field( $new_instance['title'] ?? '' ),
			'description' => sanitize_text_field( $new_instance['description'] ?? '' ),
			'button_text' => sanitize_text_field( $new_instance['button_text'] ?? 'Subscribe' ),
			'action_url'  => esc_url_raw( $new_instance['action_url'] ?? '#' ),
		);
	}
}

/**
 * 5. Kanohost: Tag Chips Widget
 */
class KH_News_Widget_Tags extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_tags',
			__( 'Kanohost: Topic Chips', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display popular tags as modern clickable chip buttons.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title      = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Popular Topics', 'kanohost-news-pro' );
		$limit      = ! empty( $instance['limit'] ) ? min( 30, max( 2, absint( $instance['limit'] ) ) ) : 12;
		$show_count = ! empty( $instance['show_count'] );

		$tags = get_tags( array(
			'orderby' => 'count',
			'order'   => 'DESC',
			'number'  => $limit,
			'hide_empty' => true,
		) );
		if ( empty( $tags ) ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '<div class="kh-tag-cloud">';
		foreach ( $tags as $tag ) {
			echo '<a class="kh-tag-chip" href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">';
			echo esc_html( $tag->name );
			if ( $show_count ) {
				echo ' <span class="kh-chip-count">' . esc_html( number_format_i18n( $tag->count ) ) . '</span>';
			}
			echo '</a>';
		}
		echo '</div>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title      = isset( $instance['title'] ) ? $instance['title'] : __( 'Popular Topics', 'kanohost-news-pro' );
		$limit      = isset( $instance['limit'] ) ? absint( $instance['limit'] ) : 12;
		$show_count = ! empty( $instance['show_count'] );
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>"><?php esc_html_e( 'Max Tags:', 'kanohost-news-pro' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'limit' ) ); ?>" type="number" min="2" max="30" value="<?php echo esc_attr( (string) $limit ); ?>"></p>
		<p><label><input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'show_count' ) ); ?>" value="1" <?php checked( $show_count ); ?>> <?php esc_html_e( 'Show tag counts', 'kanohost-news-pro' ); ?></label></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'      => sanitize_text_field( $new_instance['title'] ?? '' ),
			'limit'      => min( 30, max( 2, absint( $new_instance['limit'] ?? 12 ) ) ),
			'show_count' => ! empty( $new_instance['show_count'] ) ? 1 : 0,
		);
	}
}

/**
 * 6. Kanohost: Advertisement HTML Widget
 */
class KH_News_Widget_Ad extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_ad',
			__( 'Kanohost: Advertisement', 'kanohost-news-pro' ),
			array( 'description' => __( 'Embed a custom HTML banner or ad code in any widget area.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : '';
		$html  = isset( $instance['html'] ) ? $instance['html'] : '';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( '' !== trim( (string) $html ) ) {
			echo '<div class="kh-widget-ad">' . wp_kses_post( (string) $html ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		$html  = isset( $instance['html'] ) ? $instance['html'] : '';
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title (optional):', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'html' ) ); ?>"><?php esc_html_e( 'Ad / HTML Code:', 'kanohost-news-pro' ); ?></label>
			<textarea class="widefat code" rows="6" id="<?php echo esc_attr( $this->get_field_id( 'html' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'html' ) ); ?>"><?php echo esc_textarea( $html ); ?></textarea></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
			'html'  => wp_kses_post( $new_instance['html'] ?? '' ),
		);
	}
}

/**
 * 7. Kanohost: Author Card Widget
 */
class KH_News_Widget_Author extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_author',
			__( 'Kanohost: Author Card', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display a clean author bio card with avatar and social-free profile link.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title        = ! empty( $instance['title'] ) ? $instance['title'] : __( 'About the Author', 'kanohost-news-pro' );
		$show_avatar  = ! empty( $instance['show_avatar'] );
		$show_bio     = ! empty( $instance['show_bio'] );
		$description  = ! empty( $instance['description'] ) ? $instance['description'] : '';

		$user_id    = get_the_author_meta( 'ID' );
		$author     = get_userdata( $user_id );
		if ( ! $author ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
		<div class="kh-widget-author">
			<?php if ( $show_avatar ) : ?>
				<?php echo get_avatar( $user_id, 96 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<h4 class="kh-side-title">
				<a href="<?php echo esc_url( get_author_posts_url( $user_id ) ); ?>"><?php echo esc_html( $author->display_name ); ?></a>
			</h4>
			<?php if ( $show_bio ) : ?>
				<?php
				$bio = $description ? $description : get_the_author_meta( 'description', $user_id );
				if ( '' !== trim( (string) $bio ) ) {
					echo '<p class="kh-author-bio">' . esc_html( wp_strip_all_tags( (string) $bio ) ) . '</p>';
				}
				?>
			<?php endif; ?>
			<a class="kh-btn-ghost kh-btn-sm" href="<?php echo esc_url( get_author_posts_url( $user_id ) ); ?>">
				<?php esc_html_e( 'View profile', 'kanohost-news-pro' ); ?> &rarr;
			</a>
		</div>
		<?php
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title       = isset( $instance['title'] ) ? $instance['title'] : __( 'About the Author', 'kanohost-news-pro' );
		$show_avatar = ! empty( $instance['show_avatar'] );
		$show_bio    = ! empty( $instance['show_bio'] );
		$description = isset( $instance['description'] ) ? $instance['description'] : '';
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label><input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'show_avatar' ) ); ?>" value="1" <?php checked( $show_avatar ); ?>> <?php esc_html_e( 'Show author avatar', 'kanohost-news-pro' ); ?></label></p>
		<p><label><input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'show_bio' ) ); ?>" value="1" <?php checked( $show_bio ); ?>> <?php esc_html_e( 'Show bio / custom description', 'kanohost-news-pro' ); ?></label></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"><?php esc_html_e( 'Custom Description (optional):', 'kanohost-news-pro' ); ?></label>
			<textarea class="widefat" rows="3" id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'       => sanitize_text_field( $new_instance['title'] ?? '' ),
			'show_avatar' => ! empty( $new_instance['show_avatar'] ) ? 1 : 0,
			'show_bio'    => ! empty( $new_instance['show_bio'] ) ? 1 : 0,
			'description' => sanitize_textarea_field( $new_instance['description'] ?? '' ),
		);
	}
}

/**
 * 8. Kanohost: Breaking News Widget
 */
class KH_News_Widget_Breaking extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_breaking',
			__( 'Kanohost: Breaking Headlines', 'kanohost-news-pro' ),
			array( 'description' => __( 'A compact pulsing list of the latest headlines, optionally filtered by category.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title    = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Breaking News', 'kanohost-news-pro' );
		$count    = ! empty( $instance['count'] ) ? min( 10, max( 1, absint( $instance['count'] ) ) ) : 5;
		$category = ! empty( $instance['category'] ) ? absint( $instance['category'] ) : 0;

		$q_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
		);
		if ( $category > 0 ) {
			$q_args['cat'] = $category;
		}

		$query = new WP_Query( $q_args );
		if ( ! $query->have_posts() ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '<ol class="kh-ranked-list kh-breaking-list">';
		while ( $query->have_posts() ) {
			$query->the_post();
			?>
			<li class="kh-ranked-item kh-breaking-item">
				<span class="kh-pulse-dot" aria-hidden="true"></span>
				<div>
					<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					<div class="kh-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</div>
				</div>
			</li>
			<?php
		}
		echo '</ol>';
		wp_reset_postdata();
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title    = isset( $instance['title'] ) ? $instance['title'] : __( 'Breaking News', 'kanohost-news-pro' );
		$count    = isset( $instance['count'] ) ? absint( $instance['count'] ) : 5;
		$category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"><?php esc_html_e( 'Number of Headlines:', 'kanohost-news-pro' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" type="number" min="1" max="10" value="<?php echo esc_attr( (string) $count ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>"><?php esc_html_e( 'Category:', 'kanohost-news-pro' ); ?></label>
			<?php
			wp_dropdown_categories( array(
				'show_option_all' => __( 'All Categories', 'kanohost-news-pro' ),
				'name'            => $this->get_field_name( 'category' ),
				'id'              => $this->get_field_id( 'category' ),
				'selected'        => $category,
				'class'           => 'widefat',
				'hide_empty'      => false,
			) );
			?></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'    => sanitize_text_field( $new_instance['title'] ?? '' ),
			'count'    => min( 10, max( 1, absint( $new_instance['count'] ?? 5 ) ) ),
			'category' => absint( $new_instance['category'] ?? 0 ),
		);
	}
}

/**
 * 9. Kanohost: Categories List Widget
 */
class KH_News_Widget_Categories_List extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'kh_news_categories_list',
			__( 'Kanohost: Categories List', 'kanohost-news-pro' ),
			array( 'description' => __( 'Display categories as a clean vertical list with post counts.', 'kanohost-news-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		$title      = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Categories', 'kanohost-news-pro' );
		$limit      = ! empty( $instance['limit'] ) ? min( 30, max( 2, absint( $instance['limit'] ) ) ) : 10;
		$show_count = ! empty( $instance['show_count'] );
		$orderby    = ( isset( $instance['orderby'] ) && in_array( $instance['orderby'], array( 'name', 'count' ), true ) ) ? $instance['orderby'] : 'count';
		$order      = 'count' === $orderby ? 'DESC' : 'ASC';

		$cats = get_categories( array(
			'orderby'    => $orderby,
			'order'      => $order,
			'number'     => $limit,
			'hide_empty' => true,
		) );
		if ( empty( $cats ) ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '<ul class="kh-widget-cat-list">';
		foreach ( $cats as $cat ) {
			echo '<li>';
			echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
			if ( $show_count ) {
				echo ' <span class="kh-chip-count">(' . esc_html( number_format_i18n( $cat->count ) ) . ')</span>';
			}
			echo '</li>';
		}
		echo '</ul>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title      = isset( $instance['title'] ) ? $instance['title'] : __( 'Categories', 'kanohost-news-pro' );
		$limit      = isset( $instance['limit'] ) ? absint( $instance['limit'] ) : 10;
		$show_count = ! empty( $instance['show_count'] );
		$orderby    = isset( $instance['orderby'] ) ? $instance['orderby'] : 'count';
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'kanohost-news-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>"><?php esc_html_e( 'Sort By:', 'kanohost-news-pro' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>">
				<option value="count" <?php selected( $orderby, 'count' ); ?>><?php esc_html_e( 'Most Posts', 'kanohost-news-pro' ); ?></option>
				<option value="name" <?php selected( $orderby, 'name' ); ?>><?php esc_html_e( 'Name (A-Z)', 'kanohost-news-pro' ); ?></option>
			</select></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>"><?php esc_html_e( 'Max Categories:', 'kanohost-news-pro' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'limit' ) ); ?>" type="number" min="2" max="30" value="<?php echo esc_attr( (string) $limit ); ?>"></p>
		<p><label><input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'show_count' ) ); ?>" value="1" <?php checked( $show_count ); ?>> <?php esc_html_e( 'Show post counts', 'kanohost-news-pro' ); ?></label></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title'      => sanitize_text_field( $new_instance['title'] ?? '' ),
			'limit'      => min( 30, max( 2, absint( $new_instance['limit'] ?? 10 ) ) ),
			'show_count' => ! empty( $new_instance['show_count'] ) ? 1 : 0,
			'orderby'    => ( isset( $new_instance['orderby'] ) && in_array( $new_instance['orderby'], array( 'name', 'count' ), true ) ) ? $new_instance['orderby'] : 'count',
		);
	}
}

function kh_news_register_custom_widgets() {
	register_widget( 'KH_News_Widget_Posts' );
	register_widget( 'KH_News_Widget_Categories' );
	register_widget( 'KH_News_Widget_Social' );
	register_widget( 'KH_News_Widget_Newsletter' );
	register_widget( 'KH_News_Widget_Tags' );
	register_widget( 'KH_News_Widget_Ad' );
	register_widget( 'KH_News_Widget_Author' );
	register_widget( 'KH_News_Widget_Breaking' );
	register_widget( 'KH_News_Widget_Categories_List' );
}
add_action( 'widgets_init', 'kh_news_register_custom_widgets' );
