<?php
/**
 * Plugin loader and dependency wiring.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Loader {
	/**
	 * Bootstraps all runtime classes.
	 *
	 * @return void
	 */
	public function run() {
		require_once AIIL_PLUGIN_DIR . 'includes/class-settings.php';
		require_once AIIL_PLUGIN_DIR . 'includes/class-capabilities.php';
		require_once AIIL_PLUGIN_DIR . 'includes/class-admin-menu.php';
		require_once AIIL_PLUGIN_DIR . 'includes/class-rest-routes.php';
		require_once AIIL_PLUGIN_DIR . 'includes/class-cron.php';

		require_once AIIL_PLUGIN_DIR . 'admin/class-dashboard-page.php';
		require_once AIIL_PLUGIN_DIR . 'admin/class-suggestions-page.php';
		require_once AIIL_PLUGIN_DIR . 'admin/class-settings-page.php';

		require_once AIIL_PLUGIN_DIR . 'database/class-site-repository.php';
		require_once AIIL_PLUGIN_DIR . 'database/class-page-state-repository.php';
		require_once AIIL_PLUGIN_DIR . 'database/class-suggestion-repository.php';
		require_once AIIL_PLUGIN_DIR . 'database/class-apply-log-repository.php';
		require_once AIIL_PLUGIN_DIR . 'database/class-sync-log-repository.php';

		require_once AIIL_PLUGIN_DIR . 'core/class-api-client.php';
		require_once AIIL_PLUGIN_DIR . 'core/class-registration-service.php';
		require_once AIIL_PLUGIN_DIR . 'core/class-sync-manager.php';
		require_once AIIL_PLUGIN_DIR . 'core/class-local-cache.php';

		$settings      = new AIIL_Settings();
		$site_repo     = new AIIL_Site_Repository();
		$sync_log_repo = new AIIL_Sync_Log_Repository();
		$api_client    = new AIIL_API_Client();

		$registration_service = new AIIL_Registration_Service(
			$settings,
			$site_repo,
			$sync_log_repo,
			$api_client
		);

		$dashboard_page   = new AIIL_Dashboard_Page();
		$suggestions_page = new AIIL_Suggestions_Page();
		$settings_page    = new AIIL_Settings_Page( $settings, $site_repo, $registration_service );

		$admin_menu = new AIIL_Admin_Menu( $dashboard_page, $suggestions_page, $settings_page );
		$rest       = new AIIL_REST_Routes();
		$cron       = new AIIL_Cron();

		$admin_menu->register();
		$settings_page->register_handlers();
		$rest->register();
		$cron->register();
	}
}
