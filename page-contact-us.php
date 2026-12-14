
<?php get_header(); ?>

<main class="contact-page">

    <section class="contact-section">

        <div class="container">

            <div class="row">

                <!-- LEFT SIDE: CONTACT INFORMATION -->
                <div class="col-lg-4  d-flex align-items-center justify-content-center">
                    <div class="contact-info">

                        <p>CONTACT US</p>

                        <h2>Get In Touch With Us</h2>

                        <p class="contact-para">
                            Have a roofing project in mind?
                            Contact our team. We're here to help.
                        </p>

                    </div>
                </div>

                <div class="col-lg-1"> </div>

                <!-- RIGHT SIDE: WPForms -->
                <div class="col-lg-7">
                    <div class="contact-form">

                        <?php echo do_shortcode('[wpforms id="282" title="false"]'); ?>

                    </div>
                </div>

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>
