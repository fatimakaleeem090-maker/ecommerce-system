<?php

include "auth.php";

if (
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    header("Location: dashboard.php");
    exit();
}

?>