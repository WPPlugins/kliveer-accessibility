<?php
/**
 * Plugin Name:       Kliveer Accessibility
 * Plugin URI:        https://kliveer.cloud/en/
 * Description:       Adds the Kliveer accessibility button to every page: visitors adapt text, contrast, colours, animations and reading to their needs. No cookies, no consent needed.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            sharkstudio
 * Author URI:        https://www.sharkstudio.it/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kliveer-accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KLIVEER_ACCESSIBILITY_VERSION', '1.0.0' );
define( 'KLIVEER_ACCESSIBILITY_FILE', __FILE__ );
define( 'KLIVEER_ACCESSIBILITY_DIR', plugin_dir_path( __FILE__ ) );

require_once KLIVEER_ACCESSIBILITY_DIR . 'includes/class-kliveer-accessibility-code.php';
require_once KLIVEER_ACCESSIBILITY_DIR . 'includes/class-kliveer-accessibility-settings.php';
require_once KLIVEER_ACCESSIBILITY_DIR . 'includes/class-kliveer-accessibility-frontend.php';

Kliveer_Accessibility_Frontend::init();

if ( is_admin() ) {
	require_once KLIVEER_ACCESSIBILITY_DIR . 'includes/class-kliveer-accessibility-admin.php';
	Kliveer_Accessibility_Admin::init();
}
