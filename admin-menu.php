<?php
require "check-admin.php";
require "models/Food.php";

$foodModel = new Food($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $foodModel->delete((int) $_POST["delete_id"]);
    $_SESSION["message"] = "Food item deleted.";
    header("Location: admin-menu.php");   // Post / Redirect / Get
    exit;
}

$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$foods  = $foodModel->all();
$active = "menu";
require "views/admin-menu.php";
?>
