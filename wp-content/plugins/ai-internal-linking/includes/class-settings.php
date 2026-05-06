<?php
/**
 * Plugin settings storage and sanitization.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIIL_Settings {
	/**
	 * Returns all settings.
	 *
	 * @return array<string, string>
	 */
	public function all() {
		$defaults = array(
			'saas_base_url' => '',
			'license_key'   => '',
		);

		$settings = get_option( AIIL_OPTION_KEY, array() );
		if ( ! is_array( $settings ) ) {
			return $defaults;
		}

		return wp_parse_args( $settings, $defaults );
	}

	/**
	 * Updates settings.
	 *
	 * @param array<string, mixed> $input Input from request.
	 *
	 * @return array<string, string>
	 */
	public function update( array $input ) {
		$current = $this->all();

		$current['saas_base_url'] = $this->sanitize_base_url( $input['saas_base_url'] ?? '' );
		$current['license_key']   = sanitize_text_field( (string) ( $input['license_key'] ?? '' ) );

		update_option( AIIL_OPTION_KEY, $current, false );

		return $current;
	}

	/**
	 * Sanitizes SaaS base URL.
	 *
	 * @param string $url URL input.
	 *
	 * @return string
	 */
	private function sanitize_base_url( $url ) {
		$sanitized = esc_url_raw( trim( (string) $url ) );
		if ( empty( $sanitized ) ) {
			return '';
		}

		return untrailingslashit( $sanitized );
	}
}
