
<?php get_header(); ?>

<main class="contact-page">

    <section class="contact-section">

        <div class="container">

            <div class="row">

                <!-- LEFT SIDE: CONTACT INFORMATION -->
                <div class="col-lg-4  d-flex align-items-center justify-content-center">
                    <div class="contact-info">

                        <?php
                        if ( have_posts() ) :
                            while ( have_posts() ) :
                                the_post();
                        ?>

                            <p class="section-subtitle">
                                CONTACT US
                            </p>

                            <h1>
                                <?php the_title(); ?>
                            </h1>

                            <div class="contact-description">
                                <?php the_content(); ?>
                            </div>

                        <?php
                            endwhile;
                        endif;
                        ?>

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
