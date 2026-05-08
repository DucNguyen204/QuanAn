<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../classes/DiningTable.php';

$tableModel = new DiningTable();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create') {
        $tableModel->create([
            'table_number' => trim($_POST['table_number']),
            'capacity'     => intval($_POST['capacity']),
            'location'     => trim($_POST['location']) ?: null,
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm bàn mới!';
    }

    if ($act === 'update_status') {
        $tableModel->updateStatus(intval($_POST['id']), $_POST['status']);
        $_SESSION['flash_msg'] = 'Đã cập nhật trạng thái bàn!';
    }

    if ($act === 'delete') {
        $tableModel->delete(intval($_POST['id']));
        $_SESSION['flash_msg'] = 'Đã xóa bàn!';
    }

    $_SESSION['flash_type'] = 'success';
    header('Location: tables.php');
    exit;
}

$tables = $tableModel->getAll();
$statusMap = [
    'trong'         => ['Trống', 'badge-success', '#27ae60'],
    'dang_su_dung'  => ['Đang dùng', 'badge-danger', '#e74c3c'],
    'da_dat'        => ['Đã đặt', 'badge-warning', '#f39c12'],
    'bao_tri'       => ['Bảo trì', 'badge-info', '#3498db'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Bàn Ăn — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .table-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; }
    .table-card {
      background: #fff; border-radius: 12px; padding: 20px; text-align: center;
      border: 2px solid #eee; transition: all 0.2s; position: relative;
    }
    .table-card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
    .table-number { font-size: 1.6rem; font-weight: 700; color: #1a1a1a; }
    .table-cap { font-size: 0.82rem; color: #888; margin: 4px 0; }
    .table-loc { font-size: 0.75rem; color: #aaa; }
    .table-status-dot {
      width: 10px; height: 10px; border-radius: 50%;
      position: absolute; top: 12px; right: 12px;
    }
    .table-actions { margin-top: 12px; display: flex; gap: 4px; justify-content: center; }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-chair"></i> Quản Lý Bàn Ăn</h1>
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
          <div class="stat-icon blue"><i class="fas fa-chair"></i></div>
          <div class="stat-info"><h3><?= count($tables) ?></h3><p>Tổng bàn</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($tables, fn($t) => $t['status'] === 'trong')) ?></h3><p>Trống</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-fire"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($tables, fn($t) => $t['status'] === 'dang_su_dung')) ?></h3><p>Đang dùng</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-calendar-check"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($tables, fn($t) => $t['status'] === 'da_dat')) ?></h3><p>Đã đặt</p></div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 2.5fr 1fr; gap: 24px;">
        <!-- Sơ đồ bàn -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-th"></i> Sơ Đồ Bàn</h3></div>
          <div class="card-body">
            <div class="table-grid">
              <?php foreach ($tables as $t):
                $s = $statusMap[$t['status']] ?? ['?', 'badge-info', '#999'];
              ?>
              <div class="table-card" style="border-color: <?= $s[2] ?>20;">
                <div class="table-status-dot" style="background: <?= $s[2] ?>;"></div>
                <div class="table-number"><?= $t['table_number'] ?></div>
                <div class="table-cap"><i class="fas fa-user"></i> <?= $t['capacity'] ?> chỗ</div>
                <div class="table-loc"><?= $t['location'] ?? '' ?></div>
                <span class="badge-status <?= $s[1] ?>" style="margin-top: 8px; display: inline-block;"><?= $s[0] ?></span>
                <div class="table-actions">
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="form_action" value="update_status">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <select name="status" onchange="this.form.submit()" style="font-size: 0.72rem; padding: 4px 6px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer;">
                      <?php foreach ($statusMap as $key => $val): ?>
                      <option value="<?= $key ?>" <?= $t['status'] === $key ? 'selected' : '' ?>><?= $val[0] ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa bàn <?= $t['table_number'] ?>?')">
                    <input type="hidden" name="form_action" value="delete">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button class="btn btn-sm btn-outline" style="padding: 4px 8px;"><i class="fas fa-trash" style="font-size: 0.7rem;"></i></button>
                  </form>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Form thêm bàn -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-plus"></i> Thêm Bàn</h3></div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="form_action" value="create">
              <div class="form-group">
                <label>Số bàn *</label>
                <input type="text" name="table_number" class="form-control" required placeholder="B11">
              </div>
              <div class="form-group">
                <label>Sức chứa *</label>
                <input type="number" name="capacity" class="form-control" required value="4" min="1">
              </div>
              <div class="form-group">
                <label>Vị trí</label>
                <select name="location" class="form-control">
                  <option value="Trong nhà">Trong nhà</option>
                  <option value="Ngoài sân">Ngoài sân</option>
                  <option value="Phòng VIP">Phòng VIP</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Thêm Bàn
              </button>
            </form>
          </div>

          <!-- Chú thích -->
          <div class="card-body" style="border-top: 1px solid var(--admin-border); padding-top: 16px;">
            <p style="font-size: 0.78rem; font-weight: 700; color: #666; margin-bottom: 10px;">Chú thích:</p>
            <?php foreach ($statusMap as $key => $val): ?>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
              <div style="width: 10px; height: 10px; border-radius: 50%; background: <?= $val[2] ?>;"></div>
              <span style="font-size: 0.8rem; color: #666;"><?= $val[0] ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
