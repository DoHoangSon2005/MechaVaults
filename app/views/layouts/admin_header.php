<?php
$currentUser = current_user();
$csrfToken = csrf_token();
$flashes = get_flashes();
$curAction = $_GET['action'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> | MECHA VAULT Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="<?= route_url(['controller' => 'admin', 'action' => 'dashboard']) ?>" class="brand admin-brand">
                <span class="brand-mark">MV</span>
                <span class="brand-text">
                    <strong>MECHA ADMIN</strong>
                    <small>Quản trị cửa hàng</small>
                </span>
            </a>

            <nav class="admin-nav">
                <a href="<?= route_url(['controller' => 'admin', 'action' => 'dashboard']) ?>" class="<?= $curAction === 'dashboard' ? 'active' : '' ?>">📊 Tổng quan</a>
                <a href="<?= route_url(['controller' => 'admin', 'action' => 'products']) ?>" class="<?= in_array($curAction, ['products', 'addProduct', 'editProduct', 'deleteProduct'], true) ? 'active' : '' ?>">🤖 Quản lý mô hình</a>
                <a href="<?= route_url(['controller' => 'admin', 'action' => 'orders']) ?>" class="<?= $curAction === 'orders' ? 'active' : '' ?>">📦 Quản lý đơn hàng</a>
                <hr class="admin-divider">
                <a href="<?= route_url(['controller' => 'home']) ?>">🏠 Xem trang bán hàng</a>
            </nav>

            <div class="admin-sidebar-footer">
                <div class="admin-user-name"><?= e($currentUser['name'] ?? 'Admin') ?></div>
                <form action="<?= route_url(['controller' => 'auth', 'action' => 'logout']) ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-light" style="width:100%;">Đăng xuất</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <h1><?= e($pageTitle ?? 'Bảng điều khiển') ?></h1>
                <a href="<?= route_url(['controller' => 'admin', 'action' => 'addProduct']) ?>" class="btn btn-primary btn-sm">+ Thêm mô hình mới</a>
            </header>

            <div class="admin-content">
                <?php if (!empty($flashes)): ?>
                    <div class="flash-stack">
                        <?php foreach ($flashes as $type => $message): ?>
                            <div class="alert alert-<?= e($type) ?>">
                                <span><?= e($message) ?></span>
                                <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
