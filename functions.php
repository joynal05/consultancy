<?php
/**
 * Theme setup and helpers.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

function consultancy_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

    register_nav_menus(
        array(
            'header_menu' => __('Header Menu', 'consultancy'),
        )
    );
}
add_action('after_setup_theme', 'consultancy_setup');

function consultancy_enqueue_assets() {
    wp_enqueue_style(
        'consultancy-google-fonts',
        'https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Crimson+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        array(),
        '1.11.3'
    );

    wp_enqueue_style(
        'owl-carousel',
        'https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css',
        array(),
        '2.3.4'
    );

    wp_enqueue_style(
        'owl-carousel-theme',
        'https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.theme.default.min.css',
        array('owl-carousel'),
        '2.3.4'
    );

    $main_css_path = get_template_directory() . '/assets/css/styles.css';
    wp_enqueue_style(
        'consultancy-main-style',
        get_template_directory_uri() . '/assets/css/styles.css',
        array('bootstrap', 'bootstrap-icons', 'owl-carousel', 'owl-carousel-theme', 'consultancy-google-fonts'),
        file_exists($main_css_path) ? filemtime($main_css_path) : '1.0.0'
    );

    wp_enqueue_style(
        'consultancy-theme-style',
        get_stylesheet_uri(),
        array('consultancy-main-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'bootstrap-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );

    wp_enqueue_script(
        'owl-carousel',
        'https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js',
        array('jquery'),
        '2.3.4',
        true
    );

    $main_js_path = get_template_directory() . '/assets/js/main.js';
    wp_enqueue_script(
        'consultancy-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery', 'owl-carousel'),
        file_exists($main_js_path) ? filemtime($main_js_path) : '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'consultancy_enqueue_assets');

function consultancy_get_page_url($slug, $fallback = '/') {
    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return home_url($fallback);
}

function consultancy_get_blog_url() {
    $posts_page_id = (int) get_option('page_for_posts');

    if ($posts_page_id > 0) {
        return get_permalink($posts_page_id);
    }

    return home_url('/blog/');
}

function consultancy_nav_menu_link_class($atts, $item, $args) {
    if (!isset($args->theme_location) || 'header_menu' !== $args->theme_location) {
        return $atts;
    }

    $classes = isset($atts['class']) ? $atts['class'] . ' nav-link' : 'nav-link';

    if (in_array('current-menu-item', $item->classes, true) || in_array('current-menu-ancestor', $item->classes, true)) {
        $classes .= ' active';
    }

    $atts['class'] = $classes;
    return $atts;
}
add_filter('nav_menu_link_attributes', 'consultancy_nav_menu_link_class', 10, 3);

function consultancy_nav_menu_item_class($classes, $item, $args) {
    if (!isset($args->theme_location) || 'header_menu' !== $args->theme_location) {
        return $classes;
    }

    $classes[] = 'nav-item';
    return array_unique($classes);
}
add_filter('nav_menu_css_class', 'consultancy_nav_menu_item_class', 10, 3);
