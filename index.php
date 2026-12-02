<?php get_header(); ?>

<!--hero-section-->


<?php
$hero_image = get_field('hero_background_image');
?>

<section class="hero" style="background-image: url('<?php echo esc_url($hero_image); ?>');">

    <div class="hero-content">

       <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();

            the_content();

        endwhile;
    endif;
    ?>

        <div class="hero-buttons">

            <a href="#contact" class="hero-btn-1">
                <b>Get a Quote</b>
                <div class="circle-1">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

            <a href="#contact" class="hero-btn-2">
                <b>Call Me Now</b>
                <div class="circle-1">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

        </div>

    </div>

    <div class="hero-boxes">

        <div class="abs-box-1">
            <div><i class="bi bi-snow3"></i></div>
            clean jobsite<br> promise
        </div>

        <div class="abs-box-2">
            <div><i class="bi bi-globe2"></i></div>
            clean jobsite<br> promise
        </div>

        <div class="abs-box-3">
            <div><i class="bi bi-calendar-date"></i></div>
            clean jobsite<br> promise
        </div>

    </div>

</section>

<?php get_footer(); ?>