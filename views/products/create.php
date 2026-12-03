<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm | MinhtuanHan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/../partials/admin_header.php'; ?>
<main class="admin-main admin-form-page">
    <div class="admin-form-heading">
        <div><p class="admin-eyebrow">Create Product</p><h1>Thêm sản phẩm</h1><p>Tạo một sản phẩm mới cho catalog MinhtuanHan.</p></div>
        <a href="index.php?action=admin">← Quay lại</a>
    </div>
    <form class="admin-product-form" action="index.php?action=store" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php include __DIR__ . '/_form.php'; ?>
        <div class="admin-form-actions"><a href="index.php?action=admin">Hủy</a><button class="admin-dark-button" type="submit">Lưu sản phẩm</button></div>
    </form>
</main>
</body>
</html>
