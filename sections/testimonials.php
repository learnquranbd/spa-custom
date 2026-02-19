<?php
/**
 * Section: Testimonials (CSS-only carousel)
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$testimonials = apply_filters('spa_custom_testimonials', array(
    array(
        'quote'   => __('Working with this team was an incredible experience. They delivered a world-class website that exceeded all our expectations.', 'spa-custom'),
        'name'    => 'Sarah Johnson',
        'role'    => __('CEO, TechStart Inc.', 'spa-custom'),
    ),
    array(
        'quote'   => __('Their attention to detail and commitment to performance is unmatched. Our site loads faster than ever and conversions have doubled.', 'spa-custom'),
        'name'    => 'Michael Chen',
        'role'    => __('Marketing Director, GrowthLab', 'spa-custom'),
    ),
    array(
        'quote'   => __('Professional, responsive, and highly skilled. They transformed our outdated platform into a modern, user-friendly application.', 'spa-custom'),
        'name'    => 'Emily Rodriguez',
        'role'    => __('CTO, DataFlow Systems', 'spa-custom'),
    ),
    array(
        'quote'   => __('The best investment we made for our business. The results speak for themselves — 300% increase in online engagement.', 'spa-custom'),
        'name'    => 'David Park',
        'role'    => __('Founder, CreativeHub', 'spa-custom'),
    ),
));
?>

<section id="testimonials" class="section section-testimonials">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('What Our Clients Say', 'spa-custom'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Trusted by businesses around the world.', 'spa-custom'); ?></p>
        </div>

        <div class="testimonials-carousel">
            <?php foreach ($testimonials as $testimonial) : ?>
                <div class="testimonial-card">
                    <blockquote class="testimonial-quote">
                        <p>&ldquo;<?php echo esc_html($testimonial['quote']); ?>&rdquo;</p>
                    </blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <img src="<?php echo esc_url(spa_custom_placeholder_svg(60, 60, mb_substr($testimonial['name'], 0, 1), '#2563eb', '#ffffff')); ?>"
                                 alt="<?php echo esc_attr($testimonial['name']); ?>"
                                 width="60" height="60" loading="lazy">
                        </div>
                        <div class="testimonial-info">
                            <cite class="testimonial-name"><?php echo esc_html($testimonial['name']); ?></cite>
                            <span class="testimonial-role"><?php echo esc_html($testimonial['role']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
