
<?php
header("Content-Type: application/json");

require_once "check-customer.php";
require_once "models/Food.php";

// Get search keyword
$keyword = isset($_GET["keyword"])
    ? trim($_GET["keyword"])
    : "";

// Get selected category
$category = isset($_GET["category"])
    ? trim($_GET["category"])
    : "All";

// Create Food model object
$foodModel = new Food($conn);

// Search available food items
$foods = $foodModel->searchAvailable($keyword, $category);

// Return JSON response
echo json_encode($foods);
?>
