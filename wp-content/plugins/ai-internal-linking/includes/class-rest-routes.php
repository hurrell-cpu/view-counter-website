<?php
/**
 * REST route registration placeholder for future features.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_REST_Routes {
	/**
	 * Registers REST API hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Registers routes.
	 *
	 * @return void
	 */
	public function register_routes() {
		// Reserved for Week 2 ingestion and sync routes.
	}
}
