<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();

require_once __DIR__ . '/../classes/Reservation.php';
require_once __DIR__ . '/../classes/DiningTable.php';

$resModel   = new Reservation();
$tableModel = new DiningTable();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'update_status') {
        $resModel->updateStatus(intval($_POST['id']), $_POST['status'], $user['id']);
        $_SESSION['flash_msg'] = 'Đã cập nhật trạng thái đặt bàn!';
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'delete') {
        $resModel->delete(intval($_POST['id']));
        $_SESSION['flash_msg'] = 'Đã xóa đặt bàn!';
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'create') {
        $resModel->create([
            'guest_name'       => trim($_POST['guest_name']),
            'guest_phone'      => trim($_POST['guest_phone']),
            'guest_count'      => intval($_POST['guest_count']),
            'table_id'         => $_POST['table_id'] ?: null,
            'reservation_date' => $_POST['reservation_date'],
            'reservation_time' => $_POST['reservation_time'],
            'note'             => trim($_POST['note']) ?: null,
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm đặt bàn mới!';
        $_SESSION['flash_type'] = 'success';
    }

    header('Location: reservations.php');
    exit;
}

$filter = $_GET['status'] ?? 'all';
if ($filter === 'all') {
    $reservations = $resModel->getAll();
} else {
    $reservations = $resModel->getByStatus($filter);
}
$tables = $tableModel->getAvailable();
$allTables = $tableModel->getAll();

$statusMap = [
    'cho_xac_nhan' => ['Chờ xác nhận', 'badge-warning', 'fas fa-clock'],
    'da_xac_nhan'  => ['Đã xác nhận', 'badge-success', 'fas fa-check'],
    'hoan_thanh'   => ['Hoàn thành', 'badge-info', 'fas fa-check-double'],
    'da_huy'       => ['Đã hủy', 'badge-danger', 'fas fa-times'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Đặt Bàn — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-calendar-check"></i> Quản Lý Đặt Bàn</h1>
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
          <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
          <div class="stat-info"><h3><?= $resModel->countPending() ?></h3><p>Chờ xác nhận</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-calendar-day"></i></div>
          <div class="stat-info"><h3><?= $resModel->countToday() ?></h3><p>Hôm nay</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-list"></i></div>
          <div class="stat-info"><h3><?= count($resModel->getAll()) ?></h3><p>Tổng đặt bàn</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-chair"></i></div>
          <div class="stat-info"><h3><?= count($tables) ?></h3><p>Bàn trống</p></div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Danh sách đặt bàn -->
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-list"></i> Danh Sách Đặt Bàn</h3>
            <div style="display: flex; gap: 6px;">
              <a href="?status=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Tất cả</a>
              <a href="?status=cho_xac_nhan" class="btn btn-sm <?= $filter === 'cho_xac_nhan' ? 'btn-warning' : 'btn-outline' ?>">Chờ</a>
              <a href="?status=da_xac_nhan" class="btn btn-sm <?= $filter === 'da_xac_nhan' ? 'btn-success' : 'btn-outline' ?>">Xác nhận</a>
              <a href="?status=hoan_thanh" class="btn btn-sm <?= $filter === 'hoan_thanh' ? 'btn-primary' : 'btn-outline' ?>">Hoàn thành</a>
            </div>
          </div>
          <div class="card-body" style="padding: 0; overflow-x: auto;">
            <?php if (empty($reservations)): ?>
            <p style="padding: 32px; text-align: center; color: var(--admin-muted);">Không có đặt bàn nào.</p>
            <?php else: ?>
            <table class="admin-table">
              <thead>
                <tr><th>Khách</th><th>SĐT</th><th>Ngày</th><th>Giờ</th><th>Số khách</th><th>Bàn</th><th>Trạng thái</th><th>Thao tác</th></tr>
              </thead>
              <tbody>
                <?php foreach ($reservations as $r):
                  $s = $statusMap[$r['status']] ?? ['?', 'badge-info', ''];
                ?>
                <tr>
                  <td><strong><?= htmlspecialchars($r['guest_name']) ?></strong></td>
                  <td><?= $r['guest_phone'] ?></td>
                  <td><?= date('d/m/Y', strtotime($r['reservation_date'])) ?></td>
                  <td><?= date('H:i', strtotime($r['reservation_time'])) ?></td>
                  <td><?= $r['guest_count'] ?></td>
                  <td><?= $r['table_number'] ?? '—' ?></td>
                  <td><span class="badge-status <?= $s[1] ?>"><?= $s[0] ?></span></td>
                  <td style="white-space: nowrap;">
                    <?php if ($r['status'] === 'cho_xac_nhan'): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="form_action" value="update_status">
                      <input type="hidden" name="id" value="<?= $r['id'] ?>">
                      <input type="hidden" name="status" value="da_xac_nhan">
                      <button class="btn btn-sm btn-success" title="Xác nhận"><i class="fas fa-check"></i></button>
                    </form>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="form_action" value="update_status">
                      <input type="hidden" name="id" value="<?= $r['id'] ?>">
                      <input type="hidden" name="status" value="da_huy">
                      <button class="btn btn-sm btn-danger" title="Hủy"><i class="fas fa-times"></i></button>
                    </form>
                    <?php elseif ($r['status'] === 'da_xac_nhan'): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="form_action" value="update_status">
                      <input type="hidden" name="id" value="<?= $r['id'] ?>">
                      <input type="hidden" name="status" value="hoan_thanh">
                      <button class="btn btn-sm btn-primary" title="Hoàn thành"><i class="fas fa-check-double"></i></button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa đặt bàn này?')">
                      <input type="hidden" name="form_action" value="delete">
                      <input type="hidden" name="id" value="<?= $r['id'] ?>">
                      <button class="btn btn-sm btn-outline" title="Xóa"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>

        <!-- Form thêm đặt bàn -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-plus"></i> Thêm Đặt Bàn</h3></div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="form_action" value="create">
              <div class="form-group">
                <label>Tên khách *</label>
                <input type="text" name="guest_name" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Số điện thoại *</label>
                <input type="tel" name="guest_phone" class="form-control" required>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label>Ngày *</label>
                  <input type="date" name="reservation_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                  <label>Giờ *</label>
                  <input type="time" name="reservation_time" class="form-control" required value="18:00">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label>Số khách</label>
                  <input type="number" name="guest_count" class="form-control" value="2" min="1">
                </div>
                <div class="form-group">
                  <label>Bàn</label>
                  <select name="table_id" class="form-control">
                    <option value="">-- Chưa xếp --</option>
                    <?php foreach ($allTables as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= $t['table_number'] ?> (<?= $t['capacity'] ?> chỗ — <?= $t['location'] ?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="note" class="form-control" rows="2"></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Thêm Đặt Bàn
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
