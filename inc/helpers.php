<?php
/**
 * Helper functions.
 *
 * @package LCP_Helper
 */

declare(strict_types=1);

namespace LCP_Helper\Helpers;

// Exit if accessed directly.
if (!\defined('ABSPATH')) {
    exit;
}

/**
 * Determine if current request is a frontend render (not admin, not login, not feed/REST/ajax/cron).
 */
function is_frontend_request(): bool
{
    // phpcs:disable WordPress.Security.NonceVerification.Recommended
    if (\is_admin()) {
        return false;
    }
    if (\defined('REST_REQUEST') && REST_REQUEST) {
        return false;
    }
    if (\function_exists('wp_doing_ajax') && \wp_doing_ajax()) {
        return false;
    }
    if (\function_exists('wp_doing_cron') && \wp_doing_cron()) {
        return false;
    }
    if (\is_feed()) {
        return false;
    }
    $login_pages = array('wp-login.php', 'wp-register.php');
    global $pagenow;
    if (isset($pagenow) && \in_array($pagenow, $login_pages, true)) {
        return false;
    }
    return true;
}

/**
 * Check if the URL is local to the current site.
 */
function is_valid_local_url(string $url): bool
{
    $parsed = \wp_parse_url($url);
    if (empty($parsed['host'])) {
        // Relative URLs are considered local.
        return true;
    }
    $home = \wp_parse_url(\home_url());
    $host = isset($home['host']) ? $home['host'] : '';
    $match = strtolower((string) $parsed['host']) === strtolower((string) $host);
    return $match;
}

/**
 * Sanitize a font URL: must be local and end with .woff2.
 */
function sanitize_font_url(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }
    $url = \esc_url_raw($url);
    if (!$url || stripos($url, '.woff2') === false) {
        return '';
    }
    if (!is_valid_local_url($url)) {
        return '';
    }
    return $url;
}

/**
 * Alias for is_valid_local_url to match outward API name.
 */
function is_local_url(string $url): bool // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound
{
    return is_valid_local_url($url);
}

/**
 * Safely parse Elementor _elementor_data into array.
 *
 * @param mixed $raw Raw meta value.
 * @return array
 */
function parse_elementor_data($raw): array
{
    if (\is_array($raw)) {
        return $raw;
    }
    if (\is_string($raw) && $raw !== '') {
        $data = \json_decode($raw, true);
        return \is_array($data) ? $data : array();
    }
    return array();
}

/**
 * Resolve Elementor image field to URL.
 * Accepts array with 'id' and/or 'url', or a string URL.
 */
function elementor_image_to_url($img): string
{
    if (\is_array($img)) {
        if (isset($img['id']) && (int) $img['id'] > 0) {
            $resolved = \wp_get_attachment_image_url((int) $img['id'], 'full');
            if ($resolved) {
                return $resolved;
            }
        }
        if (!empty($img['url']) && \is_string($img['url'])) {
            return (string) $img['url'];
        }
    }
    if (\is_string($img)) {
        return $img;
    }
    return '';
}

/**
 * DFS Elementor nodes to find the first section/container with classic background
 * and return the URL for the given breakpoint.
 *
 * @param array  $nodes
 * @param string $breakpoint 'mobile'|'tablet'|'desktop'
 */
function get_first_elementor_bg_for_breakpoint(array $nodes, string $breakpoint = 'desktop'): string
{
    $key = 'background_image';
    if ($breakpoint === 'mobile') {
        $key = 'background_image_mobile';
    } elseif ($breakpoint === 'tablet') {
        $key = 'background_image_tablet';
    }

    foreach ($nodes as $node) {
        if (!\is_array($node)) {
            continue;
        }
        $elType = isset($node['elType']) ? (string) $node['elType'] : '';
        $settings = isset($node['settings']) && \is_array($node['settings']) ? $node['settings'] : array();
        if (($elType === 'section' || $elType === 'container') && (($settings['background_background'] ?? '') === 'classic')) {
            if (isset($settings[$key])) {
                $url = elementor_image_to_url($settings[$key]);
                if ($url) {
                    return $url;
                }
            }
            if ($key !== 'background_image' && isset($settings['background_image'])) {
                $fallback = elementor_image_to_url($settings['background_image']);
                if ($fallback) {
                    return $fallback;
                }
            }
        }
        if (!empty($node['elements']) && \is_array($node['elements'])) {
            $child = get_first_elementor_bg_for_breakpoint($node['elements'], $breakpoint);
            if ($child) {
                return $child;
            }
        }
    }
    return '';
}

