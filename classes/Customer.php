<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Customer — Khách hàng (vãng lai, quen, VIP)
 */
class Customer {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByPhone($phone) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE phone=?");
        $stmt->execute([$phone]);
        return $stmt->fetch();
    }

    public function getByType($type) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE customer_type=? ORDER BY id DESC");
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO customers (full_name, phone, email, customer_type, notes) VALUES (?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['full_name'], $data['phone'], $data['email'] ?? null,
            $data['customer_type'] ?? 'vang_lai', $data['notes'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE customers SET full_name=?, phone=?, email=?, customer_type=?, notes=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['full_name'], $data['phone'], $data['email'],
            $data['customer_type'], $data['notes'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Tăng lượt ghé thăm */
    public function incrementVisit($id, $amount = 0) {
        $stmt = $this->db->prepare("UPDATE customers SET total_visits = total_visits + 1, total_spent = total_spent + ? WHERE id=?");
        return $stmt->execute([$amount, $id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }
}
