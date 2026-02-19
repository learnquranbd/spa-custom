<?php
/**
 * Widget Areas Registration
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Register widget areas
 */
function spa_custom_widgets_init() {
    // Footer widget columns
    $columns = intval(get_theme_mod('spa_custom_footer_columns', 4));

    for ($i = 1; $i <= $columns; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Column %d', 'spa-custom'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Footer widget area column %d.', 'spa-custom'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }

    // Sidebar
    register_sidebar(array(
        'name'          => __('Sidebar', 'spa-custom'),
        'id'            => 'sidebar-1',
        'description'   => __('Main sidebar widget area.', 'spa-custom'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'spa_custom_widgets_init');
