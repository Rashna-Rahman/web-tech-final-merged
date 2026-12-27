<?php
// Controller: Kitchen Staff Login
session_start();
require "config.php";
require "functions.php";
require "models/Kitchen.php";

// already logged in: go straight to the dashboard
if (isset($_SESSION["kitchen_id"])) {
    header("Location: kitchen-dashboard.php");
    exit;
}

$kitchenModel = new Kitchen($conn);
$errors = [];
$message = "";

// email saved by "Remember me" (cookie)
$email = $_COOKIE["kitchen_remember_email"] ?? "";

// message from the registration or forgot password page
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Email and password are required.";
    } else {
        $staff = $kitchenModel->login($email, $password);

        if ($staff == null) {
            $errors[] = "Incorrect email or password.";
        } else {
            // Remember me: keep the email for 30 days
            if (isset($_POST["remember"])) {
                setcookie("kitchen_remember_email", $email, time() + 30 * 24 * 60 * 60);
            } else {
                setcookie("kitchen_remember_email", "", time() - 3600);
            }

            $_SESSION["kitchen_id"]   = $staff["id"];
            $_SESSION["kitchen_name"] = $staff["full_name"];
            header("Location: kitchen-dashboard.php");
            exit;
        }
    }
}

require "views/kitchen-login.php";
?>
