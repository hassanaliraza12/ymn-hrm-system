<?php
// Theme setup for YMN HRM System

// Enqueue scripts and styles
function ymn_hrm_enqueue_scripts() {
    wp_enqueue_style( 'style', get_stylesheet_uri() );
    // Add other stylesheets or scripts as necessary
}
add_action( 'wp_enqueue_scripts', 'ymn_hrm_enqueue_scripts' );

// Theme support
function ymn_hrm_setup() {
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu' ),
    ) );
}
add_action( 'after_setup_theme', 'ymn_hrm_setup' );

// ACF integration
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page();
}

// Custom hooks
function ymn_hrm_custom_hook() {
    // Add custom functionality here
}
add_action('init', 'ymn_hrm_custom_hook');
