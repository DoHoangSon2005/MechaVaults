<?php include APP_ROOT . '/app/views/layouts/admin_header.php'; ?>

<div class="admin-panel" style="max-width:560px;">
    <div class="admin-panel-head">
        <h2>Xác nhận xóa mô hình</h2>
    </div>
    <p>Bạn có chắc chắn muốn xóa mô hình <strong><?= e($product->getName()) ?></strong> (SKU: <?= e($product->getSku()) ?>)?</p>
    <form action="<?= route_url(['controller' => 'admin', 'id' => $product->getId()]) ?>" method="POST" style="display:flex; gap:10px; margin-top:18px;">
        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
        <button type="submit" name="btn_delete" class="btn btn-danger">Xác nhận xóa</button>
        <a href="<?= route_url(['controller' => 'admin', 'action' => 'products']) ?>" class="btn btn-outline">Hủy bỏ</a>
    </form>
</div>

<?php include APP_ROOT . '/app/views/layouts/admin_footer.php'; ?>
