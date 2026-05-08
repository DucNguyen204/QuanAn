<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Thực Đơn - ' . SITE_NAME;
$pageDesc = 'Khám phá thực đơn phong phú với hơn 50 món ăn Việt Nam truyền thống tại ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
$activeCategory = isset($_GET['cat']) ? $_GET['cat'] : 'all';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content fade-up">
      <h1 class="page-hero-title">Thực Đơn</h1>
      <p class="page-hero-desc">Hơn 50 món ăn truyền thống Việt Nam được chế biến từ nguyên liệu tươi sạch mỗi ngày</p>
      <div class="breadcrumb">
        <a href="index.php">Trang Chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thực Đơn</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== MENU FULL ===== -->
<section class="menu-section section-padding">
  <div class="container">
    <!-- Filter -->
    <div class="menu-filter fade-up">
      <button class="filter-btn <?= $activeCategory === 'all' ? 'active' : '' ?>" data-filter="all">Tất Cả</button>
      <?php foreach ($categories as $cat): ?>
      <button class="filter-btn <?= $activeCategory === $cat['slug'] ? 'active' : '' ?>" data-filter="<?= $cat['slug'] ?>"><?= $cat['name'] ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Menu Grid -->
    <div class="menu-grid" style="margin-top: 44px;">
      <?php foreach ($menuItems as $item): ?>
      <div class="menu-card fade-up" data-category="<?= $item['category'] ?>">
        <div class="menu-card-img">
          <img src="assets/images/<?= $item['image'] ?>" alt="<?= $item['name'] ?>" loading="lazy">
          <?php if ($item['badge']): ?>
          <span class="menu-card-badge badge-<?= $item['badge'] ?>"><?= $item['badge_text'] ?></span>
          <?php endif; ?>
          <div class="menu-card-fav"><i class="far fa-heart"></i></div>
        </div>
        <div class="menu-card-body">
          <div class="menu-card-cat"><?= $item['cat_label'] ?></div>
          <h3 class="menu-card-title"><?= $item['name'] ?></h3>
          <p class="menu-card-desc"><?= $item['desc'] ?></p>
          <div class="menu-card-footer">
            <div class="menu-card-price">
              <?= $item['price'] ?>đ
              <small>/ phần</small>
            </div>
            <button class="menu-card-order" title="Thêm vào giỏ">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<div class="offer-banner">
  <div class="container">
    <div class="offer-inner">
      <div class="offer-text fade-up">
        <h2>🍜 Đặt Bàn Ngay Hôm Nay!</h2>
        <p>Liên hệ đặt bàn trước để có trải nghiệm tốt nhất tại <?= SITE_NAME ?>.</p>
        <a href="contact.php" class="btn btn-gold" style="margin-top: 20px; color: var(--dark);">
          <i class="fas fa-calendar-check"></i> Đặt Bàn Ngay
        </a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
