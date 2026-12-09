<?php include APP_ROOT . '/app/views/layouts/admin_header.php'; ?>

<div class="kpi-grid">
    <div class="kpi-card">
        <span class="kpi-label">Doanh thu (không tính hủy)</span>
        <strong class="kpi-value"><?= format_price((int) $stats['total_revenue']) ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Tổng số đơn hàng</span>
        <strong class="kpi-value"><?= (int) $stats['total_orders'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Đơn chờ xác nhận</span>
        <strong class="kpi-value text-warning"><?= (int) $stats['pending_orders'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Sản phẩm / Sắp hết hàng</span>
        <strong class="kpi-value"><?= (int) $productCounts['total'] ?> <small class="text-danger">(<?= (int) $productCounts['low_stock'] ?> sắp hết)</small></strong>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Đơn hàng gần đây</h2>
        <a href="<?= route_url(['controller' => 'admin', 'action' => 'orders']) ?>" class="section-link">Xem tất cả &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Chưa có đơn hàng nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): $st = order_status_badge($order->getStatus()); ?>
                        <tr>
                            <td><strong><?= e($order->getOrderCode()) ?></strong></td>
                            <td>
                                <div><?= e($order->getCustomerName()) ?></div>
                                <small class="text-muted"><?= e($order->getCustomerPhone()) ?></small>
                            </td>
                            <td><?= e(strtoupper($order->getPaymentMethod())) ?></td>
                            <td><strong><?= format_price($order->getTotal()) ?></strong></td>
                            <td><span class="badge <?= e($st['class']) ?>"><?= e($st['text']) ?></span></td>
                            <td><?= e(date('d/m/Y H:i', strtotime((string) $order->getCreatedAt()))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include APP_ROOT . '/app/views/layouts/admin_footer.php'; ?>
