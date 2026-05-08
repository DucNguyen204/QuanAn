<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Role — Vai trò người dùng
 */
class Role {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM roles ORDER BY id")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByName($name) {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE name=?");
        $stmt->execute([$name]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO roles (name, description) VALUES (?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['name'], $data['description'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE roles SET name=?, description=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['name'], $data['description'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM roles WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    }
}
