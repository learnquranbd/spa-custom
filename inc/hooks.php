<?php
/**
 * Hookable Sections System
 *
 * Register and render modular homepage sections via WordPress hooks.
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Global sections registry
 */
$spa_custom_sections = array();

/**
 * Register a homepage section
 */
function spa_custom_register_section($id, $args = array()) {
    global $spa_custom_sections;

    $defaults = array(
        'id'       => $id,
        'title'    => ucfirst($id),
        'file'     => $id,
        'priority' => 50,
        'default'  => true,
    );

    $spa_custom_sections[$id] = wp_parse_args($args, $defaults);
}

/**
 * Register default sections
 */
function spa_custom_register_default_sections() {
    spa_custom_register_section('hero', array(
        'title'    => __('Hero Banner', 'spa-custom'),
        'priority' => 10,
        'default'  => true,
    ));
    spa_custom_register_section('services', array(
        'title'    => __('Services', 'spa-custom'),
        'priority' => 20,
        'default'  => true,
    ));
    spa_custom_register_section('about', array(
        'title'    => __('About Us', 'spa-custom'),
        'priority' => 30,
        'default'  => true,
    ));
    spa_custom_register_section('stats', array(
        'title'    => __('Statistics', 'spa-custom'),
        'priority' => 40,
        'default'  => true,
    ));
    spa_custom_register_section('testimonials', array(
        'title'    => __('Testimonials', 'spa-custom'),
        'priority' => 50,
        'default'  => true,
    ));
    spa_custom_register_section('team', array(
        'title'    => __('Our Team', 'spa-custom'),
        'priority' => 60,
        'default'  => true,
    ));
    spa_custom_register_section('cta', array(
        'title'    => __('Call to Action', 'spa-custom'),
        'priority' => 70,
        'default'  => true,
    ));
    spa_custom_register_section('contact', array(
        'title'    => __('Contact', 'spa-custom'),
        'priority' => 80,
        'default'  => true,
    ));
}
add_action('after_setup_theme', 'spa_custom_register_default_sections');

/**
 * Get all registered sections sorted by priority
 */
function spa_custom_get_sections() {
    global $spa_custom_sections;

    uasort($spa_custom_sections, function($a, $b) {
        return $a['priority'] - $b['priority'];
    });

    return $spa_custom_sections;
}

/**
 * Check if a section is enabled
 */
function spa_custom_is_section_enabled($id) {
    global $spa_custom_sections;

    if (!isset($spa_custom_sections[$id])) {
        return false;
    }

    $default = $spa_custom_sections[$id]['default'];
    return get_theme_mod('spa_custom_section_' . $id, $default);
}

/**
 * Render all enabled sections
 */
function spa_custom_render_sections() {
    $sections = spa_custom_get_sections();

    foreach ($sections as $id => $section) {
        if (spa_custom_is_section_enabled($id)) {
            /**
             * Action before a section renders
             *
             * @param string $id Section ID
             * @param array $section Section config
             */
            do_action('spa_custom_before_section', $id, $section);
            do_action('spa_custom_before_section_' . $id, $section);

            $template = SPA_CUSTOM_DIR . '/sections/' . sanitize_file_name($section['file']) . '.php';

            if (file_exists($template)) {
                include $template;
            }

            /**
             * Action after a section renders
             *
             * @param string $id Section ID
             * @param array $section Section config
             */
            do_action('spa_custom_after_section', $id, $section);
            do_action('spa_custom_after_section_' . $id, $section);
        }
    }
}

/**
 * Allow child themes or plugins to add sections
 *
 * Usage:
 *   add_action('spa_custom_register_sections', function() {
 *       spa_custom_register_section('portfolio', array(
 *           'title'    => 'Portfolio',
 *           'file'     => 'portfolio',
 *           'priority' => 35,
 *       ));
 *   });
 */
do_action('spa_custom_register_sections');
