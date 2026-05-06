<?php
/**
 * Plugin Name: AI Internal Linking Engine
 * Description: Foundation plugin for AI-powered internal linking with a SaaS backend.
 * Version: 0.1.0
 * Author: AIILE
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Text Domain: ai-internal-linking
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AIIL_VERSION', '0.1.0' );
define( 'AIIL_PLUGIN_FILE', __FILE__ );
define( 'AIIL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIIL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AIIL_OPTION_KEY', 'aiil_settings' );

require_once AIIL_PLUGIN_DIR . 'includes/class-loader.php';
require_once AIIL_PLUGIN_DIR . 'includes/class-hooks.php';
require_once AIIL_PLUGIN_DIR . 'includes/class-cron.php';
require_once AIIL_PLUGIN_DIR . 'database/class-schema.php';
require_once AIIL_PLUGIN_DIR . 'database/class-site-repository.php';

register_activation_hook( AIIL_PLUGIN_FILE, array( 'AIIL_Hooks', 'activate' ) );
register_deactivation_hook( AIIL_PLUGIN_FILE, array( 'AIIL_Hooks', 'deactivate' ) );

function aiil_run_plugin() {
	$loader = new AIIL_Loader();
	$loader->run();
}

aiil_run_plugin();
