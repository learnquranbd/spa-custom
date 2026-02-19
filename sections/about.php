<?php
/**
 * Section: About Us
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;
?>

<section id="about" class="section section-about">
    <div class="container about-grid">
        <div class="about-image">
            <img src="<?php echo esc_url(spa_custom_placeholder_svg(600, 500, __('About Us', 'spa-custom'), '#dbeafe', '#2563eb')); ?>"
                 alt="<?php esc_attr_e('About our company', 'spa-custom'); ?>"
                 width="600" height="500" loading="lazy">
        </div>
        <div class="about-content">
            <h2 class="section-title"><?php esc_html_e('About Our Company', 'spa-custom'); ?></h2>
            <p class="about-lead">
                <?php esc_html_e('We are a team of passionate developers, designers, and strategists dedicated to helping businesses thrive in the digital world.', 'spa-custom'); ?>
            </p>
            <p>
                <?php esc_html_e('With over a decade of experience, we have delivered hundreds of successful projects across industries. Our approach combines cutting-edge technology with user-centered design to create solutions that truly make a difference.', 'spa-custom'); ?>
            </p>
            <ul class="about-features">
                <li><?php esc_html_e('10+ Years of Experience', 'spa-custom'); ?></li>
                <li><?php esc_html_e('200+ Projects Delivered', 'spa-custom'); ?></li>
                <li><?php esc_html_e('50+ Happy Clients', 'spa-custom'); ?></li>
                <li><?php esc_html_e('Award-Winning Team', 'spa-custom'); ?></li>
            </ul>
            <a href="#contact" class="btn btn-primary" hx-boost="false">
                <?php esc_html_e('Get in Touch', 'spa-custom'); ?>
            </a>
        </div>
    </div>
</section>
