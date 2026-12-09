<?php
$currentUser = current_user();
$csrfToken = csrf_token();
$flashes = get_flashes();
$cartQty = cart_count();
$curController = $_GET['controller'] ?? 'home';
$curBrand = $_GET['brand_group'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body data-csrf="<?= e($csrfToken) ?>">
    <div class="topbar">
        <div class="container topbar-inner">
            <span>🚀 Miễn phí vận chuyển toàn quốc cho đơn từ <strong>2.000.000₫</strong></span>
            <span class="topbar-right">Cam kết 100% mô hình chính hãng Bandai, Takara Tomy, Hasbro</span>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= route_url(['controller' => 'home']) ?>" class="brand">
                <span class="brand-mark">MV</span>
                <span class="brand-text">
                    <strong>MECHA VAULT</strong>
                    <small>Gundam &amp; Transformers Store</small>
                </span>
            </a>

            <form action="<?= route_url() ?>" method="GET" class="header-search">
                <input type="hidden" name="controller" value="product">
                <input type="hidden" name="action" value="index">
                <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Tìm Gundam MGEX, RX-78, Optimus Prime, SKU...">
                <button type="submit">Tìm kiếm</button>
            </form>

            <nav class="header-actions">
                <?php if ($currentUser): ?>
                    <div class="user-menu">
                        <a href="<?= route_url(['controller' => 'auth', 'action' => 'orders']) ?>" class="nav-pill">
                            👤 <?= e($currentUser['name']) ?>
                        </a>
                        <?php if ($currentUser['role'] === 'admin'): ?>
                            <a href="<?= route_url(['controller' => 'admin', 'action' => 'dashboard']) ?>" class="nav-pill nav-pill-admin">Quản trị</a>
                        <?php endif; ?>
                        <form action="<?= route_url(['controller' => 'auth', 'action' => 'logout']) ?>" method="POST" class="inline-form">
                            <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                            <button type="submit" class="btn-link">Đăng xuất</button>
                        </form>
                    </div>
                <?php else: ?>
                    <a href="<?= route_url(['controller' => 'auth', 'action' => 'login']) ?>" class="nav-pill">Đăng nhập</a>
                    <a href="<?= route_url(['controller' => 'auth', 'action' => 'register']) ?>" class="nav-pill nav-pill-outline">Đăng ký</a>
                <?php endif; ?>

                <a href="<?= route_url(['controller' => 'cart']) ?>" class="cart-btn">
                    <span>🛒</span>
                    <span>Giỏ hàng</span>
                    <span class="cart-badge" id="header-cart-count"><?= $cartQty ?></span>
                </a>
            </nav>
        </div>

        <div class="subnav">
            <div class="container subnav-inner">
                <a href="<?= route_url(['controller' => 'home']) ?>" class="<?= $curController === 'home' ? 'active' : '' ?>">Trang chủ</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index']) ?>" class="<?= ($curController === 'product' && $curBrand === '') ? 'active' : '' ?>">Tất cả mô hình</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Gundam']) ?>" class="<?= $curBrand === 'Gundam' ? 'active' : '' ?>">Gundam / Gunpla</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Transformers']) ?>" class="<?= $curBrand === 'Transformers' ? 'active' : '' ?>">Transformers</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'grade' => 'MGEX']) ?>">MGEX / PG Hi-End</a>
                <a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'grade' => 'Masterpiece']) ?>">Masterpiece</a>
                <?php if ($currentUser): ?>
                    <a href="<?= route_url(['controller' => 'auth', 'action' => 'orders']) ?>" class="<?= ($curController === 'auth' && ($_GET['action'] ?? '') === 'orders') ? 'active' : '' ?>">Đơn hàng của tôi</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="main-content">
        <?php if (!empty($flashes)): ?>
            <div class="container flash-stack">
                <?php foreach ($flashes as $type => $message): ?>
                    <div class="alert alert-<?= e($type) ?>">
                        <span><?= e($message) ?></span>
                        <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
