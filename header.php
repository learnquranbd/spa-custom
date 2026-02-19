<?php
/**
 * Header Template
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$sticky_class      = get_theme_mod('spa_custom_sticky_header', true) ? ' sticky-header' : '';
$transparent_class = (get_theme_mod('spa_custom_transparent_header', true) && is_front_page()) ? ' transparent-header' : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>
    hx-boost="true"
    hx-target="#main-content"
    hx-select="#main-content"
    hx-swap="innerHTML show:window:top transition:true"
    hx-indicator="#page-loader">

    <?php wp_body_open(); ?>

    <!-- Page transition loader -->
    <div id="page-loader" class="page-loader">
        <div class="loader-bar"></div>
    </div>

    <header id="site-header" class="site-header<?php echo esc_attr($sticky_class . $transparent_class); ?>" role="banner">
        <div class="container header-inner">

            <!-- Site Branding -->
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <div class="site-logo"><?php the_custom_logo(); ?></div>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-title" hx-boost="true">
                        <?php bloginfo('name'); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Toggle -->
            <input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox" aria-hidden="true">
            <label for="menu-toggle" class="menu-toggle" aria-label="<?php esc_attr_e('Toggle Menu', 'spa-custom'); ?>">
                <span class="hamburger"></span>
            </label>

            <!-- Navigation -->
            <nav id="primary-nav" class="primary-nav" role="navigation" aria-label="<?php esc_attr_e('Primary Navigation', 'spa-custom'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'depth'          => 2,
                    'fallback_cb'    => 'spa_custom_fallback_menu',
                ));
                ?>

                <!-- Language Switcher -->
                <?php spa_custom_language_switcher(); ?>
            </nav>

        </div>
    </header>

    <!-- HTMX main content wrapper -->
    <!-- htmx:main-content:start -->
    <main id="main-content" class="main-content" role="main">
