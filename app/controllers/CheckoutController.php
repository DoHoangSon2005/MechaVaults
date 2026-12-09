<?php

require_once APP_ROOT . '/app/controllers/CartController.php';
require_once APP_ROOT . '/app/services/OrderService.php';

class CheckoutController
{
    public function index()
    {
        $cartController = new CartController();
        $summary = $cartController->buildCartSummary();

        if (empty($summary['items'])) {
            set_flash('warning', 'Giỏ hàng đang trống. Vui lòng chọn mô hình trước khi thanh toán.');
            header('Location: ' . route_url(['controller' => 'product']));
            exit;
        }

        $items = $summary['items'];
        $subtotal = $summary['subtotal'];
        $shipping = $summary['shipping'];
        $total = $summary['total'];
        $user = current_user();

        $pageTitle = 'Thanh toán đơn hàng';
        include APP_ROOT . '/app/views/checkout/index.php';
    }

    public function store()
    {
        if (!verify_csrf()) {
            set_flash('error', 'Phiên làm việc không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'checkout']));
            exit;
        }

        $cartController = new CartController();
        $summary = $cartController->buildCartSummary();
        if (empty($summary['items'])) {
            set_flash('error', 'Giỏ hàng trống hoặc sản phẩm đã hết hàng.');
            header('Location: ' . route_url(['controller' => 'cart']));
            exit;
        }

        $customerName = trim((string) ($_POST['customer_name'] ?? ''));
        $customerEmail = trim((string) ($_POST['customer_email'] ?? ''));
        $customerPhone = trim((string) ($_POST['customer_phone'] ?? ''));
        $shippingAddress = trim((string) ($_POST['shipping_address'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $paymentMethod = (string) ($_POST['payment_method'] ?? 'cod');
        $note = trim((string) ($_POST['note'] ?? ''));

        if ($customerName === '' || $customerEmail === '' || $customerPhone === '' || $shippingAddress === '' || $city === '') {
            set_flash('error', 'Vui lòng điền đầy đủ thông tin giao hàng.');
            header('Location: ' . route_url(['controller' => 'checkout']));
            exit;
        }

        if (!in_array($paymentMethod, ['cod', 'bank', 'momo'], true)) {
            $paymentMethod = 'cod';
        }

        $orderItems = [];
        foreach ($summary['items'] as $entry) {
            $prod = $entry['product'];
            $orderItems[] = [
                'product_id'    => $prod->getId(),
                'product_name'  => $prod->getName(),
                'product_image' => $prod->getImage(),
                'price'         => $entry['unit_price'],
                'quantity'      => $entry['quantity'],
                'line_total'    => $entry['line_total'],
            ];
        }

        $user = current_user();
        $orderService = new OrderService();

        try {
            $orderCode = $orderService->createOrder([
                'user_id'          => $user['id'] ?? null,
                'customer_name'    => $customerName,
                'customer_email'   => $customerEmail,
                'customer_phone'   => $customerPhone,
                'shipping_address' => $shippingAddress,
                'city'             => $city,
                'payment_method'   => $paymentMethod,
                'subtotal'         => $summary['subtotal'],
                'shipping_fee'     => $summary['shipping'],
                'total'            => $summary['total'],
                'note'             => $note,
            ], $orderItems);

            unset($_SESSION['cart']);
            header('Location: ' . route_url(['controller' => 'checkout', 'action' => 'success', 'code' => $orderCode]));
            exit;
        } catch (Throwable $e) {
            set_flash('error', $e->getMessage());
            header('Location: ' . route_url(['controller' => 'cart']));
            exit;
        }
    }

    public function success($code)
    {
        $orderService = new OrderService();
        $order = $orderService->getOrderByCode($code);

        if (!$order) {
            header('Location: ' . route_url(['controller' => 'home']));
            exit;
        }

        $pageTitle = 'Đặt hàng thành công - ' . $code;
        include APP_ROOT . '/app/views/checkout/success.php';
    }
}
