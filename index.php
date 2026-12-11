<?php get_header(); ?>

<!--hero-section-->
<?php
$hero_image = get_field('hero_background_image');
?>

<style>
.section-hero {
    width: 100%;
    padding:150px 0;    
}
.section-hero h1 {
    font-size:100px;
    color:#fff;
    margin:0 0 20px 0;
}
.section-hero p {
    font-size:16px;
    color:#fff;
    margin:0 0 20px 0;
}
</style>


<section class="section-hero" style="background-image: url('<?php echo esc_url($hero_image); ?>'); background-size:cover;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-6">
                <h1>Roofing Solutions for Every Home.</h1>
                <p>fast leadk fixes, small repairs, and hones re-roofs. you'll deal with me personally, form inspection to the final swip.</p>
                
                <div class="hero-buttons">
                    <a href="#contact" class="nav-btn-1">
                        Geet Quote
                        <i class="bi bi-arrow-up-right"></i>   
                    </a>

                    <a href="#contact" class="nav-btn-1 white-btn">
                        Call Me Now
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
                <!-- hero buttons ends here -->
            </div>

            <div class="col-2"></div>

            <div class="col-4">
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
                <!-- hero boxes ends here -->
            </div>
        </div>
    </div>
    <!-- container ends here -->
</section>

<!--EXPERIENCE-->

<section class="section-experience">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-5 experience-image">

                   <img src="<?php echo get_template_directory_uri(); ?>/image/img1.jpg" alt="img">

                    <div class="experience-abs-box-1">
                        <i class="bi bi-chat-quote"></i>
                        <p>"if i wouldn't put it on my own home, i won.t put it on yours."</p>
                    </div>
            </div>

            <div class="col-1"> </div>

            <div class="col-6 experience-text">

                <p class="small-heading-text">about</p>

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

                <a href="#contact" class="nav-btn-1 experience-btn"> see my insurance and references <i class="bi bi-arrow-up-right"></i> </a>
            
                <div class="stats">
                    <div class="stat-item">
                        <strong>500<span>+</span></strong>
                        <p>Jobs Done</p>
                    </div>

                    <div class="stat-item">
                        <strong>92<span>+</span></strong>
                        <p>Roofing avwards</p>
                    </div>

                    <div class="stat-item">
                        <strong>100<span>%</span></strong>
                        <p>client satisfaction</p>
                    </div>
                </div>

                <i class="bi bi-house-heart house"></i>

            </div>
        </div>
     
    </div>        

</section>


<!--SERVICES-->

<section class="section-services" id="services">
    <div class="container">

        <div class="row align-items-center mb-5">

            <div class="col-lg-6 section-heading-box">
                <p class="small-heading-text">services</p>
                <h2>Roofing Services<br>You Can Trust</h2>
            </div>
            

            <div class="col-lg-6 section-heading-para">
                <p>i'm jack,
                    We combine years of experience with modern
                    techniques to provide strong, safe and beautiful
                    roofing solutions. We combine years of experience with modern
                    techniques to provide strong, safe and beautiful.
                </p>
            </div>
        </div>

        <!-- Service Cards -->

        <div class="service-grid">

            <div class="service-card">
                <div class="service-card-box">
                    <i class="bi bi-cone-striped"></i>
                    <h3>Roof Installation</h3>
                    <p>Professional installation with quality materials.</p>
                </div>
            </div>

            <div class="service-card featured-card">
                   <a href="#contact" class="nav-btn-1 featured-card-btn">
                        Book Now
                        <i class="bi bi-arrow-up-right"></i>   
                    </a>

                <div class="service-card-box">
                    <i class="bi bi-cone-striped"></i>
                    <h3>Roof Repair</h3>
                    <p>Fast and reliable repairs for damaged roofs nd reliable repairs for damaged,  with quality materials</p>
                </div>
            
            </div>

            <div class="service-card">
                <div class="service-card-box">
                    <i class="bi bi-cone-striped"></i>
                    <h3>Roof Replacement</h3>
                    <p>Complete roof replacement with durable materials.</p>
                </div>  
            </div>

            <div class="service-card">
                <div class="service-card-box">
                    <i class="bi bi-cone-striped"></i>
                    <h3>Roof Replacement</h3>
                    <p>Complete roof replacement with durable materials.</p>
                </div>
            </div>

        </div>

    </div>

</section>



<!--PRICING-->

