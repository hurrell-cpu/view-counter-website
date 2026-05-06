<?php
/**
 * Repository for aiil_sync_log table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Sync_Log_Repository {
	/**
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'aiil_sync_log';
	}

	/**
	 * Writes sync log entry.
	 *
	 * @param string               $event_type Event type.
	 * @param string               $severity Severity level.
	 * @param string               $message Message body.
	 * @param array<string, mixed> $context Context payload.
	 *
	 * @return bool
	 */
	public function log( $event_type, $severity, $message, array $context = array() ) {
		global $wpdb;

		$payload = array(
			'event_type'   => sanitize_text_field( (string) $event_type ),
			'severity'     => sanitize_text_field( (string) $severity ),
			'message'      => (string) $message,
			'context_json' => ! empty( $context ) ? wp_json_encode( $context ) : null,
			'created_at'   => current_time( 'mysql', true ),
		);

		$result = $wpdb->insert( $this->table, $payload );
		return false !== $result;
	}
}
