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
            <a href="#contact" class="nav-btn-1">
                Geet Quote
                <i class="bi bi-arrow-up-right"></i>   
            </a>

            <a href="#contact" class="nav-btn-1">
                Call Me Now
                <i class="bi bi-arrow-up-right"></i>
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

<!--EXPERIENCE-->

<section class="experience">

    <div class="experience-image">
        <img src="image/img1.jpg"
             alt="Roofing worker">

             <div class="experience-abs-box-1">
                <div class="experience-abs-box-1-smallbox"> <i class="bi bi-chat-quote"></i></div>
                 <p>"if i wouldn't put it on my own home, i won.t put it on yours."</p> </div>

             <div class="experience-abs-box-2">
                <div class="experience-abs-box-2-smallbox"> <i class="bi bi-microsoft-teams"></i> </div>
                <div class="experience-abs-box-2-text"> <h2>18+</h2>
                   <p>years experience of leadders</p>
                </div>
                   
                </div>

             <div class="experience-abs-box-3"> <i class="bi bi-house-heart"></i> </div>
    </div>

    <div class="experience-text">

        <p class="section-small" style="color: gold;">about</p>

        <h2>
            Proven Roofing<br>
            Experience You Can<br>
            See in Every Detail
        </h2>

        <p>
            i'm jack,
            We combine years of experience with modern
            techniques to provide strong, safe and beautiful
            roofing solutions. We combine years of experience with modern
            techniques to provide strong, safe and beautiful. <br><br>
            roofing solutions. We combine years of experience with modern
            techniques to provide strong, safe and beautiful
            roofing solutions.
        </p>

        <div class="experience-button">
                 
          <a href="#contact" class="experience-btn">see my insurance and references <div class="circle-1"> <i class="bi bi-arrow-up-right"></i> </div> </a>

        </div>



        <div class="stats">
            <div>
                <strong>500<span style="color: gold; font-size: 30px;">+</span></strong>
                <span>Jobs Done</span>
            </div>
            <hr>

            <div>
                <strong>92<span style="color: gold; font-size: 30px;">+</span></strong>
                <span>Roofing avwards</span>
            </div>
            <hr>

            <div>
                <strong>100<span style="color: gold; font-size: 30px;">%</span></strong>
                <span>client satisfaction</span>
            </div>
        </div>

    </div>

</section>

<?php get_footer(); ?>