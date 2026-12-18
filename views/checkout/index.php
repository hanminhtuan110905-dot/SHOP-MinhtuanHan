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
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="public/css/style.css"><title>Checkout | MinhtuanHan</title></head>
<body class="account-body">
<header class="account-header"><a href="index.php?action=cart" class="account-back">← Bag</a><a href="index.php" class="account-wordmark">MinhtuanHan</a><span></span></header>
<main class="checkout-luxury">
<section class="checkout-form-wrap"><p class="auth-kicker">Secure Checkout</p><h1>Thông tin giao hàng</h1><?php if ($notice = flash("cart_notice")): ?><p role="status"><?=e($notice)?></p><?php endif; ?><?php if($error):?><div class="auth-alert error"><?=e($error)?></div><?php endif;?>
<form method="post" action="index.php?action=place-order" class="auth-form checkout-form"><?=csrf_field()?><input type="hidden" name="checkout_key" value="<?=e($_SESSION['checkout_key'])?>">
<label>Họ và tên</label><input required name="customer_name" value="<?=e($name)?>" autocomplete="name">
<label>Email</label><input type="email" required name="email" value="<?=e($email)?>" autocomplete="email">
<label>Số điện thoại</label><input required name="phone" value="<?=e($phone)?>" autocomplete="tel">
<label>Địa chỉ</label><textarea required name="address" rows="4"><?=e($address)?></textarea>
<div class="payment-method"><span>Phương thức thanh toán</span><label><input type="radio" name="payment_method" value="COD" checked> COD — thanh toán khi nhận hàng</label><?php if(env('VNPAY_ENABLED')==='1'):?><label><input type="radio" name="payment_method" value="VNPAY"> VNPay <?=env('VNPAY_ENV')==='production'?'':'(sandbox)'?></label><?php endif;?></div>
<button class="auth-primary" type="submit">Đặt hàng</button></form></section>
<aside class="checkout-summary"><p class="auth-kicker">Your Bag</p><h2>Tóm tắt đơn hàng</h2><div class="summary-items"><?php foreach($cart as $item):?><div class="summary-item"><div><strong><?=e($item['name'])?></strong><small><?php if (!empty($item["size"])): ?>Size <?=e($item["size"])?> · <?php endif; ?>Số lượng <?= (int)$item['cart_qty'] ?></small></div><span><?=number_format($item['price']*$item['cart_qty'],0,',','.')?> ₫</span></div><?php endforeach;?></div><p>Phí giao hàng chưa bao gồm. Shop sẽ xác nhận riêng trước khi giao, không tự thu thêm qua VNPay.</p><div class="summary-total"><span>Tổng thanh toán</span><strong><?=number_format($total,0,',','.')?> ₫</strong></div><?php if(!is_logged_in()):?><p class="checkout-login-note">Đã có tài khoản? <a href="index.php?action=login">Đăng nhập</a> để lưu đơn hàng vào My Account.</p><?php endif;?></aside>
</main></body></html>
