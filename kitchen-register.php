<?php
// Controller: Kitchen Staff Registration
session_start();
require "config.php";
require "functions.php";
require "models/Kitchen.php";

$kitchenModel = new Kitchen($conn);
$errors = [];
$message = "";
$fullName = $email = $phone = $employeeId = $shift = "";
$gender = "Male";
$agree = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName        = test_input($_POST["fullName"] ?? "");
    $email           = test_input($_POST["email"] ?? "");
    $phone           = test_input($_POST["phone"] ?? "");
    $gender          = test_input($_POST["gender"] ?? "");
    $employeeId      = test_input($_POST["employeeId"] ?? "");
    $shift           = test_input($_POST["shift"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $agree           = isset($_POST["agree"]);

    if ($fullName === "") {
        $errors[] = "Full name is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits and start with 01.";
    }
    if (!in_array($gender, ["Male", "Female", "Other"])) {
        $errors[] = "Invalid gender selection.";
    }
    if ($employeeId === "") {
        $errors[] = "Employee ID is required.";
    } elseif (strlen($employeeId) > 50) {
        $errors[] = "Employee ID is too long.";
    }
    if (!in_array($shift, ["morning", "evening"])) {
        $errors[] = "Please select a valid work shift.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Password and Confirm Password do not match.";
    }
    if (!$agree) {
        $errors[] = "You must agree to the terms and conditions.";
    }

    // email or employee ID already used
    if (count($errors) == 0 && $kitchenModel->exists($email, $employeeId)) {
        $errors[] = "Email or Employee ID already exists.";
    }

    if (count($errors) == 0) {
        $kitchenModel->register($fullName, $email, $phone, $gender, $employeeId, $shift, $password);
        $_SESSION["message"] = "Registration successful! You can now login.";
        header("Location: kitchen-login.php");
        exit;
    }
}

require "views/kitchen-register.php";
?>
