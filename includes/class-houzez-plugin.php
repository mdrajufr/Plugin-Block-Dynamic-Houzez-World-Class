<?php
/**
 * Main Plugin Class
 * 
 * @package Houzez
 */

if (! defined('ABSPATH')) {
    exit;
}

if (!class_exists('HouzezPlugin')) {

    class HouzezPlugin {
        
        private static $instance = null;
        
        private $cpt_manager;
        private $taxonomy_manager;
        private $meta_manager;
        
        public static function get_instance() {
            if (null === self::$instance) {
                self::$instance = new self();
            }
            return self::$instance;
        }
        
        private function __construct() {
            $this->check_requirements();
            $this->init_managers();
            $this->init_hooks();
        }
        
        private function check_requirements() {
            global $wp_version;
            
            if (version_compare(PHP_VERSION, HouzezConstants::MIN_PHP_VERSION, '<')) {
                add_action('admin_notices', array($this, 'php_version_notice'));
                return;
            }
            
            if (version_compare($wp_version, HouzezConstants::MIN_WP_VERSION, '<')) {
                add_action('admin_notices', array($this, 'wp_version_notice'));
                return;
            }
        }
        
        public function php_version_notice() {
            ?>
            <div class="notice notice-error">
                <p><?php 
                    printf(
                        __('Houzez requires PHP version %s or higher. You are running version %s.', 'houzez'),
                        HouzezConstants::MIN_PHP_VERSION,
                        PHP_VERSION
                    );
                ?></p>
            </div>
            <?php
        }
        
        public function wp_version_notice() {
            global $wp_version;
            ?>
            <div class="notice notice-error">
                <p><?php 
                    printf(
                        __('Houzez requires WordPress version %s or higher. You are running version %s.', 'houzez'),
                        HouzezConstants::MIN_WP_VERSION,
                        $wp_version
                    );
                ?></p>
            </div>
            <?php
        }
        
        private function init_managers() {
            $this->cpt_manager = new HouzezCPTManager();
            $this->taxonomy_manager = new HouzezTaxonomyManager();
            $this->meta_manager = new HouzezMetaManager();
        }
        
        private function init_hooks() {
            add_action('init', array($this, 'init'));
            add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
            register_activation_hook(HOUZEZ_PLUGIN_PATH . 'houzez.php', array($this, 'activate'));
            register_deactivation_hook(HOUZEZ_PLUGIN_PATH . 'houzez.php', array($this, 'deactivate'));
        }
        
        public function activate() {
            $this->init();
            flush_rewrite_rules();
            
            if (!get_option('houzez_activated')) {
                update_option('houzez_activated', time());
            }
        }
        
        public function deactivate() {
            flush_rewrite_rules();
            $this->clear_transients();
        }
        
        private function clear_transients() {
            global $wpdb;
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                    '_transient_houzez_properties_%'
                )
            );
        }
        
        public function init() {
            $this->register_custom_post_types();
            $this->register_taxonomies();
            $this->register_meta_fields();
            $this->register_blocks();
            
            load_plugin_textdomain('houzez', false, dirname(plugin_basename(HOUZEZ_PLUGIN_PATH . 'houzez.php')) . '/languages');
            
            do_action('houzez_plugin_initialized');
        }
        
        /**
         * Register blocks with SSR
         */
        public function register_blocks() {
            $block_path = HOUZEZ_PLUGIN_PATH . 'build/houzez';
            
            if (!file_exists($block_path . '/block.json')) {
                error_log('Houzez: block.json not found at ' . $block_path);
                return;
            }

            $block_args = apply_filters('houzez_property_block_args', array(
                'render_callback' => array('HouzezBlockRenderer', 'render_properties_block')
            ));
            
            register_block_type($block_path, $block_args);
        }
        
        public function register_custom_post_types() {
            $this->cpt_manager->register_property_cpt();
        }
        
        public function register_taxonomies() {
            $this->taxonomy_manager->register_property_taxonomy();
            $this->taxonomy_manager->register_property_status();
            $this->taxonomy_manager->register_property_type();
        }
        
        public function register_meta_fields() {
            $this->meta_manager->register_property_meta_fields();
        }
        
        public function enqueue_frontend_scripts() {
            if (file_exists(HOUZEZ_PLUGIN_PATH . 'src/houzez/style.css')) {
                wp_enqueue_style(
                    'houzez-block-style',
                    HOUZEZ_PLUGIN_URL . 'src/houzez/style.css',
                    array('wp-block-library'),
                    HouzezConstants::VERSION
                );
            } elseif (file_exists(HOUZEZ_PLUGIN_PATH . 'build/houzez/style.css')) {
                wp_enqueue_style(
                    'houzez-block-style',
                    HOUZEZ_PLUGIN_URL . 'build/houzez/style.css',
                    array('wp-block-library'),
                    HouzezConstants::VERSION
                );
            }
        }
        
        public function enqueue_admin_scripts($hook) {
            if (!in_array($hook, array('post.php', 'post-new.php', 'edit.php'))) {
                return;
            }
            
            global $post_type;
            if ($post_type !== 'property') {
                return;
            }
            
            if (file_exists(HOUZEZ_PLUGIN_PATH . 'src/houzez/admin.css')) {
                wp_enqueue_style(
                    'houzez-admin',
                    HOUZEZ_PLUGIN_URL . 'src/houzez/admin.css',
                    array(),
                    HouzezConstants::VERSION
                );
            }
        }
        
        private function __clone() {
            _doing_it_wrong(__FUNCTION__, __('Cloning is forbidden.', 'houzez'), '1.0');
        }
        
        public function __wakeup() {
            _doing_it_wrong(__FUNCTION__, __('Unserializing is forbidden.', 'houzez'), '1.0');
        }
    }

}