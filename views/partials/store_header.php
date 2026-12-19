<?php
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'cart_qty'));
$isHome = ($_GET['action'] ?? 'home') === 'home';
?>
<script src="public/js/shopping.js" defer></script>
<script src="public/js/favorites.js" defer></script>
<header class="mth-header<?= $isHome ? '' : ' is-scrolled static-header' ?>" id="siteHeader">
    <div class="mth-nav mth-nav-left">
        <button class="nav-action" id="menuOpen" type="button" aria-label="Mở danh mục">
            <svg width="21" height="20" viewBox="0 0 22 20" fill="none" stroke="currentColor" aria-hidden="true"><path d="M1 5h20M1 10h20M1 15h20"/></svg>
            <span class="desktop-only">Danh mục</span>
        </button>
        <button class="nav-action" id="searchOpen" type="button" aria-label="Tìm kiếm">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="10" r="7.3"/><path d="M15.5 15.5 22 22"/></svg>
            <span class="desktop-only">Tìm kiếm</span>
        </button>
    </div>
    <a class="mth-wordmark" href="index.php">MinhtuanHan</a>
    <div class="mth-nav mth-nav-right">
        <?php if (is_logged_in()): ?>
            <a class="nav-action account-link desktop-only" href="index.php?action=account" aria-label="Tài khoản"><?= e(explode(' ', trim($_SESSION['user']['full_name']))[0]) ?></a>
        <?php else: ?>
            <a class="nav-action desktop-only" href="index.php?action=login">Đăng nhập</a>
        <?php endif; ?>
        <a class="nav-action saved-link" href="index.php?action=wishlist" aria-label="Yêu thích">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21 3.8 13C-2.2 6.7 6.7-.8 12 6.1 17.3-.8 26.2 6.7 20.2 13Z"/></svg>
        </a>
        <a class="nav-action bag-link" href="index.php?action=cart">
            <svg width="21" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 7h16l1 15H3L4 7ZM8 10V6a4 4 0 1 1 8 0v4"/></svg>
            <span class="sr-store">Giỏ hàng</span><span class="bag-count"><?= $cartCount ?></span>
        </a>
    </div>
</header>
<div class="overlay-panel menu-panel" id="menuPanel" aria-hidden="true">
    <div class="panel-top"><strong>MinhtuanHan</strong><button class="panel-close" id="menuClose" type="button" aria-label="Đóng danh mục">×</button></div>
    <div class="mega-menu">
        <div><span class="mega-label">Khám phá</span>
            <a href="index.php?action=new-arrivals">Sản phẩm mới</a>
            <a href="index.php?action=catalog">Tất cả sản phẩm</a>
            <a href="index.php?action=wishlist">Yêu thích</a>
        </div>
        <?php foreach (['men' => 'Nam', 'women' => 'Nữ'] as $key => $label): ?>
            <div><span class="mega-label"><?= $label ?></span>
                <a href="index.php?action=<?= $key ?>">Bộ sưu tập <?= $label ?></a>
                <?php foreach (['ready-to-wear'=>'Trang phục', 'shoes'=>'Giày', 'bags'=>'Túi', 'accessories'=>'Phụ kiện'] as $typeKey => $title): ?>
                    <a href="index.php?action=catalog&amp;gender=<?= $key ?>&amp;type=<?= $typeKey ?>"><?= $title ?></a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <div><span class="mega-label">MinhtuanHan</span>
            <a href="index.php?action=story">Câu chuyện</a>
            <a href="index.php?action=services">Dịch vụ</a>
            <a href="index.php?action=<?= is_logged_in() ? 'account' : 'login' ?>"><?= is_logged_in() ? 'Tài khoản' : 'Đăng nhập' ?></a>
            <?php if (is_admin()): ?><a href="index.php?action=admin">Quản trị</a><?php endif; ?>
        </div>
    </div>
</div>
<div class="overlay-panel search-panel" id="searchPanel" aria-hidden="true">
    <div class="panel-top"><strong>Tìm kiếm</strong><button class="panel-close" id="searchClose" type="button" aria-label="Đóng tìm kiếm">×</button></div>
    <div class="search-inner">
        <label for="siteSearch">Bạn đang tìm kiếm gì?</label>
        <div class="search-line"><input id="siteSearch" type="search" placeholder="Tìm sản phẩm…" autocomplete="off"><span>⌕</span></div>
        <p id="searchHint">Nhập tên sản phẩm và nhấn Enter để tìm trong toàn bộ cửa hàng.</p>
    </div>
</div>
<div class="page-shade" id="pageShade"></div>
<dialog id="cartDrawer" class="store-drawer" aria-labelledby="drawerTitle">
    <div class="drawer-top">
        <h2 id="drawerTitle">Giỏ hàng</h2>
        <button type="button" data-dismiss aria-label="Đóng giỏ hàng" autofocus>×</button>
    </div>
    <div class="drawer-content"></div>
    <div class="drawer-bottom">
        <button type="button" data-dismiss>Tiếp tục mua sắm</button>
        <a href="index.php?action=cart">Xem giỏ hàng</a>
    </div>
</dialog>
<p id="savedNotice" class="saved-notice" role="status"></p>
