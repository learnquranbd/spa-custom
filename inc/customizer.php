<?php
/**
 * Theme Customizer
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Register customizer settings
 */
function spa_custom_customize_register($wp_customize) {

    // ─── Panel: Theme Options ───
    $wp_customize->add_panel('spa_custom_panel', array(
        'title'    => __('SPA Custom Options', 'spa-custom'),
        'priority' => 30,
    ));

    // ─── Section: Header & Navigation ───
    $wp_customize->add_section('spa_custom_header', array(
        'title' => __('Header & Navigation', 'spa-custom'),
        'panel' => 'spa_custom_panel',
    ));

    $wp_customize->add_setting('spa_custom_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('spa_custom_sticky_header', array(
        'label'   => __('Enable Sticky Header', 'spa-custom'),
        'section' => 'spa_custom_header',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('spa_custom_transparent_header', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('spa_custom_transparent_header', array(
        'label'   => __('Transparent Header on Homepage', 'spa-custom'),
        'section' => 'spa_custom_header',
        'type'    => 'checkbox',
    ));

    // ─── Section: Colors ───
    $wp_customize->add_section('spa_custom_colors', array(
        'title' => __('Theme Colors', 'spa-custom'),
        'panel' => 'spa_custom_panel',
    ));

    $colors = array(
        'primary'    => array(__('Primary Color', 'spa-custom'), '#2563eb'),
        'secondary'  => array(__('Secondary Color', 'spa-custom'), '#1e40af'),
        'accent'     => array(__('Accent Color', 'spa-custom'), '#f59e0b'),
        'text'       => array(__('Text Color', 'spa-custom'), '#1f2937'),
        'background' => array(__('Background Color', 'spa-custom'), '#ffffff'),
    );

    foreach ($colors as $key => $color) {
        $wp_customize->add_setting('spa_custom_color_' . $key, array(
            'default'           => $color[1],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'spa_custom_color_' . $key, array(
            'label'   => $color[0],
            'section' => 'spa_custom_colors',
        )));
    }

    // ─── Section: Homepage Sections ───
    $wp_customize->add_section('spa_custom_sections', array(
        'title'       => __('Homepage Sections', 'spa-custom'),
        'description' => __('Toggle homepage sections on or off.', 'spa-custom'),
        'panel'       => 'spa_custom_panel',
    ));

    $sections = spa_custom_get_sections();
    foreach ($sections as $id => $section) {
        $wp_customize->add_setting('spa_custom_section_' . $id, array(
            'default'           => $section['default'],
            'sanitize_callback' => 'wp_validate_boolean',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('spa_custom_section_' . $id, array(
            'label'   => sprintf(__('Show %s Section', 'spa-custom'), $section['title']),
            'section' => 'spa_custom_sections',
            'type'    => 'checkbox',
        ));
    }

    // ─── Section: Hero Settings ───
    $wp_customize->add_section('spa_custom_hero', array(
        'title' => __('Hero Section', 'spa-custom'),
        'panel' => 'spa_custom_panel',
    ));

    $wp_customize->add_setting('spa_custom_hero_title', array(
        'default'           => __('We Build Digital Experiences', 'spa-custom'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('spa_custom_hero_title', array(
        'label'   => __('Hero Title', 'spa-custom'),
        'section' => 'spa_custom_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('spa_custom_hero_subtitle', array(
        'default'           => __('Modern solutions for modern businesses. We craft performant websites and applications that drive growth.', 'spa-custom'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spa_custom_hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'spa-custom'),
        'section' => 'spa_custom_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('spa_custom_hero_cta_text', array(
        'default'           => __('Get Started', 'spa-custom'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spa_custom_hero_cta_text', array(
        'label'   => __('CTA Button Text', 'spa-custom'),
        'section' => 'spa_custom_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('spa_custom_hero_cta_url', array(
        'default'           => '#contact',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spa_custom_hero_cta_url', array(
        'label'   => __('CTA Button URL', 'spa-custom'),
        'section' => 'spa_custom_hero',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('spa_custom_hero_bg', array(
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'spa_custom_hero_bg', array(
        'label'     => __('Hero Background Image', 'spa-custom'),
        'section'   => 'spa_custom_hero',
        'mime_type' => 'image',
    )));

    // ─── Section: Footer ───
    $wp_customize->add_section('spa_custom_footer', array(
        'title' => __('Footer Settings', 'spa-custom'),
        'panel' => 'spa_custom_panel',
    ));

    $wp_customize->add_setting('spa_custom_footer_columns', array(
        'default'           => '4',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('spa_custom_footer_columns', array(
        'label'   => __('Footer Widget Columns', 'spa-custom'),
        'section' => 'spa_custom_footer',
        'type'    => 'select',
        'choices' => array(
            '2' => '2',
            '3' => '3',
            '4' => '4',
        ),
    ));

    $wp_customize->add_setting('spa_custom_footer_copyright', array(
        'default'           => sprintf(__('&copy; %s SPA Custom. All rights reserved.', 'spa-custom'), date('Y')),
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('spa_custom_footer_copyright', array(
        'label'   => __('Copyright Text', 'spa-custom'),
        'section' => 'spa_custom_footer',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('spa_custom_footer_bg_color', array(
        'default'           => '#111827',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'spa_custom_footer_bg_color', array(
        'label'   => __('Footer Background Color', 'spa-custom'),
        'section' => 'spa_custom_footer',
    )));

    // ─── Section: Social Media ───
    $wp_customize->add_section('spa_custom_social', array(
        'title' => __('Social Media', 'spa-custom'),
        'panel' => 'spa_custom_panel',
    ));

    $socials = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'X (Twitter)',
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
        'youtube'   => 'YouTube',
    );

    foreach ($socials as $key => $label) {
        $wp_customize->add_setting('spa_custom_social_' . $key, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control('spa_custom_social_' . $key, array(
            'label'   => sprintf(__('%s URL', 'spa-custom'), $label),
            'section' => 'spa_custom_social',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'spa_custom_customize_register');

/**
 * Enqueue customizer preview JS
 */
function spa_custom_customize_preview_js() {
    wp_enqueue_script(
        'spa-custom-customizer',
        SPA_CUSTOM_URI . '/assets/js/theme.js',
        array('customize-preview'),
        SPA_CUSTOM_VERSION,
        true
    );
}
add_action('customize_preview_init', 'spa_custom_customize_preview_js');
