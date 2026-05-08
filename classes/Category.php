<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Category — Nhóm món ăn
 */
class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll();
    }

    public function getActive() {
        return $this->db->query("SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug=?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO categories (name, slug, icon, description, sort_order, is_active) VALUES (?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['name'], $data['slug'], $data['icon'] ?? null,
            $data['description'] ?? null, $data['sort_order'] ?? 0, $data['is_active'] ?? 1]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE categories SET name=?, slug=?, icon=?, description=?, sort_order=?, is_active=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['name'], $data['slug'], $data['icon'],
            $data['description'], $data['sort_order'], $data['is_active'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
