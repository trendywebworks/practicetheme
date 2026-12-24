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
            <img src="<?php echo esc_url(get_theme_file_uri('/image/Screenshot 2026-12-16 172259.png')); ?>" alt="Salon Logo">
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
        <button type="button"
                class="service-book-btn"
                data-bs-toggle="modal"
                data-bs-target="#appointmentModal">
            Book Appointment
        </button>
    </div>

    <button class="menu-toggle" type="button" aria-label="Toggle navigation">
    <i class="bi bi-list"></i>
    </button>

</nav>
