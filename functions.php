<?php
// Enqueue styles and scripts
function mycustomtheme_scripts() {
    wp_enqueue_style('mycustomtheme-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'mycustomtheme_scripts');

// Add theme support
function mycustomtheme_setup() {
    add_theme_support('woocommerce'); // WooCommerce support
    add_theme_support('title-tag');    // Dynamic title
    add_theme_support('post-thumbnails'); // Featured images
    register_nav_menus([
        'primary' => __('Primary Menu', 'mycustomtheme'),
    ]);
}
add_action('after_setup_theme', 'mycustomtheme_setup');
