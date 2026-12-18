<div class="admin-form-grid">
    <label class="admin-field">
        <span>Loại sản phẩm</span>
        <select name="category_id" required>
            <option value="">Chọn danh mục</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= isset($product) && (int)$product['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label class="admin-field">
        <span>Tên sản phẩm</span>
        <input name="name" required maxlength="255" value="<?= e($product['name'] ?? '') ?>" placeholder="Ví dụ: Atelier Wool Jacket">
    </label>

    <label class="admin-field">
        <span>Giá bán</span>
        <input type="number" name="price" min="0" step="1000" required value="<?= e($product['regular_price'] ?? ($product['price'] ?? '')) ?>" placeholder="15900000">
    </label>

    <label class="admin-field">
        <span>Số lượng tổng cũ (tham khảo; tồn bán được quản lý theo size bên dưới)</span>
        <input type="number" name="quantity" min="0" readonly value="<?= e($product['legacy_quantity'] ?? ($product['quantity'] ?? 0)) ?>">
    </label>

    <label class="admin-field admin-field-wide">
        <span>Hình ảnh</span>
        <?php if (!empty($product['image'])): ?>
            <div class="admin-current-image"><img src="<?= e(product_image_url($product['image'])) ?>" alt="Ảnh hiện tại"><div><strong>Ảnh hiện tại</strong><small>Chỉ chọn file mới nếu muốn thay ảnh.</small></div></div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG hoặc WebP, tối đa 5 MB.</small>
    </label>

    <label class="admin-field admin-field-wide">
        <span>Mô tả</span>
        <textarea name="description" rows="7" placeholder="Mô tả chất liệu, phom dáng và tinh thần thiết kế..."><?= e($product['description'] ?? '') ?></textarea>
    </label>
</div>
<label class="admin-field"><span>Giá khuyến mãi (để trống nếu không có)</span><input type="number" min="1" name="sale_price" value="<?=e(preg_replace('/[.]00$/', '', (string)($product['sale_price'] ?? '')))?>"></label><label><input type="checkbox" name="is_active" <?=!isset($product)||$product['is_active']?'checked':''?>> Đang bán</label>