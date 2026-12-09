<?php
include APP_ROOT . '/app/views/layouts/admin_header.php';
$specs = $product->getSpecsArray();
?>

<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Chỉnh sửa: <?= e($product->getName()) ?></h2>
        <a href="<?= route_url(['controller' => 'admin', 'action' => 'products']) ?>" class="btn btn-outline btn-sm">&larr; Quay lại danh sách</a>
    </div>

    <form action="<?= route_url(['controller' => 'admin', 'id' => $product->getId()]) ?>" method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="p-name">Tên mô hình *</label>
                <input id="p-name" type="text" name="name" required value="<?= e($product->getName()) ?>">
            </div>
            <div class="form-group">
                <label for="p-sku">Mã SKU *</label>
                <input id="p-sku" type="text" name="sku" required value="<?= e($product->getSku()) ?>">
            </div>
        </div>

        <div class="form-row-3">
            <div class="form-group">
                <label for="p-cat">Danh mục *</label>
                <select id="p-cat" name="category_id" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->getId() ?>" <?= $product->getCategoryId() === $cat->getId() ? 'selected' : '' ?>>
                            <?= e($cat->getName()) ?> (<?= e($cat->getBrandGroup()) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="p-brand">Hãng sản xuất *</label>
                <input id="p-brand" type="text" name="brand" required value="<?= e($product->getBrand()) ?>">
            </div>
            <div class="form-group">
                <label for="p-grade">Phân khúc / Grade *</label>
                <input id="p-grade" type="text" name="grade" required value="<?= e($product->getGrade()) ?>">
            </div>
        </div>

        <div class="form-row-4">
            <div class="form-group">
                <label for="p-scale">Tỉ lệ (Scale)</label>
                <input id="p-scale" type="text" name="scale" value="<?= e($product->getScale()) ?>">
            </div>
            <div class="form-group">
                <label for="p-price">Giá gốc (₫) *</label>
                <input id="p-price" type="number" name="price" min="0" required value="<?= $product->getPrice() ?>">
            </div>
            <div class="form-group">
                <label for="p-sale">Giá khuyến mãi (₫)</label>
                <input id="p-sale" type="number" name="sale_price" min="0" value="<?= e($product->getSalePrice() ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="p-stock">Số lượng tồn kho *</label>
                <input id="p-stock" type="number" name="stock" min="0" required value="<?= $product->getStock() ?>">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="p-img-choice">Chọn ảnh có sẵn</label>
                <select id="p-img-choice" name="image_choice">
                    <?php foreach ($images as $img): ?>
                        <option value="<?= e($img) ?>" <?= $product->getImage() === $img ? 'selected' : '' ?>><?= e($img) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="p-img-file">Hoặc tải ảnh mới lên</label>
                <input id="p-img-file" type="file" name="image_file" accept="image/*">
            </div>
        </div>

        <div class="form-group">
            <label for="p-desc">Mô tả chi tiết *</label>
            <textarea id="p-desc" name="description" rows="4" required><?= e($product->getDescription()) ?></textarea>
        </div>

        <div class="form-row-4">
            <div class="form-group"><label>Chiều cao</label><input type="text" name="spec_height" value="<?= e($specs['Chiều cao'] ?? '~18 cm') ?>"></div>
            <div class="form-group"><label>Chất liệu</label><input type="text" name="spec_material" value="<?= e($specs['Chất liệu'] ?? 'PS, ABS') ?>"></div>
            <div class="form-group"><label>Độ khó / Loại</label><input type="text" name="spec_difficulty" value="<?= e($specs['Độ khó'] ?? $specs['Độ khó / Loại'] ?? 'Trung bình') ?>"></div>
            <div class="form-group"><label>Xuất xứ</label><input type="text" name="spec_origin" value="<?= e($specs['Xuất xứ'] ?? 'Nhật Bản') ?>"></div>
        </div>

        <div class="form-checkboxes">
            <label class="checkbox-inline"><input type="checkbox" name="is_featured" value="1" <?= $product->isFeatured() ? 'checked' : '' ?>><span>Hiển thị ở mục Nổi bật</span></label>
            <label class="checkbox-inline"><input type="checkbox" name="is_active" value="1" <?= $product->isActive() ? 'checked' : '' ?>><span>Đang mở bán trên cửa hàng</span></label>
        </div>

        <button type="submit" name="btn_update" class="btn btn-primary btn-lg">Lưu thay đổi</button>
    </form>
</div>

<?php include APP_ROOT . '/app/views/layouts/admin_footer.php'; ?>
