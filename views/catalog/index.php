<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= e($page['title']) ?> | MinhtuanHan</title>

    <link
        rel="stylesheet"
        href="public/css/style.css"
    >
    <link rel="stylesheet" href="public/css/shopping.css">
</head>


<body class="luxury-home catalog-body">

<?php
require __DIR__ . '/../partials/store_header.php';
?>


<?php

$gender = $filters['gender'] ?? '';
$type   = $filters['type'] ?? '';
$isNew  = !empty($filters['new']);


/*
|--------------------------------------------------------------------------
| Tạo URL cho bộ lọc catalog
|--------------------------------------------------------------------------
*/

$catalogUrl = static function (array $changes = []) use ($filters): string
{

    $params = [
        'action' => 'catalog'
    ];


    foreach (
        [
            'gender',
            'type',
            'sort',
            'q',
            'min_price',
            'max_price',
            'in_stock'
        ] as $key
    ) {

        if (
            isset($filters[$key])
            &&
            $filters[$key] !== ''
            &&
            $filters[$key] !== 0
        ) {

            $params[$key] = $filters[$key];
        }
    }


    if (!empty($filters['new'])) {
        $params['new'] = 1;
    }


    foreach ($changes as $key => $value) {

        if (
            $value === null
            ||
            $value === ''
            ||
            $value === false
        ) {

            unset($params[$key]);

        } else {

            $params[$key] = $value;
        }
    }


    return e('index.php?' . http_build_query($params));
};

?>


