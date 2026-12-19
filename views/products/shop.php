<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MinhtuanHan - Thời trang nam nữ đương đại.">
    <title>MinhtuanHan | Cửa hàng chính thức</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/shopping.css">
</head>
<body class="luxury-home">

<?php require __DIR__ . '/../partials/store_header.php'; ?>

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
            <div><p class="eyebrow dark">Tuyển chọn</p><h2>Sản phẩm mới</h2></div>
            <a href="index.php?action=new-arrivals" class="underlined-link">Xem tất cả</a>
        </div>
        <div class="luxury-grid" id="products">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/../partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
        <p class="no-results" id="noResults">Không tìm thấy sản phẩm phù hợp.</p>
    </section>

    <section class="editorial-section discover mth-collections" id="discover">
        <div class="section-intro">
            <p class="eyebrow dark">Khám phá MinhtuanHan</p>
            <h2>Bộ sưu tập</h2>
            <p>Hai góc nhìn khác nhau, cùng chia sẻ một tinh thần thiết kế thanh lịch, tối giản và đương đại.</p>
        </div>
        <div class="split-campaigns">
            <a class="split-card men-card" href="index.php?action=men"><div class="split-media"></div><div class="split-copy"><small>MinhtuanHan</small><span>Nam</span><p>Bộ sưu tập 2026</p><strong>Khám phá →</strong></div></a>
            <a class="split-card women-card" href="index.php?action=women"><div class="split-media"></div><div class="split-copy"><small>MinhtuanHan</small><span>Nữ</span><p>Bộ sưu tập 2026</p><strong>Khám phá →</strong></div></a>
        </div>
    </section>

    <section class="campaign collection-campaign" id="men">
        <div class="campaign-media men-campaign-media"></div>
        <div class="campaign-copy campaign-copy-center light"><p class="eyebrow">Nam 2026</p><h2>Bộ sưu tập nam</h2><a class="text-cta light" href="index.php?action=men">Khám phá</a></div>
    </section>

    <section class="campaign collection-campaign" id="women">
        <div class="campaign-media women-campaign-media"></div>
        <div class="campaign-copy campaign-copy-center light"><p class="eyebrow">Nữ 2026</p><h2>Bộ sưu tập nữ</h2><a class="text-cta light" href="index.php?action=women">Khám phá</a></div>
    </section>

    <section class="editorial-section category-showcase">
        <div class="section-intro compact"><p class="eyebrow dark">Tuyển chọn</p><h2>Khám phá theo danh mục</h2></div>
        <div class="category-grid">
            <a href="index.php?action=catalog&type=bags" class="category-tile category-bags"><div></div><span>Túi</span></a>
            <a href="index.php?action=catalog&type=shoes" class="category-tile category-shoes"><div></div><span>Giày</span></a>
            <a href="index.php?action=catalog&type=accessories" class="category-tile category-accessories"><div></div><span>Phụ kiện</span></a>
        </div>
    </section>

    <section class="story-section" id="story">
        <div class="story-media"></div>
        <div class="story-copy"><p class="eyebrow dark">Thương hiệu</p><h2>MinhtuanHan</h2><p>Được xây dựng như một không gian thời trang số, nơi thiết kế, công nghệ và trải nghiệm mua sắm gặp nhau trong một ngôn ngữ tối giản.</p><a class="underlined-link" href="index.php?action=story">Khám phá câu chuyện</a></div>
    </section>

    <section class="services" id="services">
        <a href="index.php?action=services" class="service-home-link"><div><span>01</span><h3>Giao hàng</h3><p>Trải nghiệm giao nhận được thiết kế rõ ràng và thuận tiện.</p></div></a>
        <a href="index.php?action=services" class="service-home-link"><div><span>02</span><h3>Thanh toán</h3><p>Thanh toán khi nhận hàng<?= env('VNPAY_ENABLED') === '1' ? ' hoặc qua VNPay' : '' ?>.</p></div></a>
        <a href="index.php?action=services" class="service-home-link"><div><span>03</span><h3>Hỗ trợ</h3><p>Thông tin sản phẩm, đơn hàng và dịch vụ tại một nơi.</p></div></a>
    </section>

    <section class="newsletter"><p class="eyebrow dark">Kết nối</p><h2>Khám phá thế giới MinhtuanHan</h2><form onsubmit="return false"><input type="email" placeholder="Email của bạn"><button type="submit">Đăng ký</button></form></section>
</main>

<?php require __DIR__ . '/../partials/store_footer.php'; ?>
<script src="public/js/home.js"></script>
</body>
</html>
