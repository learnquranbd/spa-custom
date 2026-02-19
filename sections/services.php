<?php
/**
 * Section: Services
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$services = apply_filters('spa_custom_services', array(
    array(
        'icon'  => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
        'title' => __('Web Development', 'spa-custom'),
        'desc'  => __('Custom websites built with modern technologies, optimized for speed and user experience.', 'spa-custom'),
    ),
    array(
        'icon'  => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18.01"/></svg>',
        'title' => __('Mobile Apps', 'spa-custom'),
        'desc'  => __('Native and cross-platform mobile applications that deliver seamless experiences.', 'spa-custom'),
    ),
    array(
        'icon'  => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
        'title' => __('Cloud Solutions', 'spa-custom'),
        'desc'  => __('Scalable cloud infrastructure and deployment strategies for your applications.', 'spa-custom'),
    ),
    array(
        'icon'  => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>',
        'title' => __('SEO & Performance', 'spa-custom'),
        'desc'  => __('Search engine optimization and performance tuning to maximize your online presence.', 'spa-custom'),
    ),
));
?>

<section id="services" class="section section-services">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Our Services', 'spa-custom'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Comprehensive digital solutions tailored to your business needs.', 'spa-custom'); ?></p>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $service) : ?>
                <div class="service-card">
                    <div class="service-icon"><?php echo $service['icon']; ?></div>
                    <h3 class="service-title"><?php echo esc_html($service['title']); ?></h3>
                    <p class="service-desc"><?php echo esc_html($service['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
