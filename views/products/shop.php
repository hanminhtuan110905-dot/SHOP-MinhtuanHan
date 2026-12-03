<?php
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'cart_qty'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MinhtuanHan - Thời trang nam nữ đương đại.">
    <title>MinhtuanHan | Official Website</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="luxury-home">

<header class="mth-header" id="siteHeader">
    <div class="mth-nav mth-nav-left">
        <button class="nav-action" id="menuOpen" type="button"><span class="nav-icon">☰</span><span>Menu</span></button>
        <button class="nav-action desktop-only" id="searchOpen" type="button"><span class="nav-icon">⌕</span><span>Tìm kiếm</span></button>
    </div>
    <a class="mth-wordmark" href="index.php" aria-label="MinhtuanHan">MinhtuanHan</a>
    <div class="mth-nav mth-nav-right">
        <button class="nav-action icon-only" id="searchOpenMobile" type="button" aria-label="Tìm kiếm">⌕</button>
        <a class="nav-action icon-only desktop-only" href="index.php?action=catalog" aria-label="Khám phá sản phẩm">♡</a>
        <?php if (is_logged_in()): ?>
            <a class="nav-action account-link desktop-only" href="index.php?action=account" aria-label="Tài khoản">♙ <span><?= e(explode(' ', trim($_SESSION['user']['full_name']))[0]) ?></span></a>
        <?php else: ?>
            <a class="nav-action icon-only desktop-only" href="index.php?action=login" aria-label="Đăng nhập">♙</a>
        <?php endif; ?>
        <a class="nav-action bag-link" href="index.php?action=cart">Bag <span class="bag-count"><?= $cartCount ?></span></a>
    </div>
</header>

<div class="overlay-panel menu-panel" id="menuPanel" aria-hidden="true">
    <div class="panel-top"><strong>MinhtuanHan</strong><button class="panel-close" id="menuClose" type="button">×</button></div>
    <div class="mega-menu">
        <div><span class="mega-label">Mới nhất</span><a href="index.php?action=new-arrivals">New Arrivals</a><a href="index.php?action=men">Men 2026</a><a href="index.php?action=women">Women 2026</a></div>
        <div><span class="mega-label">Nam</span><a href="index.php?action=catalog&gender=men&type=ready-to-wear">Ready-to-Wear</a><a href="index.php?action=catalog&gender=men&type=shoes">Shoes</a><a href="index.php?action=catalog&gender=men&type=bags">Bags</a><a href="index.php?action=catalog&gender=men&type=accessories">Accessories</a></div>
        <div><span class="mega-label">Nữ</span><a href="index.php?action=catalog&gender=women&type=ready-to-wear">Ready-to-Wear</a><a href="index.php?action=catalog&gender=women&type=shoes">Shoes</a><a href="index.php?action=catalog&gender=women&type=bags">Bags</a><a href="index.php?action=catalog&gender=women&type=accessories">Accessories</a></div>
        <div><span class="mega-label">MinhtuanHan</span><a href="index.php?action=story">Our Story</a><a href="index.php?action=services">Services</a><?php if (is_logged_in()): ?><a href="index.php?action=account">My Account</a><?php else: ?><a href="index.php?action=login">Đăng nhập</a><?php endif; ?><?php if (is_admin()): ?><a href="index.php?action=admin">Administration</a><?php endif; ?></div>
    </div>
</div>

<div class="overlay-panel search-panel" id="searchPanel" aria-hidden="true">
    <div class="panel-top"><strong>Tìm kiếm</strong><button class="panel-close" id="searchClose" type="button">×</button></div>
    <div class="search-inner">
        <label for="siteSearch">Bạn đang tìm kiếm gì?</label>
        <div class="search-line"><input id="siteSearch" type="search" placeholder="Tìm sản phẩm..." autocomplete="off"><span>⌕</span></div>
        <p id="searchHint">Nhập tên sản phẩm để tìm trong toàn bộ bộ sưu tập.</p>
    </div>
</div>
<div class="page-shade" id="pageShade"></div>

<main class="mth-main">
  <section class="campaign hero-campaign mth-home-hero" id="top">

    <video
        class="mth-home-hero-video"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
    >
        <source src="public/images/home/hero-main.mp4" type="video/mp4">
    </video>

    <div class="mth-home-hero-overlay"></div>

    <div class="mth-home-hero-content">
        <p class="mth-home-hero-eyebrow">MinhtuanHan · Collection 2026</p>

        <h1>Timeless Form</h1>

        <p class="mth-home-hero-description">
            Một góc nhìn đương đại về sự thanh lịch, nơi đường nét cổ điển gặp tinh thần hiện đại của MinhtuanHan.
        </p>

        <div class="mth-home-hero-actions">
            <a
                class="mth-home-hero-button mth-home-hero-button-light"
                href="index.php?action=men"
            >
                Khám phá Nam
            </a>

            <a
                class="mth-home-hero-button mth-home-hero-button-outline"
                href="index.php?action=women"
            >
                Khám phá Nữ
            </a>
        </div>
    </div>

    <div class="mth-home-hero-scroll">
        Scroll <span>↓</span>
    </div>

