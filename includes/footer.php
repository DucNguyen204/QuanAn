<!-- ===== PARTNERS ===== -->
<div class="partners">
  <div class="container">
    <div class="partners-inner">
      <div class="partner-item">ShopeeFood</div>
      <div class="partner-item">GrabFood</div>
      <div class="partner-item">BeFood</div>
      <div class="partner-item">GoFood</div>
      <div class="partner-item">Baemin</div>
    </div>
  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <!-- Brand -->
      <div>
        <a href="index.php" class="logo footer-logo">
          <span class="logo-main">🍜 <?= SITE_NAME ?></span>
          <span class="logo-sub"><?= SITE_TAGLINE ?></span>
        </a>
        <p class="footer-desc"><?= SITE_DESC ?></p>
        <div class="footer-socials">
          <a href="#" class="social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link" title="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="#" class="social-link" title="TikTok"><i class="fab fa-tiktok"></i></a>
          <a href="#" class="social-link" title="Zalo"><i class="fas fa-comment-dots"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="footer-title">Liên Kết Nhanh</h4>
        <div class="footer-links">
          <a href="index.php"><i class="fas fa-chevron-right"></i> Trang Chủ</a>
          <a href="about.php"><i class="fas fa-chevron-right"></i> Giới Thiệu</a>
          <a href="menu.php"><i class="fas fa-chevron-right"></i> Thực Đơn</a>
          <a href="gallery.php"><i class="fas fa-chevron-right"></i> Thư Viện Ảnh</a>
          <a href="blog.php"><i class="fas fa-chevron-right"></i> Tin Tức</a>
          <a href="contact.php"><i class="fas fa-chevron-right"></i> Liên Hệ</a>
        </div>
      </div>

      <!-- Menu Categories -->
      <div>
        <h4 class="footer-title">Thực Đơn</h4>
        <div class="footer-links">
          <?php foreach ($categories as $cat): ?>
          <a href="menu.php?cat=<?= $cat['slug'] ?>"><i class="fas fa-chevron-right"></i> <?= $cat['name'] ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="footer-title">Liên Hệ</h4>
        <div class="footer-contact-items">
          <div class="footer-contact-item">
            <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="footer-contact-text">
              <strong>Địa Chỉ</strong>
              <span><?= SITE_ADDRESS ?></span>
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon"><i class="fas fa-phone"></i></div>
            <div class="footer-contact-text">
              <strong>Điện Thoại</strong>
              <span><?= SITE_PHONE ?></span>
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon"><i class="fas fa-envelope"></i></div>
            <div class="footer-contact-text">
              <strong>Email</strong>
              <span><?= SITE_EMAIL ?></span>
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon"><i class="fas fa-clock"></i></div>
            <div class="footer-contact-text">
              <strong>Giờ Mở Cửa</strong>
              <span><?= SITE_HOURS ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> <strong><?= SITE_NAME ?></strong>. Bảo lưu mọi quyền.</p>
      <div class="footer-bottom-links">
        <a href="#">Chính Sách Bảo Mật</a>
        <a href="#">Điều Khoản Sử Dụng</a>
        <a href="#">Cookie</a>
      </div>
    </div>
  </div>
</footer>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox" id="lightbox">
  <span class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></span>
  <img src="" alt="" class="lightbox-img">
</div>

<!-- ===== BACK TO TOP ===== -->
<button id="backToTop" title="Lên đầu trang">
  <i class="fas fa-arrow-up"></i>
</button>

<!-- Main JS -->
<script src="assets/js/main.js?v=<?= time() ?>"></script>
</body>
</html>
