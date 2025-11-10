<?php
// Theme setup
function bmw_parts_theme_setup() {
    // Add theme support features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-background');
    add_theme_support('custom-header');
    add_theme_support('post-formats', array('aside', 'image', 'quote', 'standard'));
    add_theme_support('html5', array('search-form'));

    // Register navigation menus
    register_nav_menu('primary', __('Primary Header Navigation', 'bmw-parts'));
    register_nav_menu('secondary', __('Secondary Footer Navigation', 'bmw-parts'));
}
add_action('after_setup_theme', 'bmw_parts_theme_setup');

// Enqueue styles
function bmw_parts_theme_scripts() {
    // Main stylesheet
    wp_enqueue_style('bmw-parts-style', get_stylesheet_uri());

    // Custom stylesheet
    wp_enqueue_style(
        'bmw-custom-style',
        get_template_directory_uri() . '/css/custom.css',
        array('bmw-parts-style'),
        filemtime(get_template_directory() . '/css/custom.css'),
        'all'
    );
}
add_action('wp_enqueue_scripts', 'bmw_parts_theme_scripts');

add_filter('show_admin_bar', '__return_false');

function bmw_parts_widgets_init() {
    register_sidebar(array(
        'name'          => __('Left Sidebar', 'bmw-parts'),
        'id'            => 'left-sidebar',
        'description'   => __('Widgets in this area will appear in the left white column.', 'bmw-parts'),
        'before_widget' => '<div class="widget-box">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'bmw_parts_widgets_init');

function theme_enqueue_scripts() {
    wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css' );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_scripts' );
