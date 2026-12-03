<footer class="mth-footer">
    <div class="footer-grid">
        <div><strong>MinhtuanHan</strong><p>Men & Women contemporary fashion.</p></div>
        <div><span>Client Services</span><a href="index.php?action=services">Giao hàng & đổi trả</a><a href="index.php?action=cart">Bag</a><a href="index.php?action=services#contact">Liên hệ</a></div>
        <div><span>About</span><a href="index.php?action=story">Our Story</a><a href="index.php?action=men">Men</a><a href="index.php?action=women">Women</a></div>
        <div><span>Project</span><?php if (is_admin()): ?><a href="index.php?action=admin">Administration</a><?php endif; ?><a href="<?= is_logged_in() ? 'index.php?action=account' : 'index.php?action=login' ?>"><?= is_logged_in() ? 'My Account' : 'Đăng nhập' ?></a><span>Việt Nam / Tiếng Việt</span></div>
    </div>
    <div class="footer-bottom"><span>© 2026 MinhtuanHan</span><strong>MinhtuanHan</strong></div>
</footer>
