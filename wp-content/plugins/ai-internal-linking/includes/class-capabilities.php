<?php
/**
 * Capability helper.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Capabilities {
	const CAPABILITY = 'manage_options';

	/**
	 * Checks whether current user can manage plugin.
	 *
	 * @return bool
	 */
	public static function can_manage_plugin() {
		return current_user_can( self::CAPABILITY );
	}
}
