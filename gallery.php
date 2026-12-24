<?php
/*
Template Name: Gallery Page
*/

get_header();

?>

<!-- GALLERY HERO -->
<section class="gallery-hero">
    <div class="gallery-hero-content">
        <h1>OUR GALLERY</h1>
        <p>A Glimpse of Beauty, Elegance & Style</p>
    </div>
</section>


<!-- GALLERY SECTION -->
<section class="gallery-section">

    <div class="gallery-heading">
        <h2>OUR BEAUTY COLLECTION</h2>
        <p>Explore our latest beauty treatments and transformations.</p>
    </div>

    <!-- FOOGALLERY PLUGIN -->

    <?php
    echo do_shortcode('[foogallery id="400"]');
    ?>


</section>


<!-- BOOKING SECTION -->
<section class="gallery-booking">
    <h2>Ready for Your Beauty Transformation?</h2>
    <p>Let us make you feel beautiful and confident.</p>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#appointmentModal">
            Book Your Appointment
        </button>

</section>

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

<?php get_footer(); ?>