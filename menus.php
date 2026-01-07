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
            <h3 class="fw-bold w mb-2 fs-1">Our Menus</h3>
            <p class="mb-0 w">
                Home / Our Menus
            </p>
        </div>
    </div>

    <!-- ----- -->

    <div class="container px-4 px-lg-0 mb-5 menu-main">

        <div class="w-100 d-flex justify-content-center mb-3">
            <img src="images/title-shape.png" alt="">
        </div>

        <div class="col-12 d-flex flex-column align-items-center mb-4">
            <h1 class="mb-4 fw-bold text-center">bonsouth <span class="c1">Menu</span></h1>
            <p class="text-lg-center js col-lg-10">Authentic South Indian flavors crafted with tradition and served with
                passion.</p>
        </div>


        <div class="accordion" id="menuAccordion">

            <!-- ===========================================================
                                  SOUPS
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingSoup">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#soup">
                        Soups
                    </button>
                </h2>

                <div id="soup" class="accordion-collapse collapse show" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Rasam (V.G)</span><span
                                class="menu-price">$5.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Lentil soup (V.G)</span><span
                                class="menu-price">$5.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken soup (G)</span><span
                                class="menu-price">$6.99</span></div>
                        <div class="menu-item"><span class="menu-name">Goat bone soup (G)</span><span
                                class="menu-price">$7.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                            VEGETABLE APPETIZERS
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#vegApp">
                        Vegetable Appetizers
                    </button>
                </h2>

                <div id="vegApp" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Vegetable pakora (V.G)</span><span
                                class="menu-price">$7.99</span></div>
                        <div class="menu-item"><span class="menu-name">Vegetable samosa 3pcs (V)</span><span
                                class="menu-price">$7.99</span></div>
                        <div class="menu-item"><span class="menu-name">Medu vada (V.G)</span><span
                                class="menu-price">$9.99</span></div>
                        <div class="menu-item"><span class="menu-name">Gobi Manchurian (V)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chilly Gobi (V)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chilly paneer </span><span
                                class="menu-price">$12.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                            NON-VEG APPETIZERS
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#nonvegApp">
                        Non-Veg Appetizers
                    </button>
                </h2>

                <div id="nonvegApp" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Chicken samosa 4pcs (G)</span><span
                                class="menu-price">$8.99</span></div>
                        <div class="menu-item"><span class="menu-name">Mutton samosa 4pcs (G)</span><span
                                class="menu-price">$10.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken 65</span><span
                                class="menu-price">$12.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Chilly chicken</span><span
                                class="menu-price">$12.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken sukka (G)</span><span
                                class="menu-price">$12.99</span></div>
                        <div class="menu-item"><span class="menu-name">Fish fry</span><span
                                class="menu-price">$14.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Lamb sukka (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Goat sukka (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Goat pepper fry (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Era thokku (G)</span><span
                                class="menu-price">$15.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                        TANDOORI GRILL SPECIALITIES
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#tandoori">
                        Tandoori Grill Specialities
                    </button>
                </h2>

                <div id="tandoori" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Chicken tikka kabab (G)</span><span
                                class="menu-price">$15.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken malai kabab (G)</span><span
                                class="menu-price">$15.99</span></div>
                        <div class="menu-item"><span class="menu-name">Tandoori Paneer
                                Tikka Kabab (G)
                            </span><span class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Tandoori chicken (G)</span><span
                                class="menu-price">$16.99</span></div>
                        <div class="menu-item"><span class="menu-name">Tandoori shrimp (G)</span><span
                                class="menu-price">$16.99</span></div>
                        <div class="menu-item"><span class="menu-name">Tandoori whole fish (G)</span><span
                                class="menu-price">$17.99</span></div>
                        <div class="menu-item"><span class="menu-name">Tandoori mixed grill (G)</span><span
                                class="menu-price">$20.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                        HYDERABAD DUM BIRYANI
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#biryani">
                        Hyderabad Dum Biryani (G)
                    </button>
                </h2>

                <div id="biryani" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Vegetable biryani</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Egg biryani</span><span
                                class="menu-price">$14.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Paneer biryani</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken biryani</span><span
                                class="menu-price">$16.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken biryani boneless</span><span
                                class="menu-price">$16.99</span></div>
                        <div class="menu-item"><span class="menu-name">Lamb biryani</span><span
                                class="menu-price">$17.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Goat biryani</span><span
                                class="menu-price">$17.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Shrimp biryani</span><span
                                class="menu-price">$17.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                            SOUTH INDIAN HEAVEN
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#south">
                        South Indian Heaven
                    </button>
                </h2>

                <div id="south" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Idli 3 pcs (V)</span><span
                                class="menu-price">$9.99</span></div>
                        <div class="menu-item"><span class="menu-name">Plain dosa (V.G)</span><span
                                class="menu-price">$9.99</span></div>
                        <div class="menu-item"><span class="menu-name">Masala dosa (V.G)</span><span
                                class="menu-price">$10.99</span></div>
                        <div class="menu-item"><span class="menu-name">Mysore masala dosa (V.G)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Ghee roast (G)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Onion dosa (V.G)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Spinach dosa (V.G)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Podi dosa (V.G)</span><span
                                class="menu-price">$11.99</span></div>
                        <div class="menu-item"><span class="menu-name">Idli Vada combo (V.G)</span><span
                                class="menu-price">$12.99</span></div>
                        <div class="menu-item"><span class="menu-name">Plain rava dosa (V)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Onion rava dosa (V)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Paneer dosa (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken dosa (G)</span><span
                                class="menu-price">$14.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                        VEGETABLE CURRY SPECIALITIES
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#vegCurries">
                        Vegetable Curry Specialities (served with basmati rice)
                    </button>
                </h2>

                <div id="vegCurries" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Dal tadka (G)</span><span
                                class="menu-price">$12.99</span></div>
                        <div class="menu-item"><span class="menu-name">Vegetable korma (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Aloo Gobi masala (G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Dal makhani (G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Veg tikka masala (G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Vegetable chettinad (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Kadai vegetable (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Aloo palak (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Egg curry (G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Channa masala (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Bhindi masala (V.G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Malai kofta (G)</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Kadai paneer (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Mutter paneer (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Saag paneer (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Paneer butter masala (G)</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Paneer tikka masala (G)</span><span
                                class="menu-price">$14.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                        NON-VEG CURRY SPECIALITIES
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#nonvegCurries">
                        Non-Veg Curry Specialities (served with basmati rice)
                    </button>
                </h2>

                <div id="nonvegCurries" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <p class="text-muted">
                            Chicken – $16.99 | Fish – $16.99 | Lamb/Goat/Shrimp – $17.99
                        </p>

                        <div class="menu-item"><span class="menu-name">Kadai curry (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Vindaloo curry (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Tikka masala sauce (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Korma sauce (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Andhra curry (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Chettinad curry (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Saag curry (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Rogan Josh (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Thalassery (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Butter chicken (G)</span></div>
                        <div class="menu-item"><span class="menu-name">Malabar fish curry (G)</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                            INDO-CHINESE
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#indoChinese">
                        Indo-Chinese (G)
                    </button>
                </h2>

                <div id="indoChinese" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Vegetable fried rice</span><span
                                class="menu-price">$12.99</span></div>
                        <div class="menu-item"><span class="menu-name">Egg fried rice</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken fried rice</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Shrimp fried rice</span><span
                                class="menu-price">$15.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                            FRESH BAKED INDIAN BREAD
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#breads">
                        Fresh Baked Indian Breads
                    </button>
                </h2>

                <div id="breads" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Plain naan</span><span
                                class="menu-price">$3.49</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Butter naan</span><span
                                class="menu-price">$3.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Malabar paratha (2pcs)</span><span
                                class="menu-price">$4.99</span></div>
                        <div class="menu-item"><span class="menu-name">Garlic naan</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Tandoori roti</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Chappathy (2pcs)</span><span
                                class="menu-price">$4.99</span></div>
                        <div class="menu-item"><span class="menu-name">Bhatura (2pcs)</span><span
                                class="menu-price">$6.99</span></div>

                        <div class="menu-item"><span class="menu-name">Veg kothu paratha</span><span
                                class="menu-price">$13.99</span></div>
                        <div class="menu-item"><span class="menu-name">Egg kothu paratha</span><span
                                class="menu-price">$14.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chicken kothu paratha</span><span
                                class="menu-price">$15.99</span></div>
                        <div class="menu-item"><span class="menu-name">Mutton kothu paratha</span><span
                                class="menu-price">$16.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                                  KIDS MENU
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#kids">
                        Kids Menu
                    </button>
                </h2>

                <div id="kids" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">French fries</span><span
                                class="menu-price">$5.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Potato wedges</span><span
                                class="menu-price">$5.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Veg spring roll</span><span
                                class="menu-price">$5.99</span></div>
                        <div class="menu-item"><span class="menu-name">Chocolate dosa</span><span
                                class="menu-price">$6.99</span></div>
                        <div class="menu-item"><span class="menu-name">Cheese dosa</span><span
                                class="menu-price">$6.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Chicken nuggets</span><span
                                class="menu-price">$6.99</span></div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                                  DESSERTS
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#dessert">
                        Desserts
                    </button>
                </h2>

                <div id="dessert" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Kheer – Rice pudding</span><span
                                class="menu-price">$4.99</span></div>
                        <div class="menu-item"><span class="menu-name">Gulab jamun</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Rasmalai</span><span
                                class="menu-price">$4.99</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                                  BEVERAGES
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#bev">
                        Beverages
                    </button>
                </h2>

                <div id="bev" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Soda</span><span class="menu-price">$2.49</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Masala chai</span><span
                                class="menu-price">$3.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Madras coffee</span><span
                                class="menu-price">$3.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Mango lassi</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Rose milk</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Sweet lassi</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Butter milk</span><span
                                class="menu-price">$4.99</span>
                        </div>
                        <div class="menu-item"><span class="menu-name">Sugarcane juice</span><span
                                class="menu-price">$9.99</span></div>
                        <div class="menu-item"><span class="menu-name">Pazharasam</span><span
                                class="menu-price">$10.99</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ===========================================================
                                  SIDES
            =========================================================== -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#sides">
                        Sides — $3.99
                    </button>
                </h2>

                <div id="sides" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body">

                        <div class="menu-item"><span class="menu-name">Raita</span></div>
                        <div class="menu-item"><span class="menu-name">Papadam</span></div>
                        <div class="menu-item"><span class="menu-name">Mixed pickle</span></div>
                        <div class="menu-item"><span class="menu-name">Basmati rice</span></div>
                        <div class="menu-item"><span class="menu-name">Sambar</span></div>

                    </div>
                </div>
            </div>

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