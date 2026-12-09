<?php

require_once __DIR__ . '/../app/config/config.php';
require_once APP_ROOT . '/app/libs/DBConnection.php';
require_once APP_ROOT . '/app/libs/helpers.php';
require_once APP_ROOT . '/app/controllers/HomeController.php';
require_once APP_ROOT . '/app/controllers/ProductController.php';
require_once APP_ROOT . '/app/controllers/CartController.php';
require_once APP_ROOT . '/app/controllers/CheckoutController.php';
require_once APP_ROOT . '/app/controllers/AuthController.php';
require_once APP_ROOT . '/app/controllers/AdminController.php';

start_app_session();

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';
$id         = $_GET['id'] ?? null;
$slug       = $_GET['slug'] ?? '';
$code       = $_GET['code'] ?? '';

$homeController     = new HomeController();
$productController  = new ProductController();
$cartController     = new CartController();
$checkoutController = new CheckoutController();
$authController     = new AuthController();
$adminController    = new AdminController();

if ($controller === 'home') {
    $homeController->index();
} elseif ($controller === 'product') {
    if ($action === 'show') {
        $productController->show($slug);
    } elseif ($action === 'addReview' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $productController->addReview($slug);
    } else {
        $productController->index();
    }
} elseif ($controller === 'cart') {
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cartController->add();
    } elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cartController->update();
    } elseif ($action === 'remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cartController->remove();
    } elseif ($action === 'clear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cartController->clear();
    } else {
        $cartController->index();
    }
} elseif ($controller === 'checkout') {
    if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $checkoutController->store();
    } elseif ($action === 'success') {
        $checkoutController->success($code);
    } else {
        $checkoutController->index();
    }
} elseif ($controller === 'auth') {
    if ($action === 'login') {
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $authController->login() : $authController->loginForm();
    } elseif ($action === 'register') {
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $authController->register() : $authController->registerForm();
    } elseif ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $authController->logout();
    } elseif ($action === 'orders') {
        $authController->orders();
    } else {
        $authController->loginForm();
    }
} elseif ($controller === 'admin') {
    if (isset($_POST['btn_create'])) {
        $adminController->storeProduct();
    } elseif (isset($_POST['btn_update'])) {
        $adminController->updateProduct($id);
    } elseif (isset($_POST['btn_delete'])) {
        $adminController->destroyProduct($id);
    } elseif ($action === 'products') {
        $adminController->products();
    } elseif ($action === 'addProduct') {
        $adminController->addProductForm();
    } elseif ($action === 'editProduct') {
        $adminController->editProductForm($id);
    } elseif ($action === 'deleteProduct') {
        $adminController->deleteProductConfirm($id);
    } elseif ($action === 'orders') {
        $adminController->orders();
    } elseif ($action === 'updateOrderStatus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $adminController->updateOrderStatus($id);
    } else {
        $adminController->dashboard();
    }
} else {
    $homeController->index();
}
