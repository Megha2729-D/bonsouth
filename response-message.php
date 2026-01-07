<?php
session_start();
$message = $_SESSION['message'] ?? '';
$userName = $_SESSION['user_name'] ?? '';
unset($_SESSION['message'], $_SESSION['user_name']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Status | Bonsouth</title>

    <link rel="shortcut icon" href="images/fav.png" type="image/x-icon">

    <!-- CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/index.css">

    <style>
        .status-wrapper {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-card {
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            text-align: center;
        }

        .status-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .success {
            color: #28a745;
        }

        .error {
            color: #dc3545;
        }
    </style>

    <?php include('includes/analytics.php'); ?>
</head>

<body>

    <!-- HEADER -->
    <?php include('includes/header.php'); ?>

    <!-- STATUS SECTION -->
    <section class="status-wrapper">
        <div class="status-card" data-aos="zoom-in">

            <?php if (str_contains($message, '✅')): ?>
                <div class="status-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2 class="fw-bold">Thank You<?= $userName ? ', ' . htmlspecialchars($userName) : '' ?>!</h2>
                <p class="mt-3">
                    Your message has been sent successfully.<br>
                    Our team will get back to you shortly.
                </p>
            <?php else: ?>
                <div class="status-icon error">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <h2 class="fw-bold">Oops!</h2>
                <p class="mt-3">
                    <?= htmlspecialchars($message ?: 'Something went wrong. Please try again.') ?>
                </p>
            <?php endif; ?>

            <div class="mt-4">
                <a href="contact-us.php" class="btn btn-dark px-4">Back to Contact</a>
                <a href="index.php" class="btn btn-outline-dark px-4 ms-2">Home</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include('includes/footer.php'); ?>

    <!-- JS -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>
</html>
