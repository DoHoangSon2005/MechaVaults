<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Đơn hàng của tôi</h1>
        <p>Theo dõi trạng thái xử lý và lịch sử mua mô hình</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h3>Bạn chưa có đơn hàng nào</h3>
                <p>Hãy chọn những mẫu Gundam hoặc Transformers yêu thích để bắt đầu bộ sưu tập!</p>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-primary">Khám phá sản phẩm</a>
            </div>
        <?php else: ?>
            <div class="orders-stack">
                <?php foreach ($orders as $order): $st = order_status_badge($order->getStatus()); ?>
                    <div class="order-history-card">
                        <div class="order-history-head">
                            <div>
                                <strong>Mã đơn: <?= e($order->getOrderCode()) ?></strong>
                                <span class="text-muted">• <?= e(date('d/m/Y H:i', strtotime((string) $order->getCreatedAt()))) ?></span>
                            </div>
                            <span class="badge <?= e($st['class']) ?>"><?= e($st['text']) ?></span>
                        </div>

                        <div class="order-history-items">
                            <?php foreach ($order->getItems() as $item): ?>
                                <div class="checkout-item-row">
                                    <img src="<?= asset_url('images/' . $item['product_image']) ?>" alt="<?= e($item['product_name']) ?>">
                                    <div class="checkout-item-info">
                                        <strong><?= e($item['product_name']) ?></strong>
                                        <span>SL: <?= (int) $item['quantity'] ?> &times; <?= format_price((int) $item['price']) ?></span>
                                    </div>
                                    <div class="checkout-item-total"><?= format_price((int) $item['line_total']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="order-history-foot">
                            <span>Giao tới: <?= e($order->getShippingAddress()) ?>, <?= e($order->getCity()) ?></span>
                            <strong>Tổng: <?= format_price($order->getTotal()) ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
