<footer class="mth-footer">
    <div class="footer-grid">
        <div><strong>MinhtuanHan</strong><p>Thời trang đương đại cho nam và nữ.</p></div>
        <div><span>Hỗ trợ</span><a href="index.php?action=services">Giao hàng và đổi trả</a><a href="index.php?action=cart">Giỏ hàng</a><a href="index.php?action=services#contact">Liên hệ</a></div>
        <div><span>Khám phá</span><a href="index.php?action=story">Câu chuyện</a><a href="index.php?action=men">Thời trang nam</a><a href="index.php?action=women">Thời trang nữ</a></div>
        <div><span>Tài khoản</span><?php if (is_admin()): ?><a href="index.php?action=admin">Quản trị</a><?php endif; ?><a href="index.php?action=<?= is_logged_in() ? 'account' : 'login' ?>"><?= is_logged_in() ? 'Tài khoản của tôi' : 'Đăng nhập' ?></a><a href="index.php?action=wishlist">Yêu thích</a><span>Việt Nam / Tiếng Việt</span></div>
    </div>
    <div class="footer-bottom"><span>© 2026 MinhtuanHan</span><strong>MinhtuanHan</strong></div>
</footer>
