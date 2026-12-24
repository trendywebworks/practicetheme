<?php
/*
Template Name: Hair Page
*/

get_header();

?>

<!-- HAIR HERO SECTION -->
<section class="facial-hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1>Discover Your Perfect Hair Transformation</h1>
                <p>
                    Give your hair the care it deserves with our professional
                    hair styling and treatment services.
                </p>
                <a href="#hair-types" class="btn btn-primary">
                    Explore Hair Services
                </a>
            </div>

            <div class="col-lg-6">
                <div class="facial-hero-image">
                    <img src="<?php echo get_theme_file_uri('image/hair-hero.jpg'); ?>" alt="hair">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- HAIR SERVICES -->
<section class="facial-types py-5" id="hair-types">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Our Hair Services</h2>
            <p>Discover professional treatments for beautiful, healthy-looking hair.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/haircut.jpg'); ?>" alt="hair">
                    </div>
                    <h4>Haircut & Styling</h4>
                    <p>Get a fresh new look with a stylish haircut designed for you.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/hair-coloring.jpg'); ?>" alt="hair">
                    </div>
                    <h4>Hair Coloring</h4>
                    <p>Explore beautiful shades and add a fresh touch to your look.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/hair-spa.jpg'); ?>" alt="hair">
                    </div>
                    <h4>Hair Spa</h4>
                    <p>Enjoy a relaxing hair spa experience with nourishing care.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/keratin-treatment.avif'); ?>" alt="hair">
                    </div>
                    <h4>Keratin Treatment</h4>
                    <p>Give your hair a smoother, shinier and more manageable finish.</p>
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
                <h2>Why Choose Our Hair Services?</h2>
                <ul>
                    <li>Professional hair stylists</li>
                    <li>Quality hair care products</li>
                    <li>Personalized hair treatments</li>
                    <li>Modern hair styling techniques</li>
                    <li>Relaxing and refreshing experience</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="facial-benefits-image">
                    <img src="<?php echo get_theme_file_uri('image/hair-care.webp'); ?>" alt="hair">
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FINAL CTA -->
<section class="facial-cta py-5 text-center">
    <div class="container">
        <h2>Ready for Your Hair Transformation?</h2>
        <p>Book your hair appointment and give your hair the care it deserves.</p>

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