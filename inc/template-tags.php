<?php
/**
 * Template Tags
 *
 * Reusable template functions for the theme.
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Generate SVG placeholder image
 */
function spa_custom_placeholder_svg($width = 600, $height = 400, $text = '', $bg = '#e5e7eb', $color = '#9ca3af') {
    if (empty($text)) {
        $text = $width . ' x ' . $height;
    }
    $font_size = min($width, $height) / 8;

    return 'data:image/svg+xml,' . rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '">'
        . '<rect fill="' . $bg . '" width="100%" height="100%"/>'
        . '<text fill="' . $color . '" font-family="sans-serif" font-size="' . $font_size . '" '
        . 'x="50%" y="50%" dominant-baseline="middle" text-anchor="middle">' . esc_html($text) . '</text>'
        . '</svg>'
    );
}

/**
 * Display post date
 */
function spa_custom_posted_on() {
    $time = '<time class="entry-date" datetime="%1$s">%2$s</time>';
    $time = sprintf($time, esc_attr(get_the_date(DATE_W3C)), esc_html(get_the_date()));

    printf(
        '<span class="posted-on">%s</span>',
        $time
    );
}

/**
 * Display post author
 */
function spa_custom_posted_by() {
    printf(
        '<span class="byline">%s %s</span>',
        esc_html__('by', 'spa-custom'),
        '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a>'
    );
}

/**
 * Display post categories
 */
function spa_custom_entry_categories() {
    $categories = get_the_category();
    if ($categories) {
        echo '<span class="cat-links">';
        foreach ($categories as $i => $cat) {
            if ($i > 0) echo ', ';
            printf(
                '<a href="%s">%s</a>',
                esc_url(get_category_link($cat->term_id)),
                esc_html($cat->name)
            );
        }
        echo '</span>';
    }
}

/**
 * Display post thumbnail or placeholder
 */
function spa_custom_post_thumbnail($size = 'spa-card') {
    if (has_post_thumbnail()) {
        the_post_thumbnail($size, array(
            'class'   => 'post-thumbnail',
            'loading' => 'lazy',
        ));
    } else {
        $dimensions = array(
            'spa-hero'   => array(1920, 800),
            'spa-card'   => array(600, 400),
            'spa-avatar' => array(200, 200),
            'thumbnail'  => array(150, 150),
            'medium'     => array(300, 200),
            'large'      => array(1024, 683),
        );
        $dim = isset($dimensions[$size]) ? $dimensions[$size] : array(600, 400);
        printf(
            '<img src="%s" alt="%s" class="post-thumbnail" width="%d" height="%d" loading="lazy">',
            esc_url(spa_custom_placeholder_svg($dim[0], $dim[1])),
            esc_attr(get_the_title()),
            $dim[0],
            $dim[1]
        );
    }
}

/**
 * Get social media links
 */
function spa_custom_get_social_links() {
    $socials = array('facebook', 'twitter', 'linkedin', 'instagram', 'youtube');
    $links = array();

    foreach ($socials as $social) {
        $url = get_theme_mod('spa_custom_social_' . $social, '');
        if (!empty($url)) {
            $links[$social] = $url;
        }
    }

    return $links;
}

/**
 * Render social media icons
 */
function spa_custom_social_icons() {
    $links = spa_custom_get_social_links();

    if (empty($links)) {
        return;
    }

    $icons = array(
        'facebook'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'twitter'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'linkedin'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'instagram' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
        'youtube'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
    );

    echo '<div class="social-links">';
    foreach ($links as $social => $url) {
        printf(
            '<a href="%s" class="social-link social-%s" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>',
            esc_url($url),
            esc_attr($social),
            esc_attr(ucfirst($social)),
            $icons[$social]
        );
    }
    echo '</div>';
}

/**
 * Pagination with HTMX support
 */
function spa_custom_pagination() {
    the_posts_pagination(array(
        'mid_size'  => 2,
        'prev_text' => __('&larr; Previous', 'spa-custom'),
        'next_text' => __('Next &rarr;', 'spa-custom'),
    ));
}
