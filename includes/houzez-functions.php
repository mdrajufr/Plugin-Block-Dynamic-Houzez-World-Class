<?php
/**
 * Helper functions for Houzez plugin
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Get property meta value with fallback
 */
function houzez_get_property_meta($post_id, $meta_key, $default = '') {
    $value = get_post_meta($post_id, $meta_key, true);
    return $value !== '' ? $value : $default;
}

/**
 * Format property price
 */
function houzez_format_price($price) {
    if (empty($price)) {
        return '';
    }
    
    return '$' . number_format(floatval($price));
}

/**
 * Check if property is featured
 */
function houzez_is_featured($post_id) {
    return (bool) get_post_meta($post_id, 'fave_featured', true);
}

/**
 * Get properties query args
 */
function houzez_get_properties_query_args($args = array()) {
    $defaults = array(
        'post_type' => 'property',
        'post_status' => 'publish',
        'posts_per_page' => HouzezConstants::DEFAULT_POSTS_TO_SHOW,
        'order' => HouzezConstants::DEFAULT_ORDER,
        'orderby' => HouzezConstants::DEFAULT_ORDER_BY,
    );
    
    return wp_parse_args($args, $defaults);
}