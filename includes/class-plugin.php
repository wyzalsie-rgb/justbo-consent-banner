<?php
namespace JCB;

defined( 'ABSPATH' ) || exit;

class Plugin {

	public function init(): void {
		add_action( 'wp_enqueue_scripts',             [ $this, 'enqueue_frontend' ] );
		add_action( 'wp_footer',                      [ $this, 'output_banner' ] );
		add_action( 'wp_ajax_jcb_log_consent',        [ $this, 'ajax_log_consent' ] );
		add_action( 'wp_ajax_nopriv_jcb_log_consent', [ $this, 'ajax_log_consent' ] );

		if ( is_admin() ) {
			( new Admin() )->init();
		}
	}

	public function enqueue_frontend(): void {
		$s = ConsentManager::get_settings();

		// CSS
		wp_enqueue_style( 'jcb-banner', JCB_URL . 'public/css/banner.css', [], JCB_VERSION );
		wp_add_inline_style( 'jcb-banner', ConsentManager::get_inline_css( $s ) );

		// Consent default init — must run in <head> before any tracking scripts
		add_action( 'wp_head', function () use ( $s ) {
			wp_print_inline_script_tag( ConsentManager::get_consent_script( $s ) );
		}, 1 );

		// GTM noscript — placed right after <body> opening tag
		if ( $s['gtm_id'] ) {
			add_action( 'wp_body_open', function () use ( $s ) {
				$gtm_id = esc_attr( $s['gtm_id'] );
				echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . $gtm_id . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
			} );
		}

		// GA4 direct integration (only when GTM is not configured)
		if ( $s['ga4_id'] && ! $s['gtm_id'] ) {
			wp_enqueue_script( 'jcb-ga4', 'https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $s['ga4_id'] ), [], null, [ 'in_footer' => false ] );
			wp_add_inline_script( 'jcb-ga4', 'gtag("config","' . esc_js( $s['ga4_id'] ) . '");' );
			add_filter( 'script_loader_tag', function ( string $tag, string $handle ): string {
				return $handle === 'jcb-ga4' ? str_replace( '<script', '<script async', $tag ) : $tag;
			}, 10, 2 );
		}

		// Google Ads config (only when GTM is not configured)
		if ( $s['gads_id'] && ! $s['gtm_id'] && $s['ga4_id'] ) {
			wp_add_inline_script( 'jcb-ga4', 'gtag("config","' . esc_js( $s['gads_id'] ) . '");', 'after' );
		}

		// Meta Pixel — loaded in footer, fires only after advertising consent via JS
		if ( ! empty( $s['meta_pixel_id'] ) ) {
			wp_register_script( 'jcb-pixel', false, [], null, [ 'in_footer' => true ] );
			wp_enqueue_script( 'jcb-pixel' );
			wp_add_inline_script( 'jcb-pixel', self::get_pixel_script( esc_js( $s['meta_pixel_id'] ), esc_attr( $s['meta_pixel_id'] ) ) );
		}

		// Main consent JS (deferred, footer)
		wp_enqueue_script(
			'jcb-consent',
			JCB_URL . 'public/js/consent.js',
			[],
			JCB_VERSION,
			[ 'strategy' => 'defer', 'in_footer' => true ]
		);

		wp_localize_script( 'jcb-consent', 'jcbConfig', [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'jcb_log' ),
			'version' => sanitize_text_field( $s['consent_version'] ),
			'expiry'  => absint( $s['cookie_expiry_days'] ),
		] );
	}

	public function output_banner(): void {
		$s = ConsentManager::get_settings();
		include JCB_DIR . 'public/views/banner.php';
	}

	public function ajax_log_consent(): void {
		check_ajax_referer( 'jcb_log', '_wpnonce' );

		$raw     = sanitize_text_field( wp_unslash( $_POST['consent'] ?? '' ) );
		$version = sanitize_text_field( wp_unslash( $_POST['version'] ?? '' ) );
		$consent = json_decode( $raw, true );

		if ( ! is_array( $consent ) ) {
			wp_die( '', '', [ 'response' => 400 ] );
		}

		Logger::log( $consent, $version );
		wp_die();
	}

	private static function get_pixel_script( string $pid_js, string $pid_attr ): string {
		return '(function(){' .
			'function loadPixel(){' .
			'!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};' .
			'if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version=\'2.0\';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;' .
			's=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}' .
			'(window,document,\'script\',\'https://connect.facebook.net/en_US/fbevents.js\');' .
			'fbq(\'init\',\'' . $pid_js . '\');fbq(\'track\',\'PageView\');' .
			'}' .
			'var saved=null;try{saved=JSON.parse(localStorage.getItem(\'jcb_consent\'));}catch(e){}' .
			'if(saved&&saved.advertising){loadPixel();}' .
			'else{document.addEventListener(\'wcc:consent\',function(e){if(e.detail&&e.detail.advertising)loadPixel();});}' .
			'})();';
	}
}
