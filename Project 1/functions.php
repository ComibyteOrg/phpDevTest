<?php
/**
 * Aura Estates — Theme setup & functionality.
 *
 * @package Aura_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function aura_estates_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );
    add_theme_support( 'menus' );

    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Navigation', 'aura-estates' ),
        )
    );

    // Image sizes for property cards / hero.
    add_image_size( 'aura-property', 800, 1000, true );
}
add_action( 'after_setup_theme', 'aura_estates_setup' );

/**
 * Enqueue theme styles only. Self-contained — no external fonts/CDNs
 * (avoids privacy-shield "content blocked" notices on localhost).
 */
function aura_estates_assets() {
    wp_enqueue_style(
        'aura-estates-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'aura_estates_assets' );

/**
 * Self-contained SVG placeholder (data URI) so the theme never
 * depends on external image hosts that may be blocked offline.
 *
 * @param string $label Optional caption.
 * @return string
 */
function aura_estates_placeholder_img( $label = 'AURA ESTATES' ) {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="1000" viewBox="0 0 800 1000">'
        . '<rect width="800" height="1000" fill="#0f172a"/>'
        . '<rect x="40" y="40" width="720" height="920" fill="none" stroke="#d4af37" stroke-opacity="0.35" stroke-width="1"/>'
        . '<text x="400" y="495" fill="#d4af37" font-family="Georgia, serif" font-size="46" text-anchor="middle" letter-spacing="4">' . $label . '</text>'
        . '<text x="400" y="540" fill="#9aa7b8" font-family="Arial, sans-serif" font-size="16" text-anchor="middle" letter-spacing="3">PROPERTY IMAGE</text>'
        . '</svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode( $svg );
}

/**
 * Escape an image/video src that may be a data: URI (esc_url() strips
 * the data: protocol, so we pass those through untouched).
 *
 * @param string $src
 * @return string
 */
function aura_estates_esc_src( $src ) {
    if ( strpos( (string) $src, 'data:' ) === 0 ) {
        return $src;
    }
    return esc_url( $src );
}

/**
 * Demo property data used when no "property" posts exist yet,
 * so the design is visible out-of-the-box in the customizer.
 *
 * @return array
 */
function aura_estates_demo_properties() {
    return array(
        array(
            'title'   => esc_html__( 'The Knightsbridge Penthouse', 'aura-estates' ),
            'price'   => '£12,500,000',
            'beds'    => '4',
            'baths'   => '4',
            'status'  => esc_html__( 'Featured', 'aura-estates' ),
            'image'   => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=900&q=80',
            'link'    => '#',
        ),
        array(
            'title'   => esc_html__( 'Cotswolds Manor Estate', 'aura-estates' ),
            'price'   => '£8,250,000',
            'beds'    => '8',
            'baths'   => '6',
            'status'  => '',
            'image'   => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
            'link'    => '#',
        ),
        array(
            'title'   => esc_html__( 'Belgravia Townhouse', 'aura-estates' ),
            'price'   => '£15,000,000',
            'beds'    => '6',
            'baths'   => '5',
            'status'  => esc_html__( 'Exclusive', 'aura-estates' ),
            'image'   => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
            'link'    => '#',
        ),
    );
}

/**
 * Register the "Property" custom post type + status taxonomy.
 */
function aura_estates_register_property_cpt() {
    register_post_type(
        'property',
        array(
            'labels'              => array(
                'name'          => esc_html__( 'Properties', 'aura-estates' ),
                'singular_name' => esc_html__( 'Property', 'aura-estates' ),
                'add_new'       => esc_html__( 'Add Property', 'aura-estates' ),
                'edit_item'     => esc_html__( 'Edit Property', 'aura-estates' ),
            ),
            'public'              => true,
            'has_archive'         => 'properties',
            'rewrite'             => array( 'slug' => 'property' ),
            'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'menu_icon'           => 'dashicons-building',
            'show_in_rest'        => true,
        )
    );

    register_taxonomy(
        'property_status',
        'property',
        array(
            'label'             => esc_html__( 'Status', 'aura-estates' ),
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'status' ),
        )
    );
}
add_action( 'init', 'aura_estates_register_property_cpt' );
