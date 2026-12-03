<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Services | MinhtuanHan</title><link rel="stylesheet" href="public/css/style.css"></head>
<body class="luxury-home editorial-page">
<?php require __DIR__ . '/../partials/store_header.php'; ?>
<main class="editorial-page-main">
    <section class="editorial-hero services-page-hero"><div><p class="eyebrow">Client Services</p><h1>Services</h1><p>Một nơi cho giao hàng, thanh toán, tài khoản và hỗ trợ đơn hàng của MinhtuanHan.</p></div></section>
    <section class="service-page-grid" id="contact">
        <article><span>01</span><h2>Giao hàng</h2><p>Thông tin nhận hàng được lưu cùng đơn. Trạng thái đơn có thể theo dõi trong My Account.</p></article>
        <article><span>02</span><h2>Thanh toán</h2><p>Hỗ trợ COD. Thanh toán VNPay chỉ hiển thị khi shop đã cấu hình dịch vụ.</p></article>
        <article><span>03</span><h2>Đơn hàng</h2><p>Khách hàng đã đăng nhập có thể xem lịch sử và chi tiết đơn hàng trong khu vực tài khoản.</p></article>
        <article><span>04</span><h2>Hỗ trợ</h2><p>[CHỦ SHOP CẦN ĐIỀN: số điện thoại, email hỗ trợ, địa chỉ và giờ làm việc.]</p></article>
    </section>
    <section class="service-page-grid"><article><h2>Đổi trả</h2><p>[CHỦ SHOP CẦN ĐIỀN: thời hạn, điều kiện đổi trả, phí và quy trình tiếp nhận.]</p></article><article><h2>Bảo mật thông tin</h2><p>[CHỦ SHOP CẦN ĐIỀN: đơn vị chịu trách nhiệm dữ liệu, mục đích sử dụng, thời hạn lưu, bên nhận dữ liệu và cách yêu cầu xóa/chỉnh sửa.]</p></article><article><h2>Phí và thời gian giao hàng</h2><p>[CHỦ SHOP CẦN ĐIỀN: khu vực phục vụ, bảng phí và thời gian dự kiến.]</p></article></section>
    <section class="service-cta"><p class="eyebrow dark">My MinhtuanHan</p><h2>Quản lý trải nghiệm của bạn.</h2><a class="luxury-dark-btn" href="<?= is_logged_in() ? 'index.php?action=account' : 'index.php?action=login' ?>"><?= is_logged_in() ? 'My Account' : 'Đăng nhập' ?></a></section>
</main>
<?php require __DIR__ . '/../partials/store_footer.php'; ?>
<script src="public/js/home.js"></script>
</body></html>
