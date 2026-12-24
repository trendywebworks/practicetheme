<?php
/*
Template Name: Facial Page
*/

get_header();

?>

<!-- FACIAL HERO SECTION -->
<section class="facial-hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1>Discover Your Perfect Glow</h1>
                <p>
                    Experience the ultimate skincare journey
                    with our professional facial treatments.
                </p>
                <a href="#facial-types" class="btn btn-primary">
                    Explore Treatments
                </a>
            </div>

            <div class="col-lg-6">
                <div class="facial-hero-image">
                    <img src="<?php echo get_theme_file_uri('image/Aurora Beauty & Nails — Centro Estetico a Trieste.jpg'); ?>"
                    alt="Aurora Beauty">                
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FACIAL TYPES -->
<section class="facial-types py-5" id="facial-types">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Our Facial Treatments</h2>
            <p>Discover the perfect facial for your skincare needs.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                      <img src="<?php echo get_theme_file_uri('image/Revitalize Your Skin with 5 Powerful Hydrating Facial Therapies.jpg'); ?>" 
                      alt="Hydrating Facial Therapies">
                    </div>
                    <h4>Hydrating Facial</h4>
                    <p>Replenish moisture and refresh your skin.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/The Protocol for a Professional Gold Leaf Infused Anti-Aging Treatment__________ – Pure Spa Direct.jpg'); ?>"
                         alt="Gold Leaf Anti-Aging Treatment">
                    </div>
                    <h4>Gold Facial</h4>
                    <p>Enjoy a luxurious and nourishing experience.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/Aurora Beauty & Nails — Centro Estetico a Trieste.jpg'); ?>"
                        alt="Aurora Beauty and Nails">
                    </div>
                    <h4>Brightening Facial</h4>
                    <p>Refresh dull-looking skin.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/LIMPIEZA FACIAL PROFUNDA + MASAJE DE RELAJACION_ – CLÍNICA ALVIVA.jpg'); ?>"
                        alt="Deep Facial Cleaning">
                    </div>
                    <h4>Deep Cleansing Facial</h4>
                    <p>Cleanse and refresh your skin.</p>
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
                <h2>Why Choose Our Facial Treatments?</h2>
                <ul>
                    <li>Deep cleansing and skin refreshment</li>
                    <li>Improved skin hydration</li>
                    <li>Smoother skin texture</li>
                    <li>Personalized skincare experience</li>
                    <li>Relaxing facial treatments</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="facial-benefits-image">
                    <img src="<?php echo get_theme_file_uri('image/How to Choose a Facial Spa in Fort Myers.jpg'); ?>"
                    alt="Facial Spa">
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FINAL CTA -->
<section class="facial-cta py-5 text-center">
    <div class="container">
        <h2>Ready to Refresh Your Skin?</h2>
        <p>Book your facial appointment and enjoy a relaxing experience.</p>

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