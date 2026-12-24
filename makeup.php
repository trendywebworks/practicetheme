<?php
/*
Template Name: Makeup Page
*/

get_header();

?>

<!-- MAKEUP HERO SECTION -->
<section class="facial-hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1>Reveal Your Beauty with Perfect Makeup</h1>
                <p>
                    Enhance your natural beauty with our professional
                    makeup services for every special occasion.
                </p>
                <a href="#makeup-types" class="btn btn-primary">
                    Explore Makeup Services
                </a>
            </div>

            <div class="col-lg-6">
                <div class="facial-hero-image">
                    <img src="<?php echo get_theme_file_uri('image/bridal-makeup.jpg'); ?>" alt="makeup">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MAKEUP TYPES -->
<section class="facial-types py-5" id="makeup-types">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Our Makeup Services</h2>
            <p>Discover the perfect makeup look for your special moments.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/bridal-makeup.jpg'); ?>" alt="makeup">
                    </div>
                    <h4>Bridal Makeup</h4>
                    <p>Look stunning and elegant on your special wedding day.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/party-makeup.jpg'); ?>" alt="makeup">
                    </div>
                    <h4>Party Makeup</h4>
                    <p>Get a glamorous look for parties and celebrations.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/engagement-makeup.png'); ?>" alt="makeup">
                    </div>
                    <h4>Engagement Makeup</h4>
                    <p>Enjoy a flawless and beautiful look for your engagement.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/HD-makeup.jpg'); ?>" alt="makeup">
                    </div>
                    <h4>HD Makeup</h4>
                    <p>Experience a smooth and camera-ready makeup finish.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- BENEFITS SECTION -->
<section class="facial-benefits py-5">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                <h2>Why Choose Our Makeup Services?</h2>
                <ul>
                    <li>Professional makeup artists</li>
                    <li>High-quality makeup products</li>
                    <li>Personalized makeup looks</li>
                    <li>Hygienic tools and application</li>
                    <li>Long-lasting and flawless finish</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="facial-benefits-image">
                    <img src="<?php echo get_theme_file_uri('image/makeup-artist.jpg'); ?>" alt="makeup">
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FINAL CTA -->
<section class="facial-cta py-5 text-center">
    <div class="container">
        <h2>Ready to Get Your Perfect Makeup Look?</h2>
        <p>Book your makeup appointment and get ready to shine on every occasion.</p>

         <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#appointmentModal">
            Book Your Appointment
        </button>

    </div>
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

                <?php
                echo do_shortcode('[wpforms id="547" title="false"]');
                ?>

            </div>

        </div>

    </div>

</div>


</main>


<?php get_footer(); ?>