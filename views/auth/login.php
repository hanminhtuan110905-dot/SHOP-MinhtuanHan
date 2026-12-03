<?php
$error = flash('error');
$success = flash('success');
$email = $_SESSION['_old_email'] ?? '';
unset($_SESSION['_old_email']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | MinhtuanHan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="account-body">
<header class="account-header">
    <a href="index.php" class="account-back">← Cửa hàng</a>
    <a href="index.php" class="account-wordmark">MinhtuanHan</a>
    <span></span>
</header>
<main class="auth-shell">
    <section class="auth-intro">
        <p class="auth-kicker">MinhtuanHan Account</p>
        <h1>Chào mừng trở lại.</h1>
        <p>Đăng nhập để theo dõi đơn hàng, lưu thiết kế yêu thích và quản lý trải nghiệm mua sắm của bạn.</p>
    </section>
    <section class="auth-card">
        <h2>Đăng nhập</h2>
        <?php if ($error): ?><div class="auth-alert error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="auth-alert success"><?= e($success) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=login-submit" class="auth-form">
            <?= csrf_field() ?>
            <label>Email</label>
            <input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" placeholder="you@example.com">
            <label>Mật khẩu</label>
            <input type="password" name="password" required autocomplete="current-password" placeholder="Tối thiểu 8 ký tự">
            <button type="submit" class="auth-primary">Đăng nhập</button>
        </form>
        <p class="auth-switch">Chưa có tài khoản? <a href="index.php?action=register">Tạo tài khoản</a></p>
    </section>
</main>
</body>
</html>
