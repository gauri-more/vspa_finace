<!-- Footer Section Start -->
<footer class="footer-section fix bg-cover" style="background-image: url('assets/img/footer-vspa.jpg');">

    <div class="container">
        <div class="footer-widget-wrapper-1">
            <div class="row justify-content-between">

                <!-- Logo & About -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="footer-widget-items">
                        <div class="widget-head footer-logo">
                            <a href="index.php">
                                <img src="assets/img/logo/VSPA-logo.png" alt="VSPA Finance" width="170">
                            </a>
                        </div>

                        <div class="footer-content">
                            <p>
                                VSPA Finance Pvt. Ltd. provides trusted investment and financial
                                solutions with a focus on security, transparency, and long-term
                                customer value. Your financial growth is our commitment.
                            </p>

                            <div class="social-icon mt-4">
                                <a href="https://www.facebook.com/share/1Fm1KRAXxT/"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/vspafinanceltd9?igsi=MWMxbnp4dnEyem04Mg=="><i class="fab fa-instagram"></i></a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Useful Links -->
                <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <h3>Useful Links</h3>
                        </div>

                        <ul class="list-area contact-details">
                            <li>
                                <a href="index.php">
                                    <i class="fa-regular fa-chevrons-right"></i> Home
                                </a>
                            </li>

                            <li>
                                <a href="about.php">
                                    <i class="fa-regular fa-chevrons-right"></i> About Us
                                </a>
                            </li>

                            <li>
                                <a href="goldloan.php">
                                    <i class="fa-regular fa-chevrons-right"></i> Gold Loan
                                </a>
                            </li>

                            <li>
                                <a href="debenture.php">
                                    <i class="fa-regular fa-chevrons-right"></i> Debenture
                                </a>
                            </li>

                            <li>
                                <a href="contact.php">
                                    <i class="fa-regular fa-chevrons-right"></i> Contact Us
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- Branch Contact -->
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <h3>Our Branches</h3>
                        </div>

                        <ul class="list-area">

                            <li class="contact-place">
                                <i class="fa-regular fa-chevrons-right"></i>
                                <strong>Hingane</strong><br>
                                <a href="tel:+917722075577">
                                    <i class="fa-solid fa-phone"></i> +917722075577
                                </a>
                            </li>

                            <li class="contact-place">
                                <i class="fa-regular fa-chevrons-right"></i>
                                <strong>Saswad</strong><br>
                                <a href="tel:+917447447733">
                                    <i class="fa-solid fa-phone"></i> +917447447733
                                </a>
                            </li>

                            <li class="contact-place">
                                <i class="fa-regular fa-chevrons-right"></i>
                                <strong>Vishrantwadi</strong><br>
                                <a href="tel:+917774887774">
                                    <i class="fa-solid fa-phone"></i> +917774887774
                                </a>
                            </li>

                            <li class="contact-place">
                                <i class="fa-regular fa-chevrons-right"></i>
                                <strong>Nanded Phata </strong><br>
                                <a href="tel:+917722209808">
                                    <i class="fa-solid fa-phone"></i> +917722209808
                                </a>
                            </li>

                        </ul>

                    </div>
                </div>

                <!-- Contact Details -->
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <h3>Contact Details</h3>
                        </div>

                        <ul class="list-area contact-details">

                            <li class="mb-3">
                                <i class="fa-solid fa-phone me-2"></i>
                                <a href="tel:+917722072288">+917722072288</a>
                            </li>

                            <li class="mb-3">
                                <i class="fa-solid fa-envelope me-2"></i>
                                <a href="mailto:vspafinanceltd@gmail.com">
                                    vspafinanceltd@gmail.com
                                </a>
                            </li>

                            <li class="mb-3">
                                <i class="fa-solid fa-location-dot me-2"></i>
                                Anand Plaza, Sr. No. 616/2,<br>
                                Office No. 9, 1st Floor,<br>
                                Near Reliance Petrol Pump,<br>
                                Pune - 412301
                            </li>

                            <li>
                                <i class="fa-solid fa-clock me-2"></i>
                                Mon - Sat : 10:30 AM - 6:30 PM<br>
                                Sunday : Closed
                            </li>

                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom wow fadeInUp" data-wow-delay=".3s">
        <div class="container">
            <p class="text-1">
                © 2026 <a href="index.php">VSPA Finance Pvt. Ltd.</a> All Rights Reserved.
            </p>
        </div>
    </div>

</footer>
<!-- Footer Section End -->

            </div>
        </div>

<?php if (($form_status ?? '') === 'success' || ($form_status ?? '') === 'error'): ?>
    <div class="toast-container contact-toast-container">
        <div id="contact-notification" class="toast contact-toast contact-toast--<?php echo $form_status; ?>"
             role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="6000">
            <div class="d-flex align-items-center">
                <div class="toast-body">
                    <?php echo $form_status === 'success'
                        ? 'Thank you! Your enquiry has been sent successfully.'
                        : 'Sorry, we could not send your enquiry. Please try again.'; ?>
                </div>
                <button type="button" class="btn-close me-3" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
<?php endif; ?>
        
        <!--<< All JS Plugins >>-->
        <script src="assets/js/jquery-3.7.1.min.js"></script>
        <!--<< Viewport Js >>-->
        <script src="assets/js/viewport.jquery.js"></script>
        <!--<< Bootstrap Js >>-->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    <?php if (($form_status ?? '') === 'success' || ($form_status ?? '') === 'error'): ?>
        <script>
            bootstrap.Toast.getOrCreateInstance(document.getElementById('contact-notification')).show();
        </script>
    <?php endif; ?>
        <!--<< Gsap Min Js >>-->
        <script src="assets/js/gsap.min.js"></script>
        <!--<< ScrollTrigger Min Js >>-->
        <script src="assets/js/ScrollTrigger.min.js"></script>
        <!--<< ScrollSmoother Min Js >>-->
        <script src="assets/js/ScrollSmoother.min.js"></script>
        <!--<< ScrollToPlugin Min Js >>-->
        <script src="assets/js/ScrollToPlugin.min.js"></script>
        <!--<< SplitText Min Js >>-->
        <script src="assets/js/SplitText.min.js"></script>
        <!--<< TextPlugin Min Js >>-->
        <script src="assets/js/TextPlugin.js"></script>
        <!--<< nice-selec Js >>-->
        <script src="assets/js/jquery.nice-select.min.js"></script>
        <!--<< Waypoints Js >>-->
        <script src="assets/js/jquery.waypoints.js"></script>
        <!--<< Counterup Js >>-->
        <script src="assets/js/jquery.counterup.min.js"></script>
        <!--<< Swiper Slider Js >>-->
        <script src="assets/js/swiper-bundle.min.js"></script>
        <!--<< MeanMenu Js >>-->
        <script src="assets/js/jquery.meanmenu.min.js"></script>
        <!--<< Magnific Popup Js >>-->
        <script src="assets/js/jquery.magnific-popup.min.js"></script>
        <!--<< Wow Animation Js >>-->
        <script src="assets/js/wow.min.js"></script>
        <!--<< Main.js >>-->
        <script src="assets/js/main.js"></script>
    </body>
</html>