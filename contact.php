<?php
/*
Template Name: Contact Page
*/

get_header();

?>

<section class="gallery-section">

    <div class="gallery-heading">
        <h2>CONTACT US</h2>
        <p>"We’d love to hear from you! Get in touch with us for appointments, inquiries, or any beauty-related assistance. Our team is always happy to help."</p>
    </div>

    <!-- FOOGALLERY PLUGIN -->

    <?php
    
    echo do_shortcode('[wpforms id="282" title="false"]');
    
    ?>


</section>

<?php get_footer(); ?>