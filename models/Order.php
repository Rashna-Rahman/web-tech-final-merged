<?php
// Model: orders (tables: orders and order_items)
// Used by: admin (all orders, dashboard, Mark Delivered), customer (place order, My Orders),
//          profile (order numbers), kitchen (Pending -> Preparing -> Ready)
class Order {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    /* ---------- shared ---------- */

    // the foods inside one order
    public function items($orderId) {
        $stmt = $this->conn->prepare("SELECT food_name, qty FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /* ---------- customer ---------- */

    // new order, returns the new order id (Place Order)
    public function create($userId, $totalPrice, $note) {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (user_id, total_price, status, note, order_date, order_time)
             VALUES (?, ?, 'Pending', ?, CURDATE(), CURTIME())");
        $stmt->bind_param("ids", $userId, $totalPrice, $note);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    // one food line inside an order
    public function addItem($orderId, $foodId, $foodName, $price, $qty) {
        $stmt = $this->conn->prepare(
            "INSERT INTO order_items (order_id, food_id, food_name, price, qty) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdi", $orderId, $foodId, $foodName, $price, $qty);
        $stmt->execute();
    }

    // orders of one customer, newest first (My Orders)
    public function byCustomer($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // one order of this customer, or null (Order Success page)
    public function findForCustomer($id, $userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /* ---------- profile ---------- */

    // how many orders this customer made
    public function countByCustomer($userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM orders WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()["total"];
    }

    // how many of them are delivered
    public function countDeliveredByCustomer($userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM orders WHERE user_id = ? AND status = 'Delivered'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()["total"];
    }

    /* ---------- kitchen ---------- */

    // orders the kitchen still has to see (not delivered yet), oldest first
    public function kitchenOrders() {
        $sql = "SELECT orders.*, users.full_name
                FROM orders
                LEFT JOIN users ON users.id = orders.user_id
                WHERE orders.status != 'Delivered'
                ORDER BY orders.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Pending -> Preparing
    public function markPreparing($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Preparing' WHERE id = ? AND status = 'Pending'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    // Preparing -> Ready
    public function markReady($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Ready' WHERE id = ? AND status = 'Preparing'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    /* ---------- admin ---------- */

    // all orders, newest first, with the customer name
    public function all() {
        $sql = "SELECT orders.*, users.full_name
                FROM orders
                LEFT JOIN users ON users.id = orders.user_id
                ORDER BY orders.id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // the newest few orders (for the dashboard)
    public function recent($limit) {
        $stmt = $this->conn->prepare(
            "SELECT orders.*, users.full_name
             FROM orders
             LEFT JOIN users ON users.id = orders.user_id
             ORDER BY orders.id DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // dashboard numbers
    public function countToday() {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders WHERE order_date = CURDATE()");
        return $result->fetch_assoc()["total"];
    }

    public function countPending() {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'");
        return $result->fetch_assoc()["total"];
    }

    public function countDeliveredToday() {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS total FROM orders WHERE status = 'Delivered' AND order_date = CURDATE()");
        return $result->fetch_assoc()["total"];
    }

    // admin can only deliver an order that the kitchen marked Ready
    public function markDelivered($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Delivered' WHERE id = ? AND status = 'Ready'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
