=== LCP Priority Helper for Elementor ===
Contributors: tomkamau
Donate link: https://kamau.dev
Tags: performance, lcp, elementor, preload, fonts, lazyload
Requires at least: 5.9
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Reduce Largest Contentful Paint (LCP) delays on Elementor sites by prioritizing first image, preloading hero backgrounds, and optional hero fonts.

== Description ==

This plugin improves LCP on Elementor-powered sites without changing your content or SEO. It:

- Ensures the first image gets loading="eager" and fetchpriority="high".
- Disables lazy-loading for the very first media (img), optionally includes iframes.
- Preloads the hero background image from Elementor by scanning _elementor_data and printing <link rel="preload" as="image" fetchpriority="high"> in the head.
- Supports responsive background sources: prefers mobile > tablet > desktop when enabled.
- Optionally preloads one fallback (e.g., desktop) if different, capped to two preloads total.
- Optionally preloads up to 5 local .woff2 fonts and can add preconnect to fonts.gstatic.com.

Front-end only, bails on 404 and non-singular views. All output is sanitized and only local URLs are preloaded.

== Installation ==

1. Upload the plugin folder `lcp-priority-helper` to `/wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Optional: Go to Settings → LCP Helper to configure font preloads and toggles.

== Settings ==

- Preload mobile/tablet background intelligently (default ON)
- Also preload one fallback (tablet/desktop) if different (default ON)
- Affect iframes (default OFF)
- Font .woff2 URLs to preload (max 5, local only)
- Preconnect to fonts.gstatic.com (default OFF)

== Frequently Asked Questions ==

= Will this change my content or SEO? =
No. It only adjusts attributes and link tags to prioritize loading; content/markup is otherwise untouched.

= Does it work without Elementor? =
It won’t add background preloads without Elementor’s _elementor_data. Image prioritization still applies.

== MU-Plugin Snippet ==

Create `wp-content/mu-plugins/lcp-priority-helper-loader.php` with:

<?php
// MU loader for LCP Priority Helper for Elementor.
$plugin = WP_CONTENT_DIR . '/plugins/lcp-priority-helper/lcp-priority-helper.php';
if ( file_exists( $plugin ) ) {
    include_once $plugin;
}

== Changelog ==

= 1.0.0 =
Initial release.
