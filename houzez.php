<?php
/**
 * 
 * Description:       Advanced property management system with Gutenberg blocks.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       houzez
 *
 * @package CreateBlock
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Prevent multiple class declarations
if (!class_exists('HouzezPlugin')) {

    // Define plugin constants
    define('HOUZEZ_PLUGIN_URL', plugin_dir_url(__FILE__));
    define('HOUZEZ_PLUGIN_PATH', plugin_dir_path(__FILE__));
    define('HOUZEZ_VERSION', '0.1.0');

    // Include required files
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-constants.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-cpt-manager.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-taxonomy-manager.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-meta-manager.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-block-renderer.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/class-houzez-plugin.php';
    require_once HOUZEZ_PLUGIN_PATH . 'includes/houzez-functions.php';

    /**
     * Initialize the plugin
     */
    function houzez_plugin_init() {
        return HouzezPlugin::get_instance();
    }

    // Start the plugin
    add_action('plugins_loaded', 'houzez_plugin_init');

    /**
     * Helper function to get plugin instance
     */
    function houzez() {
        return HouzezPlugin::get_instance();
    }

} // End class_exists check