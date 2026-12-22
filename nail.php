<?php
/*
Template Name: Nail Page
*/

get_header();

?>

<!-- NAILS HERO SECTION -->
<section class="facial-hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1>Discover Your Perfect Nail Style</h1>
                <p>
                    Give your hands a beautiful touch
                    with our professional nail care and styling services.
                </p>
                <a href="#Nail-types" class="btn btn-primary">
                    Explore Nail Services
                </a>
            </div>

            <div class="col-lg-6">
                <div class="facial-hero-image">
                    <img src="<?php echo get_theme_file_uri('image/nail-hero.jpg'); ?>" alt="nail care">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- NAIL SERVICES -->
<section class="facial-types py-5" id="Nail-types">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Our Nail Services</h2>
            <p>Explore our beautiful nail care and styling treatments.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/manicure.webp'); ?>" alt="nail care">
                    </div>
                    <h4>Classic Manicure</h4>
                    <p>Keep your hands clean, soft and beautifully groomed.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/gel-nails.png'); ?>" alt="nail care">
                    </div>
                    <h4>Gel Nail Extensions</h4>
                    <p>Get elegant, glossy and long-lasting nail designs.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/nail-art.jpg'); ?>" alt="nail care">
                    </div>
                    <h4>Creative Nail Art</h4>
                    <p>Express your style with beautiful and creative nail designs.</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="facial-card">
                    <div class="facial-card-image">
                        <img src="<?php echo get_theme_file_uri('image/pedicure.webp'); ?>" alt="nail care">
                    </div>
                    <h4>Luxury Pedicure</h4>
                    <p>Pamper your feet with a relaxing and refreshing treatment.</p>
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
                <h2>Why Choose Our Nail Services?</h2>
                <ul>
                    <li>Professional nail care and grooming</li>
                    <li>Beautiful and creative nail designs</li>
                    <li>Clean and hygienic nail tools</li>
                    <li>Personalized nail styling experience</li>
                    <li>Relaxing manicure and pedicure treatments</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="facial-benefits-image">
                    <img src="<?php echo get_theme_file_uri('image/nail-care.webp'); ?>" alt="nail care">
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FINAL CTA -->
<section class="facial-cta py-5 text-center">
    <div class="container">
        <h2>Ready to Give Your Nails a Beautiful Look?</h2>
        <p>Book your nail appointment and enjoy a relaxing beauty experience.</p>
        <a href="<?php echo site_url('/contact-us/'); ?>" class="btn btn-primary">
            Book Your Appointment
        </a>
    </div>
</section>

<?php get_footer(); ?>