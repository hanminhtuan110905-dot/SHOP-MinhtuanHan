<?php
$cartCount = array_sum(
    array_column(
        $_SESSION['cart'] ?? [],
        'cart_qty'
    )
);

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
            Collection
        </a>

        <span>/</span>

        <span>
            <?= e($product['category_name'] ?? 'Product') ?>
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
                                ?? 'Collection'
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



            <!-- STOCK -->

            <div class="product-stock-line">

                <?php if ((int)$product['quantity'] > 0): ?>

                    <span class="stock-dot"></span>

                    Còn
                    <?= (int)$product['quantity'] ?>
                    sản phẩm

                <?php else: ?>

                    <span class="stock-dot sold"></span>

                    Hết hàng

                <?php endif; ?>

            </div>



            <!-- ADD TO BAG -->

            <?php if ((int)$product['quantity'] > 0): ?>

                <form class="purchase-controls" method="post" action="index.php?action=add-cart">
                    <?=csrf_field()?>
                    <label>Kích cỡ
                        <select required name="variant_id">
                            <option value="">Chọn size</option>
                            <?php foreach ($variants as $v): ?>
                                <option value="<?=(int)$v['id']?>" <?=$v['stock'] < 1 ? 'disabled' : ''?>>
                                    <?=e($v['size'])?> · <?=$v['stock'] < 1 ? 'Hết hàng' : 'Còn ' . (int)$v['stock']?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Số lượng
                        <input required type="number" name="quantity" min="1" max="999" value="1">
                    </label>
                    <button class="product-add-bag" type="submit">Thêm vào giỏ hàng</button>
                </form>

            <?php else: ?>

                <button
                    class="product-add-bag disabled"
                    type="button"
                    disabled
                >
                    Unavailable
                </button>

            <?php endif; ?>
            <!-- WISHLIST -->

            <button
                class="product-wishlist-button"
                id="productWishlist"
                type="button"
            >
                <span>♡</span>
                Thêm vào danh sách yêu thích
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
                            Hỗ trợ thanh toán trực tuyến
                            qua VNPAY.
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
                    You May Also Like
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

const wishlistKey='mth-wish-<?= (int)$product['id'] ?>';
const wishlistButton =
    document.getElementById(
        'productWishlist'
    );

if (wishlistButton) {
    wishlistButton.title='Lưu yêu thích trên thiết bị này';
    if(localStorage.getItem(wishlistKey)) {wishlistButton.classList.add('active');wishlistButton.querySelector('span').textContent='♥';}


    wishlistButton.addEventListener(
        'click',
        () => {

            const active =
                wishlistButton.classList.toggle(
                    'active'
                );

            localStorage.setItem(wishlistKey,active?'1':'');
            wishlistButton.querySelector(
                'span'
            ).textContent =
                active
                ? '♥'
                : '♡';


            wishlistButton.childNodes[
                wishlistButton.childNodes.length - 1
            ].textContent =
                active
                ? ' Đã thêm vào yêu thích'
                : ' Thêm vào danh sách yêu thích';

        }
    );

}

</script>


</body>

</html>
