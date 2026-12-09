<?php include APP_ROOT . '/app/views/layouts/admin_header.php'; ?>

<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Danh sách mô hình (<?= count($products) ?>)</h2>
        <a href="<?= route_url(['controller' => 'admin', 'action' => 'addProduct']) ?>" class="btn btn-primary btn-sm">+ Thêm mô hình</a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>SKU / Tên mô hình</th>
                    <th>Danh mục</th>
                    <th>Grade</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $prod): ?>
                    <tr>
                        <td><img src="<?= asset_url('images/' . $prod->getImage()) ?>" alt="<?= e($prod->getName()) ?>" class="admin-thumb"></td>
                        <td>
                            <strong><?= e($prod->getName()) ?></strong>
                            <div class="text-muted"><small><?= e($prod->getSku()) ?> • <?= e($prod->getBrand()) ?></small></div>
                        </td>
                        <td><?= e($prod->getCategoryName()) ?></td>
                        <td><span class="badge badge-grade"><?= e($prod->getGrade()) ?></span></td>
                        <td>
                            <?php if ($prod->hasSale()): ?>
                                <strong class="text-primary"><?= format_price($prod->getSalePrice()) ?></strong>
                                <div><small class="price-old"><?= format_price($prod->getPrice()) ?></small></div>
                            <?php else: ?>
                                <strong><?= format_price($prod->getPrice()) ?></strong>
                            <?php endif; ?>
                        </td>
                        <td><span class="stock-pill <?= $prod->getStock() <= 5 ? 'stock-out' : 'stock-in' ?>"><?= $prod->getStock() ?></span></td>
                        <td><?= $prod->isActive() ? '<span class="badge badge-success">Đang bán</span>' : '<span class="badge badge-muted">Ẩn</span>' ?></td>
                        <td>
                            <div class="admin-row-actions">
                                <a href="<?= route_url(['controller' => 'admin', 'action' => 'editProduct', 'id' => $prod->getId()]) ?>" class="btn btn-outline btn-sm">Sửa</a>
                                <a href="<?= route_url(['controller' => 'admin', 'action' => 'deleteProduct', 'id' => $prod->getId()]) ?>" class="btn btn-danger btn-sm">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include APP_ROOT . '/app/views/layouts/admin_footer.php'; ?>
