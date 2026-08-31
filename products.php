<?php

include "includes/auth.php";
include "config/database.php";

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");
$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$per_page = 5;

$offset = ($page - 1) * $per_page;

$sql = "SELECT id, name, category, price, stock, description, created_at
        FROM products
        WHERE 1=1";

$params = [];
$types = "";

if ($search !== "") {

    $sql .= " AND (name LIKE ? OR description LIKE ?)";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "ss";
}

if ($category !== "") {

    $sql .= " AND category = ?";

    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);

$params[] = $per_page;
$params[] = $offset;

$types .= "ii";

$stmt->bind_param($types, ...$params);

$stmt->execute();

$products = $stmt->get_result();

$category_result = $conn->query(
    "SELECT DISTINCT category
     FROM products
     ORDER BY category"
);

$page_title = "Products | E-Commerce Management System";

include "includes/header.php";

?>

<section class="products-section">

    <div class="container">

        <div class="page-heading">

            <div>

                <h1>Products</h1>

                <p>
                    View and manage the products in your store.
                </p>

            </div>

            <a href="add_product.php" class="btn">
                + Add Product
            </a>

        </div>

        <div class="filter-box">

            <form method="GET" action="products.php">

                <div class="form-group">

                    <label for="search">Search Products</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Search by name or description"
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>

                <div class="form-group">

                    <label for="category">Category</label>

                    <select id="category" name="category">

                        <option value="">All Categories</option>

                        <?php if ($category_result): ?>

                            <?php while ($cat = $category_result->fetch_assoc()): ?>

                                <option
                                    value="<?php echo htmlspecialchars($cat["category"]); ?>"
                                    <?php echo ($category === $cat["category"]) ? "selected" : ""; ?>
                                >
                                    <?php echo htmlspecialchars($cat["category"]); ?>
                                </option>

                            <?php endwhile; ?>

                        <?php endif; ?>

                    </select>

                </div>

                <button type="submit" class="btn">
                    Search
                </button>

                <a href="products.php" class="clear-link">
                    Clear
                </a>

            </form>

        </div>

        <?php if ($products->num_rows > 0): ?>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($product = $products->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($product["name"]); ?>
                                    </strong>

                                    <?php if (!empty($product["description"])): ?>

                                        <br>

                                        <small>
                                            <?php
                                            echo htmlspecialchars(
                                                $product["description"]
                                            );
                                            ?>
                                        </small>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product["category"]); ?>
                                </td>

                                <td>
                                    $<?php echo number_format($product["price"], 2); ?>
                                </td>

                                <td>

                                    <?php echo (int) $product["stock"]; ?>

                                    <?php if ((int) $product["stock"] <= 5): ?>

                                        <span class="low-stock">
                                            Low Stock
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td 
                                <td class="action-links">

    <a
        href="edit_product.php?id=<?php echo (int) $product["id"]; ?>"
    >
        Edit
    </a>

    <a
        href="upload_image.php?product_id=<?php echo (int) $product["id"]; ?>"
    >
        Upload Image
    </a>

    <a
        href="delete_product.php?id=<?php echo (int) $product["id"]; ?>"
    >
        Delete
    </a>

    </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <h3>No products found</h3>

                <p>
                    Try another search or add your first product.
                </p>

                <a href="add_product.php" class="btn">
                    Add Product
                </a>

            </div>

        <?php endif; ?>
    
    <?php

$count_sql = "SELECT COUNT(*) AS total
              FROM products
              WHERE 1=1";

$count_params = [];
$count_types = "";

if ($search !== "") {

    $count_sql .= " AND (name LIKE ? OR description LIKE ?)";

    $search_value = "%" . $search . "%";

    $count_params[] = $search_value;
    $count_params[] = $search_value;

    $count_types .= "ss";
}

if ($category !== "") {

    $count_sql .= " AND category = ?";

    $count_params[] = $category;
    $count_types .= "s";
}

$count_stmt = $conn->prepare($count_sql);

if (!empty($count_params)) {
    $count_stmt->bind_param($count_types, ...$count_params);
}

$count_stmt->execute();

$count_result = $count_stmt->get_result();
$total_products = $count_result->fetch_assoc()["total"];

$total_pages = ceil($total_products / $per_page);

$count_stmt->close();

?>

<?php if ($total_pages > 1): ?>

    <div class="pagination">

        <?php if ($page > 1): ?>

            <a
                href="?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $page - 1; ?>"
            >
                Previous
            </a>

        <?php endif; ?>


        <?php for ($i = 1; $i <= $total_pages; $i++): ?>

            <a
                href="?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $i; ?>"
                class="<?php echo ($i == $page) ? 'active' : ''; ?>"
            >
                <?php echo $i; ?>
            </a>

        <?php endfor; ?>


        <?php if ($page < $total_pages): ?>

            <a
                href="?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $page + 1; ?>"
            >
                Next
            </a>

        <?php endif; ?>

    </div>

<?php endif; ?>

    </div>

</section>

<?php

$stmt->close();

include "includes/footer.php";

?>