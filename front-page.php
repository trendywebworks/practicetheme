<?php get_header(); ?>

    <!-- HERO SECTION-->
    <section class="hero-section">
        <div class="container hero-container">
            <h1>GENTER BEAUTY SALON</h1>
            <p>As shown above, Bootstrap generates a series of predefined container classes to help you build the
                layouts you desire. You may customize these predefined container classes by modifying the Sass map.</p>
        </div>

        <div class="location-section">

            <div class="info-box">

                <div class="container-fluid">
                    <div class="row align-items-center g-4">

                        <!-- Opening Hours -->
                        <div class="col-lg-4 col-md-6">
                            <div class="info-item">
                                <i class="bi bi-alarm"></i>

                                <div class="info-content">
                                    <h5>OPENING HOURS</h5>
                                    <p>Mon – Sat  8:00 AM – 9:00 PM</p>
                                    <p>Sun  1:00 PM – 6:00 PM</p>
                                </div>

                            </div>
                        </div>

                        <!-- Address -->
                        <div class="col-lg-4 col-md-6">
                            <div class="info-item">
                                <i class="bi bi-geo-alt"></i>

                                <div class="info-content">
                                    <h5>ADDRESS</h5>
                                    <p>1st floor Royal Tower, 39 Brooklyn</p>
                                    <p>Heights, New York</p>
                                </div>
                            </div>
                        </div>

                        <!-- Book Now -->
                        <div class="col-lg-4 col-md-6">
                            <div class="info-item">
                                <i class="bi bi-calendar3"></i>

                                <div class="info-content">
                                    <h5>BOOK NOW</h5>
                                    <p>Phone : 001-6688-9999</p>
                                    <p>Email : <a href="mailto:contact@sample.com">contact@sample.com</a></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- SERVICES SECTION -->
    <section class="services-section py-5" id="service">

        <div class="container services-container text-center">

            <!-- SECTION HEADING -->
            <div class="text-center services-heading ">

                <h2>SERVICES WE OFFER</h2>

                <p>
                    Beauty and well being clinic offers a complete range of unisex beauty,
                    <br>
                    aesthetics and health treatments
                </p>

            </div>


            <!-- SERVICE CATEGORIES -->

            <div class="row justify-content-center g-4 mb-5 row-1">

                <!-- MAKEUP -->
                <div class="col-2 col-md-4 col-lg-2">

                    <div class="service-category active">

                        <div class="service-circle">
                            <img src="<?php echo get_theme_file_uri('image/makeup-img.jfif'); ?>" alt="Salon Image">
                        </div>

                        <h6>MAKE UP</h6>

                    </div>

                </div>


                <!-- SKINCARE -->
                <div class="col-2 col-md-4 col-lg-2">

                    <div class="service-category">

                        <div class="service-circle">
                            <img src="<?php echo get_theme_file_uri('image/skin-care-img.webp'); ?>" alt="Salon Image">
                        </div>

                        <h6>SKINCARE</h6>

                    </div>

                </div>


                <!-- HAIR -->
                <div class="col-2 col-md-4 col-lg-2">

                    <div class="service-category">

                        <div class="service-circle">
                            <img src="<?php echo get_theme_file_uri('image/hair-img.avif'); ?>" alt="Salon Image">
                        </div>

                        <h6>HAIR</h6>

                    </div>

                </div>


                <!-- NAIL -->
                <div class="col-2 col-md-4 col-lg-2">

                    <div class="service-category">

                        <div class="service-circle">
                            <img src="<?php echo get_theme_file_uri('image/nail-img.jfif'); ?>" alt="Salon Image">
                        </div>

                        <h6>NAIL</h6>

                    </div>

                </div>


                <!-- WAXING -->
                <div class="col-2 col-md-4 col-lg-2">

                    <div class="service-category">

                        <div class="service-circle">
                            <img src="<?php echo get_theme_file_uri('image/wax-img.jfif'); ?>" alt="Salon Image">
                        </div>

                        <h6>WAXING</h6>

                    </div>

                </div>

            </div>


            <!-- PRICING LIST -->

            <div class="service-pricing">

                <div class="row">

                    <!-- LEFT COLUMN -->
                    <div class="col-md-6">

                        <div class="price-item">
                            <span>Party Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$290</strong>
                        </div>

                        <div class="price-item">
                            <span>Fashion Show Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$305</strong>
                        </div>

                        <div class="price-item">
                            <span>Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$90</strong>
                        </div>

                        <div class="price-item">
                            <span>Makeup Touchup</span>
                            <span class="price-dots"></span>
                            <strong>$20</strong>
                        </div>

                        <div class="price-item">
                            <span class="new-badge">NEW</span>
                            <span>Halloween Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$120</strong>
                        </div>

                        <div class="price-item">
                            <span>Halloween Transformational Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$325</strong>
                        </div>

                    </div>


                    <!-- RIGHT COLUMN -->
                    <div class="col-md-6">

                        <div class="price-item">
                            <span>Wedding Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$365</strong>
                        </div>

                        <div class="price-item">
                            <span>Airbrush Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$15</strong>
                        </div>

                        <div class="price-item">
                            <span>Airbrush Makeup with Lashes</span>
                            <span class="price-dots"></span>
                            <strong>$15</strong>
                        </div>

                        <div class="price-item">

                            <span class="discount-badge">15% OFF</span>

                            <span>Group Makeup Touchup</span>

                            <span class="price-dots"></span>

                            <del>$55</del>

                            <strong>$25</strong>

                        </div>

                        <div class="price-item">
                            <span>Halloween Makeup with Lashes</span>
                            <span class="price-dots"></span>
                            <strong>$165</strong>
                        </div>

                        <div class="price-item">
                            <span>Bridal Airbrush Makeup</span>
                            <span class="price-dots"></span>
                            <strong>$215</strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ABOUT / HAIR AND MAKEUP SECTION -->

    <section class="beauty-about" id="about-us">

        <div class="container beauty-container">

            <div class="row align-items-center">

                <!-- LEFT SIDE IMAGE -->

                <div class="col-lg-6">

                    <div class="beauty-image">

                        <div class="image-border"></div>

                        <img src="<?php echo get_theme_file_uri('image/modal-img.avif'); ?>" alt="Beauty and Makeup">

                    </div>

                </div>


                <!-- RIGHT SIDE CONTENT -->

                <div class="col-lg-6">

                    <div class="beauty-content">

                        <h2>
                            HAIR AND MAKEUP FOR
                            ANY OCCASION
                        </h2>

                        <p>
                            We offer an exceptional service and use the highest
                            quality products on the market, our prices are
                            competitive and rest assured that you will receive
                            a 1st class treatment from us.
                        </p>

                        <p>
                            All our therapist are fully qualified in Nail
                            technology and Beauty Therapy, certificated by
                            an accredited governing body. All our therapist
                            are fully qualified in Nail technology and Beauty
                            Therapy, certificated by an accredited governing body.
                        </p>


                        <!-- FEATURES -->

                        <div class="beauty-features">

                            <div class="feature-item">

                                <div class="feature-icon">
                                    <i class="bi bi-leaf-fill"></i>
                                </div>

                                <div>
                                    <h5>PURE VITAMIN</h5>
                                    <span>Best Products for Beauty</span>
                                </div>

                            </div>


                            <div class="feature-item">

                                <div class="feature-icon">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>

                                <div>
                                    <h5>BEAUTY AWARDS</h5>
                                    <span>Best Beauty Salon 2019</span>
                                </div>

                            </div>

                        </div>


                        <!-- BUTTON -->

                        <div class="nav-button">
                            <a href="<?php echo esc_url(home_url('/about-us/')); ?>">
                                ABOUT US
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- BEAUTY SERVICES GRID -->

    <section class="beauty-services">

        <div class="beauty-grid">

            <!-- FACIAL TEXT -->
            <div class="beauty-box">

                <div class="beauty-box-content">

                    <a href="<?php echo site_url('/facial/'); ?>" class="types" target="_blank"
                      rel="noopener">
                        FACIALS
                    </a>

                    <h3>
                        DEEP CLEANSE AND THE
                        NATURAL PH BALANCE
                    </h3>

                    <div class="heading-line"></div>

                    <a href="<?php echo site_url('/facial/'); ?>" class="view-text" target="_blank"
                      rel="noopener">
                        VIEW
                    </a>
                </div>

            </div>


            <!-- FACIAL IMAGE -->
            <div class="beauty-image-box"
                data-bs-toggle="modal"
                data-bs-target="#facialModal">

                <img src="<?php echo get_theme_file_uri('image/skin-care-img.webp'); ?>" alt="skin care">

                <!-- FACIAL MODAL -->
                <div class="modal fade" id="facialModal" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered modal-lg">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Our Facial Treatments</h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="row align-items-center g-4">

                                    <div class="col-md-6">

                                       <img src="<?php echo get_theme_file_uri('image/skin-care-img.webp'); ?>" class="img-fluid rounded" alt="skin care">
                                       <!-- <img src="images/skin-care-img.webp"
                                            class="img-fluid rounded"
                                            alt="Facial treatment"> -->
                                    </div>

                                    <div class="col-md-6">
                                        <div class="modal-body">

                                            <h3>DEEP CLEANSE AND THE NATURAL PH BALANCE</h3>

                                            <p>
                                                Deep cleansing is an essential part of maintaining
                                                healthy-looking skin. It helps remove dirt, excess
                                                oil and everyday impurities while keeping your skin
                                                feeling fresh and comfortable.
                                            </p>

                                            <p>
                                                Maintaining the skin's natural pH balance is equally
                                                important. A gentle skincare routine helps preserve
                                                the skin's protective barrier and supports smooth,
                                                hydrated and naturally healthy-looking skin.
                                            </p>

                                        </div>

                                        <a href="<?php echo site_url('/facial/'); ?>" class="btn btn-primary"
                                            target="_blank" rel="noopener">
                                            Explore Facials
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- NAILS TEXT -->
            <div href="facials.html" target="_blank" rel="noopener" class="beauty-box">
                <div class="beauty-box-content">

                    <a href="<?php echo site_url('/nail/'); ?>" class="types" target="_blank"
                      rel="noopener">
                        NAILS
                    </a>

                    <h3>
                        CULT BEAUTY BRANDS
                        FOR EVERY WOMAN
                    </h3>

                    <div class="heading-line"></div>

                    <a href="<?php echo site_url('/nail/'); ?>" class="view-text" target="_blank"
                      rel="noopener">
                        VIEW
                    </a>

                </div>
            </div>


            <!-- NAIL IMAGE -->
            <div class="beauty-image-box"
                data-bs-toggle="modal"
                data-bs-target="#nailsModal">

                <img src="<?php echo get_theme_file_uri('image/nail-img.jfif'); ?>" alt="nail care">

                <!-- FACIAL MODAL -->
                <div class="modal fade" id="nailsModal" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered modal-lg">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Our Nails Special</h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="row align-items-center g-4">

                                    <div class="col-md-6">

                                        <img src="<?php echo get_theme_file_uri('image/nail-img.jfif'); ?>" class="img-fluid rounded" alt="nail care">
                                        
                                        <!--<img src="images/nail-img.jfif"
                                            class="img-fluid rounded"
                                            alt="Facial treatment">-->

                                    </div>

                                    <div class="col-md-6">
                                        <div class="modal-body">

                                            <h3>
                                                CULT BEAUTY BRANDS
                                                FOR EVERY WOMAN
                                            </h3>

                                            <p>
                                                Deep cleansing is an essential part of maintaining
                                                healthy-looking skin. It helps remove dirt, excess
                                                oil and everyday impurities while keeping your skin
                                                feeling fresh and comfortable.
                                            </p>

                                            <p>
                                                Maintaining the skin's natural pH balance is equally
                                                important. A gentle skincare routine helps preserve
                                                the skin's protective barrier and supports smooth,
                                                hydrated and naturally healthy-looking skin.
                                            </p>

                                        </div>

                                        <a href="<?php echo site_url('/nail/'); ?>" class="btn btn-primary" target="_blank"
                                            rel="noopener">
                                            Explore nails
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- MAKEUP IMAGE -->
            <div class="beauty-image-box"
                data-bs-toggle="modal"
                data-bs-target="#makeupModal">

                <img src="<?php echo get_theme_file_uri('image/makeup-img.jfif'); ?>" alt="makeup care">

                  <!-- FACIAL MODAL -->
                <div class="modal fade" id="makeupModal" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered modal-lg">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Our Makeup Special</h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="row align-items-center g-4">

                                    <div class="col-md-6">

                                       <img src="<?php echo get_theme_file_uri('image/makeup-img.jfif'); ?>" class="img-fluid rounded" alt="makeup care">
                                         
                                       <!--<img src="images/makeup-img.jfif"
                                            class="img-fluid rounded"
                                            alt="Facial treatment">-->

                                    </div>

                                    <div class="col-md-6">
                                        <div class="modal-body">

                                            <h3>
                                                MASTER THE NO-MAKEUP
                                                MAKEUP LOOK
                                            </h3>

                                            <p>
                                                Deep cleansing is an essential part of maintaining
                                                healthy-looking skin. It helps remove dirt, excess
                                                oil and everyday impurities while keeping your skin
                                                feeling fresh and comfortable.
                                            </p>

                                            <p>
                                                Maintaining the skin's natural pH balance is equally
                                                important. A gentle skincare routine helps preserve
                                                the skin's protective barrier and supports smooth,
                                                hydrated and naturally healthy-looking skin.
                                            </p>

                                        </div>

                                        <a href="<?php echo site_url('/makeup/'); ?>" class="btn btn-primary" target="_blank"
                                            rel="noopener">
                                            Explore Makeup
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- MAKEUP TEXT -->
            <div href="makeup.html" target="_blank" rel="noopener" class="beauty-box">
                <div class="beauty-box-content">

                    <a href="<?php echo site_url('/makeup/'); ?>" class="types" target="_blank"
                        rel="noopener">
                        Makeup
                    </a>

                    <h3>
                        MASTER THE NO-MAKEUP
                        MAKEUP LOOK
                    </h3>

                    <div class="heading-line"></div>

                    <a href="<?php echo site_url('/makeup/'); ?>" class="view-text" target="_blank"
                        rel="noopener">
                        VIEW
                    </a>

                </div>
            </div>


            <!-- HAIR IMAGE -->
            <div class="beauty-image-box"
                data-bs-toggle="modal"
                data-bs-target="#hairModal">

                <img src="<?php echo get_theme_file_uri('image/hair-img.avif'); ?>" alt="hair care">

                  <!-- FACIAL MODAL -->
                <div class="modal fade" id="hairModal" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered modal-lg">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Our hair Treatments</h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="row align-items-center g-4">

                                    <div class="col-md-6">
                                        <img src="<?php echo get_theme_file_uri('image/hair-img.avif'); ?>" class="img-fluid rounded" alt="hair care">
                                        
                                        <!--<img src="images/hair-img.avif"
                                            class="img-fluid rounded"
                                            alt="Facial treatment">-->

                                    </div>

                                    <div class="col-md-6">
                                        <div class="modal-body">

                                            <h3>A HAIR AND BEAUTY SALON
                                             IN NEW YORK</h3>

                                            <p>
                                                Deep cleansing is an essential part of maintaining
                                                healthy-looking skin. It helps remove dirt, excess
                                                oil and everyday impurities while keeping your skin
                                                feeling fresh and comfortable.
                                            </p>

                                            <p>
                                                Maintaining the skin's natural pH balance is equally
                                                important. A gentle skincare routine helps preserve
                                                the skin's protective barrier and supports smooth,
                                                hydrated and naturally healthy-looking skin.
                                            </p>

                                        </div>

                                        <a href="<?php echo site_url('/hair/'); ?>" class="btn btn-primary" target="_blank"
                                            rel="noopener">
                                            Explore Facials
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- HAIR TEXT -->
            <div href="hair.html" target="_blank" rel="noopener" class="beauty-box">
                <div class="beauty-box-content">

                    <a href="<?php echo site_url('/hair/'); ?>" class="types" target="_blank"
                        rel="noopener">
                        HAIR
                    </a>

                    <h3>
                        A HAIR AND BEAUTY SALON
                        IN NEW YORK
                    </h3>

                    <div class="heading-line"></div>

                    <a href="<?php echo site_url('/hair/'); ?>" class="view-text" target="_blank"
                        rel="noopener">
                        VIEW
                    </a>

                </div>
            </div>

        </div>

    </section>


