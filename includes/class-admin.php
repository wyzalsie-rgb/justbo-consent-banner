<?php
namespace JCB;

defined( 'ABSPATH' ) || exit;

class Admin {

	public function init(): void {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_init', [ $this, 'maybe_export_csv' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin' ] );
		add_action( 'admin_notices', [ $this, 'donation_notice' ] );
		add_action( 'wp_ajax_jcb_dismiss_donation', [ $this, 'dismiss_donation' ] );
	}

	public function maybe_export_csv(): void {
		if (
			isset( $_GET['jcb_export'] ) &&
			$_GET['jcb_export'] === 'csv' &&
			isset( $_GET['_wpnonce'] ) &&
			wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'jcb_export_csv' ) &&
			current_user_can( 'manage_options' )
		) {
			Logger::export_csv();
		}
	}

	public function add_menu(): void {
		add_options_page(
			__( 'Justbo Consent Banner', 'justbo-consent-banner' ),
			__( 'Justbo Consent Banner', 'justbo-consent-banner' ),
			'manage_options',
			'jcb-settings',
			[ $this, 'render_settings_page' ]
		);
	}

	public function register_settings(): void {
		register_setting( 'jcb_settings_group', 'jcb_settings', [
			'sanitize_callback' => [ $this, 'sanitize_settings' ],
		] );
	}

	public function sanitize_settings( mixed $input ): array {
		$defaults = ConsentManager::default_settings();
		$clean = [];

		$clean['layout']              = in_array( $input['layout'] ?? '', [ 'bar-bottom', 'modal-center' ], true ) ? $input['layout'] : $defaults['layout'];
		$clean['primary_color']       = sanitize_hex_color( $input['primary_color'] ?? $defaults['primary_color'] ) ?: $defaults['primary_color'];
		$clean['bg_color']            = sanitize_hex_color( $input['bg_color'] ?? $defaults['bg_color'] ) ?: $defaults['bg_color'];
		$clean['text_color']          = sanitize_hex_color( $input['text_color'] ?? $defaults['text_color'] ) ?: $defaults['text_color'];
		$clean['border_radius']       = min( 24, max( 0, absint( $input['border_radius'] ?? $defaults['border_radius'] ) ) );
		$clean['title']               = sanitize_text_field( $input['title'] ?? $defaults['title'] );
		$clean['description']         = sanitize_textarea_field( $input['description'] ?? $defaults['description'] );
		$clean['btn_accept_label']    = sanitize_text_field( $input['btn_accept_label'] ?? $defaults['btn_accept_label'] );
		$clean['btn_reject_label']    = sanitize_text_field( $input['btn_reject_label'] ?? $defaults['btn_reject_label'] );
		$clean['btn_customize_label'] = sanitize_text_field( $input['btn_customize_label'] ?? $defaults['btn_customize_label'] );
		$clean['btn_save_label']      = sanitize_text_field( $input['btn_save_label'] ?? $defaults['btn_save_label'] );
		$clean['privacy_url']         = esc_url_raw( $input['privacy_url'] ?? $defaults['privacy_url'] );
		$clean['privacy_label']       = sanitize_text_field( $input['privacy_label'] ?? $defaults['privacy_label'] );
		$clean['gtm_id']              = preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( $input['gtm_id'] ?? '' ) );
		$clean['ga4_id']              = preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( $input['ga4_id'] ?? '' ) );
		$clean['gads_id']             = preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( $input['gads_id'] ?? '' ) );
		$clean['meta_pixel_id']       = preg_replace( '/[^0-9]/', '', $input['meta_pixel_id'] ?? '' );
		$clean['cookie_expiry_days']  = min( 730, max( 1, absint( $input['cookie_expiry_days'] ?? $defaults['cookie_expiry_days'] ) ) );
		$clean['consent_version']     = sanitize_text_field( $input['consent_version'] ?? $defaults['consent_version'] );
		$clean['custom_css']          = wp_strip_all_tags( $input['custom_css'] ?? '' );

		return $clean;
	}

	public function enqueue_admin( string $hook ): void {
		if ( $hook !== 'settings_page_jcb-settings' ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'jcb-admin', JCB_URL . 'admin/css/admin.css', [], JCB_VERSION );
		wp_enqueue_script( 'jcb-admin', JCB_URL . 'admin/js/admin.js', [ 'wp-color-picker' ], JCB_VERSION, true );
		wp_localize_script( 'jcb-admin', 'jcbAdmin', [
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'dismissNonce' => wp_create_nonce( 'jcb_dismiss' ),
		] );
	}

	public function render_settings_page(): void {
		$tab = sanitize_key( $_GET['tab'] ?? 'settings' );
		$s   = ConsentManager::get_settings();
		if ( $tab === 'logs' ) {
			$page = max( 1, absint( $_GET['paged'] ?? 1 ) );
			$data = Logger::get_logs( $page );
			include JCB_DIR . 'admin/views/logs.php';
		} elseif ( $tab === 'stats' ) {
			$days  = absint( $_GET['days'] ?? 30 );
			$stats = Logger::get_stats( $days );
			include JCB_DIR . 'admin/views/stats.php';
		} else {
			include JCB_DIR . 'admin/views/settings.php';
		}
	}

	public function donation_notice(): void {
		if ( get_option( 'jcb_donation_dismissed' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || strpos( $screen->id, 'jcb' ) === false ) {
			return;
		}
		?>
		<div class="notice notice-info wcc-donation-notice" style="display:flex;align-items:center;gap:12px;padding:12px 16px;">
			<span style="font-size:1.4em">☕</span>
			<p style="margin:0">
				<?php esc_html_e( 'Ta wtyczka jest bezpłatna i zawsze taka pozostanie. Jeśli Ci pomogła — postaw mi kawę!', 'justbo-consent-banner' ); ?>
				&nbsp;<a href="https://buycoffee.to/cyfrowymenel" target="_blank" rel="noopener" class="button button-primary button-small"><?php esc_html_e( 'Postaw kawę ☕', 'justbo-consent-banner' ); ?></a>
				&nbsp;<a href="#" class="wcc-dismiss-donation" style="color:#999;font-size:0.85em"><?php esc_html_e( 'Zamknij', 'justbo-consent-banner' ); ?></a>
			</p>
		</div>
		<?php
	}

	public function dismiss_donation(): void {
		check_ajax_referer( 'jcb_dismiss' );
		update_option( 'jcb_donation_dismissed', true );
		wp_die();
	}
}
