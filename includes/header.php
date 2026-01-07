<div class="fix-icon-box">
    <div class="call-fix-side">
        <a href="https://wa.me/12813129469?text=Hi" class="send-wp" target="_blank">
            <img src="images/new-whatsapp.png" class="call-img-fix rounded-5" alt="">
        </a>
    </div>
    <div class="call-fix-side mt-3">
        <a href="tel:+18325396480">
            <img src="images/fix-call.png" class="call-img-fix" alt="Call Metro Multi Supply">
        </a>
    </div>
</div>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg shadow-sm nav-custom">
    <div class="container-fluid px-lg-4">

        <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" class="logo" alt="">
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar">
            <img src="images/menu.png" class="menu" alt="">
        </button>

        <!-- OFFCANVAS -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
            <div class="offcanvas-header">
                <img src="images/logo-w.png" class="logo-nv" alt="">
                <button type="button" class="btn-close bg-white" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">

                <!-- DESKTOP MENU -->
                <ul class="navbar-nav mx-auto align-items-lg-center d-none d-lg-flex gap-lg-3">
                    <li><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php"><img src="images/fork-and-spoon.png"
                                class="nav-img-ic"> Home</a></li>
                    <li><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about-us.php') ? 'active' : ''; ?>" href="about-us.php">About Us</a></li>
                    <li><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'menus.php') ? 'active' : ''; ?>" href="menus.php">Our Menus</a></li>
                    <li><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'active' : ''; ?>" href="gallery.php">Gallery</a></li>
                    <li><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact-us.php') ? 'active' : ''; ?>" href="contact-us.php">Contact Us</a></li>
                </ul>

                <!-- MOBILE MENU -->
                <ul class="navbar-nav mobile-menu  align-items-start  d-lg-none">
                    <li class="mob-li"><a class="mobile-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php"><img
                                src="images/fork-and-spoon.png" class="nav-img-ic"> Home</a></li>
                    <li class="mob-li"><a class="mobile-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about-us.php') ? 'active' : ''; ?>" href="about-us.php"><img src="images/fork-and-spoon.png"
                                class="nav-img-ic"> About Us</a></li>
                    <li class="mob-li"><a class="mobile-link <?php echo (basename($_SERVER['PHP_SELF']) == 'menus.php') ? 'active' : ''; ?>" href="menus.php"><img src="images/fork-and-spoon.png"
                                class="nav-img-ic"> Our Menus</a></li>
                    <li class="mob-li"><a class="mobile-link <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'active' : ''; ?>" href="gallery.php"><img src="images/fork-and-spoon.png"
                                class="nav-img-ic"> Gallery</a></li>
                    <li class="mob-li"><a class="mobile-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact-us.php') ? 'active' : ''; ?>" href="contact-us.php"><img src="images/fork-and-spoon.png"
                                class="nav-img-ic"> Contact Us</a></li>
                </ul>

                <div class="icon-div-nv">

                    <!-- Social Icons (Mobile Only) -->
                    <div class="d-flex gap-2 d-lg-none mob-s-nav my-4">
                        <a href="https://www.facebook.com/profile.php?id=61584766201695" class="" target="_blank">
                            <div class="ab-lgo-bx"><img src="images/fb-w.png"></div>
                        </a>
                        <a href="https://www.instagram.com/bonsouthus/" target="_blank">
                            <div class="ab-lgo-bx"><img src="images/instagram-w.png"></div>
                        </a>
                        <a>
                            <div class="ab-lgo-bx"><img src="images/twitter-w.png"></div>
                        </a>
                        <a href="https://wa.me/12813129469?text=Hi" target="_blank">
                            <div class="ab-lgo-bx"><img src="images/whatsapp-w.png"></div>
                        </a>
                    </div>

                    <a href="contact-us.php" class="btn btn-c1 px-4 py-2 py-lg-3 mt-3 mt-lg-0 col-12 col-lg-auto">Book a
                        Table</a>

                </div>

                <img src="images/by-wave.svg" class="wave-nv d-lg-none" alt="">

            </div>
        </div>
    </div>
</nav>
<!-- ================= END NAVBAR ================= -->