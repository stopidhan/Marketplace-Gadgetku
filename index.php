<?php
include 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GadgetKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="body-container-bg">

    <?php include 'components/navbar.php'; ?>

    <main class="">
        <?php
        if (isset($_GET['target'])) {
            $target = $_GET['target'];
            if ($target == 'home') {
                require('components/home.php');
            } else if ($target == 'product') {
                require('components/product.php');
            } else if ($target == 'about') {
                require('components/about.php');
            } else if ($target == 'feedback') {
                require('components/feedback.php');
            } else if ($target == 'review') {
                require('components/review.php');
            } else if ($target == 'credit') {
                require('components/credit.php');
            } else if ($target == 'terimacredit') {
                require('components/terimacredit.php');
            } else if ($target == 'inputproduct') {
                require('components/inputproduct.php');
            } else if ($target == 'terimaproduct') {
                require('components/terimaproduct.php');
            } else if ($target == 'editproduct') {
                require('components/editproduct.php');
            } else if ($target == 'manageproduct') {
                require('components/manageproduct.php');
            } else if ($target == 'detailproduct') {
                require('components/detailproduct.php');
            } else {
                require('components/home.php');
            }
        } else {
            require('components/home.php');
        }
        ?>

    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi password
        document.querySelector('form[action="functions.php"]').addEventListener('submit', function(event) {
            var password = document.getElementById('registerPassword').value;
            var confirmPassword = document.getElementById('confirmPassword').value;
            if (password !== confirmPassword) {
                event.preventDefault();
                alert('Password dan konfirmasi password tidak cocok.');
            }
        });
    </script>

</body>

</html>