<?php
require_once __DIR__ . '/Database.php';

/**
 * Class BlogPost — Tin tức / Bài viết
 */
class BlogPost {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT b.*, u.full_name as author FROM blog_posts b
                LEFT JOIN users u ON b.user_id = u.id ORDER BY b.published_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getPublished($limit = null) {
        $sql = "SELECT b.*, u.full_name as author FROM blog_posts b
                LEFT JOIN users u ON b.user_id = u.id
                WHERE b.is_published=1 ORDER BY b.published_at DESC";
        if ($limit) $sql .= " LIMIT " . intval($limit);
        return $this->db->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT b.*, u.full_name as author FROM blog_posts b LEFT JOIN users u ON b.user_id = u.id WHERE b.id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT b.*, u.full_name as author FROM blog_posts b LEFT JOIN users u ON b.user_id = u.id WHERE b.slug=?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO blog_posts (user_id, title, slug, excerpt, content, image, is_published, published_at) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['user_id'] ?? null, $data['title'], $data['slug'],
            $data['excerpt'] ?? null, $data['content'] ?? null,
            $data['image'] ?? null, $data['is_published'] ?? 1,
            $data['published_at'] ?? date('Y-m-d H:i:s')
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE blog_posts SET title=?, slug=?, excerpt=?, content=?, image=?, is_published=?, updated_at=NOW() WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['title'], $data['slug'], $data['excerpt'],
            $data['content'], $data['image'], $data['is_published'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM blog_posts WHERE id=?");
        return $stmt->execute([$id]);
    }

    /** Tăng lượt xem */
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE blog_posts SET views = views + 1 WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
    }
}
