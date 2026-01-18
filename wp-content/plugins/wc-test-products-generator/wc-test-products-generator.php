<?php
/**
 * Plugin Name: Woo Test Products Generator
 * Plugin URI: https://www.webalexb.site
 * Description: Generates test simple/variable WooCommerce products from admin settings.
 * Version: 1.0.0
 * Author: WebAlexB
 * Author URI: https://www.webalexb.site
 * Text Domain: wc-test-products-generator
 */

declare(strict_types=1);

if (!defined('ABSPATH')) exit;

define('WCTPG_PATH', plugin_dir_path(__FILE__));
define('WCTPG_URL', plugin_dir_url(__FILE__));
define('WCTPG_VER', '1.0.0');

require_once WCTPG_PATH . 'includes/Plugin.php';

add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        return;
    }
    \WCTPG\Plugin::instance()->init();
});
