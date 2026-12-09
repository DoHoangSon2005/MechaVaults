<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Giỏ hàng của bạn</h1>
        <p>Kiểm tra lại các mẫu mô hình trước khi tiến hành đặt hàng</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h3>Giỏ hàng đang trống</h3>
                <p>Khám phá ngay các mẫu Gundam &amp; Transformers chính hãng tại Mecha Vault.</p>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-primary btn-lg">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <?php
            $remainingForFreeShip = max(0, FREE_SHIPPING_THRESHOLD - (int) $subtotal);
            $progress = min(100, (int) round(($subtotal / max(1, FREE_SHIPPING_THRESHOLD)) * 100));
            ?>
            <div class="freeship-bar">
                <?php if ($remainingForFreeShip === 0): ?>
                    🎉 Đơn hàng của bạn đã đủ điều kiện <strong>Miễn phí vận chuyển toàn quốc</strong>!
                <?php else: ?>
                    🚚 Mua thêm <strong><?= format_price($remainingForFreeShip) ?></strong> để được miễn phí vận chuyển!
                <?php endif; ?>
                <div class="progress-track">
                    <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                </div>
            </div>

            <div class="cart-layout">
                <div class="cart-table-card">
                    <form action="<?= route_url(['controller' => 'cart', 'action' => 'update']) ?>" method="POST" id="cart-update-form">
                        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $entry): $prod = $entry['product']; ?>
                                    <tr>
                                        <td>
                                            <div class="cart-product-cell">
                                                <img src="<?= asset_url('images/' . $prod->getImage()) ?>" alt="<?= e($prod->getName()) ?>">
                                                <div>
                                                    <a href="<?= route_url(['controller' => 'product', 'action' => 'show', 'slug' => $prod->getSlug()]) ?>" class="cart-product-name"><?= e($prod->getName()) ?></a>
                                                    <div class="cart-product-meta"><?= e($prod->getGrade()) ?> • Kho còn <?= $prod->getStock() ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= format_price($entry['unit_price']) ?></td>
                                        <td>
                                            <input type="number"
                                                   name="quantities[<?= $prod->getId() ?>]"
                                                   value="<?= (int) $entry['quantity'] ?>"
                                                   min="1"
                                                   max="<?= $prod->getStock() ?>"
                                                   class="cart-qty-input">
                                        </td>
                                        <td><strong><?= format_price($entry['line_total']) ?></strong></td>
                                        <td>
                                            <button type="submit" form="remove-item-<?= $prod->getId() ?>" class="btn-icon-danger" title="Xóa">&times;</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="cart-table-actions">
                            <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="btn btn-outline">&larr; Tiếp tục chọn mô hình</a>
                            <div class="cart-action-right">
                                <button type="submit" form="clear-cart-form" class="btn btn-outline">Làm trống giỏ</button>
                                <button type="submit" class="btn btn-primary">Cập nhật số lượng</button>
                            </div>
                        </div>
                    </form>

                    <?php foreach ($items as $entry): $prod = $entry['product']; ?>
                        <form id="remove-item-<?= $prod->getId() ?>" action="<?= route_url(['controller' => 'cart', 'action' => 'remove']) ?>" method="POST" style="display:none;">
                            <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="product_id" value="<?= $prod->getId() ?>">
                        </form>
                    <?php endforeach; ?>

                    <form id="clear-cart-form" action="<?= route_url(['controller' => 'cart', 'action' => 'clear']) ?>" method="POST" style="display:none;">
                        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                    </form>
                </div>

                <aside class="cart-summary-card">
                    <h3>Tóm tắt đơn hàng</h3>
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
                        <span>Tổng thanh toán</span>
                        <strong><?= format_price($total) ?></strong>
                    </div>
                    <a href="<?= route_url(['controller' => 'checkout']) ?>" class="btn btn-primary btn-lg" style="width:100%; text-align:center;">Tiến hành đặt hàng &rarr;</a>
                    <p class="summary-note">Hỗ trợ thanh toán COD, Chuyển khoản ngân hàng &amp; Ví MoMo.</p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
