<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();
auth_requireRole([ROLE_ADMIN]);
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Role.php';

$userModel = new User();
$roleModel = new Role();
$user = auth_user();

$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create') {
        $userModel->create([
            'username'  => trim($_POST['username']),
            'password'  => $_POST['password'],
            'full_name' => trim($_POST['full_name']),
            'email'     => trim($_POST['email']) ?: null,
            'phone'     => trim($_POST['phone']) ?: null,
            'role_id'   => intval($_POST['role_id']),
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm nhân viên mới!';
    }

    if ($act === 'update') {
        $data = [
            'full_name' => trim($_POST['full_name']),
            'email'     => trim($_POST['email']) ?: null,
            'phone'     => trim($_POST['phone']) ?: null,
            'role_id'   => intval($_POST['role_id']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        $userModel->update(intval($_POST['id']), $data);

        // Đổi mật khẩu nếu có nhập
        if (!empty($_POST['password'])) {
            $db = Database::getInstance()->getConnection();
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->execute([$hash, intval($_POST['id'])]);
        }
        $_SESSION['flash_msg'] = 'Đã cập nhật nhân viên!';
    }

    if ($act === 'toggle_active') {
        $target = $userModel->getById(intval($_POST['id']));
        if ($target) {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("UPDATE users SET is_active = NOT is_active WHERE id=?");
            $stmt->execute([intval($_POST['id'])]);
        }
        $_SESSION['flash_msg'] = 'Đã thay đổi trạng thái tài khoản!';
    }

    if ($act === 'delete') {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM users WHERE id=? AND id != ?");
        $stmt->execute([intval($_POST['id']), $user['id']]);
        $_SESSION['flash_msg'] = 'Đã xóa tài khoản!';
    }

    $_SESSION['flash_type'] = 'success';
    header('Location: users.php');
    exit;
}

$users = $userModel->getAll();
$roles = $roleModel->getAll();
$editUser = null;
if (isset($_GET['edit'])) $editUser = $userModel->getById(intval($_GET['edit']));

$roleLabels = [
    'giam_doc' => ['Giám đốc', 'badge-danger'],
    'truong_phong_ke_toan' => ['TP Kế toán', 'badge-warning'],
    'truong_phong_am_thuc' => ['TP Ẩm thực', 'badge-warning'],
    'thu_ngan' => ['Thu ngân', 'badge-info'],
    'phuc_vu' => ['Phục vụ', 'badge-info'],
    'lao_cong' => ['Lao công', 'badge-info'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Người Dùng — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-user-cog"></i> Quản Lý Người Dùng</h1>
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
          <div class="stat-icon blue"><i class="fas fa-users"></i></div>
          <div class="stat-info"><h3><?= count($users) ?></h3><p>Tổng nhân viên</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($users, fn($u) => $u['is_active'])) ?></h3><p>Đang hoạt động</p></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-user-lock"></i></div>
          <div class="stat-info"><h3><?= count(array_filter($users, fn($u) => !$u['is_active'])) ?></h3><p>Đã khóa</p></div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Danh sách -->
        <div class="card">
          <div class="card-header"><h3><i class="fas fa-list"></i> Danh Sách Nhân Viên</h3></div>
          <div class="card-body" style="padding: 0; overflow-x: auto;">
            <table class="admin-table">
              <thead><tr><th>Nhân viên</th><th>Tên đăng nhập</th><th>Vai trò</th><th>Trạng thái</th><th>Đăng nhập cuối</th><th></th></tr></thead>
              <tbody>
                <?php foreach ($users as $u):
                  $rl = $roleLabels[$u['role_name']] ?? [$u['role_name'], 'badge-info'];
                ?>
                <tr style="<?= !$u['is_active'] ? 'opacity: 0.5;' : '' ?>">
                  <td>
                    <strong><?= htmlspecialchars($u['full_name']) ?></strong><br>
                    <small style="color: var(--admin-muted);"><?= $u['email'] ?? $u['phone'] ?? '' ?></small>
                  </td>
                  <td><code><?= $u['username'] ?></code></td>
                  <td><span class="badge-status <?= $rl[1] ?>"><?= $rl[0] ?></span></td>
                  <td>
                    <span class="badge-status <?= $u['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                      <?= $u['is_active'] ? 'Hoạt động' : 'Đã khóa' ?>
                    </span>
                  </td>
                  <td style="font-size: 0.8rem; color: var(--admin-muted);"><?= $u['last_login'] ? date('d/m H:i', strtotime($u['last_login'])) : '—' ?></td>
                  <td style="white-space: nowrap;">
                    <a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-edit"></i></a>
                    <?php if ($u['id'] != $user['id']): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="form_action" value="toggle_active">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <button class="btn btn-sm <?= $u['is_active'] ? 'btn-warning' : 'btn-success' ?>" title="<?= $u['is_active'] ? 'Khóa' : 'Mở khóa' ?>">
                        <i class="fas fa-<?= $u['is_active'] ? 'lock' : 'unlock' ?>"></i>
                      </button>
                    </form>
                    <?php endif; ?>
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
            <h3><i class="fas fa-<?= $editUser ? 'edit' : 'user-plus' ?>"></i> <?= $editUser ? 'Sửa Nhân Viên' : 'Thêm Nhân Viên' ?></h3>
            <?php if ($editUser): ?><a href="users.php" class="btn btn-sm btn-outline">✕ Hủy</a><?php endif; ?>
          </div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="form_action" value="<?= $editUser ? 'update' : 'create' ?>">
              <?php if ($editUser): ?><input type="hidden" name="id" value="<?= $editUser['id'] ?>"><?php endif; ?>

              <div class="form-group">
                <label>Họ tên *</label>
                <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($editUser['full_name'] ?? '') ?>">
              </div>
              <?php if (!$editUser): ?>
              <div class="form-group">
                <label>Tên đăng nhập *</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <?php endif; ?>
              <div class="form-group">
                <label><?= $editUser ? 'Mật khẩu mới (để trống = không đổi)' : 'Mật khẩu *' ?></label>
                <input type="password" name="password" class="form-control" <?= $editUser ? '' : 'required' ?>>
              </div>
              <div class="form-group">
                <label>Vai trò *</label>
                <select name="role_id" class="form-control" required>
                  <?php foreach ($roles as $r): ?>
                  <option value="<?= $r['id'] ?>" <?= ($editUser['role_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                    <?= $r['description'] ?? $r['name'] ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Thư điện tử</label><input type="email" name="email" class="form-control" value="<?= $editUser['email'] ?? '' ?>"></div>
                <div class="form-group"><label>SĐT</label><input type="tel" name="phone" class="form-control" value="<?= $editUser['phone'] ?? '' ?>"></div>
              </div>
              <?php if ($editUser): ?>
              <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" style="accent-color: var(--admin-primary);" <?= $editUser['is_active'] ? 'checked' : '' ?>>
                <label style="margin: 0;">Hoạt động</label>
              </div>
              <?php endif; ?>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
                <i class="fas fa-save"></i> <?= $editUser ? 'Cập Nhật' : 'Thêm Nhân Viên' ?>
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
