<?php
/**
 * Uninstall routine for AI Internal Linking Engine.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$tables = array(
	$wpdb->prefix . 'aiil_site',
	$wpdb->prefix . 'aiil_page_state',
	$wpdb->prefix . 'aiil_suggestion',
	$wpdb->prefix . 'aiil_apply_log',
	$wpdb->prefix . 'aiil_sync_log',
);

foreach ( $tables as $table ) {
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
}

delete_option( 'aiil_settings' );
