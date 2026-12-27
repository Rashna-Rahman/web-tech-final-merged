<?php
// Controller: Kitchen Staff Logout
session_start();
unset($_SESSION["kitchen_id"], $_SESSION["kitchen_name"]);
header("Location: kitchen-login.php");
exit;
?>