<!-- TESTIMONIALS SECTION -->

<section class="testimonials text-center" id="testimonials">

    <div class="container beauty-container">

        <!-- SECTION HEADING -->

        <div class="testimonial-heading text-center">

            <h2>TESTIMONIALS</h2>

            <div class="heading-line"></div>

        </div>


        <!-- BOOTSTRAP CAROUSEL -->

        <div id="reviewCarousel"
             class="carousel slide"
             data-bs-ride="carousel">

            <!-- CAROUSEL CONTENT -->

            <div class="carousel-inner">


                <!-- REVIEW 1 -->

                <div class="carousel-item active">

                    <div class="review-content text-center">

                        <!-- CUSTOMER IMAGE -->
                        <div class="review-image">

                            <img src="<?php echo get_theme_file_uri('image/costomer-1.avif'); ?>" alt="Customer">

                        </div>


                        <!-- CUSTOMER DETAILS -->

                        <div class="review-name">

                            <strong>GEORGIE HAYNES</strong>

                            <span>|</span>

                            <span>FASHION MODEL</span>

                        </div>


                        <!-- REVIEW TEXT -->

                        <div class="review-text">

                            <i class="bi bi-quote"></i>

                            <p>
                                Laser hair removal is getting more
                                popular everyday. Most of us have
                                our own conceptions about this
                                treatment. It is important to know
                                the science and the art of laser hair
                                removal before you decide to get
                                treated with lasers for hair removal.
                            </p>

                        </div>


                        <!-- STAR RATING -->

                        <div class="review-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                    </div>

                </div>


                <!-- REVIEW 2 -->

                <div class="carousel-item">

                    <div class="review-content text-center">

                        <div class="review-image">

                        <img src="<?php echo get_theme_file_uri('image/costomer-2.jfif'); ?>" alt="Customer">
                        
                        </div>

                        <div class="review-name">
                            <strong>JESSICA BROWN</strong>
                            <span>|</span>
                            <span>MODEL</span>
                        </div>

                        <div class="review-text">

                            <i class="bi bi-quote"></i>

                            <p>
                                The service was amazing and the
                                staff was very professional.
                                I really enjoyed my beauty treatment.
                            </p>

                        </div>

                        <div class="review-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                    </div>

                </div>


                <!-- REVIEW 3 -->

                <div class="carousel-item">

                    <div class="review-content text-center">

                        <div class="review-image">

                            <img src="<?php echo get_theme_file_uri('image/costomer-3.jfif'); ?>" alt="Customer">
                            
                        </div>

                        <div class="review-name">
                            <strong>EMILY SMITH</strong>
                            <span>|</span>
                            <span>ACTRESS</span>
                        </div>

                        <div class="review-text">

                            <i class="bi bi-quote"></i>

                            <p>
                                Wonderful experience! The beauty
                                experts were friendly and the
                                results were excellent.
                            </p>

                        </div>

                        <div class="review-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                    </div>

                </div>

            </div>

            <!-- INDICATORS -->

            <div class="carousel-indicators">

                <button type="button"
                    data-bs-target="#reviewCarousel"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="Slide 1">
                </button>

                <button type="button"
                    data-bs-target="#reviewCarousel"
                    data-bs-slide-to="1"
                    aria-label="Slide 2">
                </button>

                <button type="button"
                    data-bs-target="#reviewCarousel"
                    data-bs-slide-to="2"
                    aria-label="Slide 3">
                </button>

            </div>


        </div>

    </div>

</section>

<?php get_footer(); ?>