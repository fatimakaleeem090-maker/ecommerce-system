<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $page_title ?? "E-Commerce Management System"; ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<header class="site-header">

    <div class="container header-content">

        <a href="index.php" class="logo">
            E-Commerce System
        </a>

        <nav class="main-nav">

            <a href="index.php">Home</a>

            <?php if (isset($_SESSION["user_id"])): ?>

                <a href="dashboard.php">Dashboard</a>
                <a href="products.php">Products</a>
                <a href="add_product.php">Add Product</a>
                <a href="logout.php">Logout</a>

            <?php else: ?>

                <a href="login.php">Login</a>
                <a href="register.php">Register</a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<main class="main-content">