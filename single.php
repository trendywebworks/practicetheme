
<?php get_header(); ?>

<main class="single-service-page">

    <div class="container py-5">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <div class="single-service-content">

                    <h1><?php the_title(); ?></h1>

                    <div class="heading-line"></div>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-service-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="single-service-description">
                        <?php the_content(); ?>
                    </div>

                    <!--<a href="<?php echo esc_url(site_url('/book-appointment/')); ?>"
                       class="service-book-btn">
                        Book Appointment
                    </a>-->

                    <div class="nav-button">
                        <a href="<?php echo esc_url(site_url('/book-appointment/')); ?>"
                        class="service-book-btn" >
                            Book Appointment
                        </a>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>
