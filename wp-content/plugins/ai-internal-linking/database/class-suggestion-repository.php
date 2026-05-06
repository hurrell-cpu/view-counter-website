<?php
/**
 * Repository for aiil_suggestion table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Suggestion_Repository {
	/**
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'aiil_suggestion';
	}

	/**
	 * Returns pending suggestions.
	 *
	 * @param int $limit Query limit.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public function get_pending( $limit = 50 ) {
		global $wpdb;
		$limit = max( 1, (int) $limit );

		$query = $wpdb->prepare( "SELECT * FROM {$this->table} WHERE status = %s ORDER BY confidence_score DESC LIMIT %d", 'pending', $limit );
		$rows  = $wpdb->get_results( $query, ARRAY_A );

		return is_array( $rows ) ? $rows : array();
	}
}
