<?php
/**
 * RevIVed Events Theme Functions
 *
 * @package RevIVed_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue Google Fonts reliably via stylesheet link.
 */
function revived_enqueue_google_fonts() {
    wp_enqueue_style(
        'revived-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,700&family=Open+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'revived_enqueue_google_fonts', 5 );

/**
 * Enqueue custom styles and scripts.
 */
function revived_enqueue_assets() {
    // Custom frontend styles
    wp_enqueue_style(
        'revived-custom',
        get_template_directory_uri() . '/assets/css/custom.css',
        array( 'revived-google-fonts' ),
        wp_get_theme()->get( 'Version' )
    );

    // Custom frontend scripts
    wp_enqueue_script(
        'revived-scripts',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'revived_enqueue_assets' );

/**
 * Register block patterns category.
 */
function revived_register_pattern_categories() {
    register_block_pattern_category( 'revived', array(
        'label' => __( 'RevIVed', 'revived-theme' ),
    ) );
    register_block_pattern_category( 'revived-hero', array(
        'label' => __( 'RevIVed Hero', 'revived-theme' ),
    ) );
    register_block_pattern_category( 'revived-sections', array(
        'label' => __( 'RevIVed Sections', 'revived-theme' ),
    ) );
}
add_action( 'init', 'revived_register_pattern_categories' );

/**
 * Register navigation menus.
 */
function revived_register_menus() {
    register_nav_menus( array(
        'primary'   => __( 'Primary Navigation', 'revived-theme' ),
        'footer'    => __( 'Footer Navigation', 'revived-theme' ),
    ) );
}
add_action( 'init', 'revived_register_menus' );

/**
 * Add support for editor styles.
 */
function revived_setup() {
    add_theme_support( 'wp-block-styles' );
    add_editor_style( 'assets/css/custom.css' );
}
add_action( 'after_setup_theme', 'revived_setup' );

/**
 * Allow SVG uploads.
 */
function revived_mime_types( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'revived_mime_types' );