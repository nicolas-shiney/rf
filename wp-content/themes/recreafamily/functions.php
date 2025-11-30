<?php
/**
 * Theme bootstrap and helpers.
 *
 * Created: 2025-11-26 20:53
 *
 * Handles asset loading and WordPress feature registration for the theme.
 */

// Security guard to avoid direct file load in PHP mode.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue the planning module and expose helper URLs to the front-end script.
 *
 * The script is only loaded for the `template-planning.php` page template and receives
 * both the contact page URL and the REST endpoint where planning sessions are fetched.
 */
function rf_enqueue_planning_script() {
    if (is_page_template('template-planning.php')) {
        wp_enqueue_script(
            'rf-planning-js',
            get_template_directory_uri() . '/assets/js/planning.js',
            [],
            filemtime(get_template_directory() . '/assets/js/planning.js'),
            true
        );

        // Pass PHP data to JS
        wp_localize_script('rf-planning-js', 'RecreaFamilyPlanning', [
            'contactBase'    => home_url('/contact/'),
            'eventsEndpoint' => home_url('/wp-json/recreafamily/v1/sessions'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'rf_enqueue_planning_script');


/**
 * Load the bundled FullCalendar assets on the public planning page.
 *
 * This keeps the library off other pages so the DOM remains light while preserving
 * the version that ships with the theme inside `assets/js/fullcalendar.index.global.min.js`.
 */
function rf_enqueue_fullcalendar() {
    // Only load on the page where you need it (optional but nice)
    // Replace 'la-piscine-recrea-family' with the real slug if needed
    if (!is_page('planning')) {
        return;
    }

    wp_enqueue_script(
        'fullcalendar',
        get_template_directory_uri() . '/assets/js/fullcalendar.index.global.min.js',
        array(),           // dependencies, e.g. array('jquery') if you use it
        '6.1.19',
        false               // load in footer
    );
}
add_action('wp_enqueue_scripts', 'rf_enqueue_fullcalendar');


/**
 * 1. THEME ASSETS (CSS / JS)
 */
/**
 * Register the main CSS/JS stack for the active theme.
 *
 * - Loads Bootstrap 5 from the CDN for layout and components.
 * - Enqueues the theme stylesheet (`style.css`) and declares the Bootstrap dependency.
 * - Adds the Bootstrap bundle JS for interactive elements (accordion, modal, etc.).
 */
function rf_theme_assets() {

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'
    );

    // Your main stylesheet
    wp_enqueue_style(
        'rf-style',
        get_stylesheet_uri(),
        ['bootstrap-css'],
        '1.0'
    );

    // Bootstrap JS (optional but useful)
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        [],
        null,
        true
    );

}
add_action('wp_enqueue_scripts', 'rf_theme_assets');

/**
 * Delegate the `<title>` tag generation to WordPress so SEO plugins can hook in.
 */
add_theme_support('title-tag');

/**
 * 2. THEME SUPPORTS (title, logo, etc.)
 */
// Allow uploading a custom site logo with flexible sizing.
add_theme_support('custom-logo', [
    'height'      => 200,
    'width'       => 400,
    'flex-height' => true,
    'flex-width'  => true,
]);

/**
 * 3. MENUS
 */
/**
 * Declare the navigational locations that the theme exposes.
 *
 * Currently only one menu (`main_menu`) is needed for the site header.
 */
function recreafamily_register_menus() {
    register_nav_menus([
        'main_menu' => 'Menu principal'
    ]);
}
add_action('after_setup_theme', 'recreafamily_register_menus');

/**
 * 4. BODY CLASS FILTER (backgrounds per page)
 */
/**
 * Attach contextual background utility classes to the `<body>` element.
 *
 * Each slug maps to a custom gradient (defined in `assets/css/theme.css`) so editors can
 * assign backgrounds simply by choosing/creating the matching page.
 */
add_filter('body_class', function ($classes) {

    // Home / front page (no slug)
    if (is_front_page() || is_home()) {
        $classes[] = 'rf-bg-anniversaire-soft';
    }

    // Specific page by slug
    if (is_page('la-piscine-recrea-family')) {
        $classes[] = 'rf-bg-piscine-soft';
    }

    // Specific page by slug
    if (is_page('anniversaires-a-theme')) {
        $classes[] = 'rf-bg-anniversaire-soft';
    }


    // Specific page by slug
    if (is_page('les-activites-pour-les-enfants')) {
        $classes[] = 'rf-bg-activite-soft';
    }


    // Specific page by slug
    if (is_page('les-mercredis-fantastiques')) {
        $classes[] = 'rf-bg-mercredi-soft';
    }


    // Specific page by slug
    if (is_page('stages-vacances')) {
        $classes[] = 'rf-bg-stages-soft';
    }


    // Specific page by slug
    if (is_page('planning')) {
        $classes[] = 'rf-bg-activite-soft';
    }


    // Specific page by slug
    if (is_page('contact')) {
        $classes[] = 'rf-bg-location-soft';
    }

    return $classes;
});

