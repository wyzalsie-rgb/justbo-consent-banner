<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap wcc-settings-wrap">
	<h1>🍪 <?php esc_html_e( 'Justbo Consent Banner', 'justbo-consent-banner' ); ?></h1>

	<nav class="nav-tab-wrapper" style="margin-bottom:20px">
		<a href="?page=jcb-settings" class="nav-tab nav-tab-active"><?php esc_html_e( 'Ustawienia', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=stats" class="nav-tab"><?php esc_html_e( 'Statystyki', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=logs" class="nav-tab"><?php esc_html_e( 'Logi zgód', 'justbo-consent-banner' ); ?></a>
	</nav>

	<form method="post" action="options.php">
		<?php settings_fields( 'jcb_settings_group' ); ?>

		<p class="wcc-section-title"><?php esc_html_e( 'Wygląd banera', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Układ', 'justbo-consent-banner' ); ?></th>
				<td>
					<label>
						<input type="radio" name="jcb_settings[layout]" value="bar-bottom" <?php checked( $s['layout'], 'bar-bottom' ); ?>>
						<?php esc_html_e( 'Pasek dolny', 'justbo-consent-banner' ); ?>
					</label>
					&nbsp;&nbsp;
					<label>
						<input type="radio" name="jcb_settings[layout]" value="modal-center" <?php checked( $s['layout'], 'modal-center' ); ?>>
						<?php esc_html_e( 'Modal centralny', 'justbo-consent-banner' ); ?>
					</label>
				</td>
			</tr>
			<tr class="wcc-color-row">
				<th><?php esc_html_e( 'Kolor główny', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" class="wcc-color-picker" name="jcb_settings[primary_color]"
						value="<?php echo esc_attr( $s['primary_color'] ); ?>" data-preview="primary">
				</td>
			</tr>
			<tr class="wcc-color-row">
				<th><?php esc_html_e( 'Tło banera', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" class="wcc-color-picker" name="jcb_settings[bg_color]"
						value="<?php echo esc_attr( $s['bg_color'] ); ?>" data-preview="bg">
				</td>
			</tr>
			<tr class="wcc-color-row">
				<th><?php esc_html_e( 'Kolor tekstu', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" class="wcc-color-picker" name="jcb_settings[text_color]"
						value="<?php echo esc_attr( $s['text_color'] ); ?>" data-preview="text">
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Zaokrąglenie rogów (px)', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="number" name="jcb_settings[border_radius]" min="0" max="24"
						value="<?php echo esc_attr( $s['border_radius'] ); ?>" class="small-text">
				</td>
			</tr>
		</table>

		<div class="wcc-preview-bar">
			<p class="wcc-preview-label"><?php esc_html_e( 'Podgląd przycisku', 'justbo-consent-banner' ); ?></p>
			<span class="wcc-preview-btn" style="background:<?php echo esc_attr( $s['primary_color'] ); ?>">
				<?php echo esc_html( $s['btn_accept_label'] ); ?>
			</span>
		</div>

		<p class="wcc-section-title"><?php esc_html_e( 'Teksty banera', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Tytuł', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[title]" value="<?php echo esc_attr( $s['title'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Opis', 'justbo-consent-banner' ); ?></th>
				<td><textarea name="jcb_settings[description]" rows="3" class="large-text"><?php echo esc_textarea( $s['description'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Przycisk: Zaakceptuj', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[btn_accept_label]" value="<?php echo esc_attr( $s['btn_accept_label'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Przycisk: Odrzuć', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[btn_reject_label]" value="<?php echo esc_attr( $s['btn_reject_label'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Przycisk: Dostosuj', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[btn_customize_label]" value="<?php echo esc_attr( $s['btn_customize_label'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Przycisk: Zapisz', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[btn_save_label]" value="<?php echo esc_attr( $s['btn_save_label'] ); ?>" class="regular-text"></td>
			</tr>
		</table>

		<p class="wcc-section-title"><?php esc_html_e( 'Linki', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'URL polityki prywatności', 'justbo-consent-banner' ); ?></th>
				<td><input type="url" name="jcb_settings[privacy_url]" value="<?php echo esc_attr( $s['privacy_url'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Etykieta linku', 'justbo-consent-banner' ); ?></th>
				<td><input type="text" name="jcb_settings[privacy_label]" value="<?php echo esc_attr( $s['privacy_label'] ); ?>" class="regular-text"></td>
			</tr>
		</table>

		<p class="wcc-section-title"><?php esc_html_e( 'Google', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Google Tag Manager ID', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" name="jcb_settings[gtm_id]" value="<?php echo esc_attr( $s['gtm_id'] ); ?>"
						class="regular-text" placeholder="GTM-XXXXXXX">
					<p class="description"><?php esc_html_e( 'Opcjonalne — wtyczka automatycznie wstrzyknie snippet GTM za Ciebie.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Ważność zgody (dni)', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="number" name="jcb_settings[cookie_expiry_days]" min="1" max="730"
						value="<?php echo esc_attr( $s['cookie_expiry_days'] ); ?>" class="small-text">
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Wersja zgody', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" name="jcb_settings[consent_version]"
						value="<?php echo esc_attr( $s['consent_version'] ); ?>" class="small-text" placeholder="1.0">
					<p class="description"><?php esc_html_e( 'Zmień numer wersji (np. 1.1, 2.0) gdy aktualizujesz politykę prywatności — baner pokaże się użytkownikom ponownie.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
		</table>

		<p class="wcc-section-title"><?php esc_html_e( 'Integracje', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'GA4 Measurement ID', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" name="jcb_settings[ga4_id]" value="<?php echo esc_attr( $s['ga4_id'] ); ?>"
						class="regular-text" placeholder="G-XXXXXXXXXX">
					<p class="description"><?php esc_html_e( 'Bezpośrednia integracja Google Analytics 4 — bez potrzeby GTM. Zostaw puste jeśli używasz GTM.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Google Ads ID', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" name="jcb_settings[gads_id]" value="<?php echo esc_attr( $s['gads_id'] ); ?>"
						class="regular-text" placeholder="AW-XXXXXXXXXX">
					<p class="description"><?php esc_html_e( 'Google Ads — śledzenie konwersji. Zostaw puste jeśli używasz GTM.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Meta Pixel ID', 'justbo-consent-banner' ); ?></th>
				<td>
					<input type="text" name="jcb_settings[meta_pixel_id]" value="<?php echo esc_attr( $s['meta_pixel_id'] ); ?>"
						class="regular-text" placeholder="123456789012345">
					<p class="description"><?php esc_html_e( 'Meta (Facebook) Pixel — ładowany tylko po udzieleniu zgody na cookies reklamowe.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
		</table>

		<p class="wcc-section-title"><?php esc_html_e( 'Własny CSS', 'justbo-consent-banner' ); ?></p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Dodatkowe style', 'justbo-consent-banner' ); ?></th>
				<td>
					<textarea name="jcb_settings[custom_css]" rows="10" class="large-text code" spellcheck="false" placeholder="/* np. */&#10;#wcc-banner .wcc-btn-accept { border-radius: 999px; }"><?php echo esc_textarea( $s['custom_css'] ?? '' ); ?></textarea>
					<p class="description"><?php esc_html_e( 'CSS ładowany po domyślnych stylach — możesz tu nadpisać dowolny wygląd banera. Używaj selektorów zaczynających się od #wcc-banner.', 'justbo-consent-banner' ); ?></p>
				</td>
			</tr>
		</table>

		<?php submit_button( __( 'Zapisz ustawienia', 'justbo-consent-banner' ) ); ?>
	</form>
</div>
