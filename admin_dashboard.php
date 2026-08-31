<?php

include "includes/admin_auth.php";
include "config/database.php";

$total_users = 0;
$total_products = 0;
$low_stock = 0;

/* Total users */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_users = $row["total"];
}

/* Total products */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_products = $row["total"];
}

/* Low stock products */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM products
     WHERE stock <= 5"
);

if ($result) {
    $row = $result->fetch_assoc();
    $low_stock = $row["total"];
}

$page_title = "Admin Dashboard";

include "includes/header.php";

?>

<section class="dashboard-section">

    <div class="container">

        <div class="dashboard-heading">

            <h1>Admin Dashboard</h1>

            <p>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                </strong>
            </p>

        </div>

        <div class="stats-grid">

            <div class="stat-card">

                <h3>Total Users</h3>

                <p class="stat-number">
                    <?php echo $total_users; ?>
                </p>

            </div>

            <div class="stat-card">

                <h3>Total Products</h3>

                <p class="stat-number">
                    <?php echo $total_products; ?>
                </p>

            </div>

            <div class="stat-card">

                <h3>Low Stock Products</h3>

                <p class="stat-number">
                    <?php echo $low_stock; ?>
                </p>

            </div>

        </div>

        <div class="dashboard-actions">

            <h2>Admin Actions</h2>

            <a href="products.php" class="btn">
                Manage Products
            </a>

            <a href="add_product.php" class="btn secondary-btn">
                Add Product
            </a>

        </div>

    </div>

</section>

<?php

include "includes/footer.php";

?>