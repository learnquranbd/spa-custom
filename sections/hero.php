<?php
/**
 * Section: Hero Banner
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$title    = get_theme_mod('spa_custom_hero_title', __('We Build Digital Experiences', 'spa-custom'));
$subtitle = get_theme_mod('spa_custom_hero_subtitle', __('Modern solutions for modern businesses. We craft performant websites and applications that drive growth.', 'spa-custom'));
$cta_text = get_theme_mod('spa_custom_hero_cta_text', __('Get Started', 'spa-custom'));
$cta_url  = get_theme_mod('spa_custom_hero_cta_url', '#contact');
$bg_id    = get_theme_mod('spa_custom_hero_bg', 0);
$bg_url   = $bg_id ? wp_get_attachment_image_url($bg_id, 'spa-hero') : '';
$bg_style = $bg_url ? 'background-image: url(' . esc_url($bg_url) . ');' : '';
?>

<section id="hero" class="section section-hero" style="<?php echo esc_attr($bg_style); ?>">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 class="hero-title"><?php echo esc_html($title); ?></h1>
        <p class="hero-subtitle"><?php echo esc_html($subtitle); ?></p>
        <div class="hero-actions">
            <a href="<?php echo esc_url($cta_url); ?>" class="btn btn-primary btn-lg" hx-boost="false">
                <?php echo esc_html($cta_text); ?>
            </a>
            <a href="#services" class="btn btn-outline btn-lg" hx-boost="false">
                <?php esc_html_e('Learn More', 'spa-custom'); ?>
            </a>
        </div>
    </div>
    <div class="hero-scroll-indicator">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9"/>
        </svg>
    </div>
</section>
