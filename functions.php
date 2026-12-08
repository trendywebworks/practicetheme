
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
    wp_enqueue_style(
      'custom-style',
        get_stylesheet_directory_uri() . '/style/roofpro.css',
        array(),
        time()
    );
}
add_action('wp_enqueue_scripts', 'roofpro_files');

function enqueue_bootstrap_js() {
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'enqueue_bootstrap_js');

function bootstrap_js_attributes($tag, $handle, $src) {
    if ('bootstrap-js' === $handle) {
        $tag = '<script type="module" src="' . esc_url($src) . '" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>';
    }
    return $tag;
}
add_filter('script_loader_tag', 'bootstrap_js_attributes', 10, 3);


function roofpro_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}
add_action('after_setup_theme', 'roofpro_theme_setup');

/* TEST SANJANA 123 */




