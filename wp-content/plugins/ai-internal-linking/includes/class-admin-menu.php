<?php
/**
 * Admin menu registration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Admin_Menu {
	/**
	 * @var AIIL_Dashboard_Page
	 */
	private $dashboard_page;

	/**
	 * @var AIIL_Suggestions_Page
	 */
	private $suggestions_page;

	/**
	 * @var AIIL_Settings_Page
	 */
	private $settings_page;

	/**
	 * @param AIIL_Dashboard_Page   $dashboard_page Dashboard page.
	 * @param AIIL_Suggestions_Page $suggestions_page Suggestions page.
	 * @param AIIL_Settings_Page    $settings_page Settings page.
	 */
	public function __construct( $dashboard_page, $suggestions_page, $settings_page ) {
		$this->dashboard_page   = $dashboard_page;
		$this->suggestions_page = $suggestions_page;
		$this->settings_page    = $settings_page;
	}

	/**
	 * Registers hooks for menu setup.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	/**
	 * Registers plugin admin menu and submenus.
	 *
	 * @return void
	 */
	public function register_menu() {
		if ( ! AIIL_Capabilities::can_manage_plugin() ) {
			return;
		}

		add_menu_page(
			__( 'AI Linking', 'ai-internal-linking' ),
			__( 'AI Linking', 'ai-internal-linking' ),
			AIIL_Capabilities::CAPABILITY,
			'aiil-dashboard',
			array( $this->dashboard_page, 'render' ),
			'dashicons-admin-links',
			65
		);

		add_submenu_page(
			'aiil-dashboard',
			__( 'Dashboard', 'ai-internal-linking' ),
			__( 'Dashboard', 'ai-internal-linking' ),
			AIIL_Capabilities::CAPABILITY,
			'aiil-dashboard',
			array( $this->dashboard_page, 'render' )
		);

		add_submenu_page(
			'aiil-dashboard',
			__( 'Suggestions', 'ai-internal-linking' ),
			__( 'Suggestions', 'ai-internal-linking' ),
			AIIL_Capabilities::CAPABILITY,
			'aiil-suggestions',
			array( $this->suggestions_page, 'render' )
		);

		add_submenu_page(
			'aiil-dashboard',
			__( 'Settings', 'ai-internal-linking' ),
			__( 'Settings', 'ai-internal-linking' ),
			AIIL_Capabilities::CAPABILITY,
			'aiil-settings',
			array( $this->settings_page, 'render' )
		);
	}
}
