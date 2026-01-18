<?php
/**
 * Plugin Name: WP Test Posts Generator
 * Plugin URI: https://www.webalexb.site
 * Description: Generates test posts/pages/CPT items with image, taxonomy terms, tags and WPML language.
 * Version: 1.0.0
 * Author: WebAlexB
 * Author URI: https://www.webalexb.site
 * Text Domain: wp-test-posts-generator
 */

declare(strict_types=1);

if (!defined('ABSPATH')) exit;

define('WTPG_PATH', plugin_dir_path(__FILE__));
define('WTPG_URL', plugin_dir_url(__FILE__));
define('WTPG_VER', '1.0.0');

require_once WTPG_PATH . 'includes/Plugin.php';

add_action('plugins_loaded', function () {
    \WTPG\Plugin::instance()->init();
});
