<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Inventory — Kho nguyên liệu
 */
class Inventory {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM inventory ORDER BY category, name")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM inventory WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Lấy nguyên liệu sắp hết (dưới mức tối thiểu) */
    public function getLowStock() {
        return $this->db->query("SELECT * FROM inventory WHERE quantity <= min_quantity ORDER BY quantity")->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO inventory (name, unit, quantity, min_quantity, unit_price, category) VALUES (?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['name'], $data['unit'], $data['quantity'] ?? 0,
            $data['min_quantity'] ?? 0, $data['unit_price'] ?? 0, $data['category'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE inventory SET name=?, unit=?, quantity=?, min_quantity=?, unit_price=?, category=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['name'], $data['unit'], $data['quantity'],
            $data['min_quantity'], $data['unit_price'], $data['category'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM inventory WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Nhập kho */
    public function import($data) {
        // Tạo phiếu nhập
        $sql = "INSERT INTO inventory_imports (inventory_id, user_id, quantity, unit_price, total_price, supplier, note, import_date)
                VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $total = $data['quantity'] * $data['unit_price'];
        $stmt->execute([
            $data['inventory_id'], $data['user_id'] ?? null,
            $data['quantity'], $data['unit_price'], $total,
            $data['supplier'] ?? null, $data['note'] ?? null, $data['import_date']
        ]);

        // Cập nhật tồn kho
        $update = $this->db->prepare("UPDATE inventory SET quantity = quantity + ?, updated_at=NOW() WHERE id=?");
        $update->execute([$data['quantity'], $data['inventory_id']]);

        return $this->db->lastInsertId();
    }

    /** Lịch sử nhập kho */
    public function getImportHistory($inventoryId = null) {
        $sql = "SELECT ii.*, i.name as item_name, i.unit, u.full_name as imported_by
                FROM inventory_imports ii
                JOIN inventory i ON ii.inventory_id = i.id
                LEFT JOIN users u ON ii.user_id = u.id";
        if ($inventoryId) {
            $sql .= " WHERE ii.inventory_id = ?";
            $stmt = $this->db->prepare($sql . " ORDER BY ii.import_date DESC");
            $stmt->execute([$inventoryId]);
        } else {
            $stmt = $this->db->query($sql . " ORDER BY ii.import_date DESC");
        }
        return $stmt->fetchAll();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM inventory")->fetchColumn();
    }
}
