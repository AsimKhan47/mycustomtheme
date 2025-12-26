<?php
// Theme setup
function mytheme_setup() {
    add_theme_support('woocommerce'); // WooCommerce support
    add_theme_support('title-tag');    // Automatic title tag
    add_theme_support('custom-logo');  // Optional: logo support
}
add_action('after_setup_theme', 'mytheme_setup');

// Enqueue main stylesheet
function mytheme_enqueue_scripts() {
    wp_enqueue_style('mytheme-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');
?>
<?php
// Enable WooCommerce support in your custom theme
function mytheme_add_woocommerce_support() {
    add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'mytheme_add_woocommerce_support');
