<?php
/**
 * Kanohost News Pro — Tools: Starter Presets, Reset-to-Default, Export & Import
 *
 * @package Kanohost_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter layout presets (News, Magazine, Minimal).
 *
 * @return array<string, array{label:string, description:string, settings:array<string,mixed>}>
 */
function kh_news_starter_presets() {
	return array(
		'news'     => array(
			'label'       => __( 'News (Default)', 'kanohost-news-pro' ),
			'description' => __( 'Bold breaking-news layout with Hero Mosaic, Trending strip, 2-column grid, right sidebar, and 3-column footer.', 'kanohost-news-pro' ),
			'settings'    => array(
				'site_layout'        => 'full-width',
				'header_layout'      => 'default',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#2563eb',
				'accent_color'       => '#dc2626',
				'navy_color'         => '#0f172a',
				'bg_color'           => '#f8fafc',
				'body_font'          => 'system',
				'heading_font'       => 'system',
				'footer_columns'     => 3,
			),
		),
		'magazine' => array(
			'label'       => __( 'Magazine', 'kanohost-news-pro' ),
			'description' => __( 'Editorial magazine feel with boxed layout, serif headlines, rich deep accent tones, and full Hero Mosaic.', 'kanohost-news-pro' ),
			'settings'    => array(
				'site_layout'        => 'boxed',
				'header_layout'      => 'centered',
				'sticky_header'      => 1,
				'show_breaking_news' => 1,
				'show_hero_mosaic'   => 1,
				'show_trending'      => 1,
				'home_layout'        => 'grid',
				'sidebar_position'   => 'right',
				'post_layout'        => 'sidebar',
				'primary_color'      => '#0f766e',
				'accent_color'       => '#b91c1c',
				'navy_color'         => '#111827',
				'bg_color'           => '#f1f5f9',
				'body_font'          => 'inter',
				'heading_font'       => 'georgia',
				'footer_columns'     => 3,
			),
		),
		'minimal'  => array(
			'label'       => __( 'Minimal', 'kanohost-news-pro' ),
			'description' => __( 'Clean distraction-free reading with compact header, no breaking ticker, list feed, full-width posts, and 2-column footer.', 'kanohost-news-pro' ),
			'settings'    => array(
				'site_layout'        => 'full-width',
				'header_layout'      => 'compact',
				'sticky_header'      => 1,
				'show_breaking_news' => 0,
				'show_hero_mosaic'   => 0,
				'show_trending'      => 0,
				'home_layout'        => 'list',
				'sidebar_position'   => 'none',
				'post_layout'        => 'full-width',
				'primary_color'      => '#111827',
				'accent_color'       => '#374151',
				'navy_color'         => '#030712',
				'bg_color'           => '#ffffff',
				'body_font'          => 'system',
				'heading_font'       => 'system',
				'footer_columns'     => 2,
			),
		),
	);
}

/**
 * Handle Tools actions: Apply Preset, Reset to Default, Export JSON, Import JSON.
 */
