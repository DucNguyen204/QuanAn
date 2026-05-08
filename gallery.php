<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Thư Viện Ảnh - ' . SITE_NAME;
$pageDesc = 'Khám phá không gian nhà hàng và các món ăn đặc sắc tại ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content fade-up">
      <h1 class="page-hero-title">Thư Viện Ảnh</h1>
      <p class="page-hero-desc">Khoảnh khắc đáng nhớ tại không gian ẩm thực <?= SITE_NAME ?></p>
      <div class="breadcrumb">
        <a href="index.php">Trang Chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thư Viện Ảnh</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== GALLERY ===== -->
<section class="gallery-section section-padding">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Hình Ảnh</span>
      <h2 class="section-title">Không Gian & <span>Món Ăn</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-camera"></i></div>
        <div class="divider-line right"></div>
      </div>
      <p class="section-desc center">
        Hãy cùng khám phá không gian ấm cúng và những món ăn tuyệt vời tại <?= SITE_NAME ?> qua những hình ảnh đẹp nhất.
      </p>
    </div>

    <!-- Gallery Filter -->
    <div class="menu-filter fade-up" style="margin-top: 40px;">
      <button class="filter-btn active" data-filter="all">Tất Cả</button>
      <button class="filter-btn" data-filter="food">Món Ăn</button>
      <button class="filter-btn" data-filter="space">Không Gian</button>
    </div>

    <div class="gallery-grid" style="margin-top: 44px;">
      <?php
      $galleryImages = [
        ['dish_pho.png', 'Phở Bò Đặc Biệt', 'food'],
        ['restaurant_interior.png', 'Không Gian Nhà Hàng', 'space'],
        ['dish_bun_bo.png', 'Bún Bò Huế', 'food'],
        ['dish_banh_mi.png', 'Bánh Mì Đặc Biệt', 'food'],
        ['dish_com_tam.png', 'Cơm Tấm Sườn', 'food'],
        ['dish_goi_cuon.png', 'Gỏi Cuốn Tươi', 'food'],
      ];
      foreach ($galleryImages as $img): ?>
      <div class="gallery-item fade-up" data-category="<?= $img[2] ?>">
        <img src="assets/images/<?= $img[0] ?>" alt="<?= $img[1] ?>" loading="lazy">
        <div class="gallery-overlay">
          <span class="gallery-overlay-title"><?= $img[1] ?></span>
          <i class="fas fa-search-plus"></i>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
