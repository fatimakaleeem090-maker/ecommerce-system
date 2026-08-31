<?php

include "includes/auth.php";
include "config/database.php";

$message = "";
$message_type = "";

$name = "";
$category = "";
$price = "";
$stock = "";
$description = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $stock = trim($_POST["stock"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || $category === "" || $price === "" || $stock === "") {

        $message = "Please fill in all required fields.";
        $message_type = "error";

    } elseif (!is_numeric($price) || $price < 0) {

        $message = "Please enter a valid price.";
        $message_type = "error";

    } elseif (
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        (int) $stock < 0
    ) {

        $message = "Please enter a valid stock quantity.";
        $message_type = "error";

    } else {

        $price = (float) $price;
        $stock = (int) $stock;

        $stmt = $conn->prepare(
            "INSERT INTO products
            (name, category, price, stock, description)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssdis",
            $name,
            $category,
            $price,
            $stock,
            $description
        );

        if ($stmt->execute()) {

            header("Location: products.php");
            exit();

        } else {

            $message = "Unable to add the product. Please try again.";
            $message_type = "error";
        }

        $stmt->close();
    }
}

$page_title = "Add Product | E-Commerce Management System";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <h1>Add New Product</h1>

        <p>
            Enter the details of the product below.
        </p>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="add_product.php">

            <div class="form-group">

                <label for="name">Product Name *</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="category">Category *</label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    value="<?php echo htmlspecialchars($category); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="price">Price *</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0"
                    step="0.01"
                    value="<?php echo htmlspecialchars($price); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="stock">Stock Quantity *</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="<?php echo htmlspecialchars($stock); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                ><?php echo htmlspecialchars($description); ?></textarea>

            </div>

            <button type="submit" class="btn">
                Add Product
            </button>

            <a href="products.php" class="cancel-link">
                Cancel
            </a>

        </form>

    </div>

</section>

<?php

include "includes/footer.php";

?>