<?php
/**
 * SPA Custom Theme Functions
 *
 * @package SPA_Custom
 * @version 1.0.0
 */

defined('ABSPATH') || exit;

define('SPA_CUSTOM_VERSION', '1.0.0');
define('SPA_CUSTOM_DIR', get_template_directory());
define('SPA_CUSTOM_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function spa_custom_setup() {
    // Load translations
    load_theme_textdomain('spa-custom', SPA_CUSTOM_DIR . '/languages');

    // Theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('automatic-feed-links');

    // Image sizes
    add_image_size('spa-hero', 1920, 800, true);
    add_image_size('spa-card', 600, 400, true);
    add_image_size('spa-avatar', 200, 200, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'spa-custom'),
        'footer'  => __('Footer Menu', 'spa-custom'),
    ));
}
add_action('after_setup_theme', 'spa_custom_setup');

/**
 * Enqueue Scripts and Styles
 */
function spa_custom_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'spa-custom-theme',
        SPA_CUSTOM_URI . '/assets/css/theme.css',
        array(),
        SPA_CUSTOM_VERSION
    );
    wp_enqueue_style('spa-custom-style', get_stylesheet_uri(), array('spa-custom-theme'), SPA_CUSTOM_VERSION);

    // HTMX
    wp_enqueue_script(
        'htmx',
        SPA_CUSTOM_URI . '/assets/js/htmx.min.js',
        array(),
        '2.0.4',
        false
    );

    // Theme JS
    wp_enqueue_script(
        'spa-custom-theme',
        SPA_CUSTOM_URI . '/assets/js/theme.js',
        array(),
        SPA_CUSTOM_VERSION,
        true
    );

    // Pass data to JS
    wp_localize_script('spa-custom-theme', 'spaCustom', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restUrl' => rest_url(),
        'nonce'   => wp_create_nonce('wp_rest'),
        'homeUrl' => home_url('/'),
    ));

    // Remove jQuery if not needed by other plugins
    if (!is_admin()) {
        // Keep jQuery available but don't force it
    }
}
add_action('wp_enqueue_scripts', 'spa_custom_enqueue_assets');

/**
 * Preload critical assets
 */
function spa_custom_preload_assets() {
    echo '<link rel="preload" href="' . esc_url(SPA_CUSTOM_URI . '/assets/css/theme.css') . '" as="style">' . "\n";
    echo '<link rel="preload" href="' . esc_url(SPA_CUSTOM_URI . '/assets/js/htmx.min.js') . '" as="script">' . "\n";
}
add_action('wp_head', 'spa_custom_preload_assets', 1);

/**
 * Add HTMX config meta tag
 */
function spa_custom_htmx_meta() {
    echo '<meta name="htmx-config" content=\'{"historyCacheSize": 10, "refreshOnHistoryMiss": true}\'>' . "\n";
}
add_action('wp_head', 'spa_custom_htmx_meta', 2);

/**
 * Output customizer CSS variables
 */
function spa_custom_customizer_css() {
    $primary    = get_theme_mod('spa_custom_color_primary', '#2563eb');
    $secondary  = get_theme_mod('spa_custom_color_secondary', '#1e40af');
    $accent     = get_theme_mod('spa_custom_color_accent', '#f59e0b');
    $text       = get_theme_mod('spa_custom_color_text', '#1f2937');
    $background = get_theme_mod('spa_custom_color_background', '#ffffff');

    echo '<style id="spa-custom-vars">
:root {
    --color-primary: ' . esc_attr($primary) . ';
    --color-secondary: ' . esc_attr($secondary) . ';
    --color-accent: ' . esc_attr($accent) . ';
    --color-text: ' . esc_attr($text) . ';
    --color-bg: ' . esc_attr($background) . ';
}
</style>' . "\n";
}
add_action('wp_head', 'spa_custom_customizer_css', 5);

/**
 * Include theme modules
 */
require_once SPA_CUSTOM_DIR . '/inc/htmx.php';
require_once SPA_CUSTOM_DIR . '/inc/hooks.php';
require_once SPA_CUSTOM_DIR . '/inc/customizer.php';
require_once SPA_CUSTOM_DIR . '/inc/widgets.php';
require_once SPA_CUSTOM_DIR . '/inc/i18n.php';
require_once SPA_CUSTOM_DIR . '/inc/template-tags.php';

/**
 * Content width
 */
function spa_custom_content_width() {
    $GLOBALS['content_width'] = apply_filters('spa_custom_content_width', 1200);
}
add_action('after_setup_theme', 'spa_custom_content_width', 0);

/**
 * Excerpt length
 */
function spa_custom_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'spa_custom_excerpt_length');

/**
 * Excerpt more
 */
function spa_custom_excerpt_more($more) {
    return '&hellip;';
}
add_filter('excerpt_more', 'spa_custom_excerpt_more');

/**
 * Fallback menu when no menu is assigned
 */
function spa_custom_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'spa-custom') . '</a></li>';

    $pages = get_pages(array('sort_column' => 'menu_order', 'number' => 5));
    foreach ($pages as $page) {
        printf(
            '<li><a href="%s">%s</a></li>',
            esc_url(get_permalink($page)),
            esc_html($page->post_title)
        );
    }

    echo '</ul>';
}
