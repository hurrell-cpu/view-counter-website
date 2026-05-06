<?php
/**
 * Repository for aiil_site table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Site_Repository {
	/**
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'aiil_site';
	}

	/**
	 * Ensures a default row exists.
	 *
	 * @return void
	 */
	public function ensure_default_record() {
		$row = $this->get_primary();
		if ( $row ) {
			return;
		}

		$now = current_time( 'mysql', true );
		$this->insert(
			array(
				'wp_site_url'       => home_url(),
				'plan_tier'          => 'free',
				'plugin_version'     => AIIL_VERSION,
				'connection_status'  => 'disconnected',
				'created_at'         => $now,
				'updated_at'         => $now,
			)
		);
	}

	/**
	 * Returns first site row.
	 *
	 * @return array<string,mixed>|null
	 */
	public function get_primary() {
		global $wpdb;

		$row = $wpdb->get_row( "SELECT * FROM {$this->table} ORDER BY id ASC LIMIT 1", ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return is_array( $row ) ? $row : null;
	}

	/**
	 * Updates registration fields.
	 *
	 * @param array<string,mixed> $data Fields to write.
	 *
	 * @return void
	 */
	public function update_registration_data( array $data ) {
		$row = $this->get_primary();
		$now = current_time( 'mysql', true );

		$payload = array(
			'wp_site_url'          => (string) ( $data['wp_site_url'] ?? home_url() ),
			'external_site_id'     => (string) ( $data['external_site_id'] ?? '' ),
			'site_token_encrypted' => (string) ( $data['site_token_encrypted'] ?? '' ),
			'license_key_masked'   => (string) ( $data['license_key_masked'] ?? '' ),
			'plan_tier'            => (string) ( $data['plan_tier'] ?? 'free' ),
			'plugin_version'       => (string) ( $data['plugin_version'] ?? AIIL_VERSION ),
			'connection_status'    => (string) ( $data['connection_status'] ?? 'disconnected' ),
			'updated_at'           => $now,
		);

		if ( $row ) {
			$this->update( (int) $row['id'], $payload );
			return;
		}

		$payload['created_at'] = $now;
		$this->insert( $payload );
	}

	/**
	 * Inserts row.
	 *
	 * @param array<string,mixed> $data Row data.
	 *
	 * @return bool
	 */
	private function insert( array $data ) {
		global $wpdb;

		$result = $wpdb->insert( $this->table, $data );
		return false !== $result;
	}

	/**
	 * Updates row.
	 *
	 * @param int                 $id Row ID.
	 * @param array<string,mixed> $data Row data.
	 *
	 * @return bool
	 */
	private function update( $id, array $data ) {
		global $wpdb;

		$result = $wpdb->update( $this->table, $data, array( 'id' => $id ) );
		return false !== $result;
	}
}
