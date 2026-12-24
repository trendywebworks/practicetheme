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
                REQUEST AN APPOINTMENT
        </button>
    </div>

    <button class="menu-toggle" type="button" aria-label="Toggle navigation">
    <i class="bi bi-list"></i>
    </button>

</nav>

<!-- APPOINTMENT POPUP -->

<div class="modal fade" id="appointmentModal" tabindex="-1"
     aria-labelledby="appointmentModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalLabel">
                    Book Your Appointment
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="current-service"
                 value="<?php echo esc_attr(get_the_title()); ?>">

                <?php
                echo do_shortcode('[wpforms id="547" title="false"]');
                ?>

            </div>

        </div>

    </div>

</div>


</main>

