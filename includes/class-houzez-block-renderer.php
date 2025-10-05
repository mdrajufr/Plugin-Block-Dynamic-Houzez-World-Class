<?php
/**
 * Block Renderer Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezBlockRenderer')) {

    class HouzezBlockRenderer {
        
        /**
         * Render properties block
         */
        public static function render_properties_block($attributes) {
            // Your block rendering logic here
            ob_start();
            
            // Include the renderer file from src/houzez/
            if (file_exists(HOUZEZ_PLUGIN_PATH . 'src/houzez/render.php')) {
                include HOUZEZ_PLUGIN_PATH . 'src/houzez/render.php';
            } else {
                echo '<p>Properties block renderer not found.</p>';
            }
            
            return ob_get_clean();
        }
    }

}