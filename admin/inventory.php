<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
auth_requireRole(ROLES_MANAGEMENT);
require_once __DIR__ . '/../classes/Inventory.php';

$invModel = new Inventory();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create') {
        $invModel->create([
            'name'         => trim($_POST['name']),
            'unit'         => trim($_POST['unit']),
            'quantity'     => floatval($_POST['quantity']),
            'min_quantity' => floatval($_POST['min_quantity']),
            'unit_price'   => intval(str_replace(['.', ','], '', $_POST['unit_price'])),
            'category'     => trim($_POST['category']) ?: null,
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm nguyên liệu mới!';
    }

    if ($act === 'import') {
        $invModel->import([
            'inventory_id' => intval($_POST['inventory_id']),
            'user_id'      => $user['id'],
            'quantity'     => floatval($_POST['import_qty']),
            'unit_price'   => intval(str_replace(['.', ','], '', $_POST['import_price'])),
            'supplier'     => trim($_POST['supplier']) ?: null,
            'note'         => trim($_POST['import_note']) ?: null,
            'import_date'  => $_POST['import_date'],
        ]);
        $_SESSION['flash_msg'] = 'Đã nhập kho thành công!';
    }

    if ($act === 'delete') {
        $invModel->delete(intval($_POST['id']));
        $_SESSION['flash_msg'] = 'Đã xóa nguyên liệu!';
    }

    $_SESSION['flash_type'] = 'success';
    header('Location: inventory.php');
    exit;
}

