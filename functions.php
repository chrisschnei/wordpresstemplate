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

function treffpunkt_enqueue_assets() {
    wp_enqueue_style(
        'treffpunkt-modern',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'treffpunkt_enqueue_assets');

?>
