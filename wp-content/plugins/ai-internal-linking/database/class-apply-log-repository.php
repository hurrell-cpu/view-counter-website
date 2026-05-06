<?php
/**
 * Repository for aiil_apply_log table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Apply_Log_Repository {
	/**
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'aiil_apply_log';
	}

	/**
	 * Writes apply log entry.
	 *
	 * @param array<string,mixed> $data Log data.
	 *
	 * @return bool
	 */
	public function create( array $data ) {
		global $wpdb;

		$payload = array(
			'suggestion_id'        => (int) ( $data['suggestion_id'] ?? 0 ),
			'post_id'              => (int) ( $data['post_id'] ?? 0 ),
			'before_hash'          => (string) ( $data['before_hash'] ?? '' ),
			'after_hash'           => (string) ( $data['after_hash'] ?? '' ),
			'rollback_payload_json'=> isset( $data['rollback_payload_json'] ) ? wp_json_encode( $data['rollback_payload_json'] ) : null,
			'applied_by_user_id'   => (int) ( $data['applied_by_user_id'] ?? get_current_user_id() ),
			'applied_at'           => current_time( 'mysql', true ),
		);

		$result = $wpdb->insert( $this->table, $payload );
		return false !== $result;
	}
}
