<?php
/**
 * Font preloads and settings.
 *
 * @package LCP_Helper
 */

declare(strict_types=1);

namespace LCP_Helper\Components;

use function LCP_Helper\Helpers\is_frontend_request;
use function LCP_Helper\Helpers\sanitize_font_url;

// Exit if accessed directly.
if (!\defined('ABSPATH')) {
    exit;
}

/**
 * Manage font preloads and admin settings.
 */
class FontPreload
{
    public const OPTION = 'lcp_helper_settings';

    // Static admin hook callbacks are registered in Plugin::init().
    public static function add_settings_page(): void
    {
        \add_options_page(
            \__('LCP Helper', 'lcp-priority-helper'),
            \__('LCP Helper', 'lcp-priority-helper'),
            'manage_options',
            'lcp-helper-settings',
            array(self::class, 'render_settings_page')
        );
    }

    public static function register_settings(): void
    {
        \register_setting('lcp_helper_settings_group', self::OPTION, array(self::class, 'sanitize_settings'));

        \add_settings_section('lcp_helper_main', \__('LCP Priority Helper Settings', 'lcp-priority-helper'), function (): void {}, 'lcp-helper-settings');

        \add_settings_field(
            'font_urls',
            \__('Font .woff2 URLs to Preload (1–5)', 'lcp-priority-helper'),
            function (): void {},
            'lcp-helper-settings',
            'lcp_helper_main'
        );

        \add_settings_field(
            'enable_fonts_preconnect',
            \__('Enable preconnect to fonts.gstatic.com (only if using Google Fonts)', 'lcp-priority-helper'),
            function (): void {},
            'lcp-helper-settings',
            'lcp_helper_main'
        );

        \add_settings_field(
            'preload_responsive',
            \__('Preload mobile/tablet background intelligently', 'lcp-priority-helper'),
            function (): void {},
            'lcp-helper-settings',
            'lcp_helper_main'
        );

        \add_settings_field(
            'preload_fallback',
            \__('Also preload one fallback (tablet/desktop) if different', 'lcp-priority-helper'),
            function (): void {},
            'lcp-helper-settings',
            'lcp_helper_main'
        );

        \add_settings_field(
            'affect_iframes',
            \__('Include iframes in the first-media non-lazy rule', 'lcp-priority-helper'),
            function (): void {},
            'lcp-helper-settings',
            'lcp_helper_main'
        );
    }

    public static function sanitize_settings($input): array
    {
        $clean = array(
            'font_urls' => array(),
            'enable_fonts_preconnect' => false,
            'preload_responsive' => true,
            'preload_fallback' => true,
            'affect_iframes' => false,
        );
        if (isset($input['font_urls']) && \is_array($input['font_urls'])) {
            foreach ($input['font_urls'] as $url) {
                $u = sanitize_font_url((string) $url);
                if ($u) {
                    $clean['font_urls'][] = $u;
                }
                if (\count($clean['font_urls']) >= 5) {
                    break;
                }
            }
        }
        $clean['enable_fonts_preconnect'] = !empty($input['enable_fonts_preconnect']);
        $clean['preload_responsive'] = !empty($input['preload_responsive']);
        $clean['preload_fallback'] = !empty($input['preload_fallback']);
        $clean['affect_iframes'] = !empty($input['affect_iframes']);
        return $clean;
    }

    public static function render_settings_page(): void
    {
        if (!\current_user_can('manage_options')) {
            return;
        }
        $options = \get_option(self::OPTION, array(
            'font_urls' => array(),
            'enable_fonts_preconnect' => false,
            'preload_responsive' => true,
            'preload_fallback' => true,
            'affect_iframes' => false,
        ));
        $font_urls = isset($options['font_urls']) && \is_array($options['font_urls']) ? $options['font_urls'] : array();
        $enable_preconnect = !empty($options['enable_fonts_preconnect']);
        $preload_responsive = !empty($options['preload_responsive']);
        $preload_fallback = !empty($options['preload_fallback']);
        $affect_iframes = !empty($options['affect_iframes']);
        ?>
        <div class="wrap">
            <h1><?php echo \esc_html(\__('LCP Priority Helper', 'lcp-priority-helper')); ?></h1>
            <form method="post" action="options.php">
                <?php \settings_fields('lcp_helper_settings_group'); ?>
                <?php \do_settings_sections('lcp-helper-settings'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php echo \esc_html(\__('Font .woff2 URLs to Preload', 'lcp-priority-helper')); ?>
                        </th>
                        <td>
                            <?php
                            for ($i = 0; $i < 5; $i++) {
                                $value = isset($font_urls[$i]) ? $font_urls[$i] : '';
                                printf(
                                    '<input type="url" class="regular-text code" name="%1$s[font_urls][]" value="%2$s" placeholder="/wp-content/uploads/fonts/hero-%3$d.woff2" />%4$s',
                                    \esc_attr(self::OPTION),
                                    \esc_attr($value),
                                    (int) ($i + 1),
                                    '<br />'
                                );
                            }
                            ?>
                            <p class="description">
                                <?php echo \esc_html(\__('Enter up to 5 local .woff2 URLs used in the hero. External URLs are ignored for safety.', 'lcp-priority-helper')); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <?php echo \esc_html(\__('Preconnect to fonts.gstatic.com', 'lcp-priority-helper')); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo \esc_attr(self::OPTION); ?>[enable_fonts_preconnect]"
                                    value="1" <?php \checked($enable_preconnect); ?> />
                                <?php echo \esc_html(\__('Add <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> (enable only if using Google Fonts)', 'lcp-priority-helper')); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <?php echo \esc_html(\__('Responsive background preload', 'lcp-priority-helper')); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo \esc_attr(self::OPTION); ?>[preload_responsive]"
                                    value="1" <?php \checked($preload_responsive); ?> />
                                <?php echo \esc_html(\__('Preload mobile/tablet background intelligently (mobile > tablet > desktop).', 'lcp-priority-helper')); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php echo \esc_html(\__('Fallback background preload', 'lcp-priority-helper')); ?>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo \esc_attr(self::OPTION); ?>[preload_fallback]" value="1"
                                    <?php \checked($preload_fallback); ?> />
                                <?php echo \esc_html(\__('Also preload one fallback (tablet/desktop) if different. Total preloads capped to 2.', 'lcp-priority-helper')); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php echo \esc_html(\__('Affect iframes', 'lcp-priority-helper')); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo \esc_attr(self::OPTION); ?>[affect_iframes]" value="1"
                                    <?php \checked($affect_iframes); ?> />
                                <?php echo \esc_html(\__('Include iframes in the “first-media not lazy” behavior (default OFF).', 'lcp-priority-helper')); ?>
                            </label>
                        </td>
                    </tr>
                </table>
                <?php \submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Front-end: print font preloads and optional preconnect.
     */
    public static function print_preloads(): void
    {
        if (!is_frontend_request() || \is_admin()) {
            return;
        }
        $options = \get_option(self::OPTION);
        if (!\is_array($options)) {
            return;
        }
        $font_urls = isset($options['font_urls']) && \is_array($options['font_urls']) ? $options['font_urls'] : array();
        $enable_preconnect = !empty($options['enable_fonts_preconnect']);

        if ($enable_preconnect) {
            echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        foreach ($font_urls as $url) {
            $url = sanitize_font_url((string) $url);
            if (!$url) {
                continue;
            }
            $href = \esc_url($url);
            echo '<link rel="preload" as="font" type="font/woff2" href="' . $href . '" crossorigin />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    }
}
