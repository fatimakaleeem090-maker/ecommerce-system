<?php

$page_title = "Home | E-Commerce Management System";

include "includes/header.php";

?>

<section class="hero-section">

    <div class="container">

        <h1>Manage Your Products Easily</h1>

        <p>
            A simple and organized system for managing products,
            stock and business information.
        </p>

        <?php if (isset($_SESSION["user_id"])): ?>

            <a href="dashboard.php" class="btn">
                Go to Dashboard
            </a>

        <?php else: ?>

            <a href="register.php" class="btn">
                Get Started
            </a>

            <a href="login.php" class="btn secondary-btn">
                Login
            </a>

        <?php endif; ?>

    </div>

</section>

<section class="features-section">

    <div class="container">

        <h2>What You Can Do</h2>

        <div class="feature-grid">

            <div class="feature-card">

                <h3>Manage Products</h3>

                <p>
                    Add, update, view and remove products
                    from one place.
                </p>

            </div>

            <div class="feature-card">

                <h3>Track Stock</h3>

                <p>
                    Keep product stock information organized
                    and easy to check.
                </p>

            </div>

            <div class="feature-card">

                <h3>Simple Dashboard</h3>

                <p>
                    View important information about your
                    products and users.
                </p>

            </div>

        </div>

    </div>

</section>

<?php

include "includes/footer.php";

?>