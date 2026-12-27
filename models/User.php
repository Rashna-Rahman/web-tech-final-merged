<?php
// Model: any account of any role (table: users) - used by Forgot Password
class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // the account with this email, phone and role, or null
    public function findForReset($role, $email, $phone) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE role = ? AND email = ? AND phone = ?");
        $stmt->bind_param("sss", $role, $email, $phone);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // save the new password (as a hash)
    public function updatePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $id);
        $stmt->execute();
    }
}
?>
