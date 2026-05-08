<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Tin Tức & Ẩm Thực - ' . SITE_NAME;
$pageDesc = 'Cập nhật tin tức mới nhất, công thức nấu ăn và câu chuyện ẩm thực tại ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content fade-up">
      <h1 class="page-hero-title">Tin Tức & Ẩm Thực</h1>
      <p class="page-hero-desc">Cập nhật những câu chuyện, công thức và tin tức mới nhất từ bếp Hương Việt</p>
      <div class="breadcrumb">
        <a href="index.php">Trang Chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Tin Tức</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== BLOG LIST ===== -->
<section class="blog-section section-padding">
  <div class="container">
    <div class="blog-grid">
      <?php foreach ($blogPosts as $post): ?>
      <article class="blog-card fade-up">
        <div class="blog-card-img">
          <img src="assets/images/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" loading="lazy">
        </div>
        <div class="blog-card-body">
          <div class="blog-meta">
            <span><i class="far fa-calendar"></i> <?= $post['date'] ?></span>
            <span><i class="far fa-eye"></i> <?= $post['views'] ?> lượt xem</span>
          </div>
          <h3 class="blog-title">
            <a href="blog.php?slug=<?= $post['slug'] ?>"><?= $post['title'] ?></a>
          </h3>
          <p class="blog-excerpt"><?= $post['excerpt'] ?></p>
          <a href="blog.php?slug=<?= $post['slug'] ?>" class="blog-readmore">
            Đọc tiếp <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Additional blog posts for a fuller page -->
    <div class="blog-grid" style="margin-top: 40px;">
      <?php
      $morePosts = [
        [
          'title' => 'Khám Phá Ẩm Thực Miền Trung – Vị Cay Đậm Đà',
          'excerpt' => 'Ẩm thực miền Trung nổi tiếng với vị cay nồng, đậm đà. Cùng tìm hiểu những món ăn đặc trưng nhất của vùng đất này.',
          'date' => '10/04/2026',
          'views' => '1.5k',
          'image' => 'dish_bun_bo.png',
          'slug' => 'am-thuc-mien-trung',
        ],
        [
          'title' => 'Cách Chọn Nguyên Liệu Tươi Ngon Cho Bữa Ăn Gia Đình',
          'excerpt' => 'Những bí quyết đơn giản giúp bạn chọn được nguyên liệu tươi, sạch và an toàn cho cả gia đình.',
          'date' => '08/04/2026',
          'views' => '890',
          'image' => 'dish_com_tam.png',
          'slug' => 'chon-nguyen-lieu-tuoi',
        ],
        [
          'title' => 'Bánh Mì Việt Nam – Niềm Tự Hào Ẩm Thực Đường Phố',
          'excerpt' => 'Hành trình của ổ bánh mì từ ảnh hưởng của Pháp đến biểu tượng ẩm thực đường phố Việt Nam nổi tiếng thế giới.',
          'date' => '05/04/2026',
          'views' => '2.1k',
          'image' => 'dish_banh_mi.png',
          'slug' => 'banh-mi-viet-nam',
        ],
      ];
      foreach ($morePosts as $post): ?>
      <article class="blog-card fade-up">
        <div class="blog-card-img">
          <img src="assets/images/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" loading="lazy">
        </div>
        <div class="blog-card-body">
          <div class="blog-meta">
            <span><i class="far fa-calendar"></i> <?= $post['date'] ?></span>
            <span><i class="far fa-eye"></i> <?= $post['views'] ?> lượt xem</span>
          </div>
          <h3 class="blog-title">
            <a href="blog.php?slug=<?= $post['slug'] ?>"><?= $post['title'] ?></a>
          </h3>
          <p class="blog-excerpt"><?= $post['excerpt'] ?></p>
          <a href="blog.php?slug=<?= $post['slug'] ?>" class="blog-readmore">
            Đọc tiếp <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
