<?php
/**
 * Dashboard page renderer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Dashboard_Page {
	/**
	 * Renders dashboard page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! AIIL_Capabilities::can_manage_plugin() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'ai-internal-linking' ) );
		}

		echo '<div class="wrap">';
		echo '<h1>' . esc_html__( 'AI Internal Linking Dashboard', 'ai-internal-linking' ) . '</h1>';
		echo '<p>' . esc_html__( 'Week 1 foundation is installed. Content sync and suggestion analytics will be added in Week 2.', 'ai-internal-linking' ) . '</p>';
		echo '</div>';
	}
}
