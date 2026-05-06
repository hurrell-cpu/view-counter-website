<?php
/**
 * Activation and deactivation hooks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Hooks {
	/**
	 * Runs plugin activation routines.
	 *
	 * @return void
	 */
	public static function activate() {
		AIIL_Schema::create_tables();

		$repo = new AIIL_Site_Repository();
		$repo->ensure_default_record();
	}

	/**
	 * Runs plugin deactivation routines.
	 *
	 * @return void
	 */
	public static function deactivate() {
		wp_clear_scheduled_hook( AIIL_Cron::CRON_HOOK );
	}
}
