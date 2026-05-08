<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Reservation — Đặt bàn
 */
class Reservation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT r.*, t.table_number, c.full_name as customer_name_ref
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                LEFT JOIN customers c ON r.customer_id = c.id
                ORDER BY r.reservation_date DESC, r.reservation_time DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT r.*, t.table_number FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id WHERE r.id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getToday() {
        $sql = "SELECT r.*, t.table_number FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.reservation_date = CURDATE()
                ORDER BY r.reservation_time";
        return $this->db->query($sql)->fetchAll();
    }

    public function getByStatus($status) {
        $sql = "SELECT r.*, t.table_number FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id WHERE r.status=?
                ORDER BY r.reservation_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO reservations (customer_id, table_id, guest_name, guest_phone, guest_count, reservation_date, reservation_time, note)
                VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['customer_id'] ?? null, $data['table_id'] ?? null,
            $data['guest_name'], $data['guest_phone'], $data['guest_count'],
            $data['reservation_date'], $data['reservation_time'], $data['note'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function updateStatus($id, $status, $confirmedBy = null) {
        $sql = "UPDATE reservations SET status=?, confirmed_by=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $confirmedBy, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM reservations WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function countToday() {
        return $this->db->query("SELECT COUNT(*) FROM reservations WHERE reservation_date = CURDATE()")->fetchColumn();
    }

    public function countPending() {
        return $this->db->query("SELECT COUNT(*) FROM reservations WHERE status='cho_xac_nhan'")->fetchColumn();
    }
}
