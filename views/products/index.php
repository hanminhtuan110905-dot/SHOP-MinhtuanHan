<?php
$totalProducts = count($products);
$totalStock = array_sum(array_map(fn($p) => (int)$p['quantity'], $products));
$categoryCount = count(array_unique(array_column($products, 'category_name')));
$lowStockCount = count(array_filter($products, fn($p) => (int)$p['quantity'] <= 5));
$success = flash('success');
$error = flash('error');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị sản phẩm | MinhtuanHan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/../partials/admin_header.php'; ?>

<main class="admin-main">
    <section class="admin-hero">
        <div>
            <p class="admin-eyebrow">Product Management</p>
            <h1>Quản trị sản phẩm</h1>
            <p>Quản lý catalog, tồn kho và hình ảnh sản phẩm của MinhtuanHan.</p>
        </div>
        <a class="admin-dark-button" href="index.php?action=create">+ Thêm sản phẩm</a>
    </section>

    <?php if ($success): ?><div class="admin-alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="admin-stats">
        <article><span>Sản phẩm</span><strong><?= $totalProducts ?></strong></article>
        <article><span>Tổng tồn kho</span><strong><?= $totalStock ?></strong></article>
        <article><span>Danh mục</span><strong><?= $categoryCount ?></strong></article>
        <article><span>Sắp hết hàng</span><strong><?= $lowStockCount ?></strong></article>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-head">
            <div>
                <p class="admin-eyebrow">Catalog</p>
                <h2>Danh sách sản phẩm</h2>
            </div>
            <div class="admin-search-wrap">
                <input id="adminProductSearch" type="search" placeholder="Tìm tên hoặc danh mục..." autocomplete="off">
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table" id="adminProductTable">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $x): ?>
                        <?php $stock = (int)$x['quantity']; ?>
                        <tr data-admin-product="<?= e(mb_strtolower(($x['name'] ?? '') . ' ' . ($x['category_name'] ?? ''), 'UTF-8')) ?>">
                            <td>
                                <div class="admin-product-cell">
                                    <div class="admin-thumb">
                                        <?php if (!empty($x['image'])): ?>
                                            <img src="<?= e(product_image_url($x['image'])) ?>" alt="<?= e($x['name']) ?>">
                                        <?php else: ?>
                                            <span>MTH</span>
                                        <?php endif; ?>
                                    </div>
                                    <div><strong><?= e($x['name']) ?></strong><small>#MTH-<?= str_pad((string)$x['id'], 5, '0', STR_PAD_LEFT) ?></small></div>
                                </div>
                            </td>
                            <td><?= e($x['category_name']) ?></td>
                            <td><?= number_format($x['price'], 0, ',', '.') ?> ₫</td>
                            <td><span class="admin-stock <?= $stock <= 0 ? 'out' : ($stock <= 5 ? 'low' : 'ok') ?>"><?= $stock <= 0 ? 'Hết hàng' : $stock . ' sản phẩm' ?></span></td>
                            <td><?= e(date('d/m/Y', strtotime($x['created_at']))) ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="index.php?action=product&id=<?= (int)$x['id'] ?>" target="_blank" rel="noopener">Xem</a>
                                    <a href="index.php?action=edit&id=<?= (int)$x['id'] ?>">Sửa</a>
                                    <form action="index.php?action=delete" method="post" onsubmit="return confirm('Xóa sản phẩm này?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                                        <button type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="admin-no-results" id="adminNoResults">Không tìm thấy sản phẩm phù hợp.</div>
        </div>
    </section>
</main>

<script>
(() => {
    const input = document.getElementById('adminProductSearch');
    const rows = [...document.querySelectorAll('[data-admin-product]')];
    const empty = document.getElementById('adminNoResults');
    input?.addEventListener('input', () => {
        const q = input.value.trim().toLocaleLowerCase('vi');
        let shown = 0;
        rows.forEach(row => {
            const visible = !q || (row.dataset.adminProduct || '').includes(q);
            row.hidden = !visible;
            if (visible) shown++;
        });
        if (empty) empty.classList.toggle('show', shown === 0);
    });
})();
</script>
</body>
</html>
