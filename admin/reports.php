<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
auth_requireRole(ROLES_MANAGEMENT);
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/MenuItem.php';
require_once __DIR__ . '/../classes/Customer.php';
require_once __DIR__ . '/../classes/Reservation.php';
require_once __DIR__ . '/../classes/Inventory.php';

$orderModel = new Order();
$menuModel  = new MenuItem();
$cusModel   = new Customer();
$resModel   = new Reservation();
$invModel   = new Inventory();
$user = auth_user();
$db = Database::getInstance()->getConnection();

// Khoảng thời gian
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

$revenue = $orderModel->revenueByRange($from, $to);
$todayRevenue = $orderModel->todayRevenue();

// Top món bán chạy
$topItems = $db->prepare("
    SELECT m.name, SUM(oi.quantity) as total_qty, SUM(oi.total_price) as total_revenue
    FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status = 'da_thanh_toan'
    GROUP BY oi.menu_item_id ORDER BY total_qty DESC LIMIT 10
");
$topItems->execute([$from, $to]);
$topItems = $topItems->fetchAll();

// Doanh thu 7 ngày gần nhất
$dailyRevenue = $db->query("
    SELECT DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders
    FROM orders WHERE status = 'da_thanh_toan' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at) ORDER BY day
")->fetchAll();

// Doanh thu theo tháng
$monthlyRevenue = $db->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue, COUNT(*) as orders
    FROM orders WHERE status = 'da_thanh_toan'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month DESC LIMIT 12
")->fetchAll();

// Top khách hàng
$topCustomers = $db->query("
    SELECT full_name, phone, customer_type, total_visits, total_spent
    FROM customers ORDER BY total_spent DESC LIMIT 10
")->fetchAll();

$typeMap = ['vang_lai' => 'Vãng lai', 'quen' => 'Khách quen', 'vip' => 'VIP'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Báo Cáo — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .revenue-bar { height: 8px; background: var(--admin-primary); border-radius: 4px; transition: width 0.5s; }
    .revenue-bar-bg { height: 8px; background: #f0f0f0; border-radius: 4px; width: 100%; }
    .filter-bar { display: flex; gap: 12px; align-items: center; margin-bottom: 24px; background: var(--admin-card); padding: 14px 20px; border-radius: 12px; box-shadow: var(--admin-shadow); }
    .filter-bar input { padding: 8px 12px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit; }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-chart-bar"></i> Báo Cáo Thống Kê</h1>
      <div class="topbar-right">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= mb_substr($user['full_name'], 0, 1) ?></div>
          <div><div class="topbar-name"><?= $user['full_name'] ?></div></div>
        </div>
      </div>
    </div>
    <div class="page-content">

      <!-- Bộ lọc thời gian -->
      <form class="filter-bar" method="GET">
        <label style="font-weight: 600; font-size: 0.88rem;"><i class="fas fa-calendar"></i> Từ:</label>
        <input type="date" name="from" value="<?= $from ?>">
        <label style="font-weight: 600; font-size: 0.88rem;">Đến:</label>
        <input type="date" name="to" value="<?= $to ?>">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Xem</button>
      </form>

      <!-- Thống kê tổng -->
      <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-coins"></i></div>
          <div class="stat-info"><h3><?= number_format($todayRevenue) ?>đ</h3><p>Doanh thu hôm nay</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-chart-line"></i></div>
          <div class="stat-info"><h3><?= number_format($revenue) ?>đ</h3><p>Doanh thu kỳ chọn</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-users"></i></div>
          <div class="stat-info"><h3><?= $cusModel->count() ?></h3><p>Tổng khách hàng</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
          <div class="stat-info"><h3><?= count($invModel->getLowStock()) ?></h3><p>NL sắp hết</p></div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Top món bán chạy -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-fire" style="color: var(--admin-warning);"></i> Top Món Bán Chạy</h3></div>
          <div class="card-body" style="padding: 0;">
            <?php if (empty($topItems)): ?>
            <p style="padding: 24px; text-align: center; color: var(--admin-muted);">Chưa có dữ liệu.</p>
            <?php else: ?>
            <table class="admin-table">
              <thead><tr><th>#</th><th>Món ăn</th><th>Đã bán</th><th>Doanh thu</th></tr></thead>
              <tbody>
                <?php $maxQty = $topItems[0]['total_qty'] ?? 1; foreach ($topItems as $i => $item): ?>
                <tr>
                  <td><strong><?= $i + 1 ?></strong></td>
                  <td>
                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                    <div class="revenue-bar-bg" style="margin-top: 4px;">
                      <div class="revenue-bar" style="width: <?= ($item['total_qty'] / $maxQty) * 100 ?>%;"></div>
                    </div>
                  </td>
                  <td><?= $item['total_qty'] ?></td>
                  <td><strong><?= number_format($item['total_revenue']) ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>

        <!-- Top khách hàng -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-crown" style="color: var(--admin-warning);"></i> Top Khách Hàng</h3></div>
          <div class="card-body" style="padding: 0;">
            <?php if (empty($topCustomers)): ?>
            <p style="padding: 24px; text-align: center; color: var(--admin-muted);">Chưa có dữ liệu.</p>
            <?php else: ?>
            <table class="admin-table">
              <thead><tr><th>#</th><th>Khách hàng</th><th>Loại</th><th>Lượt đến</th><th>Tổng chi</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($topCustomers, 0, 8) as $i => $c): ?>
                <tr>
                  <td><strong><?= $i + 1 ?></strong></td>
                  <td><strong><?= htmlspecialchars($c['full_name']) ?></strong><br><small style="color: var(--admin-muted);"><?= $c['phone'] ?></small></td>
                  <td><span class="badge-status <?= $c['customer_type'] === 'vip' ? 'badge-success' : ($c['customer_type'] === 'quen' ? 'badge-warning' : 'badge-info') ?>"><?= $typeMap[$c['customer_type']] ?></span></td>
                  <td><?= $c['total_visits'] ?></td>
                  <td><strong><?= number_format($c['total_spent']) ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Doanh thu theo ngày/tháng -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-calendar-day"></i> Doanh Thu 7 Ngày</h3></div>
          <div class="card-body" style="padding: 0;">
            <table class="admin-table">
              <thead><tr><th>Ngày</th><th>Số đơn</th><th>Doanh thu</th></tr></thead>
              <tbody>
                <?php foreach ($dailyRevenue as $d): ?>
                <tr>
                  <td><?= date('d/m', strtotime($d['day'])) ?></td>
                  <td><?= $d['orders'] ?></td>
                  <td><strong><?= number_format($d['revenue']) ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($dailyRevenue)): ?>
                <tr><td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 20px;">Chưa có dữ liệu</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><h3><i class="fas fa-calendar-alt"></i> Doanh Thu Theo Tháng</h3></div>
          <div class="card-body" style="padding: 0;">
            <table class="admin-table">
              <thead><tr><th>Tháng</th><th>Số đơn</th><th>Doanh thu</th></tr></thead>
              <tbody>
                <?php foreach ($monthlyRevenue as $m): ?>
                <tr>
                  <td><strong><?= $m['month'] ?></strong></td>
                  <td><?= $m['orders'] ?></td>
                  <td><strong><?= number_format($m['revenue']) ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($monthlyRevenue)): ?>
                <tr><td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 20px;">Chưa có dữ liệu</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
