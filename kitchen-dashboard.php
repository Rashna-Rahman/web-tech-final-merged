<?php
// Controller: Kitchen Dashboard (Today's Orders)
require "check-kitchen.php";
require "models/Order.php";

$orderModel = new Order($conn);

// "Start Preparing" sends start_id, "Mark Ready" sends ready_id
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["start_id"])) {
        $orderModel->markPreparing((int) $_POST["start_id"]);
        $_SESSION["message"] = "Order is now Preparing.";
    }
    if (isset($_POST["ready_id"])) {
        $orderModel->markReady((int) $_POST["ready_id"]);
        $_SESSION["message"] = "Order is Ready for delivery.";
    }
    header("Location: kitchen-dashboard.php");   // Post / Redirect / Get
    exit;
}

$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// orders that are not delivered yet, each with its food items
$orders = $orderModel->kitchenOrders();
for ($i = 0; $i < count($orders); $i++) {
    $orders[$i]["items"] = $orderModel->items($orders[$i]["id"]);
}

// count each status for the three boxes
$pendingCount = 0;
$preparingCount = 0;
$readyCount = 0;
foreach ($orders as $order) {
    if ($order["status"] == "Pending") {
        $pendingCount++;
    } elseif ($order["status"] == "Preparing") {
        $preparingCount++;
    } elseif ($order["status"] == "Ready") {
        $readyCount++;
    }
}

$avatarLetter = strtoupper(substr($staffName, 0, 1));
require "views/kitchen-dashboard.php";
?>
