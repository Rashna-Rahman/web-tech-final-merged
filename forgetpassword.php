<?php
// Controller: Forgot Password (reset with email + phone)
session_start();
require "config.php";
require "functions.php";
require "models/User.php";

$userModel = new User($conn);
$errors = [];
$message = "";
$role = "customer";
$email = $phone = "";

// login page of each role
$loginPages = ["customer" => "customer-login.php",
               "admin"    => "admin-login.php",
               "kitchen"  => "kitchen-login.php"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role        = test_input($_POST["role"] ?? "");
    $email       = test_input($_POST["email"] ?? "");
    $phone       = test_input($_POST["phone"] ?? "");
    $newPassword = $_POST["newPassword"] ?? "";

    if (!array_key_exists($role, $loginPages)) {
        $errors[] = "Please select your role.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits and start with 01.";
    }
    if (strlen($newPassword) < 6) {
        $errors[] = "New password must be at least 6 characters.";
    }

    if (count($errors) == 0) {
        $user = $userModel->findForReset($role, $email, $phone);

        if ($user == null) {
            $errors[] = "No account found with this email and phone number.";
        } else {
            $userModel->updatePassword($user["id"], $newPassword);
            $_SESSION["message"] = "Password changed. Please login with your new password.";
            header("Location: " . $loginPages[$role]);
            exit;
        }
    }
}

require "views/forgetpassword.php";
?>
