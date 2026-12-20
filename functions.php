<?php

require_once get_template_directory() . '/inc/favicon.php';
require_once get_template_directory() . '/inc/more.php';
require_once get_template_directory() . '/inc/header.php';
require_once get_template_directory() . '/inc/categoriesforpages.php';
require_once get_template_directory() . '/inc/removewpversion.php';
require_once get_template_directory() . '/inc/removeemoji.php';
require_once get_template_directory() . '/inc/orderfeed.php';

function treffpunkt_setup() {
    load_theme_textdomain( 'treffpunkt', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 360,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
    add_theme_support( 'automatic-feed-links' );
    register_nav_menus( array(
        'primary' => __( 'Hauptnavigation', 'treffpunkt' ),
        'footer'  => __( 'Footernavigation', 'treffpunkt' ),
    ) );
}
add_action( 'after_setup_theme', 'treffpunkt_setup' );

function treffpunkt_enqueue_assets() {
    $theme  = wp_get_theme();
    $version = $theme->get( 'Version' );
    $style_path = get_stylesheet_directory() . '/style.css';
    $script_path = get_template_directory() . '/js/navigation.js';

    wp_enqueue_style(
        'treffpunkt-modern',
        get_stylesheet_uri(),
        array(),
        file_exists( $style_path ) ? filemtime( $style_path ) : $version
    );
    wp_enqueue_script(
        'treffpunkt-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        file_exists( $script_path ) ? filemtime( $script_path ) : $version,
        true
    );
    wp_script_add_data( 'treffpunkt-navigation', 'strategy', 'defer' );
}
add_action('wp_enqueue_scripts', 'treffpunkt_enqueue_assets');

function treffpunkt_customize_hero( $wp_customize ) {
    $wp_customize->add_section( 'treffpunkt_hero', array(
        'title' => __( 'Startseiten-Banner', 'treffpunkt' ),
    ) );
    $fields = array(
        'hero_eyebrow' => array( __( 'Kleiner Titel', 'treffpunkt' ), __( 'Gemeinschaft · Bewegung · Kultur', 'treffpunkt' ), 'text', 'sanitize_text_field' ),
        'hero_title' => array( __( 'Überschrift', 'treffpunkt' ), __( 'Gemeinsam erleben.', 'treffpunkt' ), 'text', 'sanitize_text_field' ),
        'hero_subtitle' => array( __( 'Zweite Zeile', 'treffpunkt' ), __( 'Aktiv bleiben.', 'treffpunkt' ), 'text', 'sanitize_text_field' ),
        'hero_lead' => array( __( 'Beschreibung', 'treffpunkt' ), __( 'Treffpunkt60+- verbindet Menschen aus Weilstetten und Roßwangen – für gemeinsame Aktivitäten, neue Freundschaften und gute Ideen.', 'treffpunkt' ), 'textarea', 'sanitize_textarea_field' ),
        'hero_button_text' => array( __( 'Button-Text', 'treffpunkt' ), __( 'Unsere Angebote ansehen', 'treffpunkt' ), 'text', 'sanitize_text_field' ),
        'hero_button_url' => array( __( 'Button-Link', 'treffpunkt' ), home_url( '/angebote' ), 'url', 'esc_url_raw' ),
    );
    foreach ( $fields as $id => $field ) {
        $wp_customize->add_setting( $id, array(
            'default' => $field[1],
            'sanitize_callback' => $field[3],
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'section' => 'treffpunkt_hero',
            'label' => $field[0],
            'type' => $field[2],
        ) );
    }
    $wp_customize->add_setting( 'hero_image', array(
        'default' => 'https://treffpunkt60plusminus.de/wp-content/uploads/slider/cache/45577a7f928e72b2d7d1947cb63b9e41/IMG_0165.jpg',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
        'section' => 'treffpunkt_hero',
        'label' => __( 'Hintergrundbild', 'treffpunkt' ),
    ) ) );
    $wp_customize->add_setting( 'hero_slider_id', array(
        'default' => 0,
        'sanitize_callback' => 'absint',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'hero_slider_id', array(
        'section' => 'treffpunkt_hero',
        'label' => __( 'Smart Slider ID', 'treffpunkt' ),
        'description' => __( 'Ersetzt das Banner durch den ausgewählten Smart Slider. Leer oder 0 zeigt das bisherige Banner.', 'treffpunkt' ),
        'type' => 'number',
        'input_attrs' => array( 'min' => 0, 'step' => 1 ),
    ) );
}
add_action( 'customize_register', 'treffpunkt_customize_hero' );

function treffpunkt_get_events( $category_id = 0 ) {
    $cache_key = 'treffpunkt_events_' . absint( $category_id );
    $events = get_transient( $cache_key );
    if ( false !== $events ) {
        return $events;
    }

    $args = array(
        'posts_per_page' => 100,
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
        'post_status' => array( 'future', 'publish' ),
        'orderby' => 'date',
        'order' => 'ASC',
        'date_query' => array(
            array( 'after' => current_datetime()->modify( '-1 day' )->format( 'Y-m-d' ) ),
        ),
    );
    if ( $category_id ) {
        $args['category'] = $category_id;
    }
    $events = get_posts( $args );
    set_transient( $cache_key, $events, 15 * MINUTE_IN_SECONDS );
    return $events;
}

function treffpunkt_clear_event_cache( $post_id = 0 ) {
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    delete_transient( 'treffpunkt_events_0' );
    foreach ( (array) get_terms( array(
        'taxonomy'   => 'category',
        'fields'     => 'ids',
        'hide_empty' => false,
    ) ) as $category_id ) {
        delete_transient( 'treffpunkt_events_' . absint( $category_id ) );
    }
}
add_action( 'save_post', 'treffpunkt_clear_event_cache' );
add_action( 'deleted_post', 'treffpunkt_clear_event_cache' );
add_action( 'created_category', 'treffpunkt_clear_event_cache' );
add_action( 'edited_category', 'treffpunkt_clear_event_cache' );
add_action( 'delete_category', 'treffpunkt_clear_event_cache' );
