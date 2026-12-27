<?php
// Model: kitchen staff accounts (table: users, role = 'kitchen')
class Kitchen {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // true if this email or employee ID is already used
    public function exists($email, $employeeId) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ? OR employee_id = ?");
        $stmt->bind_param("ss", $email, $employeeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // save a new kitchen staff (password is saved as a hash)
    public function register($fullName, $email, $phone, $gender, $employeeId, $shift, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "kitchen";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (full_name, email, phone, gender, employee_id, work_shift, password, role)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $fullName, $email, $phone, $gender, $employeeId, $shift, $hash, $role);
        $stmt->execute();
    }

    // returns the staff row if email and password are right, otherwise null
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'kitchen'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $staff = $stmt->get_result()->fetch_assoc();

        if ($staff && password_verify($password, $staff["password"])) {
            return $staff;
        }
        return null;
    }
}
?>
