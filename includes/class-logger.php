<?php
namespace JCB;

defined( 'ABSPATH' ) || exit;

class Logger {

	const TABLE = 'jcb_consent_log';

	public static function create_table(): void {
		global $wpdb;
		$table   = $wpdb->prefix . self::TABLE;
		$charset = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE IF NOT EXISTS {$table} (
			id          bigint(20)   NOT NULL AUTO_INCREMENT,
			ip_hash     varchar(64)  NOT NULL DEFAULT '',
			consent     varchar(255) NOT NULL DEFAULT '',
			version     varchar(20)  NOT NULL DEFAULT '',
			created_at  datetime     NOT NULL,
			PRIMARY KEY (id),
			KEY created_at (created_at)
		) {$charset};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		update_option( 'jcb_db_version', '1.0' );
	}

	public static function log( array $consent, string $version ): void {
		global $wpdb;

		$categories  = array_keys( array_filter( $consent ) );
		$consent_str = implode( ',', $categories );

		$ip   = $_SERVER['REMOTE_ADDR'] ?? '';
		$hash = hash( 'sha256', $ip . wp_salt() );

		$wpdb->insert(
			$wpdb->prefix . self::TABLE,
			[
				'ip_hash'    => $hash,
				'consent'    => sanitize_text_field( $consent_str ),
				'version'    => sanitize_text_field( $version ),
				'created_at' => current_time( 'mysql' ),
			],
			[ '%s', '%s', '%s', '%s' ]
		);
	}

	public static function get_logs( int $page = 1, int $per_page = 50 ): array {
		global $wpdb;
		$table  = $wpdb->prefix . self::TABLE;
		$offset = ( $page - 1 ) * $per_page;

		$rows  = $wpdb->get_results( $wpdb->prepare(
			"SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d OFFSET %d",
			$per_page, $offset
		) );
		$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );

		return [ 'rows' => $rows, 'total' => $total, 'pages' => (int) ceil( $total / $per_page ) ];
	}

	public static function export_csv(): void {
		global $wpdb;
		$table = $wpdb->prefix . self::TABLE;
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="cookie-consent-log.csv"' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, [ 'ID', 'IP (hash)', 'Zgody', 'Wersja', 'Data' ] );
		foreach ( $rows as $row ) {
			fputcsv( $out, [ $row['id'], $row['ip_hash'], $row['consent'], $row['version'], $row['created_at'] ] );
		}
		fclose( $out );
		exit;
	}

	public static function get_stats( int $days = 0 ): array {
		global $wpdb;
		$table = $wpdb->prefix . self::TABLE;

		$where = $days > 0
			? $wpdb->prepare( 'WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)', $days )
			: '';

		$total     = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" );
		$accepted  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where} AND consent LIKE '%advertising%'" );
		$rejected  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where} AND consent NOT LIKE '%analytics%' AND consent NOT LIKE '%advertising%'" );
		$analytics = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where} AND consent LIKE '%analytics%'" );

		$pct = fn( int $n ) => $total > 0 ? round( $n / $total * 100 ) : 0;

		return [
			'total'         => $total,
			'accepted'      => $accepted,
			'rejected'      => $rejected,
			'customized'    => max( 0, $total - $accepted - $rejected ),
			'analytics'     => $analytics,
			'pct_accept'    => $pct( $accepted ),
			'pct_reject'    => $pct( $rejected ),
			'pct_custom'    => $pct( max( 0, $total - $accepted - $rejected ) ),
			'pct_analytics' => $pct( $analytics ),
		];
	}

	public static function drop_table(): void {
		global $wpdb;
		$wpdb->query( 'DROP TABLE IF EXISTS ' . $wpdb->prefix . self::TABLE );
		delete_option( 'jcb_db_version' );
	}
}
