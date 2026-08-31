<?php

include "includes/auth.php";
include "config/database.php";

$message = "";
$message_type = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {

    header("Location: products.php");
    exit();

}

$stmt = $conn->prepare(
    "SELECT id, name, category, price, stock, description
     FROM products
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    $stmt->close();

    header("Location: products.php");
    exit();

}

$product = $result->fetch_assoc();

$stmt->close();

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

        $update = $conn->prepare(
            "UPDATE products
             SET name = ?, category = ?, price = ?, stock = ?, description = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssdisi",
            $name,
            $category,
            $price,
            $stock,
            $description,
            $id
        );

        if ($update->execute()) {

            header("Location: products.php");
            exit();

        } else {

            $message = "Unable to update the product. Please try again.";
            $message_type = "error";
        }

        $update->close();

        $product["name"] = $name;
        $product["category"] = $category;
        $product["price"] = $price;
        $product["stock"] = $stock;
        $product["description"] = $description;
    }
}

$page_title = "Edit Product | E-Commerce Management System";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <h1>Edit Product</h1>

        <p>
            Update the product information below.
        </p>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="form-group">

                <label for="name">Product Name *</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($product["name"]); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="category">Category *</label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    value="<?php echo htmlspecialchars($product["category"]); ?>"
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
                    value="<?php echo htmlspecialchars($product["price"]); ?>"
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
                    value="<?php echo htmlspecialchars($product["stock"]); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                ><?php echo htmlspecialchars($product["description"]); ?></textarea>

            </div>

            <button type="submit" class="btn">
                Save Changes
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