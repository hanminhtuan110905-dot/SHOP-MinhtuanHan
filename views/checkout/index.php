<?php
$error = flash('checkout_error');
$old = $_SESSION['_checkout_old'] ?? [];
$name = $old['customer_name'] ?? ($user['full_name'] ?? '');
$email = $old['email'] ?? ($user['email'] ?? '');
$phone = $old['phone'] ?? ($user['phone'] ?? '');
$address = $old['address'] ?? '';
$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['cart_qty'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/shopping.css">
    <title>Thanh toán | MinhtuanHan</title>
</head>
<body class="account-body shopping-body">
<header class="account-header">
    <a href="index.php?action=cart" class="account-back">← Giỏ hàng</a>
    <a href="index.php" class="account-wordmark">MinhtuanHan</a><span></span>
</header>
<main class="payment-page">
    <form method="post" action="index.php?action=place-order" class="payment-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="checkout_key" value="<?= e($_SESSION['checkout_key']) ?>">
        <section class="delivery">
            <h1>Thông tin giao hàng</h1>
            <?php if ($notice = flash('cart_notice')): ?><p role="status"><?= e($notice) ?></p><?php endif; ?>
            <?php if ($error): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
            <?php if (!is_logged_in()): ?>
                <p><a href="index.php?action=login">Đăng nhập</a> để lưu đơn vào tài khoản của bạn.</p>
            <?php endif; ?>
            <label for="customer">Họ và tên</label>
            <input required name="customer_name" id="customer" value="<?= e($name) ?>" autocomplete="name">
            <label for="email">Email</label>
            <input type="email" required name="email" id="email" value="<?= e($email) ?>" autocomplete="email">
            <label for="phone">Số điện thoại</label>
            <input type="tel" required name="phone" id="phone" value="<?= e($phone) ?>" autocomplete="tel">
            <label for="address">Địa chỉ</label>
            <textarea required name="address" id="address" autocomplete="street-address" rows="3"><?= e($address) ?></textarea>
            <fieldset>
                <legend>Phương thức thanh toán</legend>
                <label><input type="radio" name="payment_method" value="COD" checked> Thanh toán khi nhận hàng (COD)</label>
                <?php if (env('VNPAY_ENABLED') === '1'): ?>
                    <label><input type="radio" name="payment_method" value="VNPAY"> VNPay <?= env('VNPAY_ENV') === 'production' ? '' : '(thử nghiệm)' ?></label>
                <?php endif; ?>
            </fieldset>
        </section>
        <aside class="order-review">
            <h2>Tóm tắt đơn hàng</h2>
            <?php foreach ($cart as $item): ?>
                <div class="review-line">
                    <div>
                        <strong><?= e($item['name']) ?></strong>
                        <small><?= $item['size'] === 'ONE' ? 'Một cỡ' : 'Cỡ ' . e($item['size']) ?> · Số lượng <?= (int)$item['cart_qty'] ?></small>
                    </div>
                    <span><?= number_format($item['price'] * $item['cart_qty'], 0, ',', '.') ?> ₫</span>
                </div>
            <?php endforeach; ?>
            <p>Chưa gồm phí giao hàng. Shop sẽ xác nhận riêng trước khi giao<?= env('VNPAY_ENABLED') === '1' ? ', không tự thu thêm qua VNPay' : '' ?>.</p>
            <div class="basket-total"><span>Tổng tiền hàng</span><strong><?= number_format($total, 0, ',', '.') ?> ₫</strong></div>
            <button class="basket-next" type="submit">Đặt hàng</button>
        </aside>
    </form>
</main>
</body>
</html>
