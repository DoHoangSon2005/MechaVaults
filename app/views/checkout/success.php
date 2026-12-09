<?php
include APP_ROOT . '/app/views/layouts/header.php';
$statusInfo = order_status_badge($order->getStatus());
?>

<section class="section">
    <div class="container">
        <div class="success-card">
            <div class="success-badge">✓</div>
            <h1>Đặt hàng thành công!</h1>
            <p>Mã đơn hàng của bạn là <strong class="order-code-pill"><?= e($order->getOrderCode()) ?></strong></p>

            <?php if ($order->getPaymentMethod() === 'bank' || $order->getPaymentMethod() === 'momo'): ?>
                <div class="payment-instruction-box">
                    <h4>Hướng dẫn thanh toán (<?= e(payment_method_label($order->getPaymentMethod())) ?>)</h4>
                    <p>Ngân hàng / Ví: <strong>MB Bank - 0901234567 (MECHA VAULT STORE)</strong></p>
                    <p>Số tiền: <strong><?= format_price($order->getTotal()) ?></strong></p>
                    <p>Nội dung chuyển khoản: <strong><?= e($order->getOrderCode()) ?></strong></p>
                </div>
            <?php endif; ?>

            <div class="order-receipt-grid">
                <div>
                    <h4>Thông tin giao hàng</h4>
                    <p><strong>Người nhận:</strong> <?= e($order->getCustomerName()) ?></p>
                    <p><strong>Điện thoại:</strong> <?= e($order->getCustomerPhone()) ?></p>
                    <p><strong>Email:</strong> <?= e($order->getCustomerEmail()) ?></p>
                    <p><strong>Địa chỉ:</strong> <?= e($order->getShippingAddress()) ?>, <?= e($order->getCity()) ?></p>
                </div>
                <div>
                    <h4>Trạng thái &amp; Thanh toán</h4>
                    <p><strong>Trạng thái:</strong> <span class="badge <?= e($statusInfo['class']) ?>"><?= e($statusInfo['text']) ?></span></p>
                    <p><strong>Thanh toán:</strong> <?= e(payment_method_label($order->getPaymentMethod())) ?></p>
                    <p><strong>Tổng tiền:</strong> <strong class="text-primary"><?= format_price($order->getTotal()) ?></strong></p>
                </div>
            </div>

            <div class="receipt-items">
                <h4>Chi tiết mô hình đã đặt</h4>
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

            <div class="success-actions">
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
                <?php if ($currentUser): ?>
                    <a href="<?= route_url(['controller' => 'auth', 'action' => 'orders']) ?>" class="btn btn-outline">Xem đơn hàng của tôi</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
