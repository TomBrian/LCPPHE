<?php
/**
 * Main Plugin bootstrapper.
 *
 * @package LCP_Helper
 */

declare(strict_types=1);

namespace LCP_Helper;

use LCP_Helper\Components\MediaPriority;
use LCP_Helper\Components\ElementorBgPreload;
use LCP_Helper\Components\FontPreload;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plugin singleton.
 */
final class Plugin
{
    /** @var Plugin|null */
    private static $instance = null;

    /**
     * Get instance.
     */
    public static function instance(): Plugin
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Init plugin: load components, hooks.
     */
    public function init(): void
    {
        // Load component classes.
        require_once LCP_HELPER_PATH . 'inc/helpers.php';
        require_once LCP_HELPER_PATH . 'inc/MediaPriority.php';
        require_once LCP_HELPER_PATH . 'inc/ElementorBgPreload.php';
        require_once LCP_HELPER_PATH . 'inc/FontPreload.php';

        // Frontend only hooks.
        if (\LCP_Helper\Helpers\is_frontend_request()) {
            \add_action('wp_head', array(ElementorBgPreload::class, 'print_preloads'), 1);
            \add_action('wp_head', array(FontPreload::class, 'print_preloads'), 1);
            \add_filter('wp_get_attachment_image_attributes', array(MediaPriority::class, 'first_image_priority'), 10, 3);
            \add_filter('wp_lazy_loading_enabled', array(MediaPriority::class, 'first_media_not_lazy'), 10, 3);
        }

        // Admin: settings page.
        if (\is_admin()) {
            \add_action('admin_menu', array(FontPreload::class, 'add_settings_page'));
            \add_action('admin_init', array(FontPreload::class, 'register_settings'));
        }
    }
}
