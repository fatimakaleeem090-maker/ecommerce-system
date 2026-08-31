<?php

include "includes/auth.php";
include "email_notification.php";

$amount = $_GET["amount"] ?? "0";

$email_sent = sendNotificationEmail(
    $_SESSION["user_email"],
    "Payment Successful - E-Commerce System",
    "Hello " . $_SESSION["user_name"] . ",\n\n" .
    "Your mock payment of $" . $amount . " was completed successfully.\n\n" .
    "Thank you for using our E-Commerce Management System."
);

$page_title = "Payment Successful";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <div class="message success">
            Payment completed successfully!
        </div>

        <h1>Thank You!</h1>

        <p>
            Your demo payment of
            <strong>
                $<?php echo htmlspecialchars($amount); ?>
            </strong>
            has been processed successfully.
        </p>

        <p>
            This was a mock payment. No real money was charged.
        </p>

        <br>

        <a href="dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

</section>

<?php

include "includes/footer.php";

?>