<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Thanh toán đơn hàng</h1>
        <p>Hoàn tất thông tin nhận hàng để Mecha Vault đóng gói và giao nhanh cho bạn</p>
    </div>
</section>

<section class="section">
    <div class="container checkout-layout">
        <form action="<?= route_url(['controller' => 'checkout', 'action' => 'store']) ?>" method="POST" class="checkout-form-card">
            <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">

            <h3>1. Thông tin người nhận</h3>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="c-name">Họ và tên *</label>
                    <input id="c-name" type="text" name="customer_name" required value="<?= e($user['name'] ?? '') ?>" placeholder="Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label for="c-phone">Số điện thoại *</label>
                    <input id="c-phone" type="tel" name="customer_phone" required value="<?= e($user['phone'] ?? '') ?>" placeholder="0901234567">
                </div>
            </div>

            <div class="form-group">
                <label for="c-email">Email nhận hóa đơn *</label>
                <input id="c-email" type="email" name="customer_email" required value="<?= e($user['email'] ?? '') ?>" placeholder="email@example.com">
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="c-city">Tỉnh / Thành phố *</label>
                    <input id="c-city" type="text" name="city" required placeholder="TP. Hồ Chí Minh / Hà Nội...">
                </div>
                <div class="form-group">
                    <label for="c-address">Địa chỉ nhận hàng chi tiết *</label>
                    <input id="c-address" type="text" name="shipping_address" required placeholder="Số nhà, đường, phường/xã, quận/huyện">
                </div>
            </div>

            <div class="form-group">
                <label for="c-note">Ghi chú giao hàng (tùy chọn)</label>
                <textarea id="c-note" name="note" rows="2" placeholder="Ví dụ: Bọc chống sốc kỹ góc hộp..."></textarea>
            </div>

            <h3 style="margin-top:24px;">2. Phương thức thanh toán</h3>
            <div class="payment-options">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cod" checked>
                    <div>
                        <strong>Thanh toán khi nhận hàng (COD)</strong>
                        <small>Kiểm tra ngoại quan hộp trước khi thanh toán cho shipper.</small>
                    </div>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="bank">
                    <div>
                        <strong>Chuyển khoản ngân hàng (VietQR)</strong>
                        <small>Hiển thị thông tin tài khoản và nội dung chuyển khoản ngay sau khi đặt.</small>
                    </div>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="momo">
                    <div>
                        <strong>Ví điện tử MoMo</strong>
                        <small>Thanh toán nhanh chóng, xác nhận tự động.</small>
                    </div>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%; margin-top:20px;">
                Xác nhận đặt hàng (<?= format_price($total) ?>)
            </button>
        </form>

        <aside class="cart-summary-card">
            <h3>Đơn hàng của bạn (<?= count($items) ?> mẫu)</h3>
            <div class="checkout-items-list">
                <?php foreach ($items as $entry): $prod = $entry['product']; ?>
                    <div class="checkout-item-row">
                        <img src="<?= asset_url('images/' . $prod->getImage()) ?>" alt="<?= e($prod->getName()) ?>">
                        <div class="checkout-item-info">
                            <strong><?= e($prod->getName()) ?></strong>
                            <span>SL: <?= (int) $entry['quantity'] ?> &times; <?= format_price($entry['unit_price']) ?></span>
                        </div>
                        <div class="checkout-item-total"><?= format_price($entry['line_total']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <div class="summary-row">
                <span>Tạm tính</span>
                <strong><?= format_price($subtotal) ?></strong>
            </div>
            <div class="summary-row">
                <span>Phí vận chuyển</span>
                <strong><?= $shipping === 0 ? 'Miễn phí' : format_price($shipping) ?></strong>
            </div>
            <hr>
            <div class="summary-row summary-total">
                <span>Tổng cộng</span>
                <strong><?= format_price($total) ?></strong>
            </div>
        </aside>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
