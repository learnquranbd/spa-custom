<?php
/**
 * Internationalization Helpers
 *
 * Language switcher and locale utilities for EN/FR support.
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

/**
 * Get available languages
 */
function spa_custom_get_languages() {
    return array(
        'en_US' => array(
            'code'   => 'en',
            'label'  => 'English',
            'native' => 'English',
            'flag'   => '🇺🇸',
        ),
        'fr_FR' => array(
            'code'   => 'fr',
            'label'  => 'French',
            'native' => 'Français',
            'flag'   => '🇫🇷',
        ),
    );
}

/**
 * Get current language code
 */
function spa_custom_get_current_lang() {
    $locale = get_locale();
    $languages = spa_custom_get_languages();

    if (isset($languages[$locale])) {
        return $languages[$locale]['code'];
    }

    return 'en';
}

/**
 * Render language switcher HTML
 */
function spa_custom_language_switcher() {
    $languages    = spa_custom_get_languages();
    $current_lang = spa_custom_get_current_lang();

    echo '<div class="language-switcher">';

    foreach ($languages as $locale => $lang) {
        $is_active = ($lang['code'] === $current_lang);
        $class     = $is_active ? 'lang-link active' : 'lang-link';

        // Build URL with locale parameter
        $url = add_query_arg('lang', $lang['code'], home_url($_SERVER['REQUEST_URI']));

        printf(
            '<a href="%s" class="%s" hx-boost="false" aria-label="%s"%s>%s</a>',
            esc_url($url),
            esc_attr($class),
            esc_attr($lang['native']),
            $is_active ? ' aria-current="true"' : '',
            esc_html(strtoupper($lang['code']))
        );
    }

    echo '</div>';
}

/**
 * Handle language switching via query parameter
 *
 * When ?lang= is present, switch the WordPress locale.
 * This works with WordPress's built-in locale system.
 */
function spa_custom_switch_locale($locale) {
    if (isset($_GET['lang'])) {
        $lang = sanitize_text_field($_GET['lang']);
        $languages = spa_custom_get_languages();

        foreach ($languages as $loc => $data) {
            if ($data['code'] === $lang) {
                return $loc;
            }
        }
    }

    return $locale;
}
add_filter('locale', 'spa_custom_switch_locale');
