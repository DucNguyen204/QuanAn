<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = SITE_NAME . ' - ' . SITE_TAGLINE;
$pageDesc = SITE_DESC;
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-badge">
      <span></span>
      Nhà Hàng Ẩm Thực Việt Nam
      <span></span>
    </div>
    <h1 class="hero-title">
      Tinh Hoa <em>Ẩm Thực</em><br>
      Hương Việt Truyền Thống
    </h1>
    <p class="hero-desc">
      <?= SITE_DESC ?> Mỗi món ăn được chế biến từ nguyên liệu tươi ngon nhất, mang đến bữa ăn đáng nhớ cho gia đình bạn.
    </p>
    <div class="hero-buttons">
      <a href="menu.php" class="btn btn-primary">
        <i class="fas fa-utensils"></i> Xem Thực Đơn
      </a>
      <a href="contact.php" class="btn btn-outline">
        <i class="fas fa-calendar-check"></i> Đặt Bàn Ngay
      </a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <div class="hero-stat-number" data-target="15">15+</div>
        <div class="hero-stat-label">Năm Kinh Nghiệm</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-number" data-target="50">50+</div>
        <div class="hero-stat-label">Món Ăn</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-number" data-target="10000">10,000+</div>
        <div class="hero-stat-label">Khách Hàng</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-number" data-target="4.9">4.9 ⭐</div>
        <div class="hero-stat-label">Đánh Giá</div>
      </div>
    </div>
  </div>
  <div class="hero-scroll">
    <span>Cuộn Xuống</span>
    <i class="fas fa-chevron-down"></i>
  </div>
</section>

<!-- ===== FEATURE STRIP ===== -->
<div class="feature-strip">
  <div class="feature-strip-inner">
    <div class="feature-strip-item">
      <div class="feature-strip-icon"><i class="fas fa-leaf"></i></div>
      <h4>Nguyên Liệu Tươi</h4>
      <p>Chọn lọc mỗi ngày</p>
    </div>
    <div class="feature-strip-item">
      <div class="feature-strip-icon"><i class="fas fa-truck-fast"></i></div>
      <h4>Giao Hàng Nhanh</h4>
      <p>Trong 30 phút</p>
    </div>
    <div class="feature-strip-item">
      <div class="feature-strip-icon"><i class="fas fa-shield-halved"></i></div>
      <h4>An Toàn Vệ Sinh</h4>
      <p>Đạt tiêu chuẩn Bộ Y Tế</p>
    </div>
    <div class="feature-strip-item">
      <div class="feature-strip-icon"><i class="fas fa-headset"></i></div>
      <h4>Phục Vụ 24/7</h4>
      <p>Hỗ trợ khách hàng</p>
    </div>
  </div>
</div>

<!-- ===== ABOUT PREVIEW ===== -->
<section class="about section-padding" id="about">
  <div class="container">
    <div class="about-grid">
      <!-- Images Column -->
      <div class="about-images fade-up">
        <img src="assets/images/restaurant_interior.png" alt="Không gian nhà hàng" class="about-img-main">
        <img src="assets/images/dish_pho.png" alt="Phở bò đặc biệt" class="about-img-secondary">
        <div class="about-badge">
          <div class="about-badge-num">15+</div>
          <div class="about-badge-text">Năm<br>Kinh Nghiệm</div>
        </div>
      </div>

      <!-- Text Column -->
      <div class="about-text fade-up">
        <span class="section-label">Về Chúng Tôi</span>
        <h2 class="section-title">
          Câu Chuyện Của<br><span>Hương Việt</span>
        </h2>
        <div class="divider">
          <div class="divider-line"></div>
          <div class="divider-icon"><i class="fas fa-bowl-food"></i></div>
          <div class="divider-line right"></div>
        </div>
        <p class="section-desc" style="margin-bottom: 16px;">
          Được thành lập từ năm 2010, <strong><?= SITE_NAME ?></strong> là điểm đến yêu thích của những ai yêu ẩm thực Việt truyền thống. Chúng tôi tự hào mang đến những món ăn được nấu từ trái tim.
        </p>
        <p class="section-desc" style="margin-bottom: 28px;">
          Mỗi ngày, chúng tôi chọn lọc nguyên liệu tươi ngon nhất từ các vùng miền Việt Nam, kết hợp với công thức gia truyền để giữ gìn hương vị thuần túy, đích thực.
        </p>

        <div class="about-features">
          <div class="about-feature">
            <div class="about-feature-icon"><i class="fas fa-award"></i></div>
            <div>
              <h5>Giải Thưởng Ẩm Thực</h5>
              <p>Top 10 nhà hàng Việt 2024</p>
            </div>
          </div>
          <div class="about-feature">
            <div class="about-feature-icon"><i class="fas fa-users"></i></div>
            <div>
              <h5>Đội Ngũ Chuyên Nghiệp</h5>
              <p>Đầu bếp 10+ năm kinh nghiệm</p>
            </div>
          </div>
        </div>

        <a href="about.php" class="btn btn-primary" style="margin-top: 30px;">
          <i class="fas fa-arrow-right"></i> Tìm Hiểu Thêm
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===== FEATURED MENU (chỉ 4 món nổi bật) ===== -->
<section class="menu-section section-padding" id="menu">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Thực Đơn</span>
      <h2 class="section-title">Món Ăn <span>Nổi Bật</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-utensils"></i></div>
        <div class="divider-line right"></div>
      </div>
      <p class="section-desc center">
        Khám phá những món ăn được yêu thích nhất tại <?= SITE_NAME ?>, được chế biến từ nguyên liệu tươi sạch mỗi ngày.
      </p>
    </div>

    <!-- Menu Grid — chỉ 4 món đầu -->
    <div class="menu-grid" style="margin-top: 44px;">
      <?php
      $featuredItems = array_slice($menuItems, 0, 4);
      foreach ($featuredItems as $item): ?>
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

    <div class="menu-cta fade-up">
      <a href="menu.php" class="btn btn-gold">
        <i class="fas fa-book-open"></i> Xem Toàn Bộ Thực Đơn
      </a>
    </div>
  </div>
</section>

<!-- ===== SPECIAL OFFER BANNER ===== -->
<div class="offer-banner">
  <div class="container">
    <div class="offer-inner">
      <div class="offer-text fade-up">
        <h2>🎉 Ưu Đãi Đặc Biệt Hôm Nay!</h2>
        <p>Giảm <strong>20%</strong> cho đơn hàng đầu tiên khi đặt bàn online. Ưu đãi kết thúc sau:</p>
        <a href="contact.php" class="btn btn-gold" style="margin-top: 20px; color: var(--dark);">
          <i class="fas fa-gift"></i> Nhận Ưu Đãi Ngay
        </a>
      </div>
      <div class="offer-countdown fade-up">
        <div class="countdown-item">
          <div class="countdown-num" id="c-hours">00</div>
          <div class="countdown-label">Giờ</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-num" id="c-mins">00</div>
          <div class="countdown-label">Phút</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-num" id="c-secs">00</div>
          <div class="countdown-label">Giây</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials section-padding" id="testimonials">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Đánh Giá</span>
      <h2 class="section-title">Khách Hàng <span>Nói Gì</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-star"></i></div>
        <div class="divider-line right"></div>
      </div>
    </div>
    <div class="testimonials-grid" style="margin-top: 50px;">
      <?php foreach ($testimonials as $review): ?>
      <div class="testimonial-card fade-up">
        <div class="stars">
          <?php for ($i = 0; $i < $review['rating']; $i++): ?>
          <i class="fas fa-star"></i>
          <?php endfor; ?>
        </div>
        <p class="testimonial-text">"<?= $review['text'] ?>"</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?= $review['initial'] ?></div>
          <div>
            <div class="testimonial-name"><?= $review['name'] ?></div>
            <div class="testimonial-location"><i class="fas fa-map-marker-alt" style="font-size:0.7rem; color: var(--primary); margin-right: 4px;"></i><?= $review['location'] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== BLOG PREVIEW (3 bài) ===== -->
<section class="blog-section section-padding" id="blog">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Tin Tức & Ẩm Thực</span>
      <h2 class="section-title">Câu Chuyện <span>Bếp Việt</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-newspaper"></i></div>
        <div class="divider-line right"></div>
      </div>
    </div>
    <div class="blog-grid" style="margin-top: 50px;">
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
    <div class="menu-cta fade-up">
      <a href="blog.php" class="btn btn-gold">
        <i class="fas fa-newspaper"></i> Xem Tất Cả Tin Tức
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
