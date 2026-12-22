<?php


function roofpro_files() {

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css'
    );

    // Bootstrap Icons
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css'
    );

    // Common CSS
    wp_enqueue_style(
        'common-style',
        get_theme_file_uri('/style/common.css'),
        array('bootstrap'),
        time()
    );

    // Home Page CSS
    if (is_front_page()) {
        wp_enqueue_style(
            'home-style',
            get_theme_file_uri('/style/home.css'),
            array('common-style'),
            time()
        );
    }

    // About-us Page CSS
    if (is_page('about-us')) {
        wp_enqueue_style(
            'about-us-style',
            get_theme_file_uri('/style/about-us.css'),
            array('common-style'),
            time()
        );
    }

    // Gallery Page CSS
    if (is_page_template('gallery.php')) {
        wp_enqueue_style(
            'gallery-css',
            get_theme_file_uri('style/gallery.css')
        );
    }

    // Salon Page CSS
    if (is_page_template(array('facial.php', 'makeup.php', 'nail.php', 'hair.php'))) {
        wp_enqueue_style(
            'salon-style',
            get_theme_file_uri('/style/salon.css'),
            array('common-style'),
            time()
        );
    }

    // Gallery JavaScript
    if (is_page('gallery')) {
        wp_enqueue_script(
            'gallery-js',
            get_theme_file_uri('js/gallery.js'),
            array('jquery'),
            '1.0',
            true
        );
    }

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        null,
        true
    );

    // Salon Menu JS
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
