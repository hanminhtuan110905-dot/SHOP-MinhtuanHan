<?php $total = 0; ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="public/css/style.css"><title>Giỏ hàng | MinhtuanHan</title></head>
<body class="account-body">
<header class="account-header"><a href="index.php" class="account-back">← Tiếp tục mua sắm</a><a href="index.php" class="account-wordmark">MinhtuanHan</a><span></span></header>
<main class="bag-page"><?php if($msg=flash("error")):?><p role="alert"><?=e($msg)?></p><?php endif;?>
  <?php if ($notice = flash("cart_notice")): ?><p role="status"><?=e($notice)?></p><?php endif; ?><div class="bag-title"><p class="auth-kicker">Your Selection</p><h1>Giỏ hàng</h1><p><?= count($cart) ?> sản phẩm trong lựa chọn của bạn</p></div>
  <?php if(!$cart): ?>
    <section class="bag-empty"><h2>Giỏ hàng của bạn đang trống</h2><p>Khám phá bộ sưu tập mới của MinhtuanHan.</p><a class="luxury-dark-btn" href="index.php">Khám phá sản phẩm</a></section>
  <?php else: ?>
  <form method="post" action="index.php?action=update-cart" class="bag-layout"><?=csrf_field()?>
    <section class="bag-items">
      <?php foreach($cart as $x): $sum=$x['price']*$x['cart_qty']; $total+=$sum; ?>
      <article class="bag-item">
        <div class="bag-thumb"><?php if(!empty($x['image'])): ?><img src="<?=e(product_image_url($x['image']))?>" alt="<?=htmlspecialchars($x['name'])?>"><?php else: ?><span>MinhtuanHan</span><?php endif; ?></div>
        <div class="bag-info"><h2><?=e($x['name'])?></h2><p>Size <?=e($x['size'])?></p><p><?=number_format($x['price'],0,',','.')?> ₫</p><label>Số lượng <input class="bag-qty" type="number" min="1" name="qty[<?=$x['id']?>]" value="<?=$x['cart_qty']?>"></label><button class="bag-remove" type="submit" formaction="index.php?action=remove-cart" name="id" value="<?=$x['id']?>">Xóa</button></div>
        <strong class="bag-line-total"><?=number_format($sum,0,',','.')?> ₫</strong>
      </article>
      <?php endforeach; ?>
    </section>
    <aside class="bag-summary"><p class="auth-kicker">Order Summary</p><h2>Tóm tắt đơn hàng</h2><div class="bag-summary-row"><span>Tạm tính</span><span><?=number_format($total,0,',','.')?> ₫</span></div><div class="bag-summary-row muted"><span>Phí giao hàng</span><span>Chưa bao gồm, shop xác nhận riêng</span></div><div class="bag-summary-total"><span>Tổng cộng</span><strong><?=number_format($total,0,',','.')?> ₫</strong></div><button class="luxury-dark-btn full" type="submit" name="next" value="checkout">Tiến hành thanh toán</button><button class="bag-update" type="submit">Cập nhật giỏ hàng</button><button class="bag-clear" type="submit" formaction="index.php?action=clear-cart">Xóa toàn bộ</button></aside>
  </form>
  <?php endif; ?>
</main></body></html>
