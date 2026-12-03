<?php
$error = flash('error');
$old = $_SESSION['_register_old'] ?? ['fullName'=>'','email'=>'','phone'=>''];
unset($_SESSION['_register_old']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản | MinhtuanHan</title>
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
        <p class="auth-kicker">Join the House</p>
        <h1>Tạo tài khoản MinhtuanHan.</h1>
        <p>Lưu thông tin mua sắm, theo dõi lịch sử đơn hàng và chuẩn bị cho Wishlist ở phiên bản tiếp theo.</p>
    </section>
    <section class="auth-card">
        <h2>Đăng ký</h2>
        <?php if ($error): ?><div class="auth-alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=register-submit" class="auth-form">
            <?= csrf_field() ?>
            <label>Họ và tên</label>
            <input name="full_name" value="<?= e($old['fullName'] ?? '') ?>" required autocomplete="name">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email">
            <label>Số điện thoại</label>
            <input name="phone" value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel">
            <label>Mật khẩu</label>
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            <button type="submit" class="auth-primary">Tạo tài khoản</button>
        </form>
        <p class="auth-switch">Đã có tài khoản? <a href="index.php?action=login">Đăng nhập</a></p>
        <p class="auth-note">Trong bản local này, tài khoản đầu tiên được tạo sẽ nhận quyền Admin để m có thể quản trị project.</p>
    </section>
</main>
</body>
</html>
