<?php
/**
 * Media priority filters.
 *
 * @package LCP_Helper
 */

declare(strict_types=1);

namespace LCP_Helper\Components;

use LCP_Helper\Components\FontPreload;
use function LCP_Helper\Helpers\is_frontend_request;

// Exit if accessed directly.
if (!\defined('ABSPATH')) {
    exit;
}

/**
 * Adjust attributes and lazy-loading for first media.
 */
class MediaPriority
{
    /** @var bool */
    private static $first_img_done = false;

    /** @var bool */
    private static $first_lazy_disabled = false;

    /**
     * Filter: wp_get_attachment_image_attributes
     * Ensure first image gets eager/high priority (non-duplicative).
     *
     * @param array        $attr       Image attributes.
     * @param mixed        $attachment Image attachment (mixed for compatibility).
     * @param string|array $size       Size.
     * @return array
     */
    public static function first_image_priority(array $attr, $attachment, $size): array // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
        if (!is_frontend_request() || \is_admin()) {
            return $attr;
        }
        if (!self::$first_img_done) {
            if (empty($attr['loading'])) {
                $attr['loading'] = 'eager';
            }
            if (empty($attr['fetchpriority'])) {
                $attr['fetchpriority'] = 'high';
            }
            self::$first_img_done = true;
        }
        return $attr;
    }

    /**
     * Filter: wp_lazy_loading_enabled
     * Disable lazy-loading for first media element based on settings (img always; iframe optional).
     *
     * @param bool   $default Default lazy flag.
     * @param string $tag     Tag name.
     * @param string $context Context.
     * @return bool
     */
    public static function first_media_not_lazy(bool $default, string $tag, string $context): bool // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    {
        if (!is_frontend_request() || \is_admin() || \is_404() || !\is_singular()) {
            return $default;
        }

        // Optionally include iframes via settings (default OFF).
        $options = \get_option(FontPreload::OPTION, array());
        $affect_iframes = !empty($options['affect_iframes']);

        $allowed = array('img');
        if ($affect_iframes) {
            $allowed[] = 'iframe';
        }
        if (\in_array($tag, $allowed, true) && !self::$first_lazy_disabled) {
            self::$first_lazy_disabled = true;
            return false;
        }
        return $default;
    }
}