<?php

include "includes/auth.php";
include "config/database.php";

$message = "";
$message_type = "";

$product_id = isset($_GET["product_id"])
    ? (int) $_GET["product_id"]
    : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT id, name FROM products WHERE id = ?"
);

$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: products.php");
    exit();
}

$product = $result->fetch_assoc();

$stmt->close();


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_FILES["product_image"])) {

        $message = "Please select an image.";
        $message_type = "error";

    } else {

        $image = $_FILES["product_image"];

        $allowed_types = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if ($image["error"] != 0) {

            $message = "There was a problem uploading the image.";
            $message_type = "error";

        } elseif (!in_array($image["type"], $allowed_types)) {

            $message = "Only JPG, PNG and WEBP images are allowed.";
            $message_type = "error";

        } elseif ($image["size"] > 5 * 1024 * 1024) {

            $message = "Image must be smaller than 5 MB.";
            $message_type = "error";

        } else {

            $extension = pathinfo(
                $image["name"],
                PATHINFO_EXTENSION
            );

            $new_name = uniqid("product_") . "." . $extension;

            $destination = "uploads/" . $new_name;

            if (move_uploaded_file(
                $image["tmp_name"],
                $destination
            )) {

                $message = "Image uploaded successfully.";
                $message_type = "success";

            } else {

                $message = "Image upload failed.";
                $message_type = "error";
            }
        }
    }
}

$page_title = "Upload Product Image";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <h1>Upload Product Image</h1>

        <p>
            Product:
            <strong>
                <?php echo htmlspecialchars($product["name"]); ?>
            </strong>
        </p>

        <?php if ($message != ""): ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label for="product_image">
                    Select Image
                </label>

                <input
                    type="file"
                    id="product_image"
                    name="product_image"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <small>
                    JPG, PNG or WEBP. Maximum 5 MB.
                </small>

            </div>

            <button type="submit" class="btn">
                Upload Image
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