
<?php get_header(); ?>

<main class="single-service-page">

    <div class="container py-5">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <div class="single-service-content">

                    <h1><?php the_title(); ?></h1>

                    <div class="heading-line"></div>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-service-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="single-service-description">
                        <?php the_content(); ?>
                    </div>

                    <div class="nav-button">
                        <button type="button"
                                class="service-book-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#appointmentModal">
                             Book Appointment
                        </button>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php endif; ?>

    </div>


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

<?php get_footer(); ?>
