<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../classes/Customer.php';

$cusModel = new Customer();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create') {
        $cusModel->create([
            'full_name'     => trim($_POST['full_name']),
            'phone'         => trim($_POST['phone']),
            'email'         => trim($_POST['email']) ?: null,
            'customer_type' => $_POST['customer_type'],
            'notes'         => trim($_POST['notes']) ?: null,
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm khách hàng mới!';
    }

    if ($act === 'update') {
        $cusModel->update(intval($_POST['id']), [
            'full_name'     => trim($_POST['full_name']),
            'phone'         => trim($_POST['phone']),
            'email'         => trim($_POST['email']) ?: null,
            'customer_type' => $_POST['customer_type'],
            'notes'         => trim($_POST['notes']) ?: null,
        ]);
        $_SESSION['flash_msg'] = 'Đã cập nhật khách hàng!';
    }

    if ($act === 'delete') {
        $cusModel->delete(intval($_POST['id']));
        $_SESSION['flash_msg'] = 'Đã xóa khách hàng!';
    }

    $_SESSION['flash_type'] = 'success';
    header('Location: customers.php');
    exit;
}

$customers = $cusModel->getAll();
$editCus = null;
if (isset($_GET['edit'])) $editCus = $cusModel->getById(intval($_GET['edit']));

$typeMap = ['vang_lai' => 'Vãng lai', 'quen' => 'Khách quen', 'vip' => 'VIP'];
$typeBadge = ['vang_lai' => 'badge-info', 'quen' => 'badge-warning', 'vip' => 'badge-success'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Khách Hàng — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-users"></i> Quản Lý Khách Hàng</h1>
      <div class="topbar-right">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= mb_substr($user['full_name'], 0, 1) ?></div>
          <div><div class="topbar-name"><?= $user['full_name'] ?></div><div class="topbar-role"><?= $user['role'] ?></div></div>
        </div>
      </div>
    </div>
    <div class="page-content">
      <?php if ($message): ?>
      <div class="alert alert-<?= $msgType ?>"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <!-- Thống kê -->
      <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 24px;">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-users"></i></div>
          <div class="stat-info"><h3><?= count($customers) ?></h3><p>Tổng khách hàng</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-crown"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($customers, fn($c) => $c['customer_type'] === 'vip')) ?></h3><p>VIP</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-heart"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($customers, fn($c) => $c['customer_type'] === 'quen')) ?></h3><p>Khách quen</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-user"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($customers, fn($c) => $c['customer_type'] === 'vang_lai')) ?></h3><p>Vãng lai</p></div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Danh sách -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-list"></i> Danh Sách Khách Hàng</h3></div>
          <div class="card-body" style="padding: 0; overflow-x: auto;">
            <table class="admin-table">
              <thead>
                <tr><th>Họ tên</th><th>SĐT</th><th>Thư điện tử</th><th>Loại</th><th>Số lần đến</th><th>Tổng chi</th><th></th></tr>
              </thead>
              <tbody>
                <?php foreach ($customers as $c): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($c['full_name']) ?></strong></td>
                  <td><?= $c['phone'] ?></td>
                  <td><?= $c['email'] ?: '<span style="color:#ccc">—</span>' ?></td>
                  <td><span class="badge-status <?= $typeBadge[$c['customer_type']] ?>"><?= $typeMap[$c['customer_type']] ?></span></td>
                  <td><?= $c['total_visits'] ?></td>
                  <td><?= number_format($c['total_spent']) ?>đ</td>
                  <td style="white-space: nowrap;">
                    <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-edit"></i></a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa khách hàng này?')">
                      <input type="hidden" name="form_action" value="delete">
                      <input type="hidden" name="id" value="<?= $c['id'] ?>">
                      <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Form -->
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-<?= $editCus ? 'edit' : 'user-plus' ?>"></i> <?= $editCus ? 'Sửa Khách Hàng' : 'Thêm Khách Hàng' ?></h3>
            <?php if ($editCus): ?><a href="customers.php" class="btn btn-sm btn-outline">✕ Hủy</a><?php endif; ?>
          </div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="form_action" value="<?= $editCus ? 'update' : 'create' ?>">
              <?php if ($editCus): ?><input type="hidden" name="id" value="<?= $editCus['id'] ?>"><?php endif; ?>

              <div class="form-group">
                <label>Họ tên *</label>
                <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($editCus['full_name'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Số điện thoại *</label>
                <input type="tel" name="phone" class="form-control" required value="<?= $editCus['phone'] ?? '' ?>">
              </div>
              <div class="form-group">
                <label>Thư điện tử</label>
                <input type="email" name="email" class="form-control" value="<?= $editCus['email'] ?? '' ?>">
              </div>
              <div class="form-group">
                <label>Loại khách</label>
                <select name="customer_type" class="form-control">
                  <option value="vang_lai" <?= ($editCus['customer_type'] ?? '') === 'vang_lai' ? 'selected' : '' ?>>Vãng lai</option>
                  <option value="quen" <?= ($editCus['customer_type'] ?? '') === 'quen' ? 'selected' : '' ?>>Khách quen</option>
                  <option value="vip" <?= ($editCus['customer_type'] ?? '') === 'vip' ? 'selected' : '' ?>>VIP</option>
                </select>
              </div>
              <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="notes" class="form-control" rows="2"><?= htmlspecialchars($editCus['notes'] ?? '') ?></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-save"></i> <?= $editCus ? 'Cập Nhật' : 'Thêm Khách Hàng' ?>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
