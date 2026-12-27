<?php
// Controller: My Profile (customer)
require "check-customer.php";
require "models/Customer.php";
require "models/Order.php";

$customerModel = new Customer($conn);
$orderModel    = new Order($conn);

$customer = $customerModel->find($customerId);
if ($customer == null) {
    header("Location: customer-logout.php");
    exit;
}

$errors = [];
$message = "";
$fullName = $customer["full_name"];
$phone    = $customer["phone"];
$address  = $customer["address"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = test_input($_POST["fullName"] ?? "");
    $phone    = test_input($_POST["phone"] ?? "");
    $address  = test_input($_POST["address"] ?? "");

    if ($fullName === "" || $address === "") {
        $errors[] = "Name and address cannot be empty.";
    }
    if ($fullName !== "" && !preg_match("/^[a-zA-Z ]+$/", $fullName)) {
        $errors[] = "Name can have only letters and spaces.";
    }
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits and start with 01.";
    }

    if (count($errors) == 0) {
        $customerModel->update($customerId, $fullName, $phone, $address);
        $_SESSION["customer_name"] = $fullName;   // navbar shows the new name
        $_SESSION["message"] = "Profile updated successfully.";
        header("Location: profile.php");
        exit;
    }
}

if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$customerName    = $_SESSION["customer_name"];
$email           = $customer["email"];
$totalOrders     = $orderModel->countByCustomer($customerId);
$deliveredOrders = $orderModel->countDeliveredByCustomer($customerId);

require "views/profile.php";
?>
