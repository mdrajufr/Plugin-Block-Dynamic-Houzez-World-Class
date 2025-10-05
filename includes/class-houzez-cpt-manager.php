<?php
/**
 * Custom Post Type Manager Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezCPTManager')) {

    class HouzezCPTManager {
        
        /**
         * Register Property Custom Post Type
         */
        public function register_property_cpt() {
            $labels = $this->get_property_labels();
            $args = $this->get_property_args($labels);
            
            try {
                register_post_type('property', $args);
            } catch (Exception $e) {
                error_log('Houzez: Failed to register property CPT - ' . $e->getMessage());
            }
        }
        
        /**
         * Get property CPT labels
         */
        private function get_property_labels() {
            return array(
                'name'                  => _x('Properties', 'post type general name', 'houzez'),
                'singular_name'         => _x('Property', 'post type singular name', 'houzez'),
                'menu_name'             => __('Properties', 'houzez'),
                'name_admin_bar'        => __('Property', 'houzez'),
                'add_new'               => _x('Add New', 'property', 'houzez'),
                'add_new_item'          => __('Add New Property', 'houzez'),
                'new_item'              => __('New Property', 'houzez'),
                'edit_item'             => __('Edit Property', 'houzez'),
                'view_item'             => __('View Property', 'houzez'),
                'all_items'             => __('All Properties', 'houzez'),
                'search_items'          => __('Search Properties', 'houzez'),
                'not_found'             => __('No Properties found.', 'houzez'),
                'not_found_in_trash'    => __('No Properties found in Trash.', 'houzez')
            );
        }
        
        /**
         * Get property CPT arguments
         */
        private function get_property_args($labels) {
            return array(
                'label'         => __('Property', 'houzez'),
                'labels'        => $labels,
                'public'        => true,
                'show_ui'       => true,
                'show_in_menu'  => true,
                'menu_position' => 5,
                'menu_icon'     => 'dashicons-admin-home',
                'show_in_rest'  => true,
                'has_archive'   => true,
                'rewrite'       => array('slug' => 'properties'),
                'supports'      => $this->get_property_supports(),
                'taxonomies'    => array('property_category', 'property_status', 'property_type'),
                'capability_type' => 'post',
                'map_meta_cap'  => true,
            );
        }
        
        /**
         * Get property CPT supported features
         */
        private function get_property_supports() {
            return array(
                'title',
                'editor',
                'excerpt',
                'thumbnail',
                'revisions',
                'author',
                'comments',
                'custom-fields',
                'page-attributes'
            );
        }
    }

}