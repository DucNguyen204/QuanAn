<?php
require_once __DIR__ . '/../includes/auth.php';

if (auth_check()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $result = auth_login($username, $password);
        if ($result['success']) { header('Location: index.php'); exit; }
        else { $error = $result['message']; }
    } else { $error = 'Vui lòng nhập đầy đủ thông tin.'; }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Nhập — <?= SITE_NAME ?> Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Manrope', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    /* Background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: url('../assets/images/hero_banner.png') center/cover;
      filter: brightness(0.3);
      animation: slowZoom 20s ease-in-out infinite alternate;
      z-index: 0;
    }

    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background: linear-gradient(135deg, rgba(26,26,26,0.85), rgba(192,57,43,0.15), rgba(26,26,26,0.9));
      z-index: 1;
    }

    @keyframes slowZoom {
      from { transform: scale(1); }
      to { transform: scale(1.08); }
    }

    /* Center Container */
    .login-container {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 440px;
      padding: 20px;
    }

    /* Brand */
    .login-brand {
      text-align: center;
      margin-bottom: 36px;
    }

    .login-brand h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      color: #fff;
      font-weight: 700;
      line-height: 1.2;
    }

    .login-brand h1 em {
      color: #d4a849;
      font-style: italic;
    }

    .login-brand p {
      font-size: 0.85rem;
      color: rgba(255,255,255,0.5);
      margin-top: 8px;
      letter-spacing: 1px;
    }

    /* Form Card */
    .login-card {
      background: rgba(255,255,255,0.97);
      border-radius: 20px;
      padding: 40px 36px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
      backdrop-filter: blur(10px);
    }

    .form-group { margin-bottom: 20px; }

    .form-group label {
      display: block;
      font-size: 0.82rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 8px;
    }

    .input-wrap {
      position: relative;
    }

    .input-wrap > i {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: #c0392b;
      font-size: 0.85rem;
      opacity: 0.4;
      transition: opacity 0.3s;
    }

    .input-wrap:focus-within > i { opacity: 1; }

    .input-wrap input {
      width: 100%;
      padding: 14px 16px 14px 46px;
      border: 2px solid #eee;
      border-radius: 12px;
      font-family: inherit;
      font-size: 0.92rem;
      color: #333;
      background: #fdf8f3;
      outline: none;
      transition: all 0.3s;
    }

    .input-wrap input:focus {
      border-color: #c0392b;
      background: #fff;
      box-shadow: 0 0 0 4px rgba(192,57,43,0.08);
    }

    .error-msg {
      background: #fdecea;
      color: #c0392b;
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 0.85rem;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid rgba(192,57,43,0.15);
      animation: shake 0.4s ease;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-6px); }
      75% { transform: translateX(6px); }
    }

    .btn-login {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, #c0392b, #96281b);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-family: inherit;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 20px rgba(192,57,43,0.35);
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(192,57,43,0.5);
    }

    /* Footer */
    .login-back {
      text-align: center;
      margin-top: 28px;
    }

    .login-back a {
      color: rgba(255,255,255,0.5);
      font-size: 0.82rem;
      text-decoration: none;
      transition: color 0.2s;
    }

    .login-back a:hover { color: #d4a849; }

    .toggle-pw {
      position: absolute;
      right: 14px;
      top: 0;
      bottom: 0;
      background: none;
      border: none;
      color: #aaa;
      cursor: pointer;
      font-size: 0.9rem;
      padding: 0 4px;
      display: flex;
      align-items: center;
      transition: color 0.2s;
    }

    .toggle-pw:hover { color: #c0392b; }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
      font-size: 0.82rem;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: #666;
    }

    .remember-me input[type="checkbox"] {
      accent-color: #c0392b;
      width: 16px; height: 16px;
      cursor: pointer;
    }

    .login-card-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .login-card-header .card-icon {
      width: 64px; height: 64px;
      background: #fdf8f3;
      border: 2px solid #f0e6d9;
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      margin-bottom: 14px;
    }

    .login-card-header h2 {
      font-size: 1.3rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .login-card-header p {
      font-size: 0.85rem;
      color: #999;
    }

    .login-features {
      display: flex;
      justify-content: center;
      gap: 32px;
      margin-top: 24px;
    }

    .login-feat {
      text-align: center;
    }

    .login-feat i {
      display: block;
      font-size: 1.1rem;
      color: #d4a849;
      margin-bottom: 6px;
    }

    .login-feat span {
      font-size: 0.72rem;
      color: rgba(255,255,255,0.45);
      font-weight: 500;
    }

    @media (max-width: 480px) {
      .login-brand h1 { font-size: 1.6rem; }
      .login-card { padding: 30px 24px; }
      .login-features { gap: 20px; }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-brand">
      <h1>Hệ Thống Quản Lý<br>Nhà Hàng <em><?= SITE_NAME ?></em></h1>
      <p>Đăng nhập để truy cập bảng điều khiển</p>
    </div>

    <div class="login-card">
      <div class="login-card-header">
        <div class="card-icon">🍜</div>
        <h2>Chào mừng trở lại</h2>
        <p>Nhập thông tin tài khoản của bạn</p>
      </div>

      <?php if ($error): ?>
      <div class="error-msg">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Tên đăng nhập</label>
          <div class="input-wrap">
            <input type="text" name="username" placeholder="Nhập tên đăng nhập" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autofocus>
            <i class="fas fa-user"></i>
          </div>
        </div>
        <div class="form-group">
          <label>Mật khẩu</label>
          <div class="input-wrap">
            <input type="password" name="password" id="password" placeholder="Nhập mật khẩu" required style="padding-right: 48px;">
            <i class="fas fa-lock"></i>
            <button type="button" class="toggle-pw" onclick="togglePassword()">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>


        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt"></i> Đăng Nhập
        </button>
      </form>
    </div>

    <div class="login-features">
      <div class="login-feat">
        <i class="fas fa-utensils"></i>
        <span>Thực đơn</span>
      </div>
      <div class="login-feat">
        <i class="fas fa-calendar-check"></i>
        <span>Đặt bàn</span>
      </div>
      <div class="login-feat">
        <i class="fas fa-chart-line"></i>
        <span>Báo cáo</span>
      </div>
      <div class="login-feat">
        <i class="fas fa-box"></i>
        <span>Kho hàng</span>
      </div>
    </div>

    <div class="login-back">
      <a href="../index.php"><i class="fas fa-arrow-left"></i> Quay về trang chủ</a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const pw = document.getElementById('password');
      const icon = document.getElementById('eyeIcon');
      if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'fas fa-eye-slash';
      } else {
        pw.type = 'password';
        icon.className = 'fas fa-eye';
      }
    }
  </script>
</body>
</html>
