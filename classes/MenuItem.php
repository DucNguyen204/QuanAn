<?php
require_once __DIR__ . '/Database.php';

/**
 * Class MenuItem — Món ăn
 */
class MenuItem {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Lấy tất cả món (kèm tên danh mục) */
    public function getAll() {
        $sql = "SELECT m.*, c.name as cat_label, c.slug as category
                FROM menu_items m JOIN categories c ON m.category_id = c.id
                ORDER BY m.sort_order, m.id";
        return $this->db->query($sql)->fetchAll();
    }

    /** Lấy món đang bán */
    public function getAvailable() {
        $sql = "SELECT m.*, c.name as cat_label, c.slug as category
                FROM menu_items m JOIN categories c ON m.category_id = c.id
                WHERE m.is_available=1 AND c.is_active=1
                ORDER BY m.sort_order, m.id";
        return $this->db->query($sql)->fetchAll();
    }

    /** Lấy N món nổi bật (có badge) */
    public function getFeatured($limit = 4) {
        $sql = "SELECT m.*, c.name as cat_label, c.slug as category
                FROM menu_items m JOIN categories c ON m.category_id = c.id
                WHERE m.is_available=1 AND m.badge IS NOT NULL
                ORDER BY m.sort_order LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /** Lấy món theo danh mục */
    public function getByCategory($categoryId) {
        $sql = "SELECT m.*, c.name as cat_label, c.slug as category
                FROM menu_items m JOIN categories c ON m.category_id = c.id
                WHERE m.category_id=? AND m.is_available=1 ORDER BY m.sort_order";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT m.*, c.name as cat_label FROM menu_items m
                JOIN categories c ON m.category_id = c.id WHERE m.id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO menu_items (category_id, name, slug, description, price, image, badge, badge_text, is_available, sort_order)
                VALUES (?,?,?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['category_id'], $data['name'], $data['slug'],
            $data['description'] ?? null, $data['price'], $data['image'] ?? null,
            $data['badge'] ?? null, $data['badge_text'] ?? null,
            $data['is_available'] ?? 1, $data['sort_order'] ?? 0
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE menu_items SET category_id=?, name=?, slug=?, description=?, price=?,
                image=?, badge=?, badge_text=?, is_available=?, sort_order=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['slug'],
            $data['description'], $data['price'], $data['image'],
            $data['badge'], $data['badge_text'],
            $data['is_available'], $data['sort_order'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM menu_items WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
    }
}
