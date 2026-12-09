<?php
include APP_ROOT . '/app/views/layouts/header.php';
$outOfStock = $product->getStock() <= 0;
$discountPct = $product->getDiscountPercent();
$specs = $product->getSpecsArray();
?>

<div class="breadcrumb-bar">
    <div class="container">
        <a href="<?= route_url(['controller' => 'home']) ?>">Trang chủ</a> /
        <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => $product->getBrandGroup()]) ?>"><?= e($product->getBrandGroup()) ?></a> /
        <span><?= e($product->getName()) ?></span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="product-detail-grid">
            <div class="detail-gallery">
                <div class="detail-image-box">
                    <img src="<?= asset_url('images/' . $product->getImage()) ?>" alt="<?= e($product->getName()) ?>">
                    <?php if ($discountPct > 0): ?>
                        <span class="badge badge-sale detail-sale-badge">Giảm <?= $discountPct ?>%</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-info">
                <div class="detail-tags">
                    <span class="badge badge-grade"><?= e($product->getGrade()) ?></span>
                    <span class="badge badge-muted">SKU: <?= e($product->getSku()) ?></span>
                    <span class="badge badge-muted"><?= e($product->getBrand()) ?></span>
                </div>

                <h1><?= e($product->getName()) ?></h1>

                <div class="detail-rating-row">
                    <span>⭐ <?= $ratingSummary['count'] > 0 ? e($ratingSummary['avg']) . '/5' : 'Chưa có đánh giá' ?></span>
                    <span>(<?= (int) $ratingSummary['count'] ?> lượt đánh giá)</span>
                    <span>•</span>
                    <span class="<?= $outOfStock ? 'text-danger' : 'text-success' ?>">
                        <?= $outOfStock ? 'Tạm hết hàng' : 'Còn ' . $product->getStock() . ' sản phẩm sẵn kho' ?>
                    </span>
                </div>

                <div class="detail-price-box">
                    <span class="detail-price"><?= format_price($product->getFinalPrice()) ?></span>
                    <?php if ($product->hasSale()): ?>
                        <span class="detail-old-price"><?= format_price($product->getPrice()) ?></span>
                    <?php endif; ?>
                </div>

                <p class="detail-description"><?= nl2br(e($product->getDescription())) ?></p>

                <?php if (!$outOfStock): ?>
                    <form action="<?= route_url(['controller' => 'cart', 'action' => 'add']) ?>" method="POST" class="detail-buy-form">
                        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="product_id" value="<?= $product->getId() ?>">

                        <div class="qty-control">
                            <button type="button" class="qty-btn" data-qty-step="-1">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="<?= $product->getStock() ?>" class="qty-input">
                            <button type="button" class="qty-btn" data-qty-step="1">+</button>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Mua ngay</button>
                        <button type="button" class="btn btn-outline btn-lg js-quick-add" data-product-id="<?= $product->getId() ?>">Thêm vào giỏ</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">Mẫu mô hình này hiện đang tạm hết hàng. Vui lòng quay lại sau!</div>
                <?php endif; ?>

                <div class="specs-card">
                    <h3>Thông số kỹ thuật</h3>
                    <table class="specs-table">
                        <tbody>
                            <tr>
                                <th>Thương hiệu</th>
                                <td><?= e($product->getBrand()) ?></td>
                            </tr>
                            <tr>
                                <th>Phân khúc / Tỉ lệ</th>
                                <td><?= e($product->getGrade()) ?> <?= $product->getScale() ? '(' . e($product->getScale()) . ')' : '' ?></td>
                            </tr>
                            <?php foreach ($specs as $label => $val): ?>
                                <tr>
                                    <th><?= e($label) ?></th>
                                    <td><?= e($val) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="reviews-section">
            <div class="reviews-grid">
                <div class="reviews-list-card">
                    <h3>Đánh giá từ người chơi (<?= count($reviews) ?>)</h3>
                    <?php if (empty($reviews)): ?>
                        <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
                    <?php else: ?>
                        <div class="review-items">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="review-item">
                                    <div class="review-header">
                                        <strong><?= e($rev->getAuthorName()) ?></strong>
                                        <span class="review-stars"><?= str_repeat('★', $rev->getRating()) . str_repeat('☆', 5 - $rev->getRating()) ?></span>
                                    </div>
                                    <p><?= nl2br(e($rev->getComment())) ?></p>
                                    <small class="text-muted"><?= e(date('d/m/Y H:i', strtotime((string) $rev->getCreatedAt()))) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="review-form-card">
                    <h3>Viết đánh giá của bạn</h3>
                    <form action="<?= route_url(['controller' => 'product', 'action' => 'addReview', 'slug' => $product->getSlug()]) ?>" method="POST">
                        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">

                        <?php if (!$currentUser): ?>
                            <div class="form-group">
                                <label for="rev-name">Tên của bạn</label>
                                <input id="rev-name" type="text" name="author_name" required placeholder="Nhập tên hiển thị...">
                            </div>
                        <?php else: ?>
                            <p class="text-muted" style="margin-bottom:12px;">Đánh giá dưới tên: <strong><?= e($currentUser['name']) ?></strong></p>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="rev-rating">Số sao</label>
                            <select id="rev-rating" name="rating">
                                <option value="5">5 sao - Xuất sắc</option>
                                <option value="4">4 sao - Rất tốt</option>
                                <option value="3">3 sao - Ổn</option>
                                <option value="2">2 sao - Chưa hài lòng</option>
                                <option value="1">1 sao - Kém</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="rev-comment">Nhận xét chi tiết</label>
                            <textarea id="rev-comment" name="comment" rows="4" required placeholder="Chất lượng nhựa, độ khít khớp, đóng gói..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;">Gửi đánh giá</button>
                    </form>
                </div>
            </div>
        </div>

        <?php if (!empty($related)): ?>
            <div class="related-section">
                <div class="section-header">
                    <h2>Mô hình cùng dòng</h2>
                    <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'category' => $product->getCategorySlug()]) ?>" class="section-link">Xem thêm &rarr;</a>
                </div>
                <div class="product-grid">
                    <?php foreach ($related as $product): ?>
                        <?php include APP_ROOT . '/app/views/product/_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
