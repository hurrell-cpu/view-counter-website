<?php
/**
 * Settings page renderer and handlers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Settings_Page {
	/**
	 * @var AIIL_Settings
	 */
	private $settings;

	/**
	 * @var AIIL_Site_Repository
	 */
	private $site_repository;

	/**
	 * @var AIIL_Registration_Service
	 */
	private $registration_service;

	/**
	 * @param AIIL_Settings             $settings Settings object.
	 * @param AIIL_Site_Repository      $site_repository Site repository.
	 * @param AIIL_Registration_Service $registration_service Registration service.
	 */
	public function __construct( $settings, $site_repository, $registration_service ) {
		$this->settings             = $settings;
		$this->site_repository      = $site_repository;
		$this->registration_service = $registration_service;
	}

	/**
	 * Registers admin post handlers.
	 *
	 * @return void
	 */
	public function register_handlers() {
		add_action( 'admin_post_aiil_handle_settings', array( $this, 'handle_form_submit' ) );
	}

	/**
	 * Handles settings form submit.
	 *
	 * @return void
	 */
	public function handle_form_submit() {
		if ( ! AIIL_Capabilities::can_manage_plugin() ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'ai-internal-linking' ) );
		}

		check_admin_referer( 'aiil_handle_settings', 'aiil_nonce' );

		$settings = $this->settings->update( $_POST );
		$action   = sanitize_text_field( (string) ( $_POST['aiil_action'] ?? 'save' ) );

		if ( 'register' === $action ) {
			$result = $this->registration_service->register_current_site( $settings );
			$this->set_notice( $result['success'] ? 'success' : 'error', $result['message'] );
		} else {
			$this->set_notice( 'success', __( 'Settings saved.', 'ai-internal-linking' ) );
		}

		wp_safe_redirect( $this->settings_page_url() );
		exit;
	}

	/**
	 * Renders settings page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! AIIL_Capabilities::can_manage_plugin() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'ai-internal-linking' ) );
		}

		$settings = $this->settings->all();
		$site     = $this->site_repository->get_primary();

		echo '<div class="wrap">';
		echo '<h1>' . esc_html__( 'AI Internal Linking Settings', 'ai-internal-linking' ) . '</h1>';

		$this->render_notice();
		$this->render_status_card( $site );

		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="aiil_handle_settings" />';
		wp_nonce_field( 'aiil_handle_settings', 'aiil_nonce' );

		echo '<table class="form-table" role="presentation">';
		echo '<tr>';
		echo '<th scope="row"><label for="saas_base_url">' . esc_html__( 'SaaS Base URL', 'ai-internal-linking' ) . '</label></th>';
		echo '<td><input name="saas_base_url" id="saas_base_url" type="url" class="regular-text" value="' . esc_attr( $settings['saas_base_url'] ) . '" placeholder="http://localhost:8000" required /></td>';
		echo '</tr>';
		echo '<tr>';
		echo '<th scope="row"><label for="license_key">' . esc_html__( 'License Key', 'ai-internal-linking' ) . '</label></th>';
		echo '<td><input name="license_key" id="license_key" type="text" class="regular-text" value="' . esc_attr( $settings['license_key'] ) . '" required /></td>';
		echo '</tr>';
		echo '</table>';

		echo '<p class="submit">';
		echo '<button type="submit" name="aiil_action" value="save" class="button button-secondary">' . esc_html__( 'Save Settings', 'ai-internal-linking' ) . '</button> ';
		echo '<button type="submit" name="aiil_action" value="register" class="button button-primary">' . esc_html__( 'Register Site', 'ai-internal-linking' ) . '</button>';
		echo '</p>';
		echo '</form>';
		echo '</div>';
	}

	/**
	 * Renders connection status card.
	 *
	 * @param array<string, mixed>|null $site Site row.
	 *
	 * @return void
	 */
	private function render_status_card( $site ) {
		$status      = $site['connection_status'] ?? 'disconnected';
		$plan_tier   = $site['plan_tier'] ?? 'free';
		$external_id = $site['external_site_id'] ?? '';

		echo '<div style="background:#fff;border:1px solid #ccd0d4;padding:16px;margin:16px 0;max-width:700px;">';
		echo '<h2 style="margin-top:0;">' . esc_html__( 'Connection Status', 'ai-internal-linking' ) . '</h2>';
		echo '<p><strong>' . esc_html__( 'Status:', 'ai-internal-linking' ) . '</strong> ' . esc_html( ucfirst( (string) $status ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Plan:', 'ai-internal-linking' ) . '</strong> ' . esc_html( (string) $plan_tier ) . '</p>';
		echo '<p><strong>' . esc_html__( 'External Site ID:', 'ai-internal-linking' ) . '</strong> ' . esc_html( (string) $external_id ) . '</p>';
		echo '</div>';
	}

	/**
	 * Renders transient admin notice.
	 *
	 * @return void
	 */
	private function render_notice() {
		$notice = get_transient( 'aiil_admin_notice' );
		if ( ! is_array( $notice ) ) {
			return;
		}

		$type    = isset( $notice['type'] ) && 'error' === $notice['type'] ? 'error' : 'success';
		$message = isset( $notice['message'] ) ? (string) $notice['message'] : '';
		delete_transient( 'aiil_admin_notice' );

		echo '<div class="notice notice-' . esc_attr( $type ) . ' is-dismissible"><p>' . esc_html( $message ) . '</p></div>';
	}

	/**
	 * Sets transient admin notice.
	 *
	 * @param string $type Notice type.
	 * @param string $message Notice message.
	 *
	 * @return void
	 */
	private function set_notice( $type, $message ) {
		set_transient(
			'aiil_admin_notice',
			array(
				'type'    => $type,
				'message' => $message,
			),
			60
		);
	}

	/**
	 * Builds settings page URL.
	 *
	 * @return string
	 */
	private function settings_page_url() {
		return admin_url( 'admin.php?page=aiil-settings' );
	}
}
