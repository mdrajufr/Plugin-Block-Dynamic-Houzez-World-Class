<?php
/**
 * Meta Fields Manager Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezMetaManager')) {

    class HouzezMetaManager {
        
        /**
         * Register property meta fields
         */
        public function register_property_meta_fields() {
            $meta_fields = array(
                'fave_property_price' => array(
                    'type' => 'number',
                    'description' => 'Property price in dollars',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_price')
                ),
                'fave_property_location' => array(
                    'type' => 'string',
                    'description' => 'Property location',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'fave_property_size' => array(
                    'type' => 'number',
                    'description' => 'Property size in square feet',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_size')
                ),
                'fave_property_bedrooms' => array(
                    'type' => 'integer',
                    'description' => 'Number of bedrooms',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_bedrooms')
                ),
                'fave_property_bathrooms' => array(
                    'type' => 'number',
                    'description' => 'Number of bathrooms',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_bathrooms')
                ),
                'fave_property_garage' => array(
                    'type' => 'integer',
                    'description' => 'Number of garage spaces',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_garage')
                ),
                'fave_property_year' => array(
                    'type' => 'integer',
                    'description' => 'Year built',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => array($this, 'sanitize_year')
                ),
                'fave_agents' => array(
                    'type' => 'string',
                    'description' => 'Property agent',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'fave_featured' => array(
                    'type' => 'boolean',
                    'description' => 'Is property featured',
                    'single' => true,
                    'show_in_rest' => true,
                    'default' => false
                )
            );
            
            foreach ($meta_fields as $key => $args) {
                register_post_meta('property', $key, $args);
            }
        }
        
        /**
         * Sanitize price field
         */
        public function sanitize_price($value) {
            $price = floatval($value);
            return $price >= 0 ? $price : 0;
        }
        
        /**
         * Sanitize size field
         */
        public function sanitize_size($value) {
            $size = floatval($value);
            return $size >= 0 ? $size : 0;
        }
        
        /**
         * Sanitize bedrooms field
         */
        public function sanitize_bedrooms($value) {
            $bedrooms = intval($value);
            return max(0, min(20, $bedrooms));
        }
        
        /**
         * Sanitize bathrooms field
         */
        public function sanitize_bathrooms($value) {
            $bathrooms = floatval($value);
            return max(0, min(10, $bathrooms));
        }
        
        /**
         * Sanitize garage field
         */
        public function sanitize_garage($value) {
            $garage = intval($value);
            return max(0, min(10, $garage));
        }
        
        /**
         * Sanitize year field
         */
        public function sanitize_year($value) {
            $year = intval($value);
            $current_year = (int) date('Y');
            return max(1800, min($current_year + 5, $year));
        }
    }

}