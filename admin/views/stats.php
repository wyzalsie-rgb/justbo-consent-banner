<?php defined( 'ABSPATH' ) || exit;
$base_url = admin_url( 'options-general.php?page=jcb-settings&tab=stats' );
?>
<div class="wrap wcc-settings-wrap">
	<h1>🍪 <?php esc_html_e( 'Justbo Consent Banner', 'justbo-consent-banner' ); ?></h1>

	<nav class="nav-tab-wrapper" style="margin-bottom:20px">
		<a href="?page=jcb-settings" class="nav-tab"><?php esc_html_e( 'Ustawienia', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=stats" class="nav-tab nav-tab-active"><?php esc_html_e( 'Statystyki', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=logs" class="nav-tab"><?php esc_html_e( 'Logi zgód', 'justbo-consent-banner' ); ?></a>
	</nav>

	<?php /* Period filter */ ?>
	<div style="display:flex;align-items:center;gap:8px;margin-bottom:20px">
		<span style="font-size:13px;color:#64748b"><?php esc_html_e( 'Okres:', 'justbo-consent-banner' ); ?></span>
		<?php foreach ( [ 7 => '7 dni', 30 => '30 dni', 0 => 'Wszystkie' ] as $d => $label ) :
			$active = $days === $d ? 'button-primary' : 'button-secondary';
		?>
			<a href="<?php echo esc_url( add_query_arg( 'days', $d, $base_url ) ); ?>"
				class="button button-small <?php echo $active; ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</div>

	<?php if ( $stats['total'] === 0 ) : ?>
		<div class="notice notice-info inline"><p><?php esc_html_e( 'Brak danych w wybranym okresie. Statystyki pojawią się gdy użytkownicy zaczną wyrażać zgody.', 'justbo-consent-banner' ); ?></p></div>
	<?php else : ?>

	<?php /* KPI cards */ ?>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:28px">
		<?php
		$cards = [
			[ 'label' => __( 'Wszystkie zgody', 'justbo-consent-banner' ), 'value' => $stats['total'],    'color' => '#1863dc' ],
			[ 'label' => __( 'Zaakceptowało',   'justbo-consent-banner' ), 'value' => $stats['accepted'] . ' (' . $stats['pct_accept'] . '%)', 'color' => '#16a34a' ],
			[ 'label' => __( 'Odrzuciło',       'justbo-consent-banner' ), 'value' => $stats['rejected'] . ' (' . $stats['pct_reject'] . '%)', 'color' => '#dc2626' ],
			[ 'label' => __( 'Dostosowało',     'justbo-consent-banner' ), 'value' => $stats['customized'] . ' (' . $stats['pct_custom'] . '%)', 'color' => '#d97706' ],
		];
		foreach ( $cards as $c ) : ?>
			<div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:16px 18px;border-top:3px solid <?php echo esc_attr( $c['color'] ); ?>">
				<p style="margin:0 0 4px;font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8"><?php echo esc_html( $c['label'] ); ?></p>
				<p style="margin:0;font-size:22px;font-weight:700;color:#111827"><?php echo esc_html( $c['value'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>

	<?php /* Bar charts */ ?>
	<div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:20px 24px;margin-bottom:20px">
		<h3 style="margin:0 0 16px;font-size:14px;font-weight:700"><?php esc_html_e( 'Rozkład odpowiedzi', 'justbo-consent-banner' ); ?></h3>

		<?php
		$bars = [
			[ 'label' => __( 'Zaakceptuj wszystko', 'justbo-consent-banner' ), 'pct' => $stats['pct_accept'],    'color' => '#16a34a' ],
			[ 'label' => __( 'Odrzuć',              'justbo-consent-banner' ), 'pct' => $stats['pct_reject'],    'color' => '#dc2626' ],
			[ 'label' => __( 'Dostosuj',             'justbo-consent-banner' ), 'pct' => $stats['pct_custom'],    'color' => '#d97706' ],
			[ 'label' => __( 'Analytics (łącznie)',  'justbo-consent-banner' ), 'pct' => $stats['pct_analytics'], 'color' => '#1863dc' ],
		];
		foreach ( $bars as $b ) : ?>
			<div style="margin-bottom:12px">
				<div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
					<span><?php echo esc_html( $b['label'] ); ?></span>
					<strong><?php echo (int) $b['pct']; ?>%</strong>
				</div>
				<div style="background:#f1f5f9;border-radius:6px;height:10px;overflow:hidden">
					<div style="width:<?php echo (int) $b['pct']; ?>%;height:100%;background:<?php echo esc_attr( $b['color'] ); ?>;border-radius:6px;transition:width .4s"></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php endif; ?>

	<?php /* Integration status */ ?>
	<div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:20px 24px">
		<h3 style="margin:0 0 14px;font-size:14px;font-weight:700"><?php esc_html_e( 'Status integracji', 'justbo-consent-banner' ); ?></h3>
		<?php
		$integrations = [
			'GTM'                => ! empty( $s['gtm_id'] ),
			'GA4 (bezpośredni)'  => ! empty( $s['ga4_id'] ),
			'Google Ads'         => ! empty( $s['gads_id'] ),
			'Meta Pixel'         => ! empty( $s['meta_pixel_id'] ),
		];
		foreach ( $integrations as $name => $active ) : ?>
			<div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-size:13px">
				<span style="font-size:16px"><?php echo $active ? '✅' : '⬜'; ?></span>
				<span style="<?php echo $active ? 'color:#16a34a;font-weight:600' : 'color:#94a3b8'; ?>"><?php echo esc_html( $name ); ?></span>
				<?php if ( ! $active ) : ?>
					<a href="?page=jcb-settings" style="font-size:11px;color:#94a3b8"><?php esc_html_e( '→ skonfiguruj', 'justbo-consent-banner' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
		<p style="margin:12px 0 0;font-size:12px;color:#94a3b8">
			<?php esc_html_e( 'Przetestuj integrację:', 'justbo-consent-banner' ); ?>
			<a href="https://tagassistant.google.com/" target="_blank" rel="noopener">Google Tag Assistant ↗</a>
		</p>
	</div>
</div>
