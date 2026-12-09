<?php

require_once APP_ROOT . '/app/services/ProductService.php';

class CartController
{
    public function buildCartSummary()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            return ['items' => [], 'subtotal' => 0, 'shipping' => 0, 'total' => 0];
        }

        $productService = new ProductService();
        $products = $productService->getProductsByIds(array_keys($cart));

        $items = [];
        $subtotal = 0;

        foreach ($cart as $pid => $qty) {
            $pid = (int) $pid;
            $qty = (int) $qty;
            if (!isset($products[$pid]) || $qty <= 0) {
                continue;
            }

            $product = $products[$pid];
            $qty = min($qty, max(0, $product->getStock()));
            if ($qty <= 0) {
                continue;
            }

            $unitPrice = $product->getFinalPrice();
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;

            $items[] = [
                'product'    => $product,
                'unit_price' => $unitPrice,
                'quantity'   => $qty,
                'line_total' => $lineTotal,
            ];
        }

        $shipping = ($subtotal > 0 && $subtotal < FREE_SHIPPING_THRESHOLD) ? DEFAULT_SHIPPING_FEE : 0;

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $subtotal + $shipping,
        ];
    }

    public function index()
    {
        $summary = $this->buildCartSummary();
        $items = $summary['items'];
        $subtotal = $summary['subtotal'];
        $shipping = $summary['shipping'];
        $total = $summary['total'];

        $pageTitle = 'Giỏ hàng của bạn';
        include APP_ROOT . '/app/views/cart/index.php';
    }

    public function add()
    {
        $isAjax = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest')
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

        if (!verify_csrf()) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'CSRF token không hợp lệ.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            set_flash('error', 'Phiên làm việc không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'cart']));
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        $productService = new ProductService();
        $product = $productService->getProductById($productId);

        if (!$product || !$product->isActive()) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Sản phẩm không tồn tại.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            set_flash('error', 'Sản phẩm không tồn tại.');
            header('Location: ' . route_url(['controller' => 'product']));
            exit;
        }

        if ($product->getStock() <= 0) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Sản phẩm tạm hết hàng.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            set_flash('error', 'Sản phẩm tạm hết hàng.');
            header('Location: ' . route_url(['controller' => 'product', 'action' => 'show', 'slug' => $product->getSlug()]));
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        $currentQty = (int) ($cart[$productId] ?? 0);
        $cart[$productId] = min($product->getStock(), $currentQty + $quantity);
        $_SESSION['cart'] = $cart;

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'         => true,
                'message'    => 'Đã thêm "' . $product->getName() . '" vào giỏ hàng.',
                'cart_count' => cart_count(),
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        set_flash('success', 'Đã thêm "' . $product->getName() . '" vào giỏ hàng.');
        header('Location: ' . route_url(['controller' => 'cart']));
        exit;
    }

    public function update()
    {
        if (!verify_csrf()) {
            header('Location: ' . route_url(['controller' => 'cart']));
            exit;
        }

        $quantities = $_POST['quantities'] ?? [];
        if (is_array($quantities)) {
            $productService = new ProductService();
            $products = $productService->getProductsByIds(array_keys($quantities));
            $cart = $_SESSION['cart'] ?? [];

            foreach ($quantities as $id => $qty) {
                $pid = (int) $id;
                $qty = (int) $qty;
                if ($qty <= 0 || !isset($products[$pid])) {
                    unset($cart[$pid]);
                } else {
                    $cart[$pid] = min($qty, max(1, $products[$pid]->getStock()));
                }
            }
            $_SESSION['cart'] = $cart;
        }

        set_flash('success', 'Đã cập nhật giỏ hàng.');
        header('Location: ' . route_url(['controller' => 'cart']));
        exit;
    }

    public function remove()
    {
        if (verify_csrf()) {
            $pid = (int) ($_POST['product_id'] ?? 0);
            unset($_SESSION['cart'][$pid]);
            set_flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        header('Location: ' . route_url(['controller' => 'cart']));
        exit;
    }

    public function clear()
    {
        if (verify_csrf()) {
            unset($_SESSION['cart']);
            set_flash('success', 'Đã làm trống giỏ hàng.');
        }
        header('Location: ' . route_url(['controller' => 'cart']));
        exit;
    }
}
