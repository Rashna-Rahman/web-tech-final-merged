<?php
session_start();
require "config.php";
require "functions.php";
require "models/Admin.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: admin-dashboard.php");
    exit;
}

$adminModel = new Admin($conn);
$errors = [];
$message = "";

$email = $_COOKIE["remember_email"] ?? "";

if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Please enter email and password.";
    } else {
        $admin = $adminModel->login($email, $password);

        if ($admin == null) {
            $errors[] = "Invalid email or password.";
        } else {
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, time() + 30 * 24 * 60 * 60);
            } else {
                setcookie("remember_email", "", time() - 3600);
            }

            session_regenerate_id(true);
            $_SESSION["admin_id"]   = $admin["id"];
            $_SESSION["admin_name"] = $admin["full_name"];
            header("Location: admin-dashboard.php");
            exit;
        }
    }
}

require "views/admin-login.php";
?>
