<?php get_header(); ?>

    <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>

        <?php the_title(); ?>

    <?php endwhile; ?>
    <?php if ( function_exists( 'wp_pagenavi' ) ) { wp_pagenavi(); } ?>
    <?php else : ?>

        <p>No posts found.</p>

    <?php endif; ?>

<?php get_footer(); ?>