<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa <?= e($product['name']) ?> | MinhtuanHan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/../partials/admin_header.php'; ?>
<main class="admin-main admin-form-page">
    <div class="admin-form-heading">
        <div><p class="admin-eyebrow">Edit Product</p><h1>Sửa sản phẩm</h1><p><?= e($product['name']) ?></p></div>
        <a href="index.php?action=admin">← Quay lại</a>
    </div>
    <form class="admin-product-form" action="index.php?action=update" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
        <?php include __DIR__ . '/_form.php'; ?>
        <div class="admin-form-actions"><a href="index.php?action=admin">Hủy</a><button class="admin-dark-button" type="submit">Cập nhật</button></div>
    </form>
</main>
<section class="bag-page"><h2>Tồn khả dụng theo size</h2>
<?php foreach (['success','error'] as $level): if ($message=flash($level)): ?>
<p role="alert"><?=e($message)?></p>
<?php endif; endforeach; ?><?php require_once __DIR__.'/../../models/Commerce.php'; $variants=(new Commerce((new Database())->connect()))->variants((int)$product['id']); foreach($variants as $v):?><p><?=e($v['size'])?>: <?=(int)$v['stock']?></p><?php endforeach;?>
<form method="post" action="index.php?action=admin-stock"><?=csrf_field()?><input type="hidden" name="product_id" value="<?=(int)$product['id']?>"><label>Size <input name="size" required placeholder="S, M, L, XL, XXL, 40, 40.5, ONE"></label><label>Điều chỉnh tồn (+nhập / -giảm) <input type="number" name="delta" required></label><button>Lưu tồn thực tế</button></form><p>Nhập số lượng đã kiểm kê, không phân bổ tự động từ tồn tổng cũ. Tồn trên là lượng có thể bán, đã trừ đơn giữ hàng.</p></section></body>
</html>

