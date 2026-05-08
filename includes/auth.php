<?php
/**
 * auth.php — Hàm xác thực và phân quyền
 */
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';

/**
 * Đăng nhập
 */
function auth_login($username, $password) {
    $userModel = new User();
    $user = $userModel->getByUsername($username);

    if ($user && password_verify($password, $user['password'])) {
        if (!$user['is_active']) return ['success' => false, 'message' => 'Tài khoản đã bị khóa.'];

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role_name'];
        $_SESSION['role_id']   = $user['role_id'];

        $userModel->updateLastLogin($user['id']);
        return ['success' => true];
    }
    return ['success' => false, 'message' => 'Sai tên đăng nhập hoặc mật khẩu.'];
}

/**
 * Đăng xuất
 */
function auth_logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}

/**
 * Kiểm tra đã đăng nhập chưa
 */
function auth_check() {
    return isset($_SESSION['user_id']);
}

/**
 * Yêu cầu đăng nhập — redirect nếu chưa login
 */
function auth_require() {
    if (!auth_check()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Lấy thông tin user hiện tại
 */
function auth_user() {
    if (!auth_check()) return null;
    return [
        'id'        => $_SESSION['user_id'],
        'username'  => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'role'      => $_SESSION['role'],
        'role_id'   => $_SESSION['role_id'],
    ];
}

/**
 * Kiểm tra quyền theo vai trò
 * @param array $allowedRoles — Danh sách vai trò được phép
 */
function auth_hasRole($allowedRoles) {
    if (!auth_check()) return false;
    return in_array($_SESSION['role'], $allowedRoles);
}

/**
 * Yêu cầu quyền — redirect nếu không đủ quyền
 */
function auth_requireRole($allowedRoles) {
    auth_require();
    if (!auth_hasRole($allowedRoles)) {
        http_response_code(403);
        die('<h1>403 — Không có quyền truy cập</h1><p>Bạn không có quyền truy cập trang này.</p><a href="index.php">Quay lại Dashboard</a>');
    }
}

// Hằng số vai trò để dùng nhanh
define('ROLE_ADMIN',     'giam_doc');
define('ROLE_ACCOUNTANT','truong_phong_ke_toan');
define('ROLE_CHEF',      'truong_phong_am_thuc');
define('ROLE_CASHIER',   'thu_ngan');
define('ROLE_WAITER',    'phuc_vu');
define('ROLE_CLEANER',   'lao_cong');

// Nhóm quyền
define('ROLES_MANAGEMENT', [ROLE_ADMIN, ROLE_ACCOUNTANT, ROLE_CHEF]);
define('ROLES_ALL_STAFF',  [ROLE_ADMIN, ROLE_ACCOUNTANT, ROLE_CHEF, ROLE_CASHIER, ROLE_WAITER, ROLE_CLEANER]);
