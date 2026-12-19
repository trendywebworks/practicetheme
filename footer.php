
<!-- FOOTER -->
<footer id="contact">

    <div class="container">

        <!-- NEWSLETTER SECTION -->
        <div class="footer-newsletter">
            <div>
                <h2>Subscribe to Our Newsletter</h2>
                <p>Get beauty tips, updates and special offers.</p>
            </div>

            <div class="subscribe">
                <input type="email" placeholder="Enter Your Email Address">

                <button type="button" aria-label="Subscribe">
                    <i class="bi bi-send"></i>
                </button>
            </div>
        </div>

        <hr>

        <!-- FOOTER MAIN CONTENT -->
        <div class="footer-main">

            <div class="footer-brand">
                <img src="<?php echo esc_url(get_theme_file_uri('/image/Genter Logo with Gradient G.png')); ?>" alt="Salon Logo">

                <p>Your beauty, our passion. Experience professional beauty and skincare services.</p>
            </div>

            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p>Email: info@example.com</p>
                <p>Phone: +91 XXXXXXXXXX</p>
                <p>Address: Your Salon Address</p>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>

                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>

        </div>

        <hr>

        <!-- FOOTER BOTTOM -->
        <div class="footer-bottom">

            <div class="footer-social">
                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="Email"><i class="bi bi-envelope"></i></a>
            </div>

            <p>Copyright © 2026. All Rights Reserved.</p>

        </div>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
