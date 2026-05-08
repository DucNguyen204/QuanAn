<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require(); // Phải đăng nhập mới vào được

// Load classes cần thiết
require_once __DIR__ . '/../classes/MenuItem.php';
require_once __DIR__ . '/../classes/Customer.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Reservation.php';
require_once __DIR__ . '/../classes/Inventory.php';

$user = auth_user();
$menuModel  = new MenuItem();
$cusModel   = new Customer();
$orderModel = new Order();
$resModel   = new Reservation();
$invModel   = new Inventory();

// Thống kê
$totalMenu     = $menuModel->count();
$totalCustomer = $cusModel->count();
$todayOrders   = $orderModel->countToday();
$todayRevenue  = $orderModel->todayRevenue();
$pendingRes    = $resModel->countPending();
$todayRes      = $resModel->countToday();
$lowStock      = $invModel->getLowStock();
$recentRes     = $resModel->getToday();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — <?= SITE_NAME ?> Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>

  <div class="main-content">
    <!-- Top Bar -->
    <div class="admin-topbar">
      <h1>📊 Dashboard</h1>
      <div class="topbar-right">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= mb_substr($user['full_name'], 0, 1) ?></div>
          <div>
            <div class="topbar-name"><?= $user['full_name'] ?></div>
            <div class="topbar-role"><?= $user['role'] ?></div>
          </div>
        </div>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Thoát</a>
      </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">
      <!-- Welcome -->
      <div class="card" style="margin-bottom: 24px;">
        <div class="card-body">
          <h2 style="font-size: 1.1rem; margin-bottom: 4px;">Xin chào, <?= $user['full_name'] ?>! 👋</h2>
          <p style="color: var(--admin-muted); font-size: 0.88rem;">
            Hôm nay là <?= date('d/m/Y') ?>. Đây là tổng quan hoạt động của nhà hàng.
          </p>
        </div>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-utensils"></i></div>
          <div class="stat-info">
            <h3><?= $totalMenu ?></h3>
            <p>Món trong thực đơn</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
          <div class="stat-info">
            <h3><?= $todayRes ?></h3>
            <p>Đặt bàn hôm nay</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-receipt"></i></div>
          <div class="stat-info">
            <h3><?= $todayOrders ?></h3>
            <p>Đơn hàng hôm nay</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-coins"></i></div>
          <div class="stat-info">
            <h3><?= number_format($todayRevenue) ?>đ</h3>
            <p>Doanh thu hôm nay</p>
          </div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px;">
        <!-- Đặt bàn hôm nay -->
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-calendar-check"></i> Đặt Bàn Hôm Nay</h3>
            <a href="reservations.php" class="btn btn-sm btn-outline">Xem tất cả</a>
          </div>
          <div class="card-body" style="padding: 0;">
            <?php if (empty($recentRes)): ?>
              <p style="padding: 24px; color: var(--admin-muted); text-align: center;">Chưa có đặt bàn nào hôm nay.</p>
            <?php else: ?>
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Khách</th>
                  <th>SĐT</th>
                  <th>Giờ</th>
                  <th>Số khách</th>
                  <th>Trạng thái</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (array_slice($recentRes, 0, 5) as $r): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($r['guest_name']) ?></strong></td>
                  <td><?= $r['guest_phone'] ?></td>
                  <td><?= date('H:i', strtotime($r['reservation_time'])) ?></td>
                  <td><?= $r['guest_count'] ?> người</td>
                  <td>
                    <?php
                    $statusMap = [
                      'cho_xac_nhan' => ['Chờ xác nhận', 'badge-warning'],
                      'da_xac_nhan'  => ['Đã xác nhận', 'badge-success'],
                      'hoan_thanh'   => ['Hoàn thành', 'badge-info'],
                      'da_huy'       => ['Đã hủy', 'badge-danger'],
                    ];
                    $s = $statusMap[$r['status']] ?? ['?', 'badge-info'];
                    ?>
                    <span class="badge-status <?= $s[1] ?>"><?= $s[0] ?></span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>

        <!-- Nguyên liệu sắp hết -->
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-exclamation-triangle" style="color: var(--admin-warning);"></i> Sắp Hết Hàng</h3>
          </div>
          <div class="card-body" style="padding: 0;">
            <?php if (empty($lowStock)): ?>
              <p style="padding: 24px; color: var(--admin-success); text-align: center;">✅ Tất cả nguyên liệu đầy đủ!</p>
            <?php else: ?>
            <table class="admin-table">
              <thead>
                <tr><th>Nguyên liệu</th><th>Tồn kho</th><th>Tối thiểu</th></tr>
              </thead>
              <tbody>
                <?php foreach (array_slice($lowStock, 0, 6) as $item): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                  <td><span class="badge-status badge-danger"><?= $item['quantity'] ?> <?= $item['unit'] ?></span></td>
                  <td><?= $item['min_quantity'] ?> <?= $item['unit'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
