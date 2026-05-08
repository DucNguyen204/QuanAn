<?php
require_once __DIR__ . '/Database.php';

/**
 * Class User — Quản lý người dùng
 */
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Lấy tất cả users */
    public function getAll() {
        $sql = "SELECT u.*, r.name as role_name, r.description as role_desc
                FROM users u JOIN roles r ON u.role_id = r.id
                ORDER BY u.id";
        return $this->db->query($sql)->fetchAll();
    }

    /** Lấy user theo ID */
    public function getById($id) {
        $sql = "SELECT u.*, r.name as role_name FROM users u
                JOIN roles r ON u.role_id = r.id WHERE u.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Lấy user theo username (để đăng nhập) */
    public function getByUsername($username) {
        $sql = "SELECT u.*, r.name as role_name FROM users u
                JOIN roles r ON u.role_id = r.id WHERE u.username = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /** Thêm user mới */
    public function create($data) {
        $sql = "INSERT INTO users (role_id, username, password, full_name, email, phone)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['role_id'], $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'], $data['email'] ?? null, $data['phone'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    /** Cập nhật user */
    public function update($id, $data) {
        $sql = "UPDATE users SET role_id=?, full_name=?, email=?, phone=?, is_active=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['role_id'], $data['full_name'],
            $data['email'], $data['phone'], $data['is_active'], $id
        ]);
    }

    /** Đổi mật khẩu */
    public function changePassword($id, $newPassword) {
        $stmt = $this->db->prepare("UPDATE users SET password=? WHERE id=?");
        return $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    }

    /** Xóa user */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Cập nhật thời gian đăng nhập */
    public function updateLastLogin($id) {
        $stmt = $this->db->prepare("UPDATE users SET last_login=NOW() WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Đếm tổng users */
    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}
