<?php
/*
Template Name: About-us Page
*/

get_header();

?>

<!-- ABOUT HERO SECTION -->
<section class="about-hero">

    <div class="container">

        <div class="about-hero-content">

            <span class="about-subtitle">WELCOME TO OUR SALON</span>

            <h1>
                BEAUTY IS OUR
                <span>PASSION</span>
            </h1>

            <p>
                Discover a place where beauty, care and confidence
                come together. We make every visit a special experience.
            </p>

            <a href="#our-story" class="btn btn-primary">
                Discover Our Story
            </a>

        </div>

    </div>

</section>


<!-- OUR STORY SECTION -->
<section class="about-story" id="our-story">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT IMAGE -->
            <div class="col-lg-6">

                <div class="about-story-image">
 
                    <img src="<?php echo get_theme_file_uri('image/Beauty-Parlor.webp'); ?>" alt="Beauty-Parlor">

                </div>

            </div>


            <!-- RIGHT CONTENT -->
            <div class="col-lg-6">

                <div class="about-story-content">

                    <span class="about-subtitle">OUR STORY</span>

                    <h2>
                        A LITTLE PLACE
                        WITH A BIG LOVE
                        FOR BEAUTY
                    </h2>

                    <p>
                        Our salon is dedicated to helping every woman
                        feel beautiful, confident and special.
                    </p>

                    <p>
                        From relaxing facials to stunning hairstyles,
                        beautiful nails and professional makeup,
                        we offer services designed to make you feel
                        your absolute best.
                    </p>

                    <a href="<?php echo esc_url(home_url('/contact-us-2/')); ?>"
                       class="btn btn-primary">
                        Contact Us
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- WHY CHOOSE US -->
<section class="about-why">

    <div class="container">

        <div class="about-heading">

            <span class="about-subtitle">WHY CHOOSE US</span>

            <h2>BEAUTY WITH CARE</h2>

            <p>
                We believe every client deserves quality,
                comfort and a little extra love.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="about-feature">

                    <i class="bi bi-gem"></i>

                    <h4>QUALITY PRODUCTS</h4>

                    <p>
                        We use carefully selected products
                        for a beautiful experience.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="about-feature">

                    <i class="bi bi-heart"></i>

                    <h4>EXPERT CARE</h4>

                    <p>
                        Our beauty professionals focus on
                        your comfort and satisfaction.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="about-feature">

                    <i class="bi bi-stars"></i>

                    <h4>BEAUTY FOR EVERYONE</h4>

                    <p>
                        Every visit is designed to make
                        you feel confident and special.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>