<?php
$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');
$user = auth_user();
?>
<!-- Sidebar -->
<aside class="sidebar">
  <div class="sidebar-header">
    <h2>🍜 <span><?= SITE_NAME ?></span></h2>
    <small>Hệ thống quản lý</small>
  </div>
  <nav>
    <ul class="sidebar-menu">
      <li class="sidebar-label">Tổng Quan</li>
      <li>
        <a href="index.php" class="<?= $currentAdminPage === 'index' ? 'active' : '' ?>">
          <i class="fas fa-th-large"></i> Dashboard
        </a>
      </li>

      <li class="sidebar-label">Quản Lý</li>
      <li>
        <a href="menu_manage.php" class="<?= $currentAdminPage === 'menu_manage' ? 'active' : '' ?>">
          <i class="fas fa-utensils"></i> Thực Đơn
        </a>
      </li>
      <li>
        <a href="reservations.php" class="<?= $currentAdminPage === 'reservations' ? 'active' : '' ?>">
          <i class="fas fa-calendar-check"></i> Đặt Bàn
          <?php
            require_once __DIR__ . '/../../classes/Reservation.php';
            $pending = (new Reservation())->countPending();
            if ($pending > 0): ?>
            <span class="badge"><?= $pending ?></span>
          <?php endif; ?>
        </a>
      </li>
      <li>
        <a href="orders.php" class="<?= $currentAdminPage === 'orders' ? 'active' : '' ?>">
          <i class="fas fa-receipt"></i> Đơn Hàng
        </a>
      </li>
      <li>
        <a href="customers.php" class="<?= $currentAdminPage === 'customers' ? 'active' : '' ?>">
          <i class="fas fa-users"></i> Khách Hàng
        </a>
      </li>
      <li>
        <a href="tables.php" class="<?= $currentAdminPage === 'tables' ? 'active' : '' ?>">
          <i class="fas fa-chair"></i> Bàn Ăn
        </a>
      </li>

      <?php if (auth_hasRole(ROLES_MANAGEMENT)): ?>
      <li class="sidebar-label">Kho & Tài Chính</li>
      <li>
        <a href="inventory.php" class="<?= $currentAdminPage === 'inventory' ? 'active' : '' ?>">
          <i class="fas fa-box"></i> Kho Nguyên Liệu
        </a>
      </li>
      <li>
        <a href="reports.php" class="<?= $currentAdminPage === 'reports' ? 'active' : '' ?>">
          <i class="fas fa-chart-bar"></i> Báo Cáo
        </a>
      </li>
      <?php endif; ?>

      <?php if (auth_hasRole([ROLE_ADMIN])): ?>
      <li class="sidebar-label">Hệ Thống</li>
      <li>
        <a href="users.php" class="<?= $currentAdminPage === 'users' ? 'active' : '' ?>">
          <i class="fas fa-user-cog"></i> Người Dùng
        </a>
      </li>
      <?php endif; ?>

      <li class="sidebar-label">Khác</li>
      <li>
        <a href="../index.php" target="_blank">
          <i class="fas fa-external-link-alt"></i> Xem Website
        </a>
      </li>
      <li>
        <a href="logout.php" style="color: rgba(255,255,255,0.4);">
          <i class="fas fa-sign-out-alt"></i> Đăng Xuất
        </a>
      </li>
    </ul>
  </nav>
</aside>
