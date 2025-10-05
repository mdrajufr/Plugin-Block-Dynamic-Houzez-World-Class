<?php
/**
 * Houzez Constants Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezConstants')) {

    class HouzezConstants {
        // Image size constants
        const IMAGE_SIZE_THUMBNAIL = 'thumbnail';
        const IMAGE_SIZE_MEDIUM = 'medium';
        const IMAGE_SIZE_MEDIUM_LARGE = 'medium_large';
        const IMAGE_SIZE_LARGE = 'large';
        const IMAGE_SIZE_FULL = 'full';
        
        // Cache and limits
        const CACHE_EXPIRATION = 15 * MINUTE_IN_SECONDS;
        const MAX_POSTS_TO_SHOW = 50;
        const MAX_COLUMNS = 6;
        const MAX_EXCERPT_LENGTH = 100;
        
        // Block attributes defaults
        const DEFAULT_POSTS_TO_SHOW = 6;
        const DEFAULT_COLUMNS = 3;
        const DEFAULT_EXCERPT_LENGTH = 20;
        const DEFAULT_ORDER = 'DESC';
        const DEFAULT_ORDER_BY = 'date';
        const DEFAULT_LAYOUT = 'grid';
        const DEFAULT_IMAGE_SIZE = 'medium_large';
        
        // Plugin info
        const VERSION = '0.1.0';
        const MIN_WP_VERSION = '6.7';
        const MIN_PHP_VERSION = '7.4';
    }

}