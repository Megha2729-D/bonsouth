<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Contact bonsouth | Reservations & Inquiries </title>
    <meta name="description"
        content="Get in touch with bonsouth for reservations, catering, or inquiries. Experience authentic South Indian cuisine with fresh ingredients and traditional flavors.">

    <link rel="shortcut icon" href="images/fav.png" type="image/x-icon">

    <!-- css -->
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <link rel="stylesheet" href="css/lightbox.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">

    <!-- Fontawsome icons Elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <?php
    include('includes/analytics.php');
    ?>
</head>

<body>
    <!-- ================= NAVBAR ================= -->
    <?php
    session_start();
    include('includes/header.php');
    ?>
    <!-- ================= END NAVBAR ================= -->

    <!-- --HERO- -- -->
    <div class="container-fluid mb-5 px-4 px-lg-0 other-hero">
        <div class="container p-0">
            <h3 class="fw-bold w mb-2 fs-1">Contact Us</h3>
            <p class="mb-0 w">
                Home / Contact us
            </p>
        </div>
    </div>

    <!-- /-------- -->
    <div class="container px-4 px-lg-0 mb-5">
        <div class="row">
            <div class="col-lg-6 px-2 px-lg-4 d-flex flex-column justify-content-center">
                <h1 class="fw-bold ls c1">
                    Contact Us Today!
                </h1>
                <p class="">
                    Your bonsouth experience is our priority. For reservations, private dining, or any inquiries, reach
                    out to our team. We're ready to
                    assist and ensure every visit is memorable.
                </p>
                <div class="row">

                    <div class="col-12 mt-4 ">
                        <div class="con-box">
                            <img src="images/address-b.png" alt="">
                            <div class="con-txt ms-3 ">
                                <h5 class="fw-bold ls mb-1 c1">Address</h5>
                                <p class="col-lg-12">
                                    bonsouth <br>
                                    4899 HWY 6 #111D Missouri city Texas 77459
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="con-box">
                            <img src="images/call-us-b.png" alt="">
                            <div class="con-txt ms-3 ">
                                <h5 class="fw-bold ls mb-1 c1">Phone Number </h5>
                                <p class="ls mb-1">+1 (832) 539-6480</p>
                                <!-- <p class="c3  ls mb-1">+44 647 945 6677</p> -->
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="con-box">
                            <img src="images/whatsapp-b.png" alt="">
                            <div class="con-txt ms-3 ">
                                <h5 class="fw-bold ls mb-1 c1">Whatsapp</h5>
                                <p class="ls mb-1">+1 (281) 312-9469</p>
                                <!-- <p class="c3  ls mb-1">+44 647 945 6677</p> -->
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="con-box">
                            <img src="images/email-b.png" alt="">
                            <div class="con-txt ms-3 ">
                                <h5 class="fw-bold ls mb-1 c1">Mail ID</h5>
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=bonsouth@gmail.com"
                                    target="_blank" class="c1">
                                    <p class=" m-0 d-flex align-items-center"> bonsouth@gmail.com</p>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-6 p-3 p-lg-5 con-right mt-5 mt-lg-0">
                <div class="row">
                    <!-- <div class="col-8">
                        <h5 class="c1 fw-bold ls mb-1" >Contact </h5>
                        <p class="m-0 c3">I will respond as soon as receive your message.</p>
                    </div> -->
                    <div class="col-4 text-end">
                        <img src="images/chat.png" class="chat" alt="">
                    </div>
                </div>

                <form class="row g-3" action="contact-mail.php" method="post" onsubmit="return validateContactForm();"
                    novalidate>

                    <!-- NAME -->
                    <div class="col-12">
                        <label for="name_data" class="form-label">Name</label>
                        <input type="text" class="form-control r-input" id="name_data" name="name_data" required>
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>

                    <!-- PHONE -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control r-input" id="phone" name="phone" required>
                        <div class="invalid-feedback">Please enter a valid mobile number.</div>
                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6">
                        <label for="email_data" class="form-label">Mail</label>
                        <input type="email" class="form-control r-input" id="email_data" name="email_data" required>
                        <div class="invalid-feedback">Please enter a valid email.</div>
                    </div>

                    <!-- MESSAGE -->
                    <div class="col-12">
                        <label for="message_data" class="form-label">Message</label>
                        <textarea class="form-control area-text" id="message_data" name="message_data" rows="4"
                            required></textarea>
                        <div class="invalid-feedback">Please enter your message.</div>
                    </div>

                    <!-- CAPTCHA -->
                    <div class="col-12">
                        <div class="g-recaptcha" data-sitekey="6Le9y0AsAAAAAJ510ujh5ASYsF5FvBKgasLKYSOP"></div>
                        <small class="text-danger d-block mt-1" id="captchaError"></small>
                    </div>

                    <!-- SUBMIT -->
                    <div class="col-12">
                        <button class="btn btn-c1 w-100 py-2" type="submit" id="submitBtn">
                            <i class="fa-brands fa-whatsapp me-2"></i> Send a message
                        </button>
                    </div>

                </form>


            </div>

        </div>
    </div>

    <div class="container-fluid p-0">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3140.0254036793463!2d-95.57810959999999!3d29.5792286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8640e51e8b4629cf%3A0x2d4ed2fb7a0ae39!2sFill%20It%20Up%20Milk%20Tea!5e1!3m2!1sen!2sin!4v1764328811018!5m2!1sen!2sin"
            class="w-100" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- ============ FOOTER START ============ -->
    <?php
    include('includes/footer.php');
    ?>
    <!-- ============ FOOTER END ============ -->

    <!-- script -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/catch.js"></script>
    <script src="js/lightbox-plus-jquery.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/aos.js"></script>

    <script>
        // Sticky on scroll
        document.addEventListener("scroll", () => {
            const nav = document.querySelector(".nav-custom");
            nav.classList.toggle("fixed", window.scrollY > 10);
        });

        // Mobile menu animation
        const offcanvas = document.getElementById('offcanvasNavbar');
        offcanvas.addEventListener('shown.bs.offcanvas', () => {
            document.querySelectorAll('.mobile-link').forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('animate-in');
                }, index * 120);
            });
        });
        offcanvas.addEventListener('hidden.bs.offcanvas', () => {
            document.querySelectorAll('.mobile-link').forEach((item) => {
                item.classList.remove('animate-in');
            });
        });
    </script>


    <script>
        AOS.init();
    </script>

    <script>
        function validateContactForm() {
            let valid = true;

            // Utility functions
            function showError(input, message) {
                input.classList.add('is-invalid');
                input.parentElement.querySelector('.invalid-feedback').innerText = message;
                valid = false;
            }

            function clearError(input) {
                input.classList.remove('is-invalid');
            }

            // NAME
            const name = document.getElementById('name_data');
            if (!name.value.trim()) {
                showError(name, "Please enter your name.");
            } else {
                clearError(name);
            }

            // EMAIL
            const email = document.getElementById('email_data');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value.trim())) {
                showError(email, "Enter a valid email address.");
            } else {
                clearError(email);
            }

            // PHONE (India: exactly 10 digits starting 6–9)
            const phone = document.getElementById('phone');
            if (!phone.value.trim()) {
                showError(phone, "Enter a valid mobile number.");
            } else {
                clearError(phone);
            }

            // MESSAGE
            const message = document.getElementById('message_data');
            if (!message.value.trim()) {
                showError(message, "Please enter your message.");
            } else {
                clearError(message);
            }

            // CAPTCHA
            const captchaError = document.getElementById('captchaError');
            if (grecaptcha.getResponse().length === 0) {
                captchaError.innerText = "Please complete the reCAPTCHA.";
                valid = false;
            } else {
                captchaError.innerText = "";
            }

            // FINAL
            if (!valid) return false;

            // Disable submit button to prevent multiple submits
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = "Sending...";

            return true;
        }
    </script>
</body>

</html>
