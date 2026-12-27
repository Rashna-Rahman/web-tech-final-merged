<?php
// Every kitchen page starts with: require "check-kitchen.php";
session_start();
require "config.php";
require "functions.php";

// not logged in as kitchen staff: go to the login page
if (!isset($_SESSION["kitchen_id"])) {
    header("Location: kitchen-login.php");
    exit;
}

// name shown in the navbar
$staffName = $_SESSION["kitchen_name"];
?>
