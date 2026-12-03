<?php $success = flash('success'); $error = flash('error'); ?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>My Account | MinhtuanHan</title><link rel="stylesheet" href="public/css/style.css"></head>
<body class="account-body">
<header class="account-header"><a href="index.php" class="account-back">← Cửa hàng</a><a href="index.php" class="account-wordmark">MinhtuanHan</a><a href="index.php?action=my-orders" class="account-back">Đơn hàng</a></header>
<main class="account-page">
    <div class="account-title"><p class="auth-kicker">My Account</p><h1><?= e($user['full_name']) ?></h1><p><?= e($user['email']) ?> · <?= $user['role'] === 'admin' ? 'Administrator' : 'Client' ?></p></div>
    <?php if ($success): ?><div class="auth-alert success wide"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="auth-alert error wide"><?= e($error) ?></div><?php endif; ?>
    <div class="account-grid">
        <section class="account-panel">
            <div class="panel-heading"><span>Thông tin cá nhân</span><small>Member since <?= date('m/Y', strtotime($user['created_at'])) ?></small></div>
            <form method="post" action="index.php?action=account-update" class="auth-form compact-form">
                <?= csrf_field() ?>
                <label>Họ và tên</label><input name="full_name" value="<?= e($user['full_name']) ?>" required>
                <label>Email</label><input value="<?= e($user['email']) ?>" disabled>
                <label>Số điện thoại</label><input name="phone" value="<?= e($user['phone'] ?? '') ?>">
                <button class="auth-secondary" type="submit">Lưu thay đổi</button>
            </form>
        </section>
        <section class="account-panel">
            <div class="panel-heading"><span>Đơn hàng gần đây</span><a href="index.php?action=my-orders">Xem tất cả</a></div>
            <?php if (!$recentOrders): ?>
                <div class="account-empty"><p>Chưa có đơn hàng nào.</p><a href="index.php#new-arrivals">Khám phá collection</a></div>
            <?php else: ?>
                <div class="mini-orders">
                    <?php foreach ($recentOrders as $order): ?>
                        <a href="index.php?action=order-detail&id=<?= (int)$order['id'] ?>" class="mini-order">
                            <div><strong>#MT<?= str_pad((string)$order['id'], 5, '0', STR_PAD_LEFT) ?></strong><small><?= date('d/m/Y', strtotime($order['created_at'])) ?></small></div>
                            <div class="mini-order-right"><strong><?= number_format($order['total_amount'],0,',','.') ?> ₫</strong><span class="status-pill <?= e($order['payment_status']) ?>"><?= e($order['payment_status']) ?></span></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
    <div class="account-actions">
        <?php if (($user['role'] ?? '') === 'admin'): ?><a href="index.php?action=admin" class="auth-primary inline">Administration</a><?php endif; ?>
        <form method="post" action="index.php?action=logout" class="logout-form"><?= csrf_field() ?><button type="submit">Đăng xuất</button></form>
    </div>
</main>
</body></html>
