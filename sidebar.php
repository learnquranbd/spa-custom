<?php
/**
 * Sidebar Template
 *
 * @package SPA_Custom
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar" role="complementary" aria-label="<?php esc_attr_e('Sidebar', 'spa-custom'); ?>">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
