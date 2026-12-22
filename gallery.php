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

    <!-- CATEGORY FILTERS -->
    <div class="gallery-filters">
        <button class="active" data-filter="all">ALL</button>
        <button data-filter="facial">FACIALS</button>
        <button data-filter="nail">NAILS</button>
        <button data-filter="hair">HAIR</button>
        <button data-filter="makeup">MAKEUP</button>
    </div>

    <!-- GALLERY IMAGES -->
    <div class="gallery-grid">

        <div class="gallery-item" data-category="facial">
            <img src="<?php echo get_theme_file_uri('image/facial-1.avif'); ?>" alt="Facial Treatment">
        </div>

        <div class="gallery-item" data-category="nail">
            <img src="<?php echo get_theme_file_uri('image/nail-1.jpg'); ?>" alt="Nail Art">
        </div>

        <div class="gallery-item" data-category="hair">
            <img src="<?php echo get_theme_file_uri('image/hair-1.jpg'); ?>" alt="Hair Styling">
        </div>

        <div class="gallery-item" data-category="makeup">
            <img src="<?php echo get_theme_file_uri('image/makeup-1.jpg'); ?>" alt="Makeup">
        </div>

        <div class="gallery-item" data-category="facial">
            <img src="<?php echo get_theme_file_uri('image/facial-2.jpg'); ?>" alt="Skincare">
        </div>

        <div class="gallery-item" data-category="nail">
            <img src="<?php echo get_theme_file_uri('image/nail-2.jpg'); ?>" alt="Manicure">
        </div>

        <div class="gallery-item" data-category="makeup">
            <img src="<?php echo get_theme_file_uri('image/makeup-2.webp'); ?>" alt="Makeup">
        </div>

        <div class="gallery-item" data-category="hair">
            <img src="<?php echo get_theme_file_uri('image/hair-2.jpg'); ?>" alt="Hair Styling">
        </div>

        <div class="gallery-item" data-category="makeup">
            <img src="<?php echo get_theme_file_uri('image/makeup-3.jpg'); ?>" alt="Makeup">
        </div>

        <div class="gallery-item" data-category="hair">
            <img src="<?php echo get_theme_file_uri('image/hair-3.webp'); ?>" alt="Hair Styling">
        </div>

        <div class="gallery-item" data-category="hair">
            <img src="<?php echo get_theme_file_uri('image/hair-4.jpg'); ?>" alt="Hair Styling">
        </div>

        <div class="gallery-item" data-category="facial">
            <img src="<?php echo get_theme_file_uri('image/facial-3.avif'); ?>" alt="Skincare">
        </div>

        <div class="gallery-item" data-category="nail">
            <img src="<?php echo get_theme_file_uri('image/nail-3.jpg'); ?>" alt="Manicure">
        </div>


    </div>

</section>


<!-- BOOKING SECTION -->
<section class="gallery-booking">
    <h2>Ready for Your Beauty Transformation?</h2>
    <p>Let us make you feel beautiful and confident.</p>

    <a href="<?php echo site_url('/contact-us/'); ?>" class="btn btn-primary">
        Book Your Appointment
    </a>
</section>

<?php get_footer(); ?>