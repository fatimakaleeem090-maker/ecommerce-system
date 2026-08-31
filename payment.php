<?php

include "includes/auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $amount = trim($_POST["amount"] ?? "");

    if ($name == "" || $email == "" || $amount == "") {

        $message = "Please fill in all the required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (!is_numeric($amount) || $amount <= 0) {

        $message = "Please enter a valid payment amount.";

    } else {

        header(
            "Location: payment_success.php?amount=" .
            urlencode($amount)
        );

        exit();
    }
}

$page_title = "Mock Payment";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <h1>Mock Payment</h1>

        <p>
            This is a demo payment page. No real payment will be processed.
        </p>

        <?php if ($message != ""): ?>

            <div class="message error">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="form-group">

                <label for="name">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($_SESSION["user_name"]); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($_SESSION["user_email"]); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="amount">
                    Amount
                </label>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="1"
                    step="0.01"
                    placeholder="Enter amount"
                    required
                >

            </div>

            <button type="submit" class="btn">
                Pay Now
            </button>

            <a href="dashboard.php" class="cancel-link">
                Cancel
            </a>

        </form>

    </div>

</section>

<?php

include "includes/footer.php";

?>