<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Order — Đơn hàng / Phiếu gọi món
 */
class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT o.*, t.table_number, c.full_name as customer_name, u.full_name as staff_name
                FROM orders o
                LEFT JOIN tables t ON o.table_id = t.id
                LEFT JOIN customers c ON o.customer_id = c.id
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT o.*, t.table_number, c.full_name as customer_name
                FROM orders o
                LEFT JOIN tables t ON o.table_id = t.id
                LEFT JOIN customers c ON o.customer_id = c.id WHERE o.id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Lấy chi tiết món trong đơn */
    public function getItems($orderId) {
        $sql = "SELECT oi.*, m.name as menu_name, m.image
                FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id
                WHERE oi.order_id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    /** Tạo mã đơn hàng tự động */
    private function generateCode() {
        return 'HD' . date('ymd') . strtoupper(substr(uniqid(), -4));
    }

    public function create($data) {
        $sql = "INSERT INTO orders (table_id, customer_id, user_id, order_code, note)
                VALUES (?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['table_id'] ?? null, $data['customer_id'] ?? null,
            $data['user_id'] ?? null, $this->generateCode(), $data['note'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    /** Thêm món vào đơn */
    public function addItem($orderId, $menuItemId, $quantity, $unitPrice) {
        $sql = "INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price)
                VALUES (?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId, $menuItemId, $quantity, $unitPrice, $quantity * $unitPrice]);
        $this->recalculate($orderId);
        return $this->db->lastInsertId();
    }

    /** Tính lại tổng tiền đơn */
    public function recalculate($orderId) {
        $subtotal = $this->db->prepare("SELECT COALESCE(SUM(total_price),0) FROM order_items WHERE order_id=?");
        $subtotal->execute([$orderId]);
        $sub = $subtotal->fetchColumn();

        $order = $this->getById($orderId);
        $total = $sub - ($order['discount'] ?? 0);

        $stmt = $this->db->prepare("UPDATE orders SET subtotal=?, total=?, updated_at=NOW() WHERE id=?");
        return $stmt->execute([$sub, $total, $orderId]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status=?, updated_at=NOW() WHERE id=?");
        return $stmt->execute([$status, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Doanh thu hôm nay */
    public function todayRevenue() {
        return $this->db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created_at) = CURDATE() AND status='da_thanh_toan'")->fetchColumn();
    }

    /** Doanh thu theo khoảng thời gian */
    public function revenueByRange($from, $to) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created_at) BETWEEN ? AND ? AND status='da_thanh_toan'");
        $stmt->execute([$from, $to]);
        return $stmt->fetchColumn();
    }

    public function countToday() {
        return $this->db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
    }
}
