<?php
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'cart_qty'));
?>
<header class="mth-header is-scrolled static-header" id="siteHeader">
    <div class="mth-nav mth-nav-left">
        <button class="nav-action" id="menuOpen" type="button"><span class="nav-icon">☰</span><span>Menu</span></button>
        <button class="nav-action desktop-only" id="searchOpen" type="button"><span class="nav-icon">⌕</span><span>Tìm kiếm</span></button>
    </div>
    <a class="mth-wordmark" href="index.php" aria-label="MinhtuanHan">MinhtuanHan</a>
    <div class="mth-nav mth-nav-right">
        <button class="nav-action icon-only" id="searchOpenMobile" type="button" aria-label="Tìm kiếm">⌕</button>
        <a class="nav-action icon-only desktop-only" href="index.php?action=catalog" aria-label="Khám phá sản phẩm">♡</a>
        <?php if (is_logged_in()): ?>
            <a class="nav-action account-link desktop-only" href="index.php?action=account">♙ <span><?= e(explode(' ', trim($_SESSION['user']['full_name']))[0]) ?></span></a>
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
        <div><span class="mega-label">MinhtuanHan</span><a href="index.php?action=story">Our Story</a><a href="index.php?action=services">Services</a><a href="<?= is_logged_in() ? 'index.php?action=account' : 'index.php?action=login' ?>">My Account</a><?php if (is_admin()): ?><a href="index.php?action=admin">Administration</a><?php endif; ?></div>
    </div>
</div>

<div class="overlay-panel search-panel" id="searchPanel" aria-hidden="true">
    <div class="panel-top"><strong>Tìm kiếm</strong><button class="panel-close" id="searchClose" type="button">×</button></div>
    <div class="search-inner">
        <label for="siteSearch">Bạn đang tìm kiếm gì?</label>
        <div class="search-line"><input id="siteSearch" type="search" placeholder="Tìm sản phẩm..." autocomplete="off"><span>⌕</span></div>
        <p id="searchHint">Nhập tên sản phẩm. Nhấn Enter để xem kết quả trong toàn bộ catalog.</p>
    </div>
</div>
<div class="page-shade" id="pageShade"></div>
