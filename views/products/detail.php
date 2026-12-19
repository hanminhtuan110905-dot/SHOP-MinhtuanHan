<?php
require_once __DIR__ . '/../partials/quantity.php';
$description = trim(
    $product['description'] ?? ''
);
$galleryImages = product_gallery_images($product['image'] ?? null);

if ($description === '') {
    $description =
        'Một thiết kế thuộc bộ sưu tập MinhtuanHan, '
        . 'được phát triển với tinh thần tối giản, '
        . 'hiện đại và tập trung vào đường nét.';
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= e($product['name']) ?> | MinhtuanHan
    </title>

    <link
        rel="stylesheet"
        href="public/css/style.css"
    >
    <link rel="stylesheet" href="public/css/shopping.css">
</head>

<body class="luxury-home product-detail-body">

<?php
require __DIR__
    . '/../partials/store_header.php';
?>


<main class="product-detail-page">


    <!-- BREADCRUMB -->

    <nav class="product-breadcrumb">

        <a href="index.php">
            MinhtuanHan
        </a>

        <span>/</span>

        <a href="index.php?action=catalog">
            Bộ sưu tập
        </a>

        <span>/</span>

        <span>
            <?= e($product['category_name'] ?? 'Sản phẩm') ?>
        </span>

    </nav>



    <!-- PRODUCT AREA -->

    <section class="product-detail-layout">


        <!-- GALLERY -->

        <div class="product-gallery">


            <div class="product-gallery-main">

                <?php if ($galleryImages): ?>

                    <img
                        id="productGalleryMain"
                        src="<?= e($galleryImages[0]) ?>"
                        alt="<?= e($product['name']) ?>"
                    >

                <?php else: ?>

                    <div class="product-detail-placeholder">

                        <small>
                            <?= e(
                                $product['category_name']
                                ?? 'Bộ sưu tập'
                            ) ?>
                        </small>

                        <span>
                            MinhtuanHan
                        </span>

                    </div>

                <?php endif; ?>

            </div>


            <?php if (count($galleryImages) > 1): ?>
                <div class="product-gallery-thumbnails" aria-label="Ảnh chi tiết sản phẩm">
                    <?php foreach ($galleryImages as $index => $galleryImage): ?>
                        <button type="button" class="product-gallery-thumb<?= $index === 0 ? ' is-active' : '' ?>"
                            data-gallery-image="<?= e($galleryImage) ?>"
                            aria-label="Xem ảnh <?= $index + 1 ?> của <?= e($product['name']) ?>"
                            aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                            <img src="<?= e($galleryImage) ?>" alt="" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>


        </div>



        <!-- PRODUCT INFO -->

        <aside class="product-detail-info">


            <p class="product-detail-category">

                <?= e(
                    $product['category_name']
                    ?? 'MinhtuanHan'
                ) ?>

            </p>


            <h1>
                <?= e($product['name']) ?>
            </h1>


            <p class="product-detail-price">

                <?= number_format(
                    $product['price'],
                    0,
                    ',',
                    '.'
                ) ?> ₫

            </p>



            <?php if ((int)$product['quantity'] > 0): ?>
                <form class="size-form" method="post" action="index.php?action=add-cart"
                      data-price="<?= (int)$product['price'] ?>">
                    <?= csrf_field() ?>
                    <fieldset>
                        <legend>Kích cỡ</legend>
                        <div class="size-list">
                            <?php foreach ($variants as $variant): ?>
                                <label>
                                    <input type="radio" name="variant_id" value="<?= (int)$variant['id'] ?>"
                                           data-stock="<?= (int)$variant['stock'] ?>" required
                                           <?= $variant['stock'] < 1 ? 'disabled' : (count($variants) === 1 ? 'checked' : '') ?>>
                                    <span><?= e($variant['size'] === 'ONE' ? 'Một cỡ' : $variant['size']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="size-hint" role="status">Chọn kích cỡ còn hàng.</p>
                    </fieldset>
                    <div class="quantity-line">
                        <span>Số lượng</span>
                        <?php quantityControl('quantity', 1, min(999, max(array_column($variants, 'stock')))); ?>
                    </div>
                    <button class="product-add-bag" type="submit">
                        <span>Thêm vào giỏ hàng</span>
                        <span data-line-total><?= number_format($product['price'], 0, ',', '.') ?> ₫</span>
                    </button>
                </form>
            <?php else: ?>
                <button class="product-add-bag disabled" type="button" disabled>Hết hàng</button>
            <?php endif; ?>
            <button class="product-wishlist-button" id="productWishlist" type="button"
                    data-wish="<?= (int)$product['id'] ?>" aria-pressed="false">
                <span aria-hidden="true">♡</span><span data-wish-label>Thêm vào yêu thích</span>
            </button>

            <!-- ACCORDION -->

            <div class="product-accordions">


                <details open>

                    <summary>
                        Mô tả sản phẩm
                    </summary>

                    <div>
                        <p>
                            <?= nl2br(
                                e($description)
                            ) ?>
                        </p>
                    </div>

                </details>


                <details>

                    <summary>
                        Thông tin sản phẩm
                    </summary>

                    <div>

                        <p>
                            Danh mục:
                            <?= e(
                                $product['category_name']
                                ?? 'MinhtuanHan'
                            ) ?>
                        </p>

                        <p>
                            Mã sản phẩm:
                            MTH-<?=
                                str_pad(
                                    (string)$product['id'],
                                    5,
                                    '0',
                                    STR_PAD_LEFT
                                )
                            ?>
                        </p>

                    </div>

                </details>


                <details>

                    <summary>
                        Giao hàng & thanh toán
                    </summary>

                    <div>

                        <p>
                            Đơn hàng được xử lý
                            qua hệ thống MinhtuanHan.
                        </p>

                        <p>
                            Thanh toán khi nhận hàng<?= env('VNPAY_ENABLED') === '1' ? ' hoặc qua VNPay' : '' ?>.
                        </p>

                    </div>

                </details>


            </div>


        </aside>


    </section>



    <!-- RELATED -->

    <?php if (!empty($relatedProducts)): ?>

        <section class="related-products">

            <div class="related-heading">

                <p class="eyebrow dark">
                    Gợi ý phối đồ
                </p>

                <h2>
                    Có thể bạn sẽ thích
                </h2>

            </div>


            <div class="related-grid">

                <?php foreach (
                    $relatedProducts
                    as $related
                ): ?>

                    <article class="related-card">
                        <button class="wish-button" type="button" data-wish="<?= (int)$related['id'] ?>"
                                aria-label="Yêu thích <?= e($related['name']) ?>" aria-pressed="false">♡</button>
                        <a
                            class="related-image"
                            href="index.php?action=product&id=<?= (int)$related['id'] ?>"
                        >

                            <?php if (
                                !empty($related['image'])
                            ): ?>

                                <img
                                    src="<?= e(product_image_url($related['image'])) ?>"
                                    alt="<?= e($related['name']) ?>"
                                >

                            <?php else: ?>

                                <div class="related-placeholder">

                                    <span>
                                        MinhtuanHan
                                    </span>

                                </div>

                            <?php endif; ?>

                        </a>


                        <div class="related-info">

                            <a
                                href="index.php?action=product&id=<?= (int)$related['id'] ?>"
                            >
                                <?= e($related['name']) ?>
                            </a>

                            <span>

                                <?= number_format(
                                    $related['price'],
                                    0,
                                    ',',
                                    '.'
                                ) ?> ₫

                            </span>

                        </div>


                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


</main>


<?php
require __DIR__
    . '/../partials/store_footer.php';
?>


<script src="public/js/home.js"></script>


<script>

const galleryMain = document.getElementById('productGalleryMain');
document.querySelectorAll('.product-gallery-thumb').forEach(button => {
    button.addEventListener('click', () => {
        galleryMain.src = button.dataset.galleryImage;
        document.querySelectorAll('.product-gallery-thumb').forEach(thumb => {
            const active = thumb === button;
            thumb.classList.toggle('is-active', active);
            thumb.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    });
});

</script>


</body>

</html>
