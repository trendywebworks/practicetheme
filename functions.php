
<?php

function roofpro_files() {
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css'
    );

    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css'
    );
    
   /* Salon style */
    wp_enqueue_style(
        'salon-style',
        get_stylesheet_directory_uri() . '/style/common.css',
        array('bootstrap', 'custom-style'),
        time()
    );

    /* common style */
    wp_enqueue_style(
        'common-style',
        get_theme_file_uri('/style/common.css'),
        array('salon-style'),
        time()
    );

    /* salon style */
    wp_enqueue_style(
        'common-style',
        get_theme_file_uri('/style/salon.css'),
        array('salon-style'),
        time()
    );

    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        null,
        true
    );

    wp_enqueue_script(
        'salon-menu',
        get_theme_file_uri('/js/salon-menu.js'),
        array(),
        time(),
        true
    );
}

add_action('wp_enqueue_scripts', 'roofpro_files');


function roofpro_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'roofpro_theme_setup');

/* TEST SANJANA 123 */
