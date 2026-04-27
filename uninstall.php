<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once plugin_dir_path( __FILE__ ) . 'includes/class-logger.php';

delete_option( 'jcb_settings' );
delete_option( 'jcb_donation_dismissed' );
delete_option( 'jcb_db_version' );
JCB\Logger::drop_table();
