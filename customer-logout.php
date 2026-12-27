<?php
// Controller: Customer Logout (forget the customer login and the cart)
session_start();
unset($_SESSION["customer_id"], $_SESSION["customer_name"], $_SESSION["cart"]);
header("Location: customer-login.php");
exit;
?>
