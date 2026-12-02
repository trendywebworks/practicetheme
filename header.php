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
        Roof<span>Pro</span>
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

        <a href="#contact" class="nav-btn-1">
            <b>Book inspection</b>
            
            <i class="bi bi-arrow-up-right"> </i>
           
        </a>

        <a href="#contact" class="nav-btn-2">
            <div class="circle-2">
                <i class="bi bi-telephone-plus"></i>
            </div>
            <b>1234567890</b>
        </a>

    </div>

</nav>
