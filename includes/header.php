<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $pageDesc ?? SITE_DESC ?>">
  <meta name="keywords" content="quán ăn việt nam, nhà hàng, phở, bún bò huế, cơm tấm, ẩm thực việt">
  <meta name="author" content="<?= SITE_NAME ?>">
  <meta property="og:title" content="<?= $pageTitle ?? SITE_NAME . ' - ' . SITE_TAGLINE ?>">
  <meta property="og:description" content="<?= $pageDesc ?? SITE_DESC ?>">
  <meta property="og:type" content="website">
  <title><?= $pageTitle ?? SITE_NAME . ' - ' . SITE_TAGLINE ?></title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Main CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== PRELOADER ===== -->
<script>var _pls = sessionStorage.getItem('pl');</script>
<div id="preloader" style="display:none">
  <div class="preloader-logo"><?= SITE_NAME ?> <span>✦</span></div>
  <div class="preloader-bar">
    <div class="preloader-progress"></div>
  </div>
</div>
<script>if(!_pls) document.getElementById('preloader').style.display='';</script>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
  <div class="container">
    <div class="top-bar-inner">
      <div class="top-bar-left">
        <span class="top-bar-item">
          <i class="fas fa-phone"></i>
          <a href="tel:<?= str_replace(' ', '', SITE_PHONE) ?>"><?= SITE_PHONE ?></a>
        </span>
        <span class="top-bar-item">
          <i class="fas fa-envelope"></i>
          <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
        </span>
        <span class="top-bar-item">
          <i class="fas fa-clock"></i>
          <?= SITE_HOURS ?>
        </span>
      </div>
      <div class="top-bar-right">
        <a href="#" class="top-social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="top-social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" class="top-social-link" title="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="#" class="top-social-link" title="TikTok"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
  </div>
</div>

<?php
  // Determine active page
  $currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- ===== HEADER ===== -->
<header class="header" id="header">
  <nav class="navbar">
    <!-- Logo -->
    <a href="index.php" class="logo">
      <span class="logo-main">🍜 <?= SITE_NAME ?></span>
      <span class="logo-sub"><?= SITE_TAGLINE ?></span>
    </a>

    <!-- Desktop Nav -->
    <ul class="nav-menu">
      <li class="nav-item">
        <a href="index.php" class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">Trang Chủ</a>
      </li>
      <li class="nav-item">
        <a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">Giới Thiệu</a>
      </li>
      <li class="nav-item">
        <a href="menu.php" class="nav-link <?= $currentPage === 'menu' ? 'active' : '' ?>">
          Thực Đơn <i class="fas fa-chevron-down"></i>
        </a>
        <ul class="dropdown-menu">
          <?php foreach ($categories as $cat): ?>
          <li class="dropdown-item">
            <a href="menu.php?cat=<?= $cat['slug'] ?>">
              <i class="fas <?= $cat['icon'] ?? 'fa-utensils' ?>"></i> <?= $cat['name'] ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </li>
      <li class="nav-item">
        <a href="gallery.php" class="nav-link <?= $currentPage === 'gallery' ? 'active' : '' ?>">Thư Viện Ảnh</a>
      </li>
      <li class="nav-item">
        <a href="blog.php" class="nav-link <?= $currentPage === 'blog' ? 'active' : '' ?>">Tin Tức</a>
      </li>
      <li class="nav-item">
        <a href="contact.php" class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">Liên Hệ</a>
      </li>
    </ul>

    <!-- CTA -->
    <div class="nav-cta">
      <a href="tel:<?= str_replace(' ', '', SITE_PHONE) ?>" class="nav-tel">
        <i class="fas fa-phone"></i> <?= SITE_PHONE ?>
      </a>
      <a href="contact.php" class="btn btn-primary">Đặt Bàn</a>
    </div>

    <!-- Hamburger -->
    <div class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </div>
  </nav>
</header>

<!-- ===== MOBILE NAV ===== -->
<div class="mobile-nav" id="mobileNav">
  <div class="mobile-nav-overlay"></div>
  <div class="mobile-nav-panel">
    <div class="mobile-nav-header">
      <a href="index.php" class="logo">
        <span class="logo-main">🍜 <?= SITE_NAME ?></span>
        <span class="logo-sub"><?= SITE_TAGLINE ?></span>
      </a>
      <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
    </div>
    <div class="mobile-menu-items">
      <a href="index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>"><i class="fas fa-home"></i> Trang Chủ</a>
      <a href="about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> Giới Thiệu</a>
      <div class="mobile-submenu">
        <a href="#" class="mobile-submenu-toggle <?= $currentPage === 'menu' ? 'active' : '' ?>">
          <i class="fas fa-utensils"></i> Thực Đơn
          <i class="fas fa-chevron-down mobile-submenu-arrow"></i>
        </a>
        <div class="mobile-submenu-items">
          <a href="menu.php"><i class="fas fa-th-large"></i> Tất Cả Món</a>
          <?php foreach ($categories as $cat): ?>
          <a href="menu.php?cat=<?= $cat['slug'] ?>"><i class="fas <?= $cat['icon'] ?? 'fa-utensils' ?>"></i> <?= $cat['name'] ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="gallery.php" class="<?= $currentPage === 'gallery' ? 'active' : '' ?>"><i class="fas fa-images"></i> Thư Viện Ảnh</a>
      <a href="blog.php" class="<?= $currentPage === 'blog' ? 'active' : '' ?>"><i class="fas fa-newspaper"></i> Tin Tức</a>
      <a href="contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Liên Hệ</a>
      <a href="tel:<?= str_replace(' ', '', SITE_PHONE) ?>" style="color: var(--primary); margin-top: 10px;">
        <i class="fas fa-phone"></i> <?= SITE_PHONE ?>
      </a>
    </div>
  </div>
</div>
