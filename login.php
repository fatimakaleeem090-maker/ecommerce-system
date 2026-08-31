<?php

session_start();

include "config/database.php";

$message = "";
$message_type = "";

$email = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful! You can now login.";
    $message_type = "success";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } else {

        $stmt = $conn->prepare(
           "SELECT id, name, email, password, role
           FROM users
           WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_role"] = $user["role"];

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Incorrect email or password.";
                $message_type = "error";
            }

        } else {

            $message = "Incorrect email or password.";
            $message_type = "error";
        }

        $stmt->close();
    }
}

$page_title = "Login | E-Commerce Management System";

include "includes/header.php";

?>

<section class="form-section">

    <div class="form-container">

        <h1>Welcome Back</h1>

        <p>
            Login to access your account and manage your products.
        </p>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >

            </div>

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <p class="form-link">

            Don't have an account?

            <a href="register.php">Create an account</a>

        </p>

    </div>

</section>

<?php

include "includes/footer.php";

?>