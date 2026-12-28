<?php
/**
 * Removes the plugin settings when the plugin is deleted.
 *
 * @package Kliveer_Accessibility
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kliveer_accessibility' );
