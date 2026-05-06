<?php
/**
 * Repository for aiil_page_state table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Page_State_Repository {
	/**
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'aiil_page_state';
	}

	/**
	 * Upserts page state row.
	 *
	 * @param array<string,mixed> $data State data.
	 *
	 * @return bool
	 */
	public function upsert( array $data ) {
		global $wpdb;

		$post_id = (int) ( $data['post_id'] ?? 0 );
		if ( $post_id <= 0 ) {
			return false;
		}

		$existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$this->table} WHERE post_id = %d", $post_id ) );
		$now      = current_time( 'mysql', true );

		$payload = array(
			'post_id'         => $post_id,
			'remote_page_id'  => (string) ( $data['remote_page_id'] ?? '' ),
			'content_hash'    => (string) ( $data['content_hash'] ?? '' ),
			'sync_status'     => (string) ( $data['sync_status'] ?? 'pending' ),
			'last_scanned_at' => $data['last_scanned_at'] ?? null,
			'last_synced_at'  => $data['last_synced_at'] ?? null,
			'last_error'      => (string) ( $data['last_error'] ?? '' ),
			'updated_at'      => $now,
		);

		if ( $existing ) {
			$result = $wpdb->update( $this->table, $payload, array( 'id' => (int) $existing ) );
			return false !== $result;
		}

		$payload['created_at'] = $now;
		$result                = $wpdb->insert( $this->table, $payload );
		return false !== $result;
	}
}
