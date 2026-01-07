<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon South</title>
    <meta name="description" content="">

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

    <?php
      include('includes/analytics.php');
    ?>
</head>

<body>
    <!-- ================= NAVBAR ================= -->
    <?php
      include('includes/header.php');
    ?>
    <!-- ================= END NAVBAR ================= -->

    <!-- --HERO- -- -->
    <div class="container-fluid mb-5 px-4 px-lg-0 other-hero">
        <div class="container p-0">
            <h3 class="fw-bold w mb-2 fs-1">Our Gallery</h3>
            <p class="mb-0 w">
                Home / Our Gallery
            </p>
        </div>
    </div>

    <div class="container mb-5 px-4 px-lg-0">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Our <span class="c1">Gallery</span></h2>
            <p class="text-muted">
                Experience bonsouth visually. A celebration of flavors, ambience, and the art of South Indian dining.
            </p>

        </div>

        <div class="gallery mt-4">
            <a href="images/gal1.webp" data-lightbox="gallery"><img src="images/gal1.webp" alt="Image 1"></a>
            <a href="images/gal4.jpeg" data-lightbox="gallery"><img src="images/gal4.jpeg" alt="Image 1"></a>
            <a href="images/gal5.jpeg" data-lightbox="gallery"><img src="images/gal5.jpeg" alt="Image 2"></a>
            <a href="images/gal6.jpeg" data-lightbox="gallery"><img src="images/gal6.jpeg" alt="Image 3"></a>
            <a href="images/gal7.jpeg" data-lightbox="gallery"><img src="images/gal7.jpeg" alt="Image 2"></a>
            <a href="images/gal8.jpeg" data-lightbox="gallery"><img src="images/gal8.jpeg" alt="Image 3"></a>
            <a href="images/gal9.jpeg" data-lightbox="gallery"><img src="images/gal9.jpeg" alt="Image 2"></a>
            <a href="images/galgal10.jpeg" data-lightbox="gallery"><img src="images/gal10.jpeg" alt="Image 3"></a>
            <a href="images/gal11.jpeg" data-lightbox="gallery"><img src="images/gal11.jpeg" alt="Image 3"></a>

            <a href="images/soup.jpg" data-lightbox="gallery"><img src="images/soup.jpg" alt="Image 5"></a>
            <a href="images/tandoori1.png" data-lightbox="gallery"><img src="images/tandoori1.png" alt="Image 6"></a>
            <a href="images/ab-food-3.jpg" data-lightbox="gallery"><img src="images/ab-food-3.jpg" alt="Image 7"></a>
            <a href="images/dosa-h1.jpg" data-lightbox="gallery"><img src="images/dosa-h1.jpg" alt="Image 8"></a>
            <a href="images/main-d.jpg" data-lightbox="gallery"><img src="images/main-d.jpg" alt="Image 9"></a>
            <a href="images/other-hero.jpg" data-lightbox="gallery"><img src="images/other-hero.jpg" alt="Image 10"></a>

            <a href="images/fish-h2.jpg" data-lightbox="gallery"><img src="images/fish-h2.jpg" alt="Image 10"></a>
        </div>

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



</body>

</html>