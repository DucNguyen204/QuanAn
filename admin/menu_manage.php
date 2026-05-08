<?php
require_once __DIR__ . '/../includes/auth.php';
auth_require();

require_once __DIR__ . '/../classes/MenuItem.php';
require_once __DIR__ . '/../classes/Category.php';

$menuModel = new MenuItem();
$catModel  = new Category();
$user = auth_user();

// Xử lý hành động
$action  = $_GET['action'] ?? 'list';
$message = $_SESSION['flash_msg'] ?? '';
$msgType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

// ===== XỬ LÝ POST =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['form_action'] ?? '';

    if ($act === 'create' || $act === 'update') {
        $data = [
            'category_id'  => intval($_POST['category_id']),
            'name'         => trim($_POST['name']),
            'slug'         => trim($_POST['slug']),
            'description'  => trim($_POST['description']),
            'price'        => intval(str_replace(['.', ','], '', $_POST['price'])),
            'badge'        => $_POST['badge'] ?: null,
            'badge_text'   => $_POST['badge_text'] ?: null,
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
            'sort_order'   => intval($_POST['sort_order']),
            'image'        => $_POST['current_image'] ?? null,
        ];

        // Upload ảnh
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../assets/images/';
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed)) {
                $filename = 'dish_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $data['image'] = $filename;
            }
        }

        if ($act === 'create') {
            $menuModel->create($data);
            $_SESSION['flash_msg'] = 'Đã thêm món ăn "' . $data['name'] . '" thành công!';
        } else {
            $id = intval($_POST['id']);
            $menuModel->update($id, $data);
            $_SESSION['flash_msg'] = 'Đã cập nhật món ăn "' . $data['name'] . '"!';
        }
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'delete') {
        $id = intval($_POST['id']);
        $item = $menuModel->getById($id);
        $menuModel->delete($id);
        $_SESSION['flash_msg'] = 'Đã xóa món "' . ($item['name'] ?? '') . '"!';
        $_SESSION['flash_type'] = 'success';
    }

    // Xử lý danh mục
    if ($act === 'cat_create') {
        $catModel->create([
            'name' => trim($_POST['cat_name']),
            'slug' => trim($_POST['cat_slug']),
            'icon' => trim($_POST['cat_icon']) ?: null,
            'description' => trim($_POST['cat_desc']) ?: null,
            'sort_order' => intval($_POST['cat_order']),
        ]);
        $_SESSION['flash_msg'] = 'Đã thêm danh mục thành công!';
        $_SESSION['flash_type'] = 'success';
    }

    if ($act === 'cat_delete') {
        $catModel->delete(intval($_POST['cat_id']));
        $_SESSION['flash_msg'] = 'Đã xóa danh mục!';
        $_SESSION['flash_type'] = 'success';
    }

    header('Location: menu_manage.php');
    exit;
}

// Lấy dữ liệu
$categories = $catModel->getAll();
$items = $menuModel->getAll();
$editItem = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $editItem = $menuModel->getById(intval($_GET['id']));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản Lý Thực Đơn — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>

  <div class="main-content">
    <div class="admin-topbar">
      <h1><i class="fas fa-utensils"></i> Quản Lý Thực Đơn</h1>
      <div class="topbar-right">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= mb_substr($user['full_name'], 0, 1) ?></div>
          <div>
            <div class="topbar-name"><?= $user['full_name'] ?></div>
            <div class="topbar-role"><?= $user['role'] ?></div>
          </div>
        </div>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </div>

    <div class="page-content">

      <?php if ($message): ?>
      <div class="alert alert-<?= $msgType ?>">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
      </div>
      <?php endif; ?>

      <!-- THỐNG KÊ NHANH -->
      <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-utensils"></i></div>
          <div class="stat-info">
            <h3><?= count($items) ?></h3>
            <p>Tổng món ăn</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-folder"></i></div>
          <div class="stat-info">
            <h3><?= count($categories) ?></h3>
            <p>Danh mục</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
          <div class="stat-info">
            <h3><?= count(array_filter($items, fn($i) => $i['is_available'])) ?></h3>
            <p>Đang bán</p>
          </div>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- FORM THÊM/SỬA MÓN -->
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-<?= $editItem ? 'edit' : 'plus' ?>"></i> <?= $editItem ? 'Sửa Món Ăn' : 'Thêm Món Mới' ?></h3>
            <?php if ($editItem): ?>
            <a href="menu_manage.php" class="btn btn-sm btn-outline">✕ Hủy</a>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <input type="hidden" name="form_action" value="<?= $editItem ? 'update' : 'create' ?>">
              <?php if ($editItem): ?>
              <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
              <input type="hidden" name="current_image" value="<?= $editItem['image'] ?>">
              <?php endif; ?>

              <div class="form-group">
                <label>Tên món ăn *</label>
                <input type="text" name="name" class="form-control" required
                       value="<?= htmlspecialchars($editItem['name'] ?? '') ?>"
                       oninput="this.form.slug.value=this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d').replace(/Đ/g,'D').replace(/[^a-z0-9]+/g,'-').replace(/(^-|-$)/g,'')">
              </div>

              <div class="form-group">
                <label>Đường dẫn</label>
                <input type="text" name="slug" class="form-control"
                       value="<?= htmlspecialchars($editItem['slug'] ?? '') ?>">
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Danh mục *</label>
                  <select name="category_id" class="form-control" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($editItem['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                      <?= $cat['name'] ?>
                    </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Giá (VNĐ) *</label>
                  <input type="text" name="price" class="form-control" required
                         value="<?= $editItem ? number_format($editItem['price'], 0, '', '.') : '' ?>"
                         placeholder="75.000">
                </div>
              </div>

              <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
              </div>

              <div class="form-group">
                <label>Hình ảnh</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <?php if (!empty($editItem['image'])): ?>
                <div style="margin-top: 8px;">
                  <img src="../assets/images/<?= $editItem['image'] ?>" style="height: 60px; border-radius: 8px;">
                  <small style="color: #999;"> (<?= $editItem['image'] ?>)</small>
                </div>
                <?php endif; ?>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Nhãn nổi bật</label>
                  <select name="badge" class="form-control">
                    <option value="">Không có</option>
                    <option value="hot" <?= ($editItem['badge'] ?? '') === 'hot' ? 'selected' : '' ?>>🔥 Hot</option>
                    <option value="new" <?= ($editItem['badge'] ?? '') === 'new' ? 'selected' : '' ?>>✨ Mới</option>
                    <option value="popular" <?= ($editItem['badge'] ?? '') === 'popular' ? 'selected' : '' ?>>⭐ Phổ Biến</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Nội dung nhãn</label>
                  <input type="text" name="badge_text" class="form-control"
                         value="<?= htmlspecialchars($editItem['badge_text'] ?? '') ?>" placeholder="🔥 Hot">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Thứ tự sắp xếp</label>
                  <input type="number" name="sort_order" class="form-control" value="<?= $editItem['sort_order'] ?? 0 ?>">
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end; padding-bottom: 4px;">
                  <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_available" style="accent-color: var(--admin-primary); width: 18px; height: 18px;"
                           <?= ($editItem['is_available'] ?? 1) ? 'checked' : '' ?>>
                    Đang bán
                  </label>
                </div>
              </div>

              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
                <i class="fas fa-save"></i> <?= $editItem ? 'Cập Nhật' : 'Thêm Món' ?>
              </button>
            </form>
          </div>
        </div>

        <!-- QUẢN LÝ DANH MỤC -->
        <div>
          <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
              <h3><i class="fas fa-folder-plus"></i> Thêm Danh Mục</h3>
            </div>
            <div class="card-body">
              <form method="POST">
                <input type="hidden" name="form_action" value="cat_create">
                <div class="form-row">
                  <div class="form-group">
                    <label>Tên danh mục</label>
                    <input type="text" name="cat_name" class="form-control" required placeholder="Ví dụ: Món xào">
                  </div>
                  <div class="form-group">
                    <label>Đường dẫn</label>
                    <input type="text" name="cat_slug" class="form-control" required placeholder="mon-xao">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label>Biểu tượng (FA)</label>
                    <input type="text" name="cat_icon" class="form-control" placeholder="fa-fire">
                  </div>
                  <div class="form-group">
                    <label>Thứ tự</label>
                    <input type="number" name="cat_order" class="form-control" value="0">
                  </div>
                </div>
                <div class="form-group">
                  <label>Mô tả</label>
                  <input type="text" name="cat_desc" class="form-control" placeholder="Mô tả ngắn...">
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Thêm</button>
              </form>
            </div>
          </div>

          <!-- Danh sách danh mục -->
          <div class="card">
            <div class="card-header">
              <h3><i class="fas fa-list"></i> Danh Mục (<?= count($categories) ?>)</h3>
            </div>
            <div class="card-body" style="padding: 0;">
              <table class="admin-table">
                <thead>
                  <tr><th>Tên</th><th>Đường dẫn</th><th>SL Món</th><th></th></tr>
                </thead>
                <tbody>
                  <?php foreach ($categories as $cat):
                    $catCount = count(array_filter($items, fn($i) => $i['category_id'] == $cat['id']));
                  ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
                    <td><span style="color: var(--admin-muted); font-size: 0.8rem;"><?= $cat['slug'] ?></span></td>
                    <td><?= $catCount ?> món</td>
                    <td>
                      <?php if ($catCount == 0): ?>
                      <form method="POST" style="display: inline;" onsubmit="return confirm('Xóa danh mục này?')">
                        <input type="hidden" name="form_action" value="cat_delete">
                        <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                      </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- DANH SÁCH MÓN ĂN -->
      <div class="card" style="margin-top: 24px;">
        <div class="card-header">
          <h3><i class="fas fa-list-ul"></i> Danh Sách Món Ăn (<?= count($items) ?>)</h3>
        </div>
        <div class="card-body" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Ảnh</th>
                <th>Tên món</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Nhãn</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <?php if ($item['image']): ?>
                  <img src="../assets/images/<?= $item['image'] ?>" style="width: 48px; height: 48px; border-radius: 8px; object-fit: cover;">
                  <?php else: ?>
                  <div style="width: 48px; height: 48px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ccc;"><i class="fas fa-image"></i></div>
                  <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                <td><span class="badge-status badge-info"><?= $item['cat_label'] ?></span></td>
                <td><strong><?= number_format($item['price']) ?>đ</strong></td>
                <td>
                  <?php if ($item['badge']): ?>
                  <span class="badge-status badge-warning"><?= $item['badge_text'] ?></span>
                  <?php else: ?>
                  <span style="color: #ccc;">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge-status <?= $item['is_available'] ? 'badge-success' : 'badge-danger' ?>">
                    <?= $item['is_available'] ? 'Đang bán' : 'Ngừng bán' ?>
                  </span>
                </td>
                <td>
                  <a href="menu_manage.php?action=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-outline" title="Sửa">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form method="POST" style="display: inline;" onsubmit="return confirm('Xóa món &quot;<?= htmlspecialchars($item['name']) ?>&quot;?')">
                    <input type="hidden" name="form_action" value="delete">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button class="btn btn-sm btn-danger" title="Xóa"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
</body>
</html>
