<?php
/**
 * Front Page Template
 *
 * Renders all hookable sections on the homepage.
 *
 * @package SPA_Custom
 */

get_header();

/**
 * Render all registered and enabled sections
 *
 * Sections are defined in inc/hooks.php and can be toggled
 * via the Customizer under "Homepage Sections".
 */
spa_custom_render_sections();

get_footer();
