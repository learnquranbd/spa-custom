<?php
/**
 * Section: Call to Action
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;
?>

<section id="cta" class="section section-cta">
    <div class="container cta-content">
        <h2 class="cta-title"><?php esc_html_e('Ready to Start Your Project?', 'spa-custom'); ?></h2>
        <p class="cta-subtitle">
            <?php esc_html_e('Let\'s work together to bring your ideas to life. Get a free consultation today.', 'spa-custom'); ?>
        </p>
        <div class="cta-actions">
            <a href="#contact" class="btn btn-accent btn-lg" hx-boost="false">
                <?php esc_html_e('Contact Us', 'spa-custom'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-outline-light btn-lg">
                <?php esc_html_e('View Services', 'spa-custom'); ?>
            </a>
        </div>
    </div>
</section>