<main class="catalog-main">


    <!-- =====================================================
         INTRO
    ====================================================== -->

    <section class="catalog-intro">

        <p class="eyebrow dark">
            <?= e($page['eyebrow']) ?>
        </p>

        <h1>
            <?= e($page['title']) ?>
        </h1>

        <p>
            <?= e($page['description']) ?>
        </p>

    </section>



    <!-- =====================================================
         CATEGORY TABS
    ====================================================== -->

    <nav
        class="catalog-tabs"
        aria-label="Danh mục"
    >


        <?php if (
            $gender === 'men'
            ||
            $gender === 'women'
        ): ?>


            <a
                class="<?= !$type && !$isNew ? 'active' : '' ?>"
                href="<?= $catalogUrl(['type' => null, 'new' => null]) ?>"
            >
                Xem tất cả sản phẩm
            </a>


            <a
                class="<?= $isNew ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'new'  => 1,
                    'type' => null
                ]) ?>"
            >
                Sản phẩm mới
            </a>


            <a
                class="<?= $type === 'ready-to-wear' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'type' => 'ready-to-wear',
                    'new'  => null
                ]) ?>"
            >
                Trang phục
            </a>


            <a
                class="<?= $type === 'shoes' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'type' => 'shoes',
                    'new'  => null
                ]) ?>"
            >
                Giày
            </a>


            <a
                class="<?= $type === 'bags' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'type' => 'bags',
                    'new'  => null
                ]) ?>"
            >
                Túi
            </a>


            <a
                class="<?= $type === 'accessories' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'type' => 'accessories',
                    'new'  => null
                ]) ?>"
            >
                Phụ kiện
            </a>



        <?php elseif ($isNew): ?>


            <a
                class="<?= !$gender ? 'active' : '' ?>"
                href="index.php?action=new-arrivals"
            >
                Tất cả
            </a>


            <a
                class="<?= $gender === 'men' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'gender' => 'men'
                ]) ?>"
            >
                Nam
            </a>


            <a
                class="<?= $gender === 'women' ? 'active' : '' ?>"
                href="<?= $catalogUrl([
                    'gender' => 'women'
                ]) ?>"
            >
                Nữ
            </a>



        <?php else: ?>


            <a
                class="<?= !$gender ? 'active' : '' ?>"
                href="<?= $catalogUrl(['gender' => null]) ?>"
            >
                Tất cả
            </a>


            <a
                class="<?= $gender === 'men' ? 'active' : '' ?>"
                href="<?= $catalogUrl(['gender' => 'men']) ?>"
            >
                Nam
            </a>


            <a
                class="<?= $gender === 'women' ? 'active' : '' ?>"
                href="<?= $catalogUrl(['gender' => 'women']) ?>"
            >
                Nữ
            </a>


        <?php endif; ?>


    </nav>



    <!-- =====================================================
         CAMPAIGN
    ====================================================== -->

    <section
        class="catalog-campaign catalog-campaign--<?= e($page['theme']) ?>"
    >

        <div class="catalog-campaign-copy">

            <p class="eyebrow">
                <?= e($page['eyebrow']) ?>
            </p>

            <h2>
                <?= e($page['campaign']) ?>
            </h2>

            <a href="#catalogProducts">
                Khám phá
            </a>

        </div>

    </section>



    <!-- =====================================================
         PRODUCTS
    ====================================================== -->

    <section
        class="catalog-products"
        id="catalogProducts"
    >


        <!-- TOOLBAR -->

        <div class="catalog-toolbar">


            <span>
                <?= count($products) ?> sản phẩm
            </span>


            <div class="catalog-toolbar-actions">


                <button
                    type="button"
                    id="catalogFilterOpen"
                >
                    ☷ Bộ lọc
                </button>


                <select
                    id="catalogSort"
                    aria-label="Sắp xếp"
                >

                    <option
                        value="newest"
                        <?= ($filters['sort'] ?? '') === 'newest'
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Mới nhất
                    </option>


                    <option
                        value="price_asc"
                        <?= ($filters['sort'] ?? '') === 'price_asc'
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Giá thấp đến cao
                    </option>


                    <option
                        value="price_desc"
                        <?= ($filters['sort'] ?? '') === 'price_desc'
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Giá cao đến thấp
                    </option>


                    <option
                        value="name"
                        <?= ($filters['sort'] ?? '') === 'name'
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Tên A-Z
                    </option>

                </select>


            </div>

        </div>



        <!-- =================================================
             PRODUCT GRID
        ================================================== -->

        <?php if ($products): ?>


            <div class="catalog-grid">


                <?php foreach ($products as $product): ?>


                    <article
                        class="catalog-product-card"
                        data-product-name="<?= e(
                            mb_strtolower(
                                $product['name'],
                                'UTF-8'
                            )
                        ) ?>"
                    >


                        <!-- ================================
                             PRODUCT IMAGE
                        ================================= -->

                        <div class="catalog-product-media">


                            <!--
                                Bấm ảnh -> Product Detail
                            -->

                            <a
                                class="product-image-link"
                                href="index.php?action=product&id=<?= (int)$product['id'] ?>"
                            >


                                <?php if (
                                    !empty($product['image'])
                                ): ?>


                                    <img
                                        src="<?= e(product_image_url($product['image'])) ?>"
                                        alt="<?= e($product['name']) ?>"
                                        loading="lazy"
                                    >


                                <?php else: ?>


                                    <div
                                        class="catalog-placeholder catalog-placeholder--<?= e($product['type_key']) ?>"
                                    >

                                        <small>
                                            <?= e($product['category_name']) ?>
                                        </small>

                                        <span>
                                            MinhtuanHan
                                        </span>

                                    </div>


                                <?php endif; ?>


                            </a>



                            <!-- WISHLIST -->

                            <button
                                class="wish-button catalog-wish"
                                type="button"
                                data-wish="<?= (int)$product['id'] ?>" aria-pressed="false"
                                aria-label="Yêu thích <?= e($product['name']) ?>"
                            >
                                ♡
                            </button>



                            <!-- NEW LABEL -->

                            <?php if ($product['is_new']): ?>

                                <span class="catalog-new-label">
                                    Mới
                                </span>

                            <?php endif; ?>


                        </div>



                        <!-- ================================
                             PRODUCT INFORMATION
                        ================================= -->

                        <div class="catalog-product-info">


                            <div class="catalog-product-text">


                                <!--
                                    Bấm tên -> Product Detail
                                -->

                                <h3>

                                    <a
                                        href="index.php?action=product&id=<?= (int)$product['id'] ?>"
                                    >
                                        <?= e($product['name']) ?>
                                    </a>

                                </h3>



                                <!-- PRICE -->

                                <p>

                                    <?= number_format(
                                        $product['price'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?> ₫

                                </p>


                            </div>



                            <!-- ADD TO BAG -->

                            <?php if (
                                (int)$product['quantity'] > 0
                            ): ?>


                                <a
                                    class="catalog-add-bag"
                                    href="index.php?action=product&id=<?= (int)$product['id'] ?>"
                                >
                                    Chọn cỡ
                                </a>


                            <?php else: ?>


                                <span class="catalog-unavailable">
                                    Hết hàng
                                </span>


                            <?php endif; ?>


                        </div>


                    </article>


                <?php endforeach; ?>


            </div>



        <?php else: ?>


            <!-- EMPTY STATE -->

            <div class="catalog-empty">


                <p class="eyebrow dark">
                    MinhtuanHan
                </p>


                <h2>
                    Chưa có sản phẩm phù hợp
                </h2>


                <p>
                    Thử một danh mục khác hoặc
                    xóa bộ lọc hiện tại.
                </p>


                <a
                    href="<?= $gender === 'women'
                        ? 'index.php?action=women'
                        : (
                            $gender === 'men'
                            ? 'index.php?action=men'
                            : ($filters['new'] ? 'index.php?action=new-arrivals' : 'index.php?action=catalog')
                        )
                    ?>"
                >
                    Xem bộ sưu tập
                </a>


            </div>


        <?php endif; ?>


    </section>


</main>



<!-- =========================================================
     FILTER PANEL
========================================================= -->

<aside
    class="catalog-filter-panel"
    id="catalogFilterPanel"
    aria-hidden="true"
>


    <div class="catalog-filter-top">


        <strong>
            Bộ lọc
        </strong>


        <button
            id="catalogFilterClose"
            type="button"
        >
            ×
        </button>


    </div>



    <form
        method="get"
        action="index.php"
        class="catalog-filter-form"
    >


        <input
            type="hidden"
            name="action"
            value="catalog"
        >


        <?php if ($gender): ?>

            <input
                type="hidden"
                name="gender"
                value="<?= e($gender) ?>"
            >

        <?php endif; ?>


        <?php if ($type): ?>

            <input
                type="hidden"
                name="type"
                value="<?= e($type) ?>"
            >

        <?php endif; ?>


        <?php if ($isNew): ?>

            <input
                type="hidden"
                name="new"
                value="1"
            >

        <?php endif; ?>


        <input
            type="hidden"
            name="sort"
            value="<?= e(
                $filters['sort']
                ?? 'newest'
            ) ?>"
        >



        <?php if (($filters['q'] ?? '') !== ''): ?>
            <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
        <?php endif; ?>
        <!-- MIN PRICE -->

        <label>

            Giá tối thiểu

            <input
                type="number"
                name="min_price"
                min="0"
                step="100000"
                value="<?= e(
                    $filters['min_price']
                    ?? ''
                ) ?>"
                placeholder="0"
            >

        </label>



        <!-- MAX PRICE -->

        <label>

            Giá tối đa

            <input
                type="number"
                name="max_price"
                min="0"
                step="100000"
                value="<?= e(
                    $filters['max_price']
                    ?? ''
                ) ?>"
                placeholder="20.000.000"
            >

        </label>



        <!-- STOCK -->

        <label class="catalog-check">

            <input
                type="checkbox"
                name="in_stock"
                value="1"
                <?= !empty($filters['in_stock'])
                    ? 'checked'
                    : ''
                ?>
            >

            Chỉ sản phẩm còn hàng

        </label>



        <!-- APPLY -->

        <button
            class="luxury-dark-btn full"
            type="submit"
        >
            Áp dụng
        </button>



        <!-- RESET -->

        <a
            class="catalog-reset"
            href="<?= $gender === 'men'
                ? 'index.php?action=men'
                : (
                    $gender === 'women'
                    ? 'index.php?action=women'
                    : ($filters['new'] ? 'index.php?action=new-arrivals' : 'index.php?action=catalog')
                )
            ?>"
        >
            Xóa bộ lọc
        </a>


    </form>


</aside>



<div
    class="catalog-filter-shade"
    id="catalogFilterShade"
></div>



<!-- =========================================================
     FOOTER
========================================================= -->

<?php
require __DIR__
    . '/../partials/store_footer.php';
?>



<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script src="public/js/home.js"></script>

<script src="public/js/catalog.js"></script>


</body>

</html>
