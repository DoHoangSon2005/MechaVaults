<?php
$outOfStock = $product->getStock() <= 0;
$discountPct = $product->getDiscountPercent();
$detailUrl = route_url(['controller' => 'product', 'action' => 'show', 'slug' => $product->getSlug()]);
?>
<article class="product-card">
    <a href="<?= $detailUrl ?>" class="product-thumb">
        <img src="<?= asset_url('images/' . $product->getImage()) ?>" alt="<?= e($product->getName()) ?>" loading="lazy">
        <div class="product-badges">
            <span class="badge badge-grade"><?= e($product->getGrade()) ?></span>
            <?php if ($discountPct > 0): ?>
                <span class="badge badge-sale">-<?= $discountPct ?>%</span>
            <?php endif; ?>
        </div>
        <?php if ($outOfStock): ?>
            <div class="sold-out-overlay">Hết hàng</div>
        <?php endif; ?>
    </a>

    <div class="product-body">
        <div class="product-meta">
            <span><?= e($product->getBrand()) ?></span>
            <?php if ($product->getScale() !== ''): ?>
                <span>• <?= e($product->getScale()) ?></span>
            <?php endif; ?>
        </div>

        <h3 class="product-title">
            <a href="<?= $detailUrl ?>"><?= e($product->getName()) ?></a>
        </h3>

        <div class="product-pricing">
            <span class="price-current"><?= format_price($product->getFinalPrice()) ?></span>
            <?php if ($product->hasSale()): ?>
                <span class="price-old"><?= format_price($product->getPrice()) ?></span>
            <?php endif; ?>
        </div>

        <div class="product-card-footer">
            <span class="stock-pill <?= $outOfStock ? 'stock-out' : 'stock-in' ?>">
                <?= $outOfStock ? 'Tạm hết' : 'Còn ' . $product->getStock() . ' hộp' ?>
            </span>

            <?php if (!$outOfStock): ?>
                <form action="<?= route_url(['controller' => 'cart', 'action' => 'add']) ?>" method="POST" class="js-add-cart-form">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-primary btn-sm">+ Giỏ hàng</button>
                </form>
            <?php else: ?>
                <a href="<?= $detailUrl ?>" class="btn btn-outline btn-sm">Chi tiết</a>
            <?php endif; ?>
        </div>
    </div>
</article>
