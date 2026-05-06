<?php
/**
 * Database schema management.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Schema {
	/**
	 * Creates plugin tables.
	 *
	 * @return void
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$prefix          = $wpdb->prefix;

		$sql_site = "CREATE TABLE {$prefix}aiil_site (
			id bigint unsigned NOT NULL AUTO_INCREMENT,
			wp_site_url varchar(255) NOT NULL,
			external_site_id varchar(64) NULL,
			site_token_encrypted longtext NULL,
			license_key_masked varchar(64) NULL,
			plan_tier varchar(32) NOT NULL DEFAULT 'free',
			plugin_version varchar(32) NOT NULL,
			connection_status varchar(32) NOT NULL DEFAULT 'disconnected',
			last_sync_at datetime NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY external_site_id (external_site_id),
			KEY plan_tier (plan_tier)
		) {$charset_collate};";

		$sql_page_state = "CREATE TABLE {$prefix}aiil_page_state (
			id bigint unsigned NOT NULL AUTO_INCREMENT,
			post_id bigint unsigned NOT NULL,
			remote_page_id varchar(64) NULL,
			content_hash char(64) NOT NULL,
			sync_status varchar(32) NOT NULL DEFAULT 'pending',
			last_scanned_at datetime NULL,
			last_synced_at datetime NULL,
			last_error text NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY post_id (post_id),
			KEY sync_status (sync_status),
			KEY last_synced_at (last_synced_at)
		) {$charset_collate};";

		$sql_suggestion = "CREATE TABLE {$prefix}aiil_suggestion (
			id bigint unsigned NOT NULL AUTO_INCREMENT,
			remote_suggestion_id varchar(64) NOT NULL,
			source_post_id bigint unsigned NOT NULL,
			target_post_id bigint unsigned NOT NULL,
			anchor_text varchar(255) NOT NULL,
			source_excerpt text NOT NULL,
			insertion_type varchar(32) NOT NULL,
			confidence_score decimal(5,2) NOT NULL DEFAULT 0.00,
			explanation text NULL,
			score_breakdown_json longtext NULL,
			status varchar(32) NOT NULL DEFAULT 'pending',
			is_applied tinyint(1) NOT NULL DEFAULT 0,
			applied_at datetime NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY remote_suggestion_id (remote_suggestion_id),
			KEY source_post_id (source_post_id),
			KEY target_post_id (target_post_id),
			KEY status (status),
			KEY confidence_score (confidence_score)
		) {$charset_collate};";

		$sql_apply_log = "CREATE TABLE {$prefix}aiil_apply_log (
			id bigint unsigned NOT NULL AUTO_INCREMENT,
			suggestion_id bigint unsigned NOT NULL,
			post_id bigint unsigned NOT NULL,
			before_hash char(64) NOT NULL,
			after_hash char(64) NOT NULL,
			rollback_payload_json longtext NULL,
			applied_by_user_id bigint unsigned NOT NULL,
			applied_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY suggestion_id (suggestion_id),
			KEY post_id (post_id),
			KEY applied_at (applied_at)
		) {$charset_collate};";

		$sql_sync_log = "CREATE TABLE {$prefix}aiil_sync_log (
			id bigint unsigned NOT NULL AUTO_INCREMENT,
			event_type varchar(64) NOT NULL,
			severity varchar(16) NOT NULL,
			message text NOT NULL,
			context_json longtext NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY event_type (event_type),
			KEY severity (severity),
			KEY created_at (created_at)
		) {$charset_collate};";

		dbDelta( $sql_site );
		dbDelta( $sql_page_state );
		dbDelta( $sql_suggestion );
		dbDelta( $sql_apply_log );
		dbDelta( $sql_sync_log );
	}
}