$items = $invModel->getAll();
$lowStock = $invModel->getLowStock();
$history = $invModel->getImportHistory();
$tab = $_GET['tab'] ?? 'stock';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kho Nguyên Liệu — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .tab-nav { display: flex; gap: 4px; margin-bottom: 20px; }
    .tab-nav a { padding: 10px 20px; border-radius: 8px; font-size: 0.88rem; font-weight: 600; color: var(--admin-muted); background: var(--admin-card); border: 1px solid var(--admin-border); transition: all 0.2s; }
    .tab-nav a.active { background: var(--admin-primary); color: #fff; border-color: var(--admin-primary); }
    .low-stock { background: #fff5f0; }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-box"></i> Kho Nguyên Liệu</h1>
      <div class="topbar-right">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= mb_substr($user['full_name'], 0, 1) ?></div>
          <div><div class="topbar-name"><?= $user['full_name'] ?></div></div>
        </div>
      </div>
    </div>
    <div class="page-content">
      <?php if ($message): ?>
      <div class="alert alert-<?= $msgType ?>"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-box"></i></div>
          <div class="stat-info"><h3><?= count($items) ?></h3><p>Nguyên liệu</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
          <div class="stat-info"><h3><?= count($lowStock) ?></h3><p>Sắp hết</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-truck"></i></div>
          <div class="stat-info"><h3><?= count($history) ?></h3><p>Lần nhập kho</p></div>
        </div>
      </div>

      <div class="tab-nav">
        <a href="?tab=stock" class="<?= $tab === 'stock' ? 'active' : '' ?>"><i class="fas fa-boxes-stacked"></i> Tồn kho</a>
        <a href="?tab=import" class="<?= $tab === 'import' ? 'active' : '' ?>"><i class="fas fa-truck"></i> Nhập kho</a>
        <a href="?tab=add" class="<?= $tab === 'add' ? 'active' : '' ?>"><i class="fas fa-plus"></i> Thêm mới</a>
        <a href="?tab=history" class="<?= $tab === 'history' ? 'active' : '' ?>"><i class="fas fa-history"></i> Lịch sử</a>
      </div>

      <?php if ($tab === 'stock'): ?>
      <div class="card">
        <div class="card-header"><h3><i class="fas fa-boxes-stacked"></i> Tồn Kho</h3></div>
        <div class="card-body" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead><tr><th>Nguyên liệu</th><th>Phân loại</th><th>Tồn kho</th><th>Tối thiểu</th><th>Đơn giá</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($items as $item):
                $isLow = $item['quantity'] <= $item['min_quantity'];
              ?>
              <tr class="<?= $isLow ? 'low-stock' : '' ?>">
                <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                <td><span style="color: var(--admin-muted); font-size: 0.82rem;"><?= $item['category'] ?? '—' ?></span></td>
                <td><strong><?= $item['quantity'] ?> <?= $item['unit'] ?></strong></td>
                <td><?= $item['min_quantity'] ?> <?= $item['unit'] ?></td>
                <td><?= number_format($item['unit_price']) ?>đ/<?= $item['unit'] ?></td>
                <td>
                  <span class="badge-status <?= $isLow ? 'badge-danger' : 'badge-success' ?>">
                    <?= $isLow ? '⚠ Sắp hết' : '✓ Đủ' ?>
                  </span>
                </td>
                <td>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa?')">
                    <input type="hidden" name="form_action" value="delete">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button class="btn btn-sm btn-outline"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php elseif ($tab === 'import'): ?>
      <div class="card">
        <div class="card-header"><h3><i class="fas fa-truck"></i> Nhập Kho</h3></div>
        <div class="card-body">
          <form method="POST">
            <input type="hidden" name="form_action" value="import">
            <div class="form-group">
              <label>Nguyên liệu *</label>
              <select name="inventory_id" class="form-control" required>
                <option value="">-- Chọn --</option>
                <?php foreach ($items as $item): ?>
                <option value="<?= $item['id'] ?>"><?= $item['name'] ?> (tồn: <?= $item['quantity'] ?> <?= $item['unit'] ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Số lượng *</label><input type="number" name="import_qty" class="form-control" required step="0.1" min="0.1"></div>
              <div class="form-group"><label>Đơn giá (VNĐ) *</label><input type="text" name="import_price" class="form-control" required placeholder="350.000"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Nhà cung cấp</label><input type="text" name="supplier" class="form-control"></div>
              <div class="form-group"><label>Ngày nhập *</label><input type="date" name="import_date" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
            </div>
            <div class="form-group"><label>Ghi chú</label><textarea name="import_note" class="form-control" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;"><i class="fas fa-truck"></i> Nhập Kho</button>
          </form>
        </div>
      </div>

      <?php elseif ($tab === 'add'): ?>
      <div class="card">
        <div class="card-header"><h3><i class="fas fa-plus"></i> Thêm Nguyên Liệu Mới</h3></div>
        <div class="card-body">
          <form method="POST">
            <input type="hidden" name="form_action" value="create">
            <div class="form-row">
              <div class="form-group"><label>Tên nguyên liệu *</label><input type="text" name="name" class="form-control" required></div>
              <div class="form-group"><label>Đơn vị *</label><input type="text" name="unit" class="form-control" required placeholder="kg, lít, lon..."></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Số lượng ban đầu</label><input type="number" name="quantity" class="form-control" value="0" step="0.1"></div>
              <div class="form-group"><label>Tồn kho tối thiểu</label><input type="number" name="min_quantity" class="form-control" value="0" step="0.1"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Đơn giá (VNĐ)</label><input type="text" name="unit_price" class="form-control" placeholder="350.000"></div>
              <div class="form-group">
                <label>Phân loại</label>
                <select name="category" class="form-control">
                  <option value="">-- Chọn --</option>
                  <option>Thịt</option><option>Hải sản</option><option>Rau củ</option>
                  <option>Tinh bột</option><option>Gia vị</option><option>Đồ uống</option><option>Khác</option>
                </select>
              </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;"><i class="fas fa-plus"></i> Thêm</button>
          </form>
        </div>
      </div>

      <?php else: ?>
      <div class="card">
        <div class="card-header"><h3><i class="fas fa-history"></i> Lịch Sử Nhập Kho</h3></div>
        <div class="card-body" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead><tr><th>Ngày</th><th>Nguyên liệu</th><th>SL</th><th>Đơn giá</th><th>Tổng</th><th>NCC</th><th>Người nhập</th></tr></thead>
            <tbody>
              <?php foreach ($history as $h): ?>
              <tr>
                <td><?= date('d/m/Y', strtotime($h['import_date'])) ?></td>
                <td><strong><?= htmlspecialchars($h['item_name']) ?></strong></td>
                <td><?= $h['quantity'] ?> <?= $h['unit'] ?></td>
                <td><?= number_format($h['unit_price']) ?>đ</td>
                <td><strong><?= number_format($h['total_price']) ?>đ</strong></td>
                <td><?= htmlspecialchars($h['supplier'] ?? '—') ?></td>
                <td><?= htmlspecialchars($h['imported_by'] ?? '—') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
