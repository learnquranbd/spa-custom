<?php
/**
 * 404 Page Template
 *
 * @package SPA_Custom
 */

get_header();
?>

<div class="container page-content error-404">

    <div class="error-content">
        <h1 class="error-code">404</h1>
        <h2 class="error-title"><?php esc_html_e('Page Not Found', 'spa-custom'); ?></h2>
        <p class="error-message">
            <?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'spa-custom'); ?>
        </p>
        <div class="error-actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <?php esc_html_e('Back to Homepage', 'spa-custom'); ?>
            </a>
        </div>
        <div class="error-search">
            <p><?php esc_html_e('Or try searching:', 'spa-custom'); ?></p>
            <?php get_search_form(); ?>
        </div>
    </div>

</div>

<?php get_footer(); ?>
