<?php
session_start();
require "config.php";
require "functions.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit;
}

$adminName = $_SESSION["admin_name"];
?>
