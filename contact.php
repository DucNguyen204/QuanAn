<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Liên Hệ & Đặt Bàn - ' . SITE_NAME;
$pageDesc = 'Liên hệ và đặt bàn trực tuyến tại ' . SITE_NAME . '. Hotline: ' . SITE_PHONE;
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content fade-up">
      <h1 class="page-hero-title">Liên Hệ & Đặt Bàn</h1>
      <p class="page-hero-desc">Đặt bàn trước để có trải nghiệm tốt nhất tại <?= SITE_NAME ?></p>
      <div class="breadcrumb">
        <a href="index.php">Trang Chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Liên Hệ</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== BOOKING FORM ===== -->
<section class="book-section section-padding">
  <div class="container">
    <div class="book-inner">
      <!-- Left Text -->
      <div class="book-text fade-up">
        <span class="section-label">Đặt Bàn</span>
        <h2 class="section-title">Đặt Bàn<br><span>Trực Tuyến</span></h2>
        <div class="divider">
          <div class="divider-line"></div>
          <div class="divider-icon"><i class="fas fa-calendar-check"></i></div>
          <div class="divider-line right"></div>
        </div>
        <p class="section-desc">
          Đặt bàn trước để có trải nghiệm tốt nhất. Chúng tôi sẽ xác nhận đặt bàn qua điện thoại trong vòng 30 phút.
        </p>
        <div class="book-info-items">
          <div class="book-info-item">
            <div class="book-info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div><?= SITE_ADDRESS ?></div>
          </div>
          <div class="book-info-item">
            <div class="book-info-icon"><i class="fas fa-phone"></i></div>
            <div><?= SITE_PHONE ?></div>
          </div>
          <div class="book-info-item">
            <div class="book-info-icon"><i class="fas fa-clock"></i></div>
            <div><?= SITE_HOURS ?></div>
          </div>
          <div class="book-info-item">
            <div class="book-info-icon"><i class="fas fa-envelope"></i></div>
            <div><?= SITE_EMAIL ?></div>
          </div>
        </div>
      </div>

      <!-- Right Form -->
      <div class="book-form fade-up">
        <h3>Thông Tin Đặt Bàn</h3>
        <p>Điền thông tin để chúng tôi phục vụ bạn tốt nhất</p>
        <form id="bookingForm" method="POST" action="booking.php">
          <div class="form-row">
            <div class="form-group">
              <label for="name">Họ và Tên *</label>
              <input type="text" id="name" name="name" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="form-group">
              <label for="phone">Số Điện Thoại *</label>
              <input type="tel" id="phone" name="phone" placeholder="0901 234 567" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="date">Ngày Đặt *</label>
              <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label for="time">Giờ Đến *</label>
              <select id="time" name="time" required>
                <option value="">-- Chọn giờ --</option>
                <option>10:00</option><option>10:30</option>
                <option>11:00</option><option>11:30</option>
                <option>12:00</option><option>12:30</option>
                <option>13:00</option><option>13:30</option>
                <option>17:00</option><option>17:30</option>
                <option>18:00</option><option>18:30</option>
                <option>19:00</option><option>19:30</option>
                <option>20:00</option><option>20:30</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="guests">Số Khách *</label>
            <select id="guests" name="guests" required>
              <option value="">-- Số lượng khách --</option>
              <?php for ($i = 1; $i <= 20; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?> khách</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="note">Ghi Chú</label>
            <textarea id="note" name="note" placeholder="Dị ứng thực phẩm, yêu cầu đặc biệt..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 1rem; padding: 15px;">
            <i class="fas fa-calendar-check"></i> Xác Nhận Đặt Bàn
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ===== MAP SECTION ===== -->
<section class="section-padding" style="padding-top: 0;">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Vị Trí</span>
      <h2 class="section-title">Tìm Đến <span>Hương Việt</span></h2>
      <div class="divider divider-center">
        <div class="divider-line"></div>
        <div class="divider-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="divider-line right"></div>
      </div>
    </div>
    <div class="map-container fade-up" style="margin-top: 40px;">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5!2d106.7!3d10.77!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDQ2JzEyLjAiTiAxMDbCsDQyJzAwLjAiRQ!5e0!3m2!1svi!2s!4v1"
        width="100%"
        height="450"
        style="border:0; border-radius: 16px;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
