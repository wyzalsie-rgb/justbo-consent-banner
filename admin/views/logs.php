<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap wcc-settings-wrap">
	<h1>🍪 <?php esc_html_e( 'Justbo Consent Banner', 'justbo-consent-banner' ); ?></h1>

	<nav class="nav-tab-wrapper" style="margin-bottom:20px">
		<a href="?page=jcb-settings" class="nav-tab"><?php esc_html_e( 'Ustawienia', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=stats" class="nav-tab"><?php esc_html_e( 'Statystyki', 'justbo-consent-banner' ); ?></a>
		<a href="?page=jcb-settings&tab=logs" class="nav-tab nav-tab-active"><?php esc_html_e( 'Logi zgód', 'justbo-consent-banner' ); ?></a>
	</nav>

	<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
		<p style="margin:0;color:#64748b">
			<?php printf(
				esc_html__( 'Łącznie zapisanych zgód: %d', 'justbo-consent-banner' ),
				(int) $data['total']
			); ?>
		</p>
		<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'options-general.php?page=jcb-settings&jcb_export=csv' ), 'jcb_export_csv' ) ); ?>"
			class="button">
			⬇ <?php esc_html_e( 'Eksportuj CSV', 'justbo-consent-banner' ); ?>
		</a>
	</div>

	<?php if ( empty( $data['rows'] ) ) : ?>
		<p><?php esc_html_e( 'Brak zapisanych zgód.', 'justbo-consent-banner' ); ?></p>
	<?php else : ?>
		<table class="widefat striped">
			<thead>
				<tr>
					<th>#</th>
					<th><?php esc_html_e( 'Data', 'justbo-consent-banner' ); ?></th>
					<th><?php esc_html_e( 'Wersja', 'justbo-consent-banner' ); ?></th>
					<th><?php esc_html_e( 'Zakres zgody', 'justbo-consent-banner' ); ?></th>
					<th><?php esc_html_e( 'IP (hash SHA-256)', 'justbo-consent-banner' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $data['rows'] as $row ) : ?>
					<tr>
						<td><?php echo (int) $row->id; ?></td>
						<td><?php echo esc_html( $row->created_at ); ?></td>
						<td><code><?php echo esc_html( $row->version ); ?></code></td>
						<td><?php echo esc_html( $row->consent ); ?></td>
						<td style="font-family:monospace;font-size:11px;color:#94a3b8"><?php echo esc_html( substr( $row->ip_hash, 0, 16 ) ); ?>…</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ( $data['pages'] > 1 ) : ?>
			<div style="margin-top:16px">
				<?php
				$base = admin_url( 'options-general.php?page=jcb-settings&tab=logs&paged=%#%' );
				echo paginate_links( [
					'base'      => $base,
					'format'    => '',
					'current'   => $page,
					'total'     => $data['pages'],
					'prev_text' => '&laquo;',
					'next_text' => '&raquo;',
				] );
				?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