</section>

    <section class="product-section" id="new-arrivals">
        <div class="product-heading">
            <div><p class="eyebrow dark">The Selection</p><h2>New Arrivals</h2></div>
            <a href="index.php?action=new-arrivals" class="underlined-link">View All</a>
        </div>
        <div class="luxury-grid" id="products">
            <?php foreach ($products as $product): ?>
                <article class="luxury-product" data-product-name="<?= e(mb_strtolower($product['name'], 'UTF-8')) ?>">
                    <div class="luxury-product-media">
                        <a class="product-image-link" href="index.php?action=product&id=<?= (int)$product['id'] ?>">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= e(product_image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="luxury-placeholder"><span>MinhtuanHan</span></div>
                            <?php endif; ?>
                        </a>
                        <button class="wish-button" type="button" aria-label="Yêu thích">♡</button>
                        <?php if ((int)$product['quantity'] <= 0): ?><span class="sold-label">Sold out</span><?php endif; ?>
                    </div>
                    <div class="luxury-product-info">
                        <div>
                            <h3><a href="index.php?action=product&id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></h3>
                            <p><?= number_format($product['price'], 0, ',', '.') ?> ₫</p>
                        </div>
                        <?php if ((int)$product['quantity'] > 0): ?>
                            <a class="quick-add" href="index.php?action=product&id=<?= (int)$product['id'] ?>">Add to Bag</a>
                        <?php else: ?>
                            <span class="quick-add disabled">Unavailable</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="no-results" id="noResults">Không tìm thấy sản phẩm phù hợp.</p>
    </section>

    <section class="editorial-section discover mth-collections" id="discover">
        <div class="section-intro">
            <p class="eyebrow dark">Explore MinhtuanHan</p>
            <h2>The Collections</h2>
            <p>Hai góc nhìn khác nhau, cùng chia sẻ một tinh thần thiết kế thanh lịch, tối giản và đương đại.</p>
        </div>
        <div class="split-campaigns">
            <a class="split-card men-card" href="index.php?action=men"><div class="split-media"></div><div class="split-copy"><small>MinhtuanHan</small><span>Men</span><p>Collection 2026</p><strong>Explore →</strong></div></a>
            <a class="split-card women-card" href="index.php?action=women"><div class="split-media"></div><div class="split-copy"><small>MinhtuanHan</small><span>Women</span><p>Collection 2026</p><strong>Explore →</strong></div></a>
        </div>
    </section>

    <section class="campaign collection-campaign" id="men">
        <div class="campaign-media men-campaign-media"></div>
        <div class="campaign-copy campaign-copy-center light"><p class="eyebrow">Men 2026</p><h2>The Men's Collection</h2><a class="text-cta light" href="index.php?action=men">Khám phá</a></div>
    </section>

    <section class="campaign collection-campaign" id="women">
        <div class="campaign-media women-campaign-media"></div>
        <div class="campaign-copy campaign-copy-center light"><p class="eyebrow">Women 2026</p><h2>The Women's Collection</h2><a class="text-cta light" href="index.php?action=women">Khám phá</a></div>
    </section>

    <section class="editorial-section category-showcase">
        <div class="section-intro compact"><p class="eyebrow dark">The Selection</p><h2>Discover the House</h2></div>
        <div class="category-grid">
            <a href="index.php?action=catalog&type=bags" class="category-tile category-bags"><div></div><span>Bags</span></a>
            <a href="index.php?action=catalog&type=shoes" class="category-tile category-shoes"><div></div><span>Shoes</span></a>
            <a href="index.php?action=catalog&type=accessories" class="category-tile category-accessories"><div></div><span>Accessories</span></a>
        </div>
    </section>

    <section class="story-section" id="story">
        <div class="story-media"></div>
        <div class="story-copy"><p class="eyebrow dark">The House</p><h2>MinhtuanHan</h2><p>Được xây dựng như một không gian thời trang số, nơi thiết kế, công nghệ và trải nghiệm mua sắm gặp nhau trong một ngôn ngữ tối giản.</p><a class="underlined-link" href="index.php?action=story">Khám phá câu chuyện</a></div>
    </section>

    <section class="services" id="services">
        <a href="index.php?action=services" class="service-home-link"><div><span>01</span><h3>Giao hàng</h3><p>Trải nghiệm giao nhận được thiết kế rõ ràng và thuận tiện.</p></div></a>
        <a href="index.php?action=services" class="service-home-link"><div><span>02</span><h3>Thanh toán</h3><p>Checkout trực tuyến với VNPAY và luồng thanh toán của MinhtuanHan.</p></div></a>
        <a href="index.php?action=services" class="service-home-link"><div><span>03</span><h3>Hỗ trợ</h3><p>Thông tin sản phẩm, đơn hàng và dịch vụ tại một nơi.</p></div></a>
    </section>

    <section class="newsletter"><p class="eyebrow dark">Stay Connected</p><h2>Khám phá thế giới MinhtuanHan</h2><form onsubmit="return false"><input type="email" placeholder="Email của bạn"><button type="submit">Đăng ký</button></form></section>
</main>

<footer class="mth-footer">
    <div class="footer-grid"><div><strong>MinhtuanHan</strong><p>Men & Women contemporary fashion.</p></div><div><span>Client Services</span><a href="index.php?action=services">Giao hàng</a><a href="index.php?action=cart">Bag</a><a href="index.php?action=services#contact">Liên hệ</a></div><div><span>About</span><a href="index.php?action=story">Our Story</a><a href="index.php?action=men">Men</a><a href="index.php?action=women">Women</a></div><div><span>Project</span><?php if (is_admin()): ?><a href="index.php?action=admin">Administration</a><?php endif; ?><a href="<?= is_logged_in() ? 'index.php?action=account' : 'index.php?action=login' ?>"><?= is_logged_in() ? 'My Account' : 'Đăng nhập' ?></a><span>Việt Nam / Tiếng Việt</span></div></div>
    <div class="footer-bottom"><span>© 2026 MinhtuanHan</span><strong>MinhtuanHan</strong></div>
</footer>

<script src="public/js/home.js"></script>
</body>
</html>
