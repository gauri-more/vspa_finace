<?php
$form_status = $_GET['form'] ?? '';
require('header.php');
 ?>
<?php if ($form_status === 'success' || $form_status === 'error'): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <div class="toast border-0 <?php echo $form_status === 'success' ? 'text-bg-success' : 'text-bg-danger'; ?>"
             role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="6000">
            <div class="d-flex">
                <div class="toast-body">
                    <?php echo $form_status === 'success'
                        ? 'Thank you! Your enquiry has been sent successfully.'
                        : 'Sorry, we could not send your enquiry. Please try again.'; ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toast').forEach(function (toastElement) {
                bootstrap.Toast.getOrCreateInstance(toastElement).show();
            });
        });
    </script>
<?php endif; ?>
                <!-- Breadcrumb Section Start -->
                <section class="breadcrumb-wrapper bg-cover fix" style="background-image: url(assets/img/contct-breadcrumb.jpg);">
                    <div class="container">
                        <div class="page-heading">
                            <ul class="breadcrumb-list wow fadeInUp">
                                <li> <i class="fa-solid fa-house"></i><a href="index.php">Home</a></li>
                                <li><i class="fa-solid fa-chevron-right"></i></li>
                                <li>Contact Us</li>
                            </ul>
                            <h1 class="breadcrumb-title split-title">Contact Us</h1>
                        </div>
                    </div>
                </section>
                <!-- Branches Section Start -->
<section class="service-section-2 service-style-8 section-bg mb-0 section-padding pt-0">
    <div class="container">

        <div class="section-title text-center">
            <span class="sub-title sub-title tz-sub-tilte tz-sub-anim tx-subTitle justify-content-center">
                <img src="assets/img/sub-title-1.svg" alt="img">
                Our Branches
            </span>
            <h2 class="split-title">Visit Our Branch Offices</h2>
        </div>

        <div class="row g-4">

            <!-- Branch 1 -->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".2s">
    <div class="service-box-items-style-2 service-style-8 text-center">

        <div class="service-thumb">

            <!-- Google Map -->
            <iframe
                src="https://www.google.com/maps?q=HN-562/3%20Nanded%20Phata%20Near%20Nandadeep%20Apartment%20Pune%20411041&output=embed"
                width="100%"
                height="250"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Map Icon -->
            <div class="icon">
                <a href="https://www.google.com/maps/search/?api=1&query=HN-562/3+Nanded+Phata+Near+Nandadeep+Apartment+Pune+411041"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>

        </div>

        <div class="service-content">
            <h3>Nanded Phata Branch</h3>

            <p>
                HN-562/3,
                Nanded Phata Near
                Nandadeep Apartment,
                Pune - 411041
            </p>
        </div>

    </div>
</div>
            <!-- Branch 2 -->
           <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".4s">
    <div class="service-box-items-style-2 service-style-8 text-center">

        <div class="service-thumb">

            <!-- Google Map -->
            <iframe
                src="https://www.google.com/maps?q=Chintamani%20Vertix%20Hingane%20Khurda%20Sinhgad%20Road%20Pune%20411051&output=embed"
                width="100%"
                height="250"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Map Icon -->
            <div class="icon">
                <a href="https://www.google.com/maps/search/?api=1&query=Chintamani+Vertix+Hingane+Khurda+Sinhgad+Road+Pune+411051"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>

        </div>

        <div class="service-content">
            <h3>Hingane Branch</h3>

            <p>
                24/6, Shop No. 6,
                Chintamani Vertix,
                Hingane Khurda,
                Sinhgad Road,
                Pune - 411051
            </p>
        </div>

    </div>
</div>

            <!-- Branch 3 -->
         <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".6s">
    <div class="service-box-items-style-2 service-style-8 text-center">

        <div class="service-thumb">

            <!-- Google Map -->
            <iframe
                src="https://www.google.com/maps?q=Premlok%20Plaza%20Dharmveer%20Sambhaji%20Chowk%20Near%20Banana%20Leaf%20Hotel%20Vishrantwadi%20Alandi%20Road%20Pune%20411015&output=embed"
                width="100%"
                height="250"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Map Icon -->
            <div class="icon">
                <a href="https://www.google.com/maps/search/?api=1&query=Premlok+Plaza+Dharmveer+Sambhaji+Chowk+Near+Banana+Leaf+Hotel+Vishrantwadi+Alandi+Road+Pune+411015"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>

        </div>

        <div class="service-content">
            <h3>Vishrantwadi Branch</h3>

            <p>
                Shop No.16,
                Premlok Plaza,
                Dharmveer Sambhaji Chowk,
                Near Banana Leaf Hotel,
                Alandi Road,
                Pune - 411015
            </p>
        </div>

    </div>
