
<?php get_header(); ?>

<main class="contact-page">

    <section class="contact-section">

        <div class="container">

            <div class="row">

                <!-- LEFT SIDE: CONTACT INFORMATION -->
                <div class="col-lg-5">
                    <div class="contact-info">

                        <p>CONTACT US</p>

                        <h1>Get In Touch With Us</h1>

                        <p>
                            Have a roofing project in mind?
                            Contact our team. We're here to help.
                        </p>

                        <div class="contact-details">
                            <h4>Phone</h4>
                            <p>+91 98765 43210</p>

                            <h4>Email</h4>
                            <p>info@roofpro.com</p>

                            <h4>Address</h4>
                            <p>Jagdalpur, Chhattisgarh</p>
                        </div>

                    </div>
                </div>

                <!-- RIGHT SIDE: WPForms -->
                <div class="col-lg-7">
                    <div class="contact-form">

                        <h2>Send Us a Message</h2>

                        <?php echo do_shortcode('[wpforms id="YOUR_FORM_ID"]'); ?>

                    </div>
                </div>

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>
