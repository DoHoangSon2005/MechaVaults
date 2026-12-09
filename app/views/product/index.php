<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Kho mô hình Mecha</h1>
        <p>Tìm thấy <strong><?= count($products) ?></strong> sản phẩm phù hợp</p>
    </div>
</section>

<section class="section">
    <div class="container catalog-layout">
        <aside class="filter-sidebar">
            <form action="<?= route_url() ?>" method="GET" class="filter-form">
                <input type="hidden" name="controller" value="product">
                <input type="hidden" name="action" value="index">
                <h3>Bộ lọc sản phẩm</h3>

                <div class="form-group">
                    <label for="f-q">Từ khóa / SKU</label>
                    <input id="f-q" type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Ví dụ: Strike, Optimus...">
                </div>

                <div class="form-group">
                    <label for="f-brand">Thương hiệu / Vũ trụ</label>
                    <select id="f-brand" name="brand_group">
                        <option value="">Tất cả</option>
                        <option value="Gundam" <?= $filters['brand_group'] === 'Gundam' ? 'selected' : '' ?>>Gundam / Gunpla</option>
                        <option value="Transformers" <?= $filters['brand_group'] === 'Transformers' ? 'selected' : '' ?>>Transformers</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="f-cat">Danh mục</label>
                    <select id="f-cat" name="category">
                        <option value="">Tất cả danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat->getSlug()) ?>" <?= $filters['category'] === $cat->getSlug() ? 'selected' : '' ?>>
                                <?= e($cat->getName()) ?> (<?= $cat->getProductCount() ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="f-grade">Phân khúc / Grade</label>
                    <select id="f-grade" name="grade">
                        <option value="">Tất cả phân khúc</option>
                        <?php foreach ($grades as $g): ?>
                            <option value="<?= e($g) ?>" <?= $filters['grade'] === $g ? 'selected' : '' ?>>
                                <?= e($g) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="f-min">Giá từ (₫)</label>
                        <input id="f-min" type="number" name="min_price" min="0" step="100000" value="<?= e($filters['min_price']) ?>" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="f-max">Đến (₫)</label>
                        <input id="f-max" type="number" name="max_price" min="0" step="100000" value="<?= e($filters['max_price']) ?>" placeholder="10000000">
                    </div>
                </div>

                <div class="form-group">
                    <label for="f-sort">Sắp xếp theo</label>
                    <select id="f-sort" name="sort">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Nổi bật &amp; Mới nhất</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                        <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Tên A - Z</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary" style="width:100%;">Áp dụng bộ lọc</button>
                    <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-outline" style="width:100%; text-align:center;">Xóa bộ lọc</a>
                </div>
            </form>
        </aside>

        <div class="catalog-main">
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Không tìm thấy mô hình phù hợp</h3>
                    <p>Hãy thử thay đổi từ khóa hoặc nới lỏng khoảng giá để xem thêm sản phẩm.</p>
                    <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-primary">Xem tất cả mô hình</a>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include APP_ROOT . '/app/views/product/_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
