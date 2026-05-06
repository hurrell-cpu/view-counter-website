<?php
/**
 * Cron placeholder for future background tasks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Cron {
	const CRON_HOOK = 'aiil_cron_tick';

	/**
	 * Registers cron hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_action( self::CRON_HOOK, array( $this, 'handle_tick' ) );
	}

	/**
	 * Handles scheduled work.
	 *
	 * @return void
	 */
	public function handle_tick() {
		// Reserved for Week 2 background sync tasks.
	}
}
