<?php
/**
 * Footer Template
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$footer_columns = intval(get_theme_mod('spa_custom_footer_columns', 4));
$footer_bg      = get_theme_mod('spa_custom_footer_bg_color', '#111827');
$copyright      = get_theme_mod('spa_custom_footer_copyright', sprintf(__('&copy; %s SPA Custom. All rights reserved.', 'spa-custom'), date('Y')));
$has_widgets    = false;

for ($i = 1; $i <= $footer_columns; $i++) {
    if (is_active_sidebar('footer-' . $i)) {
        $has_widgets = true;
        break;
    }
}
?>
    </main>
    <!-- htmx:main-content:end -->

    <footer id="site-footer" class="site-footer" role="contentinfo" style="background-color: <?php echo esc_attr($footer_bg); ?>;">

        <?php if ($has_widgets) : ?>
        <div class="footer-widgets">
            <div class="container">
                <div class="footer-grid footer-cols-<?php echo esc_attr($footer_columns); ?>">
                    <?php for ($i = 1; $i <= $footer_columns; $i++) : ?>
                        <div class="footer-column">
                            <?php if (is_active_sidebar('footer-' . $i)) : ?>
                                <?php dynamic_sidebar('footer-' . $i); ?>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <div class="footer-copyright">
                    <?php echo wp_kses_post($copyright); ?>
                </div>

                <?php spa_custom_social_icons(); ?>

                <?php if (has_nav_menu('footer')) : ?>
                    <nav class="footer-nav" aria-label="<?php esc_attr_e('Footer Navigation', 'spa-custom'); ?>">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'container'      => false,
                            'depth'          => 1,
                        ));
                        ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>

    </footer>

    <!-- Back to top -->
    <a href="#" class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e('Back to top', 'spa-custom'); ?>" hx-boost="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
    </a>

    <?php wp_footer(); ?>
</body>
</html>
