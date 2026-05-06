<?php
/**
 * Site registration service.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Registration_Service {
	/**
	 * @var AIIL_Settings
	 */
	private $settings;

	/**
	 * @var AIIL_Site_Repository
	 */
	private $site_repository;

	/**
	 * @var AIIL_Sync_Log_Repository
	 */
	private $sync_log_repository;

	/**
	 * @var AIIL_API_Client
	 */
	private $api_client;

	/**
	 * @param AIIL_Settings            $settings Settings object.
	 * @param AIIL_Site_Repository     $site_repository Site repository.
	 * @param AIIL_Sync_Log_Repository $sync_log_repository Log repository.
	 * @param AIIL_API_Client          $api_client API client.
	 */
	public function __construct( $settings, $site_repository, $sync_log_repository, $api_client ) {
		$this->settings            = $settings;
		$this->site_repository     = $site_repository;
		$this->sync_log_repository = $sync_log_repository;
		$this->api_client          = $api_client;
	}

	/**
	 * Registers current site with backend.
	 *
	 * @param array<string,string> $settings Current settings.
	 *
	 * @return array<string,mixed>
	 */
	public function register_current_site( array $settings ) {
		$base_url    = trim( (string) ( $settings['saas_base_url'] ?? '' ) );
		$license_key = trim( (string) ( $settings['license_key'] ?? '' ) );

		if ( empty( $base_url ) || empty( $license_key ) ) {
			return array(
				'success' => false,
				'message' => __( 'Please provide SaaS base URL and license key.', 'ai-internal-linking' ),
			);
		}

		$payload = array(
			'domain'         => wp_parse_url( home_url(), PHP_URL_HOST ) ?: home_url(),
			'cms'            => 'wordpress',
			'plugin_version' => AIIL_VERSION,
			'license_key'    => $license_key,
		);

		$response = $this->api_client->register_site( $base_url, $payload );

		if ( empty( $response['success'] ) ) {
			$error = isset( $response['error'] ) ? (string) $response['error'] : __( 'Unknown registration error.', 'ai-internal-linking' );
			$this->sync_log_repository->log( 'registration_failed', 'error', $error, $payload );

			return array(
				'success' => false,
				'message' => sprintf( __( 'Site registration failed: %s', 'ai-internal-linking' ), $error ),
			);
		}

		$data = $response['data'];

		$this->site_repository->update_registration_data(
			array(
				'wp_site_url'          => home_url(),
				'external_site_id'     => (string) ( $data['site_id'] ?? '' ),
				'site_token_encrypted' => $this->encrypt_token( (string) ( $data['site_token'] ?? '' ) ),
				'license_key_masked'   => $this->mask_license_key( $license_key ),
				'plan_tier'            => (string) ( $data['plan_tier'] ?? 'free' ),
				'plugin_version'       => AIIL_VERSION,
				'connection_status'    => (string) ( $data['connection_status'] ?? 'connected' ),
			)
		);

		$this->sync_log_repository->log( 'registration_success', 'info', 'Site registration completed.', array( 'site_id' => (string) ( $data['site_id'] ?? '' ) ) );

		return array(
			'success' => true,
			'message' => __( 'Site successfully registered and connected.', 'ai-internal-linking' ),
		);
	}

	/**
	 * Masks license key for local storage.
	 *
	 * @param string $license_key Raw license key.
	 *
	 * @return string
	 */
	private function mask_license_key( $license_key ) {
		$length = strlen( $license_key );
		if ( $length <= 4 ) {
			return str_repeat( '*', $length );
		}

		return substr( $license_key, 0, 2 ) . str_repeat( '*', $length - 4 ) . substr( $license_key, -2 );
	}

	/**
	 * Encrypts site token when OpenSSL is available.
	 *
	 * @param string $token Raw token.
	 *
	 * @return string
	 */
	private function encrypt_token( $token ) {
		if ( empty( $token ) ) {
			return '';
		}

		$key = wp_salt( 'auth' );
		if ( function_exists( 'openssl_encrypt' ) ) {
			$iv_length = openssl_cipher_iv_length( 'aes-256-cbc' );
			$iv        = random_bytes( $iv_length );
			$encrypted = openssl_encrypt( $token, 'aes-256-cbc', $key, 0, $iv );
			if ( false !== $encrypted ) {
				return base64_encode( $iv . '::' . $encrypted );
			}
		}

		return base64_encode( $token );
	}
}
