<?php
/**
 * Reads what the site owner pastes from Kliveer: the whole <script> line or just the site code.
 *
 * Only the site code is kept: the tag printed on the site is always rebuilt from it and from the fixed Kliveer
 * address, never copied from the pasted HTML, so no foreign attribute, script or server can end up in the pages.
 * The site code ("a<id>.<20 hex characters>", data-kvacc-token) is signed by Kliveer and bound to the site.
 *
 * @package Kliveer_Accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Kliveer_Accessibility_Code {

	const SERVER         = 'https://kliveer.cloud/';
	const ALLOWED_HOSTS  = array( 'kliveer.cloud', 'www.kliveer.cloud' );
	const TOKEN          = '/\b(a\d{1,10}\.[a-f0-9]{20})\b/';
	const SCRIPT         = 'webservice/accessibilita/kv-accessibilita.js';

	/**
	 * Site code found in the pasted text. A line that loads a script from any other server is refused.
	 *
	 * @param string $input Pasted line or site code.
	 * @return array{server: string, token: string}|null Null when there is no valid site code or the script is not from Kliveer.
	 */
	public static function parse( $input ) {
		$input = trim( (string) $input );
		if ( '' === $input || ! preg_match( self::TOKEN, $input, $token ) ) {
			return null;
		}

		if ( preg_match_all( '#\bsrc\s*=\s*["\']?([^"\'\s>]*)#i', $input, $sources ) ) {
			foreach ( $sources[1] as $source ) {
				if ( ! self::is_kliveer_script( $source ) ) {
					return null;
				}
			}
		}

		return array(
			'server' => self::SERVER,
			'token'  => $token[1],
		);
	}

	/**
	 * The address is the Kliveer script on one of the allowed hosts, over HTTPS.
	 *
	 * @param string $url Script address found in the pasted line.
	 * @return bool
	 */
	private static function is_kliveer_script( $url ) {
		$parts = wp_parse_url( $url );

		return is_array( $parts )
			&& isset( $parts['scheme'], $parts['host'], $parts['path'] )
			&& 'https' === strtolower( $parts['scheme'] )
			&& in_array( strtolower( $parts['host'] ), self::ALLOWED_HOSTS, true )
			&& ! isset( $parts['user'] ) && ! isset( $parts['pass'] ) && ! isset( $parts['port'] )
			&& '/' . self::SCRIPT === $parts['path'];
	}
}