<section class="section-pricing" id="pricing">

    <div class="container">

        <!-- Section Heading -->
        <div class="section-heading text-center mb-5">

            <span class="small-heading-text">PRICING</span>

            <h2>
                Professional Roofing &<br>
                Transparent Pricing
            </h2>

        </div>

         <!-- Pricing Cards -->
        <div class="row gx-5 gy-4 pricing-grid">

            <!-- Card 1 -->
            <div class="col-xl-3 col-md-6 px-4">

                <article class="price-card h-100 d-flex flex-column">

                    <div class="price-card-1">
                        <i class="bi bi-cone-striped"></i>
                        <h3>Leak Diagnosis</h3>
                        <p>Credited toward your repair if you hire me.</p>
                    </div>

                    <hr>

                    <div class="price-card-2 d-flex flex-column flex-grow-1">

                        <p class="starting-text">Starting at:</p>
                        <h2 class="price-amount"> <sup>$</sup>99<sub>/mo</sub> </h2>

                        <ul class="pricing-features list-unstyled">

                            <li> Roof inspection</li>

                            <li>Basic maintenan</li>

                            <li> Minor repairs</li>

                        </ul>

                        <a href="#contact" class="nav-btn-1 pricing-btn mt-auto">
                          Book Now
                          <i class="bi bi-arrow-up-right"></i>   
                        </a>

                    </div>

                </article>

            </div>


             <!-- Card 2 -->
            <div class="col-xl-3 col-md-6 px-4">

                <article class="price-card h-100 d-flex flex-column">

                    <div class="price-card-1">
                        <i class="bi bi-cone-striped"></i>
                        <h3>Leak Diagnosis</h3>
                        <p>Credited toward your repair if you hire me.</p>
                    </div>

                    <hr>

                    <div class="price-card-2 d-flex flex-column flex-grow-1">

                        <p class="starting-text">Starting at:</p>
                        <h2 class="price-amount"> <sup>$</sup>249<sub>/mo</sub> </h2>

                        <ul class="pricing-features list-unstyled">

                            <li> Roof inspection</li>

                            <li>Basic maintenan</li>

                            <li> Minor repairs</li>

                        </ul>

                        <a href="#contact" class="nav-btn-1 pricing-btn mt-auto">
                          Book Now
                          <i class="bi bi-arrow-up-right"></i>   
                        </a>

                    </div>

                </article>

            </div>


             <!-- Card 3 -->
            <div class="col-xl-3 col-md-6 px-4">

                <article class="price-card h-100 d-flex flex-column">

                    <div class="price-card-1">
                        <i class="bi bi-cone-striped"></i>
                        <h3>Leak Diagnosis</h3>
                        <p>Credited toward your repair if you hire me.</p>
                    </div>

                    <hr>

                    <div class="price-card-2 d-flex flex-column flex-grow-1">

                        <p class="starting-text">Starting at:</p>
                        <h2 class="price-amount"> <sup>$</sup>550<sub>/mo</sub> </h2>

                        <ul class="pricing-features list-unstyled">

                            <li> Roof inspection</li>

                            <li>Basic maintenan</li>

                            <li> Minor repairs</li>

                        </ul>

                         <a href="#contact" class="nav-btn-1 pricing-btn mt-auto">
                          Book Now
                          <i class="bi bi-arrow-up-right"></i>   
                        </a>

                    </div>

                </article>

            </div>

             <!-- Card 4 -->
            <div class="col-xl-3 col-md-6 px-4">

                <article class="price-card h-100 d-flex flex-column">

                    <div class="price-card-1">
                        <i class="bi bi-cone-striped"></i>
                        <h3>Leak Diagnosis</h3>
                        <p>Credited toward your repair if you hire me.</p>
                    </div>

                    <hr>

                    <div class="price-card-2 d-flex flex-column flex-grow-1">

                        <p class="starting-text">Starting at:</p>
                        <h2 class="price-amount"> <sup>$</sup>189<sub>/mo</sub> </h2>

                        <ul class="pricing-features list-unstyled">

                            <li> Roof inspection</li>

                            <li>Basic maintenan</li>

                            <li> Minor repairs</li>

                        </ul>

                        <a href="#contact" class="nav-btn-1 pricing-btn mt-auto">
                          Book Now
                          <i class="bi bi-arrow-up-right"></i>   
                        </a>

                    </div>

                </article>

            </div>
        </div>

    </div>

</section>


<!--CTA BANNER-->

<section class="mini-cta">
    <div class="container text-center">

        <div>
            <p style="color: black;"><b>QUOTE REQUEST</b></p>
            <h2>Planning a Re-Roof?</h2>
            <p style="color: black;">small re-roofs(garages/porches) start at <span>$385/sq</span> (materials+labor).</p>
            <a href="#contact" class="nav-btn-1 mini-cta-btn">
                    Book Now
                    <i class="bi bi-arrow-up-right"> </i>   
                </a>
        </div>

    </div>    
</section>


