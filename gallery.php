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

    <a href="<?php echo site_url('/contact-us/'); ?>" class="btn btn-primary">
        Book Your Appointment
    </a>
</section>

<?php get_footer(); ?>