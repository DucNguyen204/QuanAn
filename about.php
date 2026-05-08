<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Giới Thiệu - ' . SITE_NAME;
$pageDesc = 'Câu chuyện về ' . SITE_NAME . ' - Nhà hàng ẩm thực Việt truyền thống với hơn 15 năm kinh nghiệm.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content fade-up">
      <h1 class="page-hero-title">Giới Thiệu</h1>
      <p class="page-hero-desc">Khám phá câu chuyện đằng sau mỗi hương vị tại <?= SITE_NAME ?></p>
      <div class="breadcrumb">
        <a href="index.php">Trang Chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Giới Thiệu</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== ABOUT STORY ===== -->
<section class="about section-padding">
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
        <span class="section-label">Câu Chuyện Của Chúng Tôi</span>
        <h2 class="section-title">
          Tinh Hoa Ẩm Thực<br><span>Hương Việt</span>
        </h2>
        <div class="divider">
          <div class="divider-line"></div>
          <div class="divider-icon"><i class="fas fa-bowl-food"></i></div>
          <div class="divider-line right"></div>
        </div>
        <p class="section-desc" style="margin-bottom: 16px;">
          Được thành lập từ năm 2010, <strong><?= SITE_NAME ?></strong> ra đời từ niềm đam mê mãnh liệt với ẩm thực Việt truyền thống. Từ một quán nhỏ ven đường, chúng tôi đã phát triển thành điểm đến yêu thích của hàng ngàn thực khách.
        </p>
        <p class="section-desc" style="margin-bottom: 16px;">
          Mỗi ngày, chúng tôi chọn lọc nguyên liệu tươi ngon nhất từ các vùng miền Việt Nam, kết hợp với công thức gia truyền 3 đời để giữ gìn hương vị thuần túy, đích thực. Tại đây, mỗi món ăn không chỉ là bữa cơm mà còn là một câu chuyện về văn hóa ẩm thực Việt Nam.
        </p>
        <p class="section-desc" style="margin-bottom: 28px;">
          Sứ mệnh của chúng tôi là mang đến trải nghiệm ẩm thực Việt Nam tinh tế nhất — nơi bạn có thể thưởng thức hương vị quê nhà trong không gian ấm cúng, hiện đại và đầy tình cảm.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ===== OUR VALUES ===== -->
<section class="section-padding" style="background: var(--bg-alt, #faf9f6);">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Giá Trị Cốt Lõi</span>
      <h2 class="section-title">Tại Sao Chọn <span>Hương Việt?</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-heart"></i></div>
        <div class="divider-line right"></div>
      </div>
    </div>
    <div class="values-grid" style="margin-top: 50px;">
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-award"></i></div>
        <h3>Giải Thưởng Ẩm Thực</h3>
        <p>Top 10 nhà hàng Việt Nam được yêu thích nhất năm 2024. Vinh dự nhận nhiều giải thưởng ẩm thực uy tín trong và ngoài nước.</p>
      </div>
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-users"></i></div>
        <h3>Đội Ngũ Chuyên Nghiệp</h3>
        <p>Đội ngũ đầu bếp với hơn 10 năm kinh nghiệm, được đào tạo bài bản và luôn sáng tạo trong từng món ăn phục vụ quý khách.</p>
      </div>
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-pepper-hot"></i></div>
        <h3>Công Thức Gia Truyền</h3>
        <p>3 thế hệ gìn giữ hương vị truyền thống. Mỗi món ăn đều mang đậm dấu ấn gia đình và tâm huyết của người đầu bếp.</p>
      </div>
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-leaf"></i></div>
        <h3>Nguyên Liệu Tươi Sạch</h3>
        <p>100% nguyên liệu được chọn lọc kỹ càng, nguồn gốc rõ ràng, đảm bảo an toàn vệ sinh thực phẩm theo tiêu chuẩn cao nhất.</p>
      </div>
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-recycle"></i></div>
        <h3>Xanh & Bền Vững</h3>
        <p>Cam kết sử dụng bao bì thân thiện với môi trường, giảm thiểu rác thải và ủng hộ nông sản Việt Nam.</p>
      </div>
      <div class="value-card fade-up">
        <div class="value-icon"><i class="fas fa-handshake"></i></div>
        <h3>Phục Vụ Tận Tâm</h3>
        <p>Đội ngũ nhân viên được đào tạo chuyên nghiệp, luôn sẵn sàng phục vụ với nụ cười và sự nhiệt tình nhất.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== TEAM SECTION ===== -->
<section class="section-padding">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Đội Ngũ</span>
      <h2 class="section-title">Những Người <span>Đứng Bếp</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-hat-cowboy"></i></div>
        <div class="divider-line right"></div>
      </div>
    </div>
    <div class="team-grid" style="margin-top: 50px;">
      <?php
      $team = [
        ['name' => 'Nguyễn Văn Hùng', 'role' => 'Bếp Trưởng', 'exp' => '15 năm kinh nghiệm', 'initial' => 'H', 'desc' => 'Chuyên gia ẩm thực miền Bắc, từng tu nghiệp tại Pháp và Nhật Bản.'],
        ['name' => 'Trần Thị Mai', 'role' => 'Phó Bếp', 'exp' => '12 năm kinh nghiệm', 'initial' => 'M', 'desc' => 'Đam mê sáng tạo món ăn fusion kết hợp truyền thống Việt với hiện đại.'],
        ['name' => 'Lê Minh Đức', 'role' => 'Bếp Bánh', 'exp' => '10 năm kinh nghiệm', 'initial' => 'Đ', 'desc' => 'Nghệ nhân bánh truyền thống, chuyên các loại bánh Việt và tráng miệng.'],
      ];
      foreach ($team as $member): ?>
      <div class="team-card fade-up">
        <div class="team-avatar"><?= $member['initial'] ?></div>
        <h3 class="team-name"><?= $member['name'] ?></h3>
        <div class="team-role"><?= $member['role'] ?></div>
        <div class="team-exp"><i class="fas fa-clock"></i> <?= $member['exp'] ?></div>
        <p class="team-desc"><?= $member['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA BANNER ===== -->
<div class="offer-banner">
  <div class="container">
    <div class="offer-inner">
      <div class="offer-text fade-up">
        <h2>🍜 Hãy Đến Và Trải Nghiệm!</h2>
        <p>Ghé thăm <strong><?= SITE_NAME ?></strong> để thưởng thức ẩm thực Việt đích thực trong không gian ấm cúng nhất.</p>
        <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-top: 20px;">
          <a href="menu.php" class="btn btn-gold" style="color: var(--dark);">
            <i class="fas fa-utensils"></i> Xem Thực Đơn
          </a>
          <a href="contact.php" class="btn btn-outline" style="color: #fff; border-color: rgba(255,255,255,.4);">
            <i class="fas fa-calendar-check"></i> Đặt Bàn Ngay
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
