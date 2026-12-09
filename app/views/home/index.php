<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="hero-kicker">BỘ SƯU TẬP MECHA CHÍNH HÃNG 2026</span>
            <h1>Thế giới mô hình <span>Gundam</span> &amp; <span>Transformers</span> đỉnh cao</h1>
            <p>
                Từ Gunpla Bandai (RG, MG, MGEX, PG Unleashed) đến robot biến hình Takara Tomy Masterpiece &amp; Studio Series. Cam kết tem chuẩn, đóng gói chống sốc 2 lớp.
            </p>
            <div class="hero-cta">
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Gundam']) ?>" class="btn btn-primary btn-lg">Khám phá Gundam</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Transformers']) ?>" class="btn btn-outline-light btn-lg">Xem Transformers</a>
            </div>
            <div class="hero-stats">
                <div><strong><?= (int) $gundamCount ?>+</strong><span>Mẫu Gunpla sẵn kho</span></div>
                <div><strong><?= (int) $transformerCount ?>+</strong><span>Mẫu Transformers</span></div>
                <div><strong>100%</strong><span>Chính hãng Nhật/Mỹ</span></div>
            </div>
        </div>
        <div class="hero-visual">
            <img src="<?= asset_url('images/hero-mecha.jpg') ?>" alt="Mecha Vault Showcase">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Dòng sản phẩm chủ lực</h2>
                <p>Chọn vũ trụ mô hình bạn yêu thích</p>
            </div>
            <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="section-link">Xem toàn bộ danh mục &rarr;</a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'category' => $cat->getSlug()]) ?>" class="category-card">
                    <div class="category-pill"><?= e($cat->getBrandGroup()) ?></div>
                    <h3><?= e($cat->getName()) ?></h3>
                    <p><?= e($cat->getDescription()) ?></p>
                    <span class="category-count"><?= $cat->getProductCount() ?> sản phẩm &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Mô hình nổi bật</h2>
                <p>Những siêu phẩm được cộng đồng builder săn đón nhất</p>
            </div>
            <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="section-link">Xem tất cả &rarr;</a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
                <?php include APP_ROOT . '/app/views/product/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Hàng mới về kho</h2>
                <p>Cập nhật liên tục các đợt kit mới nhất</p>
            </div>
            <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'sort' => 'newest']) ?>" class="section-link">Lọc nâng cao &rarr;</a>
        </div>

        <div class="product-grid">
            <?php foreach ($latest as $product): ?>
                <?php include APP_ROOT . '/app/views/product/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section trust-strip">
    <div class="container trust-grid">
        <div class="trust-item">
            <div class="trust-icon">🛡️</div>
            <div>
                <h4>Chính hãng 100%</h4>
                <p>Phát hiện hàng giả hoàn tiền 200%, đầy đủ tem Bandai / Takara Tomy.</p>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">📦</div>
            <div>
                <h4>Bọc chống sốc 2 lớp</h4>
                <p>Giữ nguyên vẹn góc hộp cho dân sưu tầm MISB / Mint Box.</p>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">🚚</div>
            <div>
                <h4>Giao nhanh toàn quốc</h4>
                <p>Freeship đơn từ 2.000.000₫, hỗ trợ kiểm tra hàng khi nhận.</p>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">🔧</div>
            <div>
                <h4>Hỗ trợ đổi runner</h4>
                <p>Hỗ trợ xử lý lỗi thiếu runner hoặc gãy part từ nhà sản xuất.</p>
            </div>
        </div>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
