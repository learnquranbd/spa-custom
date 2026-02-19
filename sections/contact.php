<?php
/**
 * Section: Contact Form
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;
?>

<section id="contact" class="section section-contact">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Get in Touch', 'spa-custom'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Have a project in mind? We\'d love to hear from you.', 'spa-custom'); ?></p>
        </div>

        <div class="contact-grid">
            <div class="contact-info">
                <div class="contact-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <div>
                        <h4><?php esc_html_e('Address', 'spa-custom'); ?></h4>
                        <p>123 Business Street<br>Suite 100, City, ST 12345</p>
                    </div>
                </div>
                <div class="contact-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <div>
                        <h4><?php esc_html_e('Email', 'spa-custom'); ?></h4>
                        <p>hello@example.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                    </svg>
                    <div>
                        <h4><?php esc_html_e('Phone', 'spa-custom'); ?></h4>
                        <p>+1 (555) 123-4567</p>
                    </div>
                </div>

                <?php spa_custom_social_icons(); ?>
            </div>

            <form class="contact-form" method="post" action="#contact" hx-boost="false">
                <?php wp_nonce_field('spa_custom_contact', 'contact_nonce'); ?>

                <div class="form-group">
                    <label for="contact-name"><?php esc_html_e('Full Name', 'spa-custom'); ?></label>
                    <input type="text" id="contact-name" name="contact_name" required
                           placeholder="<?php esc_attr_e('Your name', 'spa-custom'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-email"><?php esc_html_e('Email Address', 'spa-custom'); ?></label>
                    <input type="email" id="contact-email" name="contact_email" required
                           placeholder="<?php esc_attr_e('your@email.com', 'spa-custom'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-subject"><?php esc_html_e('Subject', 'spa-custom'); ?></label>
                    <input type="text" id="contact-subject" name="contact_subject"
                           placeholder="<?php esc_attr_e('How can we help?', 'spa-custom'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-message"><?php esc_html_e('Message', 'spa-custom'); ?></label>
                    <textarea id="contact-message" name="contact_message" rows="5" required
                              placeholder="<?php esc_attr_e('Tell us about your project...', 'spa-custom'); ?>"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <?php esc_html_e('Send Message', 'spa-custom'); ?>
                </button>
            </form>
        </div>
    </div>
</section>
