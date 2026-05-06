<?php
/**
 * SaaS API client.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_API_Client {
	/**
	 * Sends site registration request.
	 *
	 * @param string               $base_url SaaS base URL.
	 * @param array<string,string> $payload Request payload.
	 *
	 * @return array<string,mixed>
	 */
	public function register_site( $base_url, array $payload ) {
		$url      = untrailingslashit( $base_url ) . '/v1/sites/register';
		$response = wp_remote_post(
			$url,
			array(
				'timeout' => 20,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return array(
				'success' => false,
				'error'   => $response->get_error_message(),
			);
		}

		$status_code = (int) wp_remote_retrieve_response_code( $response );
		$body        = (string) wp_remote_retrieve_body( $response );
		$data        = json_decode( $body, true );

		if ( $status_code < 200 || $status_code >= 300 ) {
			return array(
				'success' => false,
				'error'   => is_array( $data ) && isset( $data['detail'] ) ? (string) $data['detail'] : __( 'Registration failed with remote server.', 'ai-internal-linking' ),
			);
		}

		if ( ! is_array( $data ) ) {
			return array(
				'success' => false,
				'error'   => __( 'Unexpected response from SaaS backend.', 'ai-internal-linking' ),
			);
		}

		return array(
			'success' => true,
			'data'    => $data,
		);
	}
}
