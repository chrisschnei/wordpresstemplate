<?php

include_once('inc/favicon.php');
include_once('inc/more.php');
include_once('inc/header.php');
#include_once('inc/frontpageimage.php');
#include_once('inc/frontpageimagewinter.php');
#include_once('inc/frontpageimagewinterdezfeb.php');
include_once('inc/categoriesforpages.php');
include_once('inc/removewpversion.php');
include_once('inc/orderfeed.php');

function treffpunkt_setup() {
    load_theme_textdomain( 'treffpunkt', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'automatic-feed-links' );
    register_nav_menus( array(
        'primary' => __( 'Hauptnavigation', 'treffpunkt' ),
        'footer'  => __( 'Footernavigation', 'treffpunkt' ),
    ) );
}
add_action( 'after_setup_theme', 'treffpunkt_setup' );

function treffpunkt_enqueue_assets() {
    wp_enqueue_style(
        'treffpunkt-modern',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
    wp_enqueue_script(
        'treffpunkt-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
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
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
        'section' => 'treffpunkt_hero',
        'label' => __( 'Hintergrundbild', 'treffpunkt' ),
    ) ) );
    $wp_customize->add_setting( 'hero_slider_id', array(
        'default' => 0,
        'sanitize_callback' => 'absint',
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
    $args = array(
        'posts_per_page' => -1,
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
    return get_posts( $args );
}
