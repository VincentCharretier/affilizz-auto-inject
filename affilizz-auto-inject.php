<?php
/**
 * Plugin Name: Affilizz Auto Inject
 * Plugin URI: https://github.com/VincentCharretier/affilizz-auto-inject
 * Description: Injecte automatiquement des produits affiliés Affilizz dans tous les articles, sans action manuelle.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Vincent Charretier
 * Author URI: https://github.com/VincentCharretier
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: affilizz-auto-inject
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined("ABSPATH")) {
    exit;
}

// Plugin constants
define("AFFILIZZ_AUTO_VERSION", "1.0.0");
define("AFFILIZZ_AUTO_PLUGIN_DIR", plugin_dir_path(__FILE__));
define("AFFILIZZ_AUTO_PLUGIN_URL", plugin_dir_url(__FILE__));

/**
 * Main plugin class
 */
class Affilizz_Auto_Inject {
    
    /**
     * Single instance
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    /**
     * Load required files
     */
    private function load_dependencies() {
        // TODO: Uncomment when files are created
        // require_once AFFILIZZ_AUTO_PLUGIN_DIR . "includes/class-api-client.php";
        // require_once AFFILIZZ_AUTO_PLUGIN_DIR . "includes/class-content-enricher.php";
        // require_once AFFILIZZ_AUTO_PLUGIN_DIR . "includes/class-cache.php";
        
        // if (is_admin()) {
        //     require_once AFFILIZZ_AUTO_PLUGIN_DIR . "admin/class-settings.php";
        // }
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Content filter for auto-injection
        add_filter("the_content", array($this, "enrich_content"), 99);
        
        // Admin menu
        add_action("admin_menu", array($this, "add_admin_menu"));
        
        // Register settings
        add_action("admin_init", array($this, "register_settings"));
        
        // Enqueue styles
        add_action("wp_enqueue_scripts", array($this, "enqueue_styles"));
    }
    
    /**
     * Enrich content with affiliate products
     * 
     * @param string $content Post content
     * @return string Enriched content
     */
    public function enrich_content($content) {
        // Only on single posts
        if (!is_singular("post")) {
            return $content;
        }
        
        // Check if enabled
        $enabled = get_option("affilizz_auto_enabled", false);
        if (!$enabled) {
            return $content;
        }
        
        // TODO: Implement enrichment logic
        // 1. Extract keywords from content
        // 2. Search products via Affilizz API
        // 3. Inject widget HTML
        // 4. Convert merchant links
        
        return $content;
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            __("Affilizz Auto Inject", "affilizz-auto-inject"),
            __("Affilizz Auto Inject", "affilizz-auto-inject"),
            "manage_options",
            "affilizz-auto-inject",
            array($this, "render_settings_page")
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting("affilizz_auto_settings", "affilizz_auto_enabled");
        register_setting("affilizz_auto_settings", "affilizz_auto_api_key");
        register_setting("affilizz_auto_settings", "affilizz_auto_media_id");
        register_setting("affilizz_auto_settings", "affilizz_auto_position");
        register_setting("affilizz_auto_settings", "affilizz_auto_num_products");
        register_setting("affilizz_auto_settings", "affilizz_auto_widget_style");
        register_setting("affilizz_auto_settings", "affilizz_auto_cache_hours");
        register_setting("affilizz_auto_settings", "affilizz_auto_convert_links");
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        // TODO: Include settings view
        echo "<div class=\"wrap\">";
        echo "<h1>" . esc_html__("Affilizz Auto Inject Settings", "affilizz-auto-inject") . "</h1>";
        echo "<p>Settings page - TODO</p>";
        echo "</div>";
    }
    
    /**
     * Enqueue frontend styles
     */
    public function enqueue_styles() {
        wp_enqueue_style(
            "affilizz-auto-widget",
            AFFILIZZ_AUTO_PLUGIN_URL . "assets/css/widget.css",
            array(),
            AFFILIZZ_AUTO_VERSION
        );
    }
}

// Initialize plugin
function affilizz_auto_inject_init() {
    return Affilizz_Auto_Inject::get_instance();
}
add_action("plugins_loaded", "affilizz_auto_inject_init");
