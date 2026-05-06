<?php
/**
 * Suggestions page renderer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Suggestions_Page {
	/**
	 * Renders suggestions page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! AIIL_Capabilities::can_manage_plugin() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'ai-internal-linking' ) );
		}

		echo '<div class="wrap">';
		echo '<h1>' . esc_html__( 'AI Link Suggestions', 'ai-internal-linking' ) . '</h1>';
		echo '<p>' . esc_html__( 'Suggestion generation is planned for Week 3+. This page is intentionally a skeleton for Week 1.', 'ai-internal-linking' ) . '</p>';
		echo '</div>';
	}
}