function kh_news_handle_tools_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Export settings JSON.
	if ( isset( $_POST['kh_news_action'] ) && 'export' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_export_nonce' );
		$data = kh_news_get_options();
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=kanohost-news-pro-settings-' . gmdate( 'Y-m-d' ) . '.json' );
		echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
		exit;
	}

	// Apply starter preset.
	if ( isset( $_POST['kh_news_action'] ) && 'apply_preset' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_preset_nonce' );
		$preset_key = isset( $_POST['kh_preset'] ) ? sanitize_key( wp_unslash( $_POST['kh_preset'] ) ) : '';
		$presets    = kh_news_starter_presets();
		if ( isset( $presets[ $preset_key ] ) ) {
			$merged = wp_parse_args( $presets[ $preset_key ]['settings'], kh_news_get_options() );
			update_option( KH_NEWS_OPTION_KEY, kh_news_sanitize_options( $merged ) );
			add_settings_error(
				'kh_news_settings_group',
				'kh_preset_applied',
				sprintf(
					/* translators: %s: preset name. */
					__( 'Starter layout "%s" applied successfully.', 'kanohost-news-pro' ),
					$presets[ $preset_key ]['label']
				),
				'updated'
			);
		}
	}

	// Reset to defaults.
	if ( isset( $_POST['kh_news_action'] ) && 'reset' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_reset_nonce' );
		update_option( KH_NEWS_OPTION_KEY, kh_news_defaults() );
		add_settings_error(
			'kh_news_settings_group',
			'kh_settings_reset',
			__( 'All theme settings have been reset to defaults.', 'kanohost-news-pro' ),
			'updated'
		);
	}

	// Import settings JSON.
	if ( isset( $_POST['kh_news_action'] ) && 'import' === sanitize_key( wp_unslash( $_POST['kh_news_action'] ) ) ) {
		check_admin_referer( 'kh_news_import_nonce' );
		$raw_json = isset( $_POST['kh_import_json'] ) ? wp_unslash( $_POST['kh_import_json'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$decoded  = json_decode( (string) $raw_json, true );
		if ( is_array( $decoded ) ) {
			update_option( KH_NEWS_OPTION_KEY, kh_news_sanitize_options( $decoded ) );
			add_settings_error(
				'kh_news_settings_group',
				'kh_settings_imported',
				__( 'Theme settings imported successfully.', 'kanohost-news-pro' ),
				'updated'
			);
		} else {
			add_settings_error(
				'kh_news_settings_group',
				'kh_settings_import_error',
				__( 'Invalid JSON format. Please check your exported settings file.', 'kanohost-news-pro' ),
				'error'
			);
		}
	}
}
add_action( 'admin_init', 'kh_news_handle_tools_actions' );

/**
 * Render the Tools tab content inside Appearance -> Kanohost Settings.
 */
function kh_news_render_tools_tab() {
	$presets = kh_news_starter_presets();
	?>
	<div class="kh-tools-wrap">
		<h2><?php esc_html_e( 'Starter Layouts', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Apply a pre-configured layout preset in one click. You can customize any option afterward.', 'kanohost-news-pro' ); ?></p>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin:16px 0 28px;">
			<?php foreach ( $presets as $slug => $preset ) : ?>
				<div style="border:1px solid #dcdcde;border-radius:8px;padding:16px;background:#f8fafc;">
					<h3 style="margin:0 0 6px;"><?php echo esc_html( $preset['label'] ); ?></h3>
					<p style="margin:0 0 12px;color:#475569;"><?php echo esc_html( $preset['description'] ); ?></p>
					<form method="post">
						<?php wp_nonce_field( 'kh_news_preset_nonce' ); ?>
						<input type="hidden" name="kh_news_action" value="apply_preset">
						<input type="hidden" name="kh_preset" value="<?php echo esc_attr( $slug ); ?>">
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Apply Layout', 'kanohost-news-pro' ); ?></button>
					</form>
				</div>
			<?php endforeach; ?>
		</div>

		<hr>
		<h2><?php esc_html_e( 'Export Settings', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Download a JSON backup of your current Kanohost News Pro settings.', 'kanohost-news-pro' ); ?></p>
		<form method="post" style="margin:12px 0 24px;">
			<?php wp_nonce_field( 'kh_news_export_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="export">
			<button type="submit" class="button button-secondary"><?php esc_html_e( 'Download JSON Backup', 'kanohost-news-pro' ); ?></button>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Import Settings', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Paste exported JSON settings below to restore or migrate settings between sites.', 'kanohost-news-pro' ); ?></p>
		<form method="post" style="margin:12px 0 24px;">
			<?php wp_nonce_field( 'kh_news_import_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="import">
			<textarea name="kh_import_json" rows="6" class="large-text code" placeholder='{"primary_color":"#2563eb"}'></textarea>
			<p><button type="submit" class="button button-secondary"><?php esc_html_e( 'Import Settings', 'kanohost-news-pro' ); ?></button></p>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Reset to Defaults', 'kanohost-news-pro' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Restore all Kanohost News Pro settings back to factory defaults.', 'kanohost-news-pro' ); ?></p>
		<form method="post" style="margin:12px 0;">
			<?php wp_nonce_field( 'kh_news_reset_nonce' ); ?>
			<input type="hidden" name="kh_news_action" value="reset">
			<button type="submit" class="button" style="color:#b91c1c;border-color:#b91c1c;" onclick="return confirm('Reset all theme settings to defaults?');">
				<?php esc_html_e( 'Reset All Settings', 'kanohost-news-pro' ); ?>
			</button>
		</form>
	</div>
	<?php
}
