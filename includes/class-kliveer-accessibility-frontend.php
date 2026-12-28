<?php
/**
 * Loads the Kliveer accessibility button on the public pages.
 *
 * The button and its panel adapt the page (text size, contrast, reading aloud, animations…). The visitor's choices
 * stay in their browser (localStorage, technical storage), so it loads without consent. The panel follows the
 * language of the page (html lang).
 *
 * @package Kliveer_Accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Kliveer_Accessibility_Frontend {

	const HANDLE = 'kliveer-accessibility';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'script_attributes' ), 10, 2 );
	}

	/**
	 * Enqueues the button script when the service is on.
	 */
	public static function enqueue() {
		if ( ! Kliveer_Accessibility_Settings::active() ) {
			return;
		}
		$code = Kliveer_Accessibility_Settings::code();
		// The script is the Kliveer service itself, kept up to date by Kliveer: no local copy, no version.
		$args = array(
			'in_footer' => true,
			'strategy'  => 'defer',
		);
		wp_enqueue_script( self::HANDLE, $code['server'] . Kliveer_Accessibility_Code::SCRIPT, array(), null, $args ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	/**
	 * Adds the site code to the script tag.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Script handle.
	 * @return string
	 */
	public static function script_attributes( $tag, $handle ) {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}
		$code = Kliveer_Accessibility_Settings::code();
		if ( null === $code ) {
			return $tag;
		}
		// No cookies and no tracking: consent tools with automatic blocking (Cookiebot) must let it through.
		$attributes = ' data-kvacc-token="' . esc_attr( $code['token'] ) . '" data-cookieconsent="ignore"';

		return (string) preg_replace( '/<script\b/', '<script' . $attributes, $tag, 1 );
	}
}
