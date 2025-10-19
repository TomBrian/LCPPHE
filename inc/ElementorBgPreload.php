<?php
/**
 * Elementor background image preload.
 *
 * @package LCP_Helper
 */

declare(strict_types=1);

namespace LCP_Helper\Components;

use LCP_Helper\Components\FontPreload;
use function LCP_Helper\Helpers\is_frontend_request;
use function LCP_Helper\Helpers\is_local_url;
use function LCP_Helper\Helpers\parse_elementor_data;
use function LCP_Helper\Helpers\get_first_elementor_bg_for_breakpoint;

// Exit if accessed directly.
if (!\defined('ABSPATH')) {
    exit;
}
class ElementorBgPreload
{
    /** @var bool */
    private static $done = false;

    /**
     * Action: wp_head (priority 1)
     * Print one or two preloads for Elementor background based on settings and device.
     */
    public static function print_preloads(): void
    {
        if (self::$done || !is_frontend_request() || \is_admin() || \is_404() || !\is_singular()) {
            return;
        }

        $post_id = \get_queried_object_id();
        if (!$post_id) {
            return;
        }

        $raw = \get_post_meta($post_id, '_elementor_data', true);
        if (empty($raw)) {
            return;
        }
        $data = parse_elementor_data($raw);
        if (!$data) {
            return;
        }

        // Settings (default ON when not set yet)
        $options = \get_option(FontPreload::OPTION, array(
            'preload_responsive' => true,
            'preload_fallback' => true,
        ));
        $preload_responsive = !empty($options['preload_responsive']);
        $preload_fallback = !empty($options['preload_fallback']);

        $urls = array();
        // Choose background per device with preference order
        if ($preload_responsive && \function_exists('wp_is_mobile') && \wp_is_mobile()) {
            $mobile = get_first_elementor_bg_for_breakpoint($data, 'mobile');
            if ($mobile && is_local_url($mobile)) {
                $urls[] = $mobile;
            }
            if ($preload_fallback) {
                $desktop = get_first_elementor_bg_for_breakpoint($data, 'desktop');
                if ($desktop && is_local_url($desktop) && (!isset($urls[0]) || $desktop !== $urls[0])) {
                    $urls[] = $desktop;
                }
            }
        } else {
            // Not mobile or responsive off: prefer tablet then desktop
            $tablet = get_first_elementor_bg_for_breakpoint($data, 'tablet');
            if ($tablet && is_local_url($tablet)) {
                $urls[] = $tablet;
            } else {
                $desktop = get_first_elementor_bg_for_breakpoint($data, 'desktop');
                if ($desktop && is_local_url($desktop)) {
                    $urls[] = $desktop;
                }
            }
            if ($preload_fallback) {
                $desktop = get_first_elementor_bg_for_breakpoint($data, 'desktop');
                if ($desktop && is_local_url($desktop) && (!isset($urls[0]) || $desktop !== $urls[0])) {
                    $urls[] = $desktop;
                }
            }
        }

        // Cap to 2 preloads max.
        $urls = array_values(array_unique($urls));
        $urls = array_slice($urls, 0, 2);
        if (!$urls) {
            return;
        }

        foreach ($urls as $u) {
            $href = \esc_url($u);
            echo '<link rel="preload" as="image" fetchpriority="high" href="' . $href . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        self::$done = true;
    }
}