<!--PROJECTS-->

<section class="projects" id="projects">
    <div class="container">

        <div class="section-heading">
            <p class="small-heading-text">OUR WORK</p>
            <h2>Expert Roofing Projects<br>Completed in Dallas</h2>
        </div>

        <div class="project-grid">

            <div class="project-card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img2.avif" alt="img">
                <div class="project-card-btn"> <button>Residential</button> <button>roof</button></div>
                <h3>Full Roof Replacement</h3>
            </div>

            <div class="project-card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img3.avif" alt="img">
                <div class="project-card-btn"> <button>Residential</button> <button>roof</button></div>
                <h3>Storm Damage Roof Repair</h3>
            </div>

            <div class="project-card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img4.avif" alt="img">
                <div class="project-card-btn"> <button>Residential</button> <button>roof</button></div>
                <h3>Brick Chimney Re-Roof</h3>
            </div>

            <div class="project-card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img5.avif" alt="img">
                <div class="project-card-btn"> <button>Residential</button> <button>roof</button></div>
                <h3>Shingle Roof Replacement</h3>
            </div>

        </div>
        
    </div>    

</section>


<!--TESTIMONIAL-->
<section class="testimonial">
    <div class="container text-center">

        <div class="quote"><i class="bi bi-quote"></i></div>

        <div>
            <p class="section-small">CUSTOMER REVIEWS</p>

            <h2 class="section-h2">
                Real Feedback From<br>
                Real Clients
            </h2>

            <div class="star-section"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>

            <p>
                "Excellent service and very professional team.
                They completed our roofing project perfectly "Excellent service and very professional team.
                They completed our roofing project perfectly."
                <br><br>
                <b>mark reanolds</b>
                <p style="padding: 0;">homeowner</p>
            </p>
        

            <div class="people-circles">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img6.jpg" alt="img" class="img">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img6.jpg" alt="img" class="img">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img6.jpg" alt="img" class="img">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img6.jpg" alt="img" class="img">
                <img src="<?php echo get_template_directory_uri(); ?>/image/img6.jpg" alt="img" class="img">
            </div>
        </div>

        <div class="quote-right"><i class="bi bi-quote quote-reverse"></i></div>

    </div>    
</section>


<!--FAQ-->

<section class="FAQ">
    <div class="container text-center">

        <div class="FAQ-span-h2-p">
            <span class="small-heading-text">FAQ's</span>
            <h2>Common Roofing <br> Questions & Answers</h2>
            <p>Direct answers from en experienced, hands-on roofing professional.</p>
        </div>
        

        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
            <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
            <h4>do you handle the inspection and repairs yourself?</h4>
            </button>
            </h2>
            <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body"> We combine years of experience with modern
                    techniques to provide strong, safe and beautiful
                    roofing solutions. We combine years of experience with modern 
                    We combine years of experience with modern
                    techniques to provide strong, safe and beautiful
                    roofing solutions. We combine years of experience with modern.
                </div>
            </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                <h4>how much does a roof repair typically cost?</h4>
                </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Placeholder content for this accordion, which is intended to demonstrate 
                        the <code>.accordion-flush</code> class. This is the second item’s accordion body. Let’s 
                        imagine this being filled with some actual content.
                    </div>
            </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                <h4> do you offer emergency or same-day service</h4>
                </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                    Placeholder content for this accordion, 
                    which is intended to demonstrate the <code>.accordion-flush</code> class.
                    This is the third item’s accordion body. Nothing more exciting happening here in terms of content, 
                    but just filling up the space to make it look, at least at first glance, a bit more representative of 
                    how this would look in a real-world application.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsefour" aria-expanded="false" aria-controls="flush-collapseTwo">
                <h4>are you fully licensed and properly insured?</h4>
                </button>
                </h2>
                <div id="flush-collapsefour" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Placeholder content for this accordion,
                        which is intended to demonstrate the <code>.accordion-flush</code> class. 
                        This is the second item’s accordion body. Let’s imagine this being filled with some actual content.
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>



<!--FINAL CTA-->
<section class="final-cta">
    <div class="container ">

        <div>
            <span class="small-heading-text">BOOK NOW</span>

            <h2>Start Your<br>Roofing.</h2>

            <p>
                Protect your home with professional roofing services.
            </p>

            <div class="final-cta-btns">

                <a href="#contact" class="nav-btn-1">
                    Book Now
                    <i class="bi bi-arrow-up-right"> </i>   
                </a>
                <a href="#contact" class="nav-btn-1">
                    Book Now
                    <i class="bi bi-arrow-up-right"> </i>   
                </a>
            
            </div>

        </div>

    </div>   
</section>

<?php get_footer(); ?>