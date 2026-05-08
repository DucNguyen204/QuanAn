<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/MenuItem.php';
require_once __DIR__ . '/../classes/DiningTable.php';
require_once __DIR__ . '/../classes/Customer.php';

$orderModel = new Order();
$menuModel  = new MenuItem();
$tableModel = new DiningTable();
$cusModel   = new Customer();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create') {
        $orderId = $orderModel->create([
            'table_id'    => $_POST['table_id'] ?: null,
            'customer_id' => $_POST['customer_id'] ?: null,
            'user_id'     => $user['id'],
            'note'        => trim($_POST['note']) ?: null,
        ]);
        // Thêm các món
        $itemIds = $_POST['item_id'] ?? [];
        $qtys    = $_POST['qty'] ?? [];
        $prices  = $_POST['item_price'] ?? [];
        for ($i = 0; $i < count($itemIds); $i++) {
            if (!empty($itemIds[$i]) && intval($qtys[$i]) > 0) {
                $orderModel->addItem($orderId, intval($itemIds[$i]), intval($qtys[$i]), intval($prices[$i]));
            }
        }
        // Đổi trạng thái bàn
        if ($_POST['table_id']) $tableModel->updateStatus(intval($_POST['table_id']), 'dang_su_dung');

        $_SESSION['flash_msg'] = 'Đã tạo đơn hàng mới!';
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'update_status') {
        $orderModel->updateStatus(intval($_POST['id']), $_POST['status']);
        // Nếu thanh toán xong → trả bàn
        if ($_POST['status'] === 'da_thanh_toan') {
            $order = $orderModel->getById(intval($_POST['id']));
            if ($order['table_id']) $tableModel->updateStatus($order['table_id'], 'trong');
            if ($order['customer_id']) $cusModel->incrementVisit($order['customer_id'], $order['total']);
        }
        $_SESSION['flash_msg'] = 'Đã cập nhật trạng thái đơn hàng!';
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'delete') {
        $orderModel->delete(intval($_POST['id']));
        $_SESSION['flash_msg'] = 'Đã xóa đơn hàng!';
        $_SESSION['flash_type'] = 'success';
    }

    header('Location: orders.php');
    exit;
}

$orders = $orderModel->getAll();
$menuItems = $menuModel->getAvailable();
$tables = $tableModel->getAll();
$customers = $cusModel->getAll();
$action = $_GET['action'] ?? 'list';

$statusMap = [
    'dang_cho'        => ['Đang chờ', 'badge-warning'],
    'dang_nau'        => ['Đang nấu', 'badge-info'],
    'hoan_thanh'      => ['Hoàn thành', 'badge-success'],
    'da_thanh_toan'   => ['Đã thanh toán', 'badge-success'],
    'da_huy'          => ['Đã hủy', 'badge-danger'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Đơn Hàng — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .order-items-form { border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px; margin-bottom: 12px; }
    .item-row { display: grid; grid-template-columns: 2fr 80px 100px 40px; gap: 8px; align-items: center; margin-bottom: 8px; }
    .item-row select, .item-row input { font-size: 0.82rem; padding: 8px; border: 1px solid #ddd; border-radius: 6px; }
    .remove-item { background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 1rem; }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-receipt"></i> Quản Lý Đơn Hàng</h1>
      <div class="topbar-right">
        <a href="?action=create" class="btn btn-primary"><i class="fas fa-plus"></i> Tạo Đơn</a>
      </div>
    </div>
    <div class="page-content">
      <?php if ($message): ?>
      <div class="alert alert-<?= $msgType ?>"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <!-- Thống kê -->
      <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 24px;">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
          <div class="stat-info"><h3><?= $orderModel->countToday() ?></h3><p>Đơn hôm nay</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-coins"></i></div>
          <div class="stat-info"><h3><?= number_format($orderModel->todayRevenue()) ?>đ</h3><p>Doanh thu hôm nay</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($orders, fn($o) => in_array($o['status'], ['dang_cho','dang_nau']))) ?></h3><p>Đang xử lý</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-list"></i></div>
          <div class="stat-info"><h3><?= count($orders) ?></h3><p>Tổng đơn</p></div>
        </div>
      </div>

      <?php if ($action === 'create'): ?>
      <!-- FORM TẠO ĐƠN -->
      <div class="card">
        <div class="card-header">
          <h3><i class="fas fa-plus"></i> Tạo Đơn Hàng Mới</h3>
          <a href="orders.php" class="btn btn-sm btn-outline">← Quay lại</a>
        </div>
        <div class="card-body">
          <form method="POST" id="orderForm">
            <input type="hidden" name="form_action" value="create">
            <div class="form-row">
              <div class="form-group">
                <label>Bàn</label>
                <select name="table_id" class="form-control">
                  <option value="">-- Mang về --</option>
                  <?php foreach ($tables as $t): ?>
                  <option value="<?= $t['id'] ?>"><?= $t['table_number'] ?> (<?= $t['capacity'] ?> chỗ)</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Khách hàng</label>
                <select name="customer_id" class="form-control">
                  <option value="">-- Khách vãng lai --</option>
                  <?php foreach ($customers as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?> (<?= $c['phone'] ?>)</option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <label style="font-size: 0.82rem; font-weight: 700; margin-bottom: 8px; display: block;">Chọn món</label>
            <div id="itemsContainer">
              <div class="item-row">
                <select name="item_id[]" class="form-control" onchange="updatePrice(this)">
                  <option value="">-- Chọn món --</option>
                  <?php foreach ($menuItems as $m): ?>
                  <option value="<?= $m['id'] ?>" data-price="<?= $m['price'] ?>"><?= $m['name'] ?> — <?= number_format($m['price']) ?>đ</option>
                  <?php endforeach; ?>
                </select>
                <input type="number" name="qty[]" value="1" min="1" placeholder="SL">
                <input type="text" name="item_price[]" readonly placeholder="Giá">
                <button type="button" class="remove-item" onclick="this.closest('.item-row').remove()">✕</button>
              </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline" style="margin: 8px 0 16px;" onclick="addItemRow()">
              <i class="fas fa-plus"></i> Thêm món
            </button>

            <div class="form-group">
              <label>Ghi chú</label>
              <textarea name="note" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
              <i class="fas fa-check"></i> Tạo Đơn Hàng
            </button>
          </form>
        </div>
      </div>

      <?php elseif ($action === 'view' && isset($_GET['id'])): ?>
      <!-- CHI TIẾT ĐƠN -->
      <?php
        $order = $orderModel->getById(intval($_GET['id']));
        $orderItems = $orderModel->getItems($order['id']);
      ?>
      <div class="card">
        <div class="card-header">
          <h3><i class="fas fa-file-invoice"></i> Đơn #<?= $order['order_code'] ?></h3>
          <a href="orders.php" class="btn btn-sm btn-outline">← Quay lại</a>
        </div>
        <div class="card-body">
          <div class="form-row" style="margin-bottom: 20px;">
            <div>
              <p><strong>Bàn:</strong> <?= $order['table_number'] ?? 'Mang về' ?></p>
              <p><strong>Khách:</strong> <?= $order['customer_name'] ?? 'Vãng lai' ?></p>
              <p><strong>Nhân viên:</strong> <?= $order['staff_name'] ?? '—' ?></p>
            </div>
            <div>
              <p><strong>Ngày:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
              <p><strong>Trạng thái:</strong> <span class="badge-status <?= $statusMap[$order['status']][1] ?>"><?= $statusMap[$order['status']][0] ?></span></p>
              <p><strong>Thanh toán:</strong> <?= $order['payment_method'] === 'tien_mat' ? 'Tiền mặt' : ($order['payment_method'] === 'chuyen_khoan' ? 'Chuyển khoản' : 'Thẻ') ?></p>
            </div>
          </div>
          <table class="admin-table">
            <thead><tr><th>Món</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
            <tbody>
              <?php foreach ($orderItems as $oi): ?>
              <tr>
                <td><strong><?= htmlspecialchars($oi['menu_name']) ?></strong></td>
                <td><?= $oi['quantity'] ?></td>
                <td><?= number_format($oi['unit_price']) ?>đ</td>
                <td><strong><?= number_format($oi['total_price']) ?>đ</strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr><td colspan="3" style="text-align:right; font-weight:700;">Tổng cộng:</td><td><strong style="font-size: 1.1rem; color: var(--admin-primary);"><?= number_format($order['total']) ?>đ</strong></td></tr>
            </tfoot>
          </table>
        </div>
      </div>

      <?php else: ?>
      <!-- DANH SÁCH ĐƠN -->
      <div class="card">
        <div class="card-header"><h3><i class="fas fa-list"></i> Danh Sách Đơn Hàng</h3></div>
        <div class="card-body" style="padding: 0; overflow-x: auto;">
          <?php if (empty($orders)): ?>
          <p style="padding: 32px; text-align: center; color: var(--admin-muted);">Chưa có đơn hàng nào.</p>
          <?php else: ?>
          <table class="admin-table">
            <thead><tr><th>Mã đơn</th><th>Bàn</th><th>Khách</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày</th><th>Thao tác</th></tr></thead>
            <tbody>
              <?php foreach ($orders as $o):
                $s = $statusMap[$o['status']] ?? ['?', 'badge-info'];
              ?>
              <tr>
                <td><strong><?= $o['order_code'] ?></strong></td>
                <td><?= $o['table_number'] ?? 'Mang về' ?></td>
                <td><?= htmlspecialchars($o['customer_name'] ?? 'Vãng lai') ?></td>
                <td><strong><?= number_format($o['total']) ?>đ</strong></td>
                <td><span class="badge-status <?= $s[1] ?>"><?= $s[0] ?></span></td>
                <td><?= date('d/m H:i', strtotime($o['created_at'])) ?></td>
                <td style="white-space: nowrap;">
                  <a href="?action=view&id=<?= $o['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
                  <?php if ($o['status'] === 'dang_cho'): ?>
                  <form method="POST" style="display:inline;"><input type="hidden" name="form_action" value="update_status"><input type="hidden" name="id" value="<?= $o['id'] ?>"><input type="hidden" name="status" value="dang_nau"><button class="btn btn-sm btn-warning"><i class="fas fa-fire"></i></button></form>
                  <?php elseif ($o['status'] === 'dang_nau'): ?>
                  <form method="POST" style="display:inline;"><input type="hidden" name="form_action" value="update_status"><input type="hidden" name="id" value="<?= $o['id'] ?>"><input type="hidden" name="status" value="hoan_thanh"><button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button></form>
                  <?php elseif ($o['status'] === 'hoan_thanh'): ?>
                  <form method="POST" style="display:inline;"><input type="hidden" name="form_action" value="update_status"><input type="hidden" name="id" value="<?= $o['id'] ?>"><input type="hidden" name="status" value="da_thanh_toan"><button class="btn btn-sm btn-primary"><i class="fas fa-money-bill"></i></button></form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
function addItemRow() {
  const container = document.getElementById('itemsContainer');
  const row = container.querySelector('.item-row').cloneNode(true);
  row.querySelector('select').value = '';
  row.querySelector('input[name="qty[]"]').value = 1;
  row.querySelector('input[name="item_price[]"]').value = '';
  container.appendChild(row);
}
function updatePrice(sel) {
  const opt = sel.options[sel.selectedIndex];
  const price = opt.dataset.price || '';
  sel.closest('.item-row').querySelector('input[name="item_price[]"]').value = price;
}
</script>
</body>
</html>
