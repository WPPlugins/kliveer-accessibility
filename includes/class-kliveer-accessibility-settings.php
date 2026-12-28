<?php
/**
 * Plugin settings (one option, "kliveer_accessibility").
 *
 * @package Kliveer_Accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Kliveer_Accessibility_Settings {

	const OPTION = 'kliveer_accessibility';

	/**
	 * Default values.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'enabled' => false,
			'code'    => '',
		);
	}

	/**
	 * Saved settings merged with the defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function all() {
		$saved = get_option( self::OPTION, array() );

		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * One setting.
	 *
	 * @param string $key Setting name.
	 * @return mixed
	 */
	public static function get( $key ) {
		$all = self::all();

		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Valid site code, whether or not the button is switched on.
	 *
	 * @return array{server: string, token: string}|null
	 */
	public static function code() {
		return Kliveer_Accessibility_Code::parse( (string) self::get( 'code' ) );
	}

	/**
	 * The button is switched on and has a valid site code.
	 *
	 * @return bool
	 */
	public static function active() {
		return (bool) self::get( 'enabled' ) && null !== self::code();
	}
}
