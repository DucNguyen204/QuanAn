<?php
/**
 * Class Database
 * Kết nối cơ sở dữ liệu MySQL bằng PDO (Singleton Pattern)
 */
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("Lỗi kết nối CSDL: " . $e->getMessage());
        }
    }

    /** Lấy instance duy nhất */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Lấy đối tượng PDO */
    public function getConnection() {
        return $this->conn;
    }

    // Không cho phép clone hoặc unserialize
    private function __clone() {}
    public function __wakeup() {}
}
