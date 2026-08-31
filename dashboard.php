<?php

include "includes/auth.php";
include "config/database.php";

$total_products = 0;
$total_users = 0;
$low_stock = 0;

$product_result = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);

if ($product_result) {

    $product_row = $product_result->fetch_assoc();
    $total_products = (int) $product_row["total"];

}

$user_result = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

if ($user_result) {

    $user_row = $user_result->fetch_assoc();
    $total_users = (int) $user_row["total"];

}

$stock_result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM products
     WHERE stock <= 5"
);

if ($stock_result) {

    $stock_row = $stock_result->fetch_assoc();
    $low_stock = (int) $stock_row["total"];

}

$recent_result = $conn->query(
    "SELECT name, category, price, stock, created_at
     FROM products
     ORDER BY created_at DESC
     LIMIT 5"
);

$page_title = "Dashboard | E-Commerce Management System";

include "includes/header.php";

?>

<section class="dashboard-section">

    <div class="container">

        <div class="dashboard-heading">

            <h1>Dashboard</h1>

            <p>
                Welcome back,
                <strong>
                    <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                </strong>.
            </p>

        </div>

        <div class="stats-grid">

            <div class="stat-card">

                <h3>Total Products</h3>

                <p class="stat-number">
                    <?php echo $total_products; ?>
                </p>

            </div>

            <div class="stat-card">

                <h3>Registered Users</h3>

                <p class="stat-number">
                    <?php echo $total_users; ?>
                </p>

            </div>

            <div class="stat-card">

                <h3>Low Stock Items</h3>

                <p class="stat-number">
                    <?php echo $low_stock; ?>
                </p>

            </div>

        </div>

        <div class="dashboard-actions">

            <h2>Quick Actions</h2>

            <a href="products.php" class="btn">
                View Products
            </a>

            <a href="add_product.php" class="btn secondary-btn">
                Add Product
            </a>

        </div>

        <div class="recent-section">

            <h2>Recent Products</h2>

            <?php if ($recent_result && $recent_result->num_rows > 0): ?>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Date Added</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($product = $recent_result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($product["name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($product["category"]); ?>
                                    </td>

                                    <td>
                                        $<?php echo number_format($product["price"], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo (int) $product["stock"]; ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo date(
                                            "M d, Y",
                                            strtotime($product["created_at"])
                                        );
                                        ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p>
                    No products have been added yet.
                </p>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php

include "includes/footer.php";

?>