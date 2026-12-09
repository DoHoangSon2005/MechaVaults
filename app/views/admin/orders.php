<?php include APP_ROOT . '/app/views/layouts/admin_header.php'; ?>

<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Quản lý đơn hàng (<?= count($orders) ?>)</h2>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng &amp; Địa chỉ</th>
                    <th>Số SP</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Chưa có đơn hàng nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): $st = order_status_badge($order->getStatus()); ?>
                        <tr>
                            <td>
                                <strong><?= e($order->getOrderCode()) ?></strong>
                                <div><small class="text-muted"><?= e(date('d/m/Y H:i', strtotime((string) $order->getCreatedAt()))) ?></small></div>
                            </td>
                            <td>
                                <strong><?= e($order->getCustomerName()) ?></strong> (<?= e($order->getCustomerPhone()) ?>)
                                <div class="text-muted"><small><?= e($order->getShippingAddress()) ?>, <?= e($order->getCity()) ?></small></div>
                            </td>
                            <td><?= $order->getItemCount() ?></td>
                            <td><?= e(strtoupper($order->getPaymentMethod())) ?></td>
                            <td><strong><?= format_price($order->getTotal()) ?></strong></td>
                            <td><span class="badge <?= e($st['class']) ?>"><?= e($st['text']) ?></span></td>
                            <td>
                                <form action="<?= route_url(['controller' => 'admin', 'action' => 'updateOrderStatus', 'id' => $order->getId()]) ?>" method="POST" class="inline-status-form">
                                    <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                                    <select name="status">
                                        <option value="pending" <?= $order->getStatus() === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                                        <option value="confirmed" <?= $order->getStatus() === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                                        <option value="shipping" <?= $order->getStatus() === 'shipping' ? 'selected' : '' ?>>Đang giao hàng</option>
                                        <option value="completed" <?= $order->getStatus() === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                                        <option value="cancelled" <?= $order->getStatus() === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Lưu</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include APP_ROOT . '/app/views/layouts/admin_footer.php'; ?>
