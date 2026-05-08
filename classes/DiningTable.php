<?php
require_once __DIR__ . '/Database.php';

/**
 * Class DiningTable — Bàn ăn
 */
class DiningTable {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM tables ORDER BY table_number")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tables WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAvailable() {
        return $this->db->query("SELECT * FROM tables WHERE status='trong' ORDER BY table_number")->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO tables (table_number, capacity, location) VALUES (?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['table_number'], $data['capacity'], $data['location'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE tables SET table_number=?, capacity=?, location=?, status=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['table_number'], $data['capacity'], $data['location'], $data['status'], $id]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE tables SET status=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tables WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM tables")->fetchColumn();
    }
}
