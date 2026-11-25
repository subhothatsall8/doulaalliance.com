<?php
/**
 * The Doula Alliance - Theme Functions & Definitions
 *
 * @package Doula_Alliance
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Setup Theme Support
 */
function doula_alliance_setup() {
    load_theme_textdomain( 'doula-alliance', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 90,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register Primary Navigation Menu
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Navigation Menu', 'doula-alliance' ),
        'footer'  => esc_html__( 'Footer Navigation Menu', 'doula-alliance' ),
    ) );
}
add_action( 'after_setup_theme', 'doula_alliance_setup' );

/**
 * Enqueue Styles and Scripts
 */
function doula_alliance_scripts() {
    // Google Fonts (Lora & Raleway)
    wp_enqueue_style(
        'doula-alliance-fonts',
        'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Raleway:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Main Theme CSS
    wp_enqueue_style(
        'doula-alliance-styles',
        get_template_directory_uri() . '/assets/css/theme.css',
        array(),
        '1.0.0'
    );

    // WordPress Root style.css
    wp_enqueue_style(
        'doula-alliance-main-style',
        get_stylesheet_uri(),
        array('doula-alliance-styles'),
        '1.0.0'
    );

    // Theme JS
    wp_enqueue_script(
        'doula-alliance-script',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'doula_alliance_scripts' );

/**
 * Customizer Controls for Client Ease of Maintenance
 */
function doula_alliance_customize_register( $wp_customize ) {
    // 1. Contact & Social Information Section
    $wp_customize->add_section( 'doula_contact_section', array(
        'title'    => esc_html__( 'Brand Contact & Social Profiles', 'doula-alliance' ),
        'priority' => 30,
    ) );

    // Phone
    $wp_customize->add_setting( 'doula_phone', array(
        'default'           => '(800) 555-DOULA',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'doula_phone', array(
        'label'    => esc_html__( 'Phone Number', 'doula-alliance' ),
        'section'  => 'doula_contact_section',
        'type'     => 'text',
    ) );

    // Fax
    $wp_customize->add_setting( 'doula_fax', array(
        'default'           => '(800) 555-3686',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'doula_fax', array(
        'label'    => esc_html__( 'Fax Number', 'doula-alliance' ),
        'section'  => 'doula_contact_section',
        'type'     => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'doula_email', array(
        'default'           => 'info@doulaalliance.com',
        'sanitize_callback' => 'sanitize_email',
    ) );
    $wp_customize->add_control( 'doula_email', array(
        'label'    => esc_html__( 'Contact Email', 'doula-alliance' ),
        'section'  => 'doula_contact_section',
        'type'     => 'email',
    ) );

    // WhatsApp Number
    $wp_customize->add_setting( 'doula_whatsapp', array(
        'default'           => '18005553685',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'doula_whatsapp', array(
        'label'       => esc_html__( 'WhatsApp Number (Digits only with country code)', 'doula-alliance' ),
        'section'     => 'doula_contact_section',
        'type'        => 'text',
    ) );

    // Social Links: FB, IG, TikTok, YouTube
    $socials = array(
        'facebook'  => 'Facebook URL',
        'instagram' => 'Instagram URL',
        'tiktok'    => 'TikTok URL',
        'youtube'   => 'YouTube URL',
    );
    foreach ( $socials as $key => $label ) {
        $wp_customize->add_setting( 'doula_' . $key, array(
            'default'           => 'https://' . $key . '.com/thedoulaalliance',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( 'doula_' . $key, array(
            'label'   => esc_html__( $label, 'doula-alliance' ),
            'section' => 'doula_contact_section',
            'type'    => 'url',
        ) );
    }

    // 2. YouTube Video Block & Booking Shortcode Settings
    $wp_customize->add_section( 'doula_media_booking_section', array(
        'title'    => esc_html__( 'YouTube Embed & Booking Plugin Shortcode', 'doula-alliance' ),
        'priority' => 35,
    ) );

    // YouTube Video ID
    $wp_customize->add_setting( 'doula_youtube_id', array(
        'default'           => 'dQw4w9WgXcQ',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'doula_youtube_id', array(
        'label'       => esc_html__( 'Featured YouTube Video ID (e.g. dQw4w9WgXcQ)', 'doula-alliance' ),
        'description' => esc_html__( 'Allows you to regularly paste fresh YouTube videos from your channel.', 'doula-alliance' ),
        'section'     => 'doula_media_booking_section',
        'type'        => 'text',
    ) );

    // Booking Shortcode (Amelia / Bookly / WooCommerce Bookings)
    $wp_customize->add_setting( 'doula_booking_shortcode', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'doula_booking_shortcode', array(
        'label'       => esc_html__( 'Booking Plugin Shortcode (Optional)', 'doula-alliance' ),
        'description' => esc_html__( 'Enter your Amelia [ameliastepbooking] or Bookly [bookly-form] shortcode here. If left empty, the built-in reservation calendar will display automatically.', 'doula-alliance' ),
        'section'     => 'doula_media_booking_section',
        'type'        => 'text',
    ) );
}
add_action( 'customize_register', 'doula_alliance_customize_register' );
