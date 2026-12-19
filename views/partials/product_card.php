<?php
$id = (int)$product['id'];
$link = 'index.php?action=product&amp;id=' . $id;
$cover = product_image_url($product['image'] ?? null);
$available = (int)$product['quantity'] > 0;
?>
<article class="luxury-product" data-card-id="<?= $id ?>" data-product-name="<?= e(mb_strtolower($product['name'], 'UTF-8')) ?>">
    <div class="luxury-product-media">
        <a class="product-image-link" href="<?= $link ?>">
            <?php if ($cover): ?>
                <img src="<?= e($cover) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
            <?php else: ?>
                <div class="luxury-placeholder"><span>MinhtuanHan</span></div>
            <?php endif; ?>
        </a>
        <button class="wish-button" data-wish="<?= $id ?>" type="button" aria-label="Yêu thích <?= e($product['name']) ?>" aria-pressed="false">♡</button>
        <?php if (!$available): ?><span class="sold-label">Hết hàng</span><?php endif; ?>
    </div>
    <div class="luxury-product-info">
        <div>
            <h3><a href="<?= $link ?>"><?= e($product['name']) ?></a></h3>
            <p><?= number_format($product['price'], 0, ',', '.') ?> ₫</p>
        </div>
        <a class="quick-add" href="<?= $link ?>"><?= $available ? 'Chọn cỡ' : 'Xem chi tiết' ?></a>
    </div>
</article>