</div>
            <!-- Branch 4 -->
        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".8s">
    <div class="service-box-items-style-2 service-style-8 text-center">

        <div class="service-thumb">

            <!-- Google Map -->
            <iframe
                src="https://www.google.com/maps?q=Anand%20Plaza%20Office%20No%209%20Near%20Reliance%20Petrol%20Pump%20Pune%20412301&output=embed"
                width="100%"
                height="250"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Map Icon -->
            <div class="icon">
                <a href="https://www.google.com/maps/search/?api=1&query=Anand+Plaza+Office+No+9+Near+Reliance+Petrol+Pump+Pune+412301"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>

        </div>

        <div class="service-content">
            <h3>Anand Plaza Branch</h3>

            <p>
                Anand Plaza,
                Sr. No. 616/2,
                Office No. 9, 1st Floor,
                Near Reliance Petrol Pump,
                Pune - 412301
            </p>
        </div>

    </div>
</div>

        </div>

    </div>
</section>

                <!--Contact Section Start -->
                <section class="contact-section fix section-padding">
                    <div class="container container">
                        <div class="contact-top">
                            <div class="section-title text-center">
                                <span class="sub-title sub-title tz-sub-tilte tz-sub-anim tx-subTitle justify-content-center"><img src="assets/img/sub-title-1.svg" alt="img">Contact Us</span>
                                <h2 class="split-title">Contact Us for Your Help</h2>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                                    <div class="icon-box-items-inners">
                                        <div class="icon">
                                             <i class="fa-solid fa-phone"></i>
                                            <!--<img src="assets/img/inner/contact-icon-01.png" alt="img">-->
                                        </div>
                                        <div class="content">
                                            <p>Call Us 24/7</p>
                                            <h3 class="title"><a href="tel:+917722072288">+917722072288</a></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="icon-box-items-inners">
                                        <div class="icon">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </div>
                                        <div class="content">
                                            <p>Location</p>
                                            <h3 class="title">Anand plaza, Sr no 616/2,
Office no - 9 , 1st floor,
Near by relaince petrol pump,
Pune - 412301</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="icon-box-items-inners">
                                        <div class="icon">
                                            <img src="assets/img/inner/contact-icon-03.png" alt="img">
                                        </div>
                                        <div class="content">
                                            <p>Make a Quote</p>
                                            <h3 class="title">
                                                <a href="mailto:vspafinanceltd@gmail.com" class="link">vspafinanceltd@gmail.com</a>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="contact-middle-items">
                            <div class="row g-4">
                                <div class="col-lg-6 wow fadeInUp">
                                    <form action="send.php" method="POST" id="contact-form" class="contact-form-box">

    <h3 class="split-title">Get In Touch</h3>

    <div class="row g-4 align-items-center">

        <!-- Name -->
        <div class="col-lg-6 col-md-6">
            <div class="form-clt">
                <input type="text"
                       name="name"
                       id="name"
                       placeholder="Your Name"
                       required>
            </div>
        </div>

        <!-- Email -->
        <div class="col-lg-6 col-md-6">
            <div class="form-clt">
                <input type="email"
                       name="email"
                       id="email"
                       placeholder="Email Address"
                       required>
            </div>
        </div>

        <!-- Phone -->
        <div class="col-lg-6 col-md-6">
            <div class="form-clt">
                <input type="tel"
                       name="phone"
                       id="phone"
                       placeholder="Phone Number"
                       pattern="[0-9]{10}"
                       maxlength="10"
                       required>
            </div>
        </div>

        <!-- Subject -->
        <div class="col-lg-6 col-md-6">
            <div class="form-clt">
                <input type="text"
                       name="subject"
                       id="subject"
                       placeholder="Subject"
                       required>
            </div>
        </div>

        <!-- Message -->
        <div class="col-lg-12">
            <div class="form-clt">
                <textarea name="message"
                          id="message"
                          rows="5"
                          placeholder="Write your message..."
                          required></textarea>
            </div>
        </div>

        <!-- Button -->
        <div class="col-lg-12">
            <div class="contact-button">
                <button type="submit" class="theme-btn">
                    <span class="btn-arrow-left">
                        <i class="fa-solid fa-arrow-up-right"></i>
                    </span>
                    <span class="btn-title">Request a Call</span>
                    <span class="btn-arrow-right">
                        <i class="fa-solid fa-arrow-up-right"></i>
                    </span>
                </button>
            </div>
        </div>

    </div>

</form>
                                </div>
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                                  <div class="google-map-items">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3784.015113795555!2d73.82614001489213!3d18.482974587430856!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bfe2ec030e51%3A0x4ec51ec9b2264f9e!2sVSPA%20Finance%20Ltd.!5e0!3m2!1sen!2sin!4v1575357305973!5m2!1sen!2sin"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

         
 <?php
//at bottom:
require('footer.php'); 
 ?>