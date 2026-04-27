<?php
namespace JCB;

defined( 'ABSPATH' ) || exit;

class ConsentManager {

	public static function default_settings(): array {
		return [
			'layout'              => 'bar-bottom',
			'primary_color'       => '#2563eb',
			'bg_color'            => '#ffffff',
			'text_color'          => '#1f2937',
			'border_radius'       => '12',
			'title'               => __( 'Używamy plików cookie', 'justbo-consent-banner' ),
			'description'         => __( 'Ta strona korzysta z plików cookie, aby zapewnić najlepsze doświadczenia. Możesz zaakceptować wszystkie lub dostosować swoje preferencje.', 'justbo-consent-banner' ),
			'btn_accept_label'    => __( 'Zaakceptuj wszystko', 'justbo-consent-banner' ),
			'btn_reject_label'    => __( 'Odrzuć', 'justbo-consent-banner' ),
			'btn_customize_label' => __( 'Dostosuj', 'justbo-consent-banner' ),
			'btn_save_label'      => __( 'Zapisz ustawienia', 'justbo-consent-banner' ),
			'privacy_url'         => get_privacy_policy_url(),
			'privacy_label'       => __( 'Polityka prywatności', 'justbo-consent-banner' ),
			'gtm_id'              => '',
			'ga4_id'              => '',
			'gads_id'             => '',
			'meta_pixel_id'       => '',
			'cookie_expiry_days'  => 365,
			'consent_version'     => '1.0',
			'custom_css'          => '',
		];
	}

	public static function get_settings(): array {
		$saved = get_option( 'jcb_settings', [] );
		return wp_parse_args( $saved, self::default_settings() );
	}

	public static function get_inline_css( array $s ): string {
		$r = absint( $s['border_radius'] );
		$vars = sprintf(
			':root{--wcc-primary:%s;--wcc-bg:%s;--wcc-text:%s;--wcc-radius:%dpx}',
			sanitize_hex_color( $s['primary_color'] ),
			sanitize_hex_color( $s['bg_color'] ),
			sanitize_hex_color( $s['text_color'] ),
			$r
		);
		$custom = trim( $s['custom_css'] ?? '' );
		return $custom ? $vars . "\n" . $custom : $vars;
	}

	public static function get_consent_script( array $s ): string {
		$gtm    = sanitize_text_field( $s['gtm_id'] );
		$expiry = absint( $s['cookie_expiry_days'] );

		$gtm_snippet = '';
		if ( $gtm ) {
			$gtm_snippet = sprintf(
				"(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');",
				esc_js( $gtm )
			);
		}

		return 'window.dataLayer=window.dataLayer||[];' .
			'function gtag(){dataLayer.push(arguments);}' .
			"gtag('consent','default',{" .
			"ad_storage:'denied'," .
			"analytics_storage:'denied'," .
			"ad_user_data:'denied'," .
			"ad_personalization:'denied'," .
			'wait_for_update:500' .
			'});' .
			$gtm_snippet;
	}
}
