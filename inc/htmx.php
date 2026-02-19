<?php
/**
 * HTMX SPA Routing
 *
 * Detects HTMX requests and returns only the #main-content partial
 * instead of the full page shell (header/footer).
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Check if current request is an HTMX request
 */
function spa_custom_is_htmx_request() {
    return isset($_SERVER['HTTP_HX_REQUEST']) && $_SERVER['HTTP_HX_REQUEST'] === 'true';
}

/**
 * Check if HTMX is requesting a history restore (back/forward)
 */
function spa_custom_is_htmx_history_restore() {
    return isset($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST']) && $_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] === 'true';
}

/**
 * For HTMX requests, capture template output and return only #main-content
 *
 * On history restore requests, we return the full page so HTMX can rebuild properly.
 */
function spa_custom_htmx_template_redirect() {
    if (!spa_custom_is_htmx_request() || spa_custom_is_htmx_history_restore()) {
        return;
    }

    // Start output buffering
    ob_start();
}
add_action('template_redirect', 'spa_custom_htmx_template_redirect', 1);

/**
 * Process HTMX output — extract #main-content
 */
function spa_custom_htmx_shutdown() {
    if (!spa_custom_is_htmx_request() || spa_custom_is_htmx_history_restore()) {
        return;
    }

    $html = ob_get_clean();

    if (empty($html)) {
        return;
    }

    // Extract content between main-content markers
    $start_marker = '<!-- htmx:main-content:start -->';
    $end_marker   = '<!-- htmx:main-content:end -->';

    $start = strpos($html, $start_marker);
    $end   = strpos($html, $end_marker);

    if ($start !== false && $end !== false) {
        $content = substr($html, $start + strlen($start_marker), $end - $start - strlen($start_marker));

        // Extract and send the page title for HTMX to update
        if (preg_match('/<title>(.*?)<\/title>/s', $html, $matches)) {
            header('HX-Title: ' . trim($matches[1]));
        }

        echo $content;
    } else {
        // Fallback: return full HTML
        echo $html;
    }
}
add_action('shutdown', 'spa_custom_htmx_shutdown', 0);

/**
 * Add HX-Push-Url header for HTMX requests
 */
function spa_custom_htmx_headers() {
    if (spa_custom_is_htmx_request() && !spa_custom_is_htmx_history_restore()) {
        header('HX-Push-Url: ' . esc_url(home_url(add_query_arg(array(), $_SERVER['REQUEST_URI']))));
    }
}
add_action('send_headers', 'spa_custom_htmx_headers');
