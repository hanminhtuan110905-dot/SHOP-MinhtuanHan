<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Yêu thích | MinhtuanHan</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/shopping.css">
</head>
<body class="luxury-home">
<?php require __DIR__ . '/../partials/store_header.php'; ?>
<main class="product-section saved-page">
    <div class="store-heading">
        <h1>Yêu thích</h1>
        <p>Danh sách được lưu trên trình duyệt này.</p>
    </div>
    <noscript>Bật JavaScript để xem sản phẩm đã lưu.</noscript>
    <p id="savedStatus" role="status"></p>
    <div class="luxury-grid" id="savedGrid"></div>
    <a class="underlined-link" href="index.php?action=catalog">Khám phá sản phẩm</a>
</main>
<?php require __DIR__ . '/../partials/store_footer.php'; ?>
<script src="public/js/home.js"></script>
</body>
</html>
