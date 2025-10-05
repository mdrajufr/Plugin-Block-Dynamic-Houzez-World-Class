<?php
/**
 * Taxonomy Manager Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezTaxonomyManager')) {

    class HouzezTaxonomyManager {
        
        /**
         * Register Property Category Taxonomy
         */
        public function register_property_taxonomy() {
            $labels = $this->get_category_labels();
            $args = $this->get_taxonomy_args($labels);
            register_taxonomy('property_category', array('property'), $args);
        }
        
        /**
         * Register Property Status Taxonomy
         */
        public function register_property_status() {
            $labels = $this->get_status_labels();
            $args = $this->get_taxonomy_args($labels);
            register_taxonomy('property_status', array('property'), $args);
            $this->register_default_status_terms();
        }
        
        /**
         * Register Property Type Taxonomy
         */
        public function register_property_type() {
            $labels = $this->get_type_labels();
            $args = $this->get_taxonomy_args($labels);
            register_taxonomy('property_type', array('property'), $args);
            $this->register_default_type_terms();
        }
        
        /**
         * Get category taxonomy labels
         */
        private function get_category_labels() {
            return array(
                'name'              => _x('Property Categories', 'taxonomy general name', 'houzez'),
                'singular_name'     => _x('Property Category', 'taxonomy singular name', 'houzez'),
                'search_items'      => __('Search Property Categories', 'houzez'),
                'all_items'         => __('All Property Categories', 'houzez'),
                'parent_item'       => __('Parent Property Category', 'houzez'),
                'parent_item_colon' => __('Parent Property Category:', 'houzez'),
                'edit_item'         => __('Edit Property Category', 'houzez'),
                'update_item'       => __('Update Property Category', 'houzez'),
                'add_new_item'      => __('Add New Property Category', 'houzez'),
                'new_item_name'     => __('New Property Category Name', 'houzez'),
                'menu_name'         => __('Property Categories', 'houzez'),
            );
        }
        
        /**
         * Get status taxonomy labels
         */
        private function get_status_labels() {
            return array(
                'name'              => _x('Property Status', 'taxonomy general name', 'houzez'),
                'singular_name'     => _x('Property Status', 'taxonomy singular name', 'houzez'),
                'search_items'      => __('Search Property Status', 'houzez'),
                'all_items'         => __('All Property Status', 'houzez'),
                'parent_item'       => __('Parent Property Status', 'houzez'),
                'parent_item_colon' => __('Parent Property Status:', 'houzez'),
                'edit_item'         => __('Edit Property Status', 'houzez'),
                'update_item'       => __('Update Property Status', 'houzez'),
                'add_new_item'      => __('Add New Property Status', 'houzez'),
                'new_item_name'     => __('New Property Status Name', 'houzez'),
                'menu_name'         => __('Property Status', 'houzez'),
            );
        }
        
        /**
         * Get type taxonomy labels
         */
        private function get_type_labels() {
            return array(
                'name'              => _x('Property Types', 'taxonomy general name', 'houzez'),
                'singular_name'     => _x('Property Type', 'taxonomy singular name', 'houzez'),
                'search_items'      => __('Search Property Types', 'houzez'),
                'all_items'         => __('All Property Types', 'houzez'),
                'parent_item'       => __('Parent Property Type', 'houzez'),
                'parent_item_colon' => __('Parent Property Type:', 'houzez'),
                'edit_item'         => __('Edit Property Type', 'houzez'),
                'update_item'       => __('Update Property Type', 'houzez'),
                'add_new_item'      => __('Add New Property Type', 'houzez'),
                'new_item_name'     => __('New Property Type Name', 'houzez'),
                'menu_name'         => __('Property Types', 'houzez'),
            );
        }
        
        /**
         * Get taxonomy arguments
         */
        private function get_taxonomy_args($labels) {
            return array(
                'hierarchical'      => true,
                'labels'            => $labels,
                'show_ui'           => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'query_var'         => true,
                'rewrite'           => array('slug' => 'property-category'),
                'capabilities'      => array(
                    'manage_terms'  => 'manage_categories',
                    'edit_terms'    => 'manage_categories',
                    'delete_terms'  => 'manage_categories',
                    'assign_terms'  => 'edit_posts'
                )
            );
        }
        
        /**
         * Register default status terms
         */
        private function register_default_status_terms() {
            $default_terms = array(
                'for-sale'   => __('For Sale', 'houzez'),
                'for-rent'   => __('For Rent', 'houzez'),
                'sold'       => __('Sold', 'houzez'),
                'rented'     => __('Rented', 'houzez')
            );
            
            foreach ($default_terms as $slug => $name) {
                if (!term_exists($slug, 'property_status')) {
                    wp_insert_term($name, 'property_status', array('slug' => $slug));
                }
            }
        }
        
        /**
         * Register default type terms
         */
        private function register_default_type_terms() {
            $default_terms = array(
                'house'      => __('House', 'houzez'),
                'apartment'  => __('Apartment', 'houzez'),
                'condo'      => __('Condo', 'houzez'),
                'villa'      => __('Villa', 'houzez'),
                'commercial' => __('Commercial', 'houzez'),
                'land'       => __('Land', 'houzez')
            );
            
            foreach ($default_terms as $slug => $name) {
                if (!term_exists($slug, 'property_type')) {
                    wp_insert_term($name, 'property_type', array('slug' => $slug));
                }
            }
        }
    }

}