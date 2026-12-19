<?php
require_once __DIR__ . '/../partials/quantity.php';
$total = 0;
$count = array_sum(array_column($cart, 'cart_qty'));
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/shopping.css">
    <script src="public/js/shopping.js" defer></script>
    <title>Giỏ hàng | MinhtuanHan</title>
</head>
<body class="account-body shopping-body">
<header class="account-header">
    <a href="index.php?action=catalog" class="account-back">← Mua sắm</a>
    <a href="index.php" class="account-wordmark">MinhtuanHan</a>
    <a href="index.php?action=wishlist" class="account-back">Yêu thích</a>
</header>
<main class="basket-page">
    <div class="store-heading"><h1>Giỏ hàng</h1></div>
    <div data-basket data-count="<?= $count ?>">
        <?php if ($error = flash('error')): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
        <?php if ($notice = flash('cart_notice')): ?><p role="status"><?= e($notice) ?></p><?php endif; ?>
        <?php if (!$cart): ?>
            <div class="empty-basket">
                <p>Giỏ hàng của bạn đang trống.</p>
                <a class="underlined-link" href="index.php?action=catalog">Khám phá sản phẩm</a>
            </div>
        <?php else: ?>
            <form method="post" action="index.php?action=update-cart" class="basket-form">
                <?= csrf_field() ?>
                <button class="sr-store" type="submit" tabindex="-1">Cập nhật giỏ hàng</button>
                <section class="basket-items" aria-label="Sản phẩm trong giỏ">
                    <?php foreach ($cart as $item):
                        $sum = $item['price'] * $item['cart_qty'];
                        $total += $sum;
                        $id = (int)$item['id'];
                        $limit = min(999, (int)$item['stock']);
                        $link = 'index.php?action=product&amp;id=' . (int)$item['product_id'];
                    ?>
                        <article class="basket-row" data-price="<?= (int)$item['price'] ?>">
                            <a class="basket-photo" href="<?= $link ?>" aria-label="<?= e($item['name']) ?>">
                                <?php if ($item['image']): ?>
                                    <img src="<?= e(product_image_url($item['image'])) ?>" alt="">
                                <?php else: ?>
                                    <span>MinhtuanHan</span>
                                <?php endif; ?>
                            </a>
                            <div class="basket-info">
                                <h3><a href="<?= $link ?>"><?= e($item['name']) ?></a></h3>
                                <p><?= $item['size'] === 'ONE' ? 'Một cỡ' : 'Cỡ ' . e($item['size']) ?>
                                   · <?= number_format($item['price'], 0, ',', '.') ?> ₫</p>
                                <?php if ($item['cart_qty'] > $limit): ?>
                                    <p class="stock-warning"><?= $limit ? "Chỉ còn $limit sản phẩm." : 'Hết hàng. Hãy xóa sản phẩm này.' ?></p>
                                <?php endif; ?>
                                <?php quantityControl("qty[$id]", $item['cart_qty'], $limit, 'Số lượng ' . $item['name']); ?>
                            </div>
                            <div class="basket-amount">
                                <strong data-line-total><?= number_format($sum, 0, ',', '.') ?> ₫</strong>
                                <button type="submit" name="id" value="<?= $id ?>" class="basket-remove"
                                        formaction="index.php?action=remove-cart" formnovalidate
                                        aria-label="Xóa <?= e($item['name']) ?> cỡ <?= e($item['size']) ?>">Xóa</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <div class="basket-actions">
                        <button class="save-basket" type="submit">Cập nhật giỏ hàng</button>
                        <button type="submit" formaction="index.php?action=clear-cart" formnovalidate>Xóa toàn bộ</button>
                    </div>
                </section>
                <aside class="basket-summary">
                    <div class="basket-total" aria-live="polite">
                        <span>Tạm tính (<span data-item-count><?= $count ?></span>)</span>
                        <strong data-total><?= number_format($total, 0, ',', '.') ?> ₫</strong>
                    </div>
                    <p>Chưa gồm phí giao hàng. Shop sẽ xác nhận riêng trước khi giao.</p>
                    <button class="basket-next" type="submit" name="next" value="checkout">Tiến hành thanh toán</button>
                    <p class="basket-status" role="status"></p>
                </aside>
            </form>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
