<?php
/**
 * Plugin Name:       LCP Priority Helper for Elementor
 * Plugin URI:        https://github.com/TomBrian/LCPPHE
 * Description:       Reduces LCP render delay on Elementor sites by prioritizing the first image and preloading hero backgrounds and fonts—without changing content/SEO.
 * Version:           1.0.0
 * Requires at least: 5.9
 * Requires PHP:      7.4
 * Author:            Thomas Kamau
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lcp-priority-helper
 * Domain Path:       /languages
 */

// Exit if accessed directly.


declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
// Define plugin constants.
if (!defined('LCP_HELPER_VERSION')) {
    define('LCP_HELPER_VERSION', '1.0.0');
}
if (!defined('LCP_HELPER_FILE')) {
    define('LCP_HELPER_FILE', __FILE__);
}
if (!defined('LCP_HELPER_PATH')) {
    define('LCP_HELPER_PATH', plugin_dir_path(__FILE__));
}
if (!defined('LCP_HELPER_URL')) {
    define('LCP_HELPER_URL', plugin_dir_url(__FILE__));
}

// Includes.
require_once LCP_HELPER_PATH . 'inc/helpers.php';
require_once LCP_HELPER_PATH . 'inc/Plugin.php';

// Bootstrap plugin.
\LCP_Helper\Plugin::instance()->init();
