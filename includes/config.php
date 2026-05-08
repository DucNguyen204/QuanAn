<?php
// config.php - Site configuration
define('SITE_NAME', 'Hương Việt');
define('SITE_TAGLINE', 'Ẩm Thực Hương Quê');
define('SITE_DESC', 'Trải nghiệm tinh hoa ẩm thực Việt Nam truyền thống – nơi mỗi món ăn là một câu chuyện về văn hóa và tâm huyết.');
define('SITE_PHONE', '0999 111 111');
define('SITE_EMAIL', 'thudaumot@huongviet.vn');
define('SITE_ADDRESS', 'Đại học Thủ Dầu Một, TP. Hồ Chí Minh');
define('SITE_HOURS', 'Thứ 2 - CN: 10:00 - 22:00');
define('BASE_URL', 'http://localhost/quanan/');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'quanan_huongviet');
define('DB_USER', 'root');
define('DB_PASS', '');

// ===== LOAD DỮ LIỆU TỪ DATABASE =====
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/MenuItem.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/BlogPost.php';

// Menu Items — load từ DB, format cho frontend
$menuModel = new MenuItem();
$catModel  = new Category();
$dbMenuItems = $menuModel->getAvailable();
$menuItems = [];
foreach ($dbMenuItems as $item) {
    $menuItems[] = [
        'id'         => $item['id'],
        'name'       => $item['name'],
        'category'   => $item['category'],
        'cat_label'  => $item['cat_label'],
        'desc'       => $item['description'],
        'price'      => number_format($item['price'], 0, '', '.'),
        'image'      => $item['image'],
        'badge'      => $item['badge'],
        'badge_text' => $item['badge_text'],
        'slug'       => $item['slug'],
    ];
}

// Categories — load từ DB cho filter
$categories = $catModel->getAll();

// Blog Posts — load từ DB
$blogModel = new BlogPost();
$dbPosts = $blogModel->getPublished(3);
$blogPosts = [];
foreach ($dbPosts as $post) {
    $blogPosts[] = [
        'title'   => $post['title'],
        'excerpt' => $post['excerpt'],
        'date'    => date('d/m/Y', strtotime($post['published_at'])),
        'views'   => $post['views'] >= 1000 ? round($post['views'] / 1000, 1) . 'k' : $post['views'],
        'image'   => $post['image'],
        'slug'    => $post['slug'],
    ];
}

// Testimonials — giữ hardcode (chưa có bảng reviews trong DB)
$testimonials = [
  [
    'name' => 'Nguyễn Minh Tuấn',
    'location' => 'TP. Hồ Chí Minh',
    'rating' => 5,
    'text' => 'Phở bò ở đây cực kỳ ngon! Nước dùng ngọt tự nhiên, thịt bò tươi. Không gian nhà hàng cũng rất ấm cúng và sạch sẽ.',
    'initial' => 'T',
  ],
  [
    'name' => 'Trần Thị Lan Anh',
    'location' => 'Hà Nội',
    'rating' => 5,
    'text' => 'Lần đầu đến thử và đã trở thành khách quen. Gỏi cuốn tươi, cơm tấm thơm ngon. Nhân viên phục vụ nhiệt tình!',
    'initial' => 'L',
  ],
  [
    'name' => 'Phạm Văn Đức',
    'location' => 'Đà Nẵng',
    'rating' => 5,
    'text' => 'Bún bò Huế đúng vị miền Trung, cay vừa phải, thơm lừng sả. Giá cả hợp lý, phần ăn đầy đặn. Rất hài lòng!',
    'initial' => 'Đ',
  ],
];
?>

