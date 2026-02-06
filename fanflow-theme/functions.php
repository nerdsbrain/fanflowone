<?php
/**
 * FanFlow Cyberpunk Theme Functions
 * 
 * @package FanFlow
 * @subpackage Theme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Set up theme defaults and register support for various WordPress features
 */
function fanflow_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'fanflow-theme', get_template_directory() . '/languages' );

    // Add support for title tag
    add_theme_support( 'title-tag' );

    // Add support for post thumbnails
    add_theme_support( 'post-thumbnails' );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'fanflow-theme' ),
        'footer'  => esc_html__( 'Footer Menu', 'fanflow-theme' ),
    ) );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 100,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Add support for custom colors
    add_theme_support( 'editor-color-palette', array(
        array(
            'name'  => esc_html__( 'Neon Pink', 'fanflow-theme' ),
            'slug'  => 'neon-pink',
            'color' => '#ff006e',
        ),
        array(
            'name'  => esc_html__( 'Neon Cyan', 'fanflow-theme' ),
            'slug'  => 'neon-cyan',
            'color' => '#00f5ff',
        ),
        array(
            'name'  => esc_html__( 'Dark Background', 'fanflow-theme' ),
            'slug'  => 'dark-bg',
            'color' => '#0a0a0a',
        ),
        array(
            'name'  => esc_html__( 'Card Background', 'fanflow-theme' ),
            'slug'  => 'card-bg',
            'color' => '#1a1a2e',
        ),
    ) );
}
add_action( 'after_setup_theme', 'fanflow_theme_setup' );

/**
 * Enqueue theme styles and scripts
 */
function fanflow_theme_enqueue_assets() {
    // Enqueue main stylesheet
    wp_enqueue_style( 'fanflow-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Enqueue Google Fonts
    wp_enqueue_style( 'fanflow-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Courier+Prime:wght@400;700&display=swap', array(), null );

    // Enqueue main script
    wp_enqueue_script( 'fanflow-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );

    // Localize script
    wp_localize_script( 'fanflow-main', 'fanflowTheme', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'fanflow_theme_enqueue_assets' );

/**
 * Register widget areas
 */
function fanflow_theme_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Primary Sidebar', 'fanflow-theme' ),
        'id'            => 'primary-sidebar',
        'description'   => esc_html__( 'Main sidebar', 'fanflow-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area', 'fanflow-theme' ),
        'id'            => 'footer-sidebar',
        'description'   => esc_html__( 'Footer widget area', 'fanflow-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'fanflow_theme_widgets_init' );

/**
 * Add custom body classes
 */
function fanflow_theme_body_classes( $classes ) {
    // Add class if user is logged in
    if ( is_user_logged_in() ) {
        $classes[] = 'user-logged-in';
    }

    // Add class for member status
    if ( function_exists( 'fanflow_is_member' ) && fanflow_is_member() ) {
        $classes[] = 'is-member';
    }

    return $classes;
}
add_filter( 'body_class', 'fanflow_theme_body_classes' );

/**
 * Custom excerpt length
 */
function fanflow_theme_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'fanflow_theme_excerpt_length' );

/**
 * Custom excerpt more text
 */
function fanflow_theme_excerpt_more( $more ) {
    return ' ... <a href="' . get_the_permalink() . '" class="read-more">' . esc_html__( 'Read More', 'fanflow-theme' ) . '</a>';
}
add_filter( 'excerpt_more', 'fanflow_theme_excerpt_more' );

/**
 * Remove admin bar for non-admins
 */
function fanflow_theme_hide_admin_bar() {
    if ( ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }
}
add_action( 'wp_loaded', 'fanflow_theme_hide_admin_bar' );

/**
 * Custom login page styling
 */
function fanflow_theme_login_styles() {
    wp_enqueue_style( 'fanflow-login', get_template_directory_uri() . '/css/login.css', array(), '1.0.0' );
}
add_action( 'login_enqueue_scripts', 'fanflow_theme_login_styles' );

/**
 * Add theme support for WooCommerce (if needed)
 */
function fanflow_theme_woocommerce_support() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'fanflow_theme_woocommerce_support' );

/**
 * Register custom post types
 */
function fanflow_theme_register_post_types() {
    // Register 'member_resource' post type
    register_post_type( 'member_resource', array(
        'labels'      => array(
            'name'          => esc_html__( 'Member Resources', 'fanflow-theme' ),
            'singular_name' => esc_html__( 'Member Resource', 'fanflow-theme' ),
        ),
        'public'      => false,
        'show_ui'     => true,
        'show_in_menu' => true,
        'supports'    => array( 'title', 'editor', 'thumbnail' ),
        'has_archive' => false,
    ) );
}
add_action( 'init', 'fanflow_theme_register_post_types' );

/**
 * Get theme option helper function
 */
function fanflow_get_option( $option_name, $default = '' ) {
    return get_option( 'fanflow_' . $option_name, $default );
}

/**
 * Update theme option helper function
 */
function fanflow_update_option( $option_name, $value ) {
    return update_option( 'fanflow_' . $option_name, $value );
}
