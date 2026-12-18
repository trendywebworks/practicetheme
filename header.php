<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!-- HEADER NAVBAR -->

<nav>

    <div class="logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo esc_url(get_theme_file_uri('/image/Genter Logo with Gradient G.png')); ?>" alt="Salon Logo">
        </a>
    </div>
    

    <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-links'
      ));
    ?>

    <div class="nav-button">
      <a href="#">REQUEST AN APPOINTMENT</a>
    </div>
    
</nav>
