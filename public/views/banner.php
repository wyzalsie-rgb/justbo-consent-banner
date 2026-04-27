<?php defined( 'ABSPATH' ) || exit; ?>
<div id="wcc-banner" class="wcc-<?php echo esc_attr( $s['layout'] ); ?>" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Ustawienia plików cookie', 'justbo-consent-banner' ); ?>">
	<div class="wcc-inner">

		<div class="wcc-header">
			<svg class="wcc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<circle cx="12" cy="12" r="10"/><circle cx="8.5" cy="10" r="1" fill="currentColor" stroke="none"/><circle cx="14.5" cy="8" r="1" fill="currentColor" stroke="none"/><circle cx="14.5" cy="15" r="1" fill="currentColor" stroke="none"/><circle cx="9" cy="15.5" r="1" fill="currentColor" stroke="none"/>
			</svg>
			<h2 class="wcc-title"><?php echo esc_html( $s['title'] ); ?></h2>
		</div>

		<div class="wcc-body">
			<p class="wcc-desc"><?php echo esc_html( $s['description'] ); ?></p>
			<?php if ( $s['privacy_url'] ) : ?>
				<a class="wcc-privacy-link" href="<?php echo esc_url( $s['privacy_url'] ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( $s['privacy_label'] ); ?>
				</a>
			<?php endif; ?>

			<div id="wcc-customize-panel" hidden>
				<div class="wcc-category">
					<input class="wcc-tgl" id="wcc-functional" type="checkbox" checked disabled>
					<label class="wcc-tgl-btn" for="wcc-functional"></label>
					<label class="wcc-category-text" for="wcc-functional">
						<span class="wcc-category-title"><?php esc_html_e( 'Niezbędne', 'justbo-consent-banner' ); ?></span>
						<span class="wcc-category-desc"><?php esc_html_e( 'Wymagane do działania strony. Zawsze aktywne.', 'justbo-consent-banner' ); ?></span>
					</label>
				</div>
				<div class="wcc-category">
					<input class="wcc-tgl" id="wcc-analytics" type="checkbox">
					<label class="wcc-tgl-btn" for="wcc-analytics"></label>
					<label class="wcc-category-text" for="wcc-analytics">
						<span class="wcc-category-title"><?php esc_html_e( 'Analityczne', 'justbo-consent-banner' ); ?></span>
						<span class="wcc-category-desc"><?php esc_html_e( 'Pomagają nam zrozumieć, jak odwiedzający korzystają ze strony (Google Analytics).', 'justbo-consent-banner' ); ?></span>
					</label>
				</div>
				<div class="wcc-category">
					<input class="wcc-tgl" id="wcc-advertising" type="checkbox">
					<label class="wcc-tgl-btn" for="wcc-advertising"></label>
					<label class="wcc-category-text" for="wcc-advertising">
						<span class="wcc-category-title"><?php esc_html_e( 'Reklamowe', 'justbo-consent-banner' ); ?></span>
						<span class="wcc-category-desc"><?php esc_html_e( 'Personalizacja reklam i pomiar kampanii (Google Ads, remarketing).', 'justbo-consent-banner' ); ?></span>
					</label>
				</div>
				<button type="button" class="wcc-btn-save"><?php echo esc_html( $s['btn_save_label'] ); ?></button>
			</div>
		</div>

		<div class="wcc-divider"></div>

		<div class="wcc-footer">
			<div class="wcc-actions">
				<button type="button" class="wcc-btn wcc-btn-accept"><?php echo esc_html( $s['btn_accept_label'] ); ?></button>
				<button type="button" class="wcc-btn wcc-btn-reject"><?php echo esc_html( $s['btn_reject_label'] ); ?></button>
			</div>
			<button type="button" class="wcc-btn wcc-btn-customize"><?php echo esc_html( $s['btn_customize_label'] ); ?></button>
			<p class="wcc-compliance">
				<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
				<?php esc_html_e( 'Spełnia wymagania Google Consent Mode v2 by Justbo.pl', 'justbo-consent-banner' ); ?>
			</p>
		</div>

	</div>
</div>
