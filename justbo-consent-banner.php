<?php
/**
 * Plugin Name:       Justbo Consent Banner
 * Description:       Pełna obsługa RODO i Google Consent Mode v2 — bezpłatnie. Baner cookie z granularną kontrolą zgód.
 * Version:           1.0.0
 * Author:            Justbo
 * Author URI:        https://buycoffee.to/cyfrowymenel
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       justbo-consent-banner
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      8.0
 */

defined( 'ABSPATH' ) || exit;

define( 'JCB_VERSION', '1.0.0' );
define( 'JCB_FILE', __FILE__ );
define( 'JCB_DIR', plugin_dir_path( __FILE__ ) );
define( 'JCB_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register( function ( string $class ): void {
	$map = [
		'JCB\\Plugin'          => JCB_DIR . 'includes/class-plugin.php',
		'JCB\\Admin'           => JCB_DIR . 'includes/class-admin.php',
		'JCB\\ConsentManager'  => JCB_DIR . 'includes/class-consent-manager.php',
		'JCB\\Logger'          => JCB_DIR . 'includes/class-logger.php',
	];
	if ( isset( $map[ $class ] ) ) {
		require_once $map[ $class ];
	}
} );

register_activation_hook( JCB_FILE, [ 'JCB\\Logger', 'create_table' ] );

add_action( 'plugins_loaded', function (): void {
	( new JCB\Plugin() )->init();
} );
