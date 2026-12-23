<?php
/*
Template Name: Service Page
*/

get_header();

?>


<section class="services-page py-5">

    <div class="container">

        <!-- PAGE HEADING -->

        <div class="text-center mb-5">
            <h1>OUR SERVICES</h1>
            <p>Discover our beauty and wellness services.</p>
        </div>


        <?php

        // Service Categories

        $categories = array(
            'makeup' => 'Makeup Services',
            'facial' => 'Facial Services',
            'nails'  => 'Nail Services',
            'hair'   => 'Hair Services'
        );


        // Display Each Category

        foreach ($categories as $slug => $heading) :

        ?>

            <div class="service-category mb-5">

                <h2><?php echo esc_html($heading); ?></h2>

                <div class="row g-4">

                    <?php

                    // Get Posts From Category

                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => $slug,
                        'posts_per_page' => -1
                    );

                    $services = new WP_Query($args);


                    if ($services->have_posts()) :

                        while ($services->have_posts()) :

                            $services->the_post();

                    ?>

                        <div class="col-md-4">

                            <a href="<?php the_permalink(); ?>" class="service-card-link">

                                <div class="service-box">

                                    <?php if (has_post_thumbnail()) : ?>

                                        <?php the_post_thumbnail('medium_large'); ?>

                                    <?php endif; ?>

                                    <h3><?php the_title(); ?></h3>

                                    <div class="service-description">
                                        <?php the_excerpt(); ?>
                                    </div>

                                </div>

                            </a>   

                        </div>

                    <?php

                        endwhile;

                    else :

                        echo '<p>No services found.</p>';

                    endif;

                    wp_reset_postdata();

                    ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<?php get_footer(); ?>