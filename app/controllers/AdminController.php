<?php

require_once APP_ROOT . '/app/services/ProductService.php';
require_once APP_ROOT . '/app/services/CategoryService.php';
require_once APP_ROOT . '/app/services/OrderService.php';
require_once APP_ROOT . '/app/services/UserService.php';

class AdminController
{
    private function requireAdmin()
    {
        if (!is_admin()) {
            set_flash('error', 'Bạn cần đăng nhập bằng tài khoản Quản trị viên.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'login']));
            exit;
        }
    }

    public function dashboard()
    {
        $this->requireAdmin();
        $orderService = new OrderService();
        $productService = new ProductService();
        $userService = new UserService();

        $stats = $orderService->getOrderStats();
        $productCounts = $productService->getAdminCounts();
        $customerCount = $userService->countCustomers();
        $recentOrders = $orderService->getAllOrdersForAdmin(8);

        $pageTitle = 'Tổng quan quản trị';
        include APP_ROOT . '/app/views/admin/dashboard.php';
    }

    public function products()
    {
        $this->requireAdmin();
        $productService = new ProductService();
        $products = $productService->getAllProductsForAdmin();

        $pageTitle = 'Quản lý mô hình';
        include APP_ROOT . '/app/views/admin/products.php';
    }

    public function addProductForm()
    {
        $this->requireAdmin();
        $categoryService = new CategoryService();
        $categories = $categoryService->getAllCategories();
        $images = $this->getAvailableImages();

        $pageTitle = 'Thêm mô hình mới';
        include APP_ROOT . '/app/views/product/add.php';
    }

    public function storeProduct()
    {
        $this->requireAdmin();
        if (!verify_csrf()) {
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
            exit;
        }

        $product = $this->buildProductFromPost(null);
        $productService = new ProductService();
        $productService->addProduct($product);

        set_flash('success', 'Đã thêm mô hình "' . $product->getName() . '".');
        header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
        exit;
    }

    public function editProductForm($id)
    {
        $this->requireAdmin();
        $productService = new ProductService();
        $product = $productService->getProductById($id);

        if (!$product) {
            set_flash('error', 'Không tìm thấy sản phẩm.');
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
            exit;
        }

        $categoryService = new CategoryService();
        $categories = $categoryService->getAllCategories();
        $images = $this->getAvailableImages();

        $pageTitle = 'Chỉnh sửa: ' . $product->getName();
        include APP_ROOT . '/app/views/product/edit.php';
    }

    public function updateProduct($id)
    {
        $this->requireAdmin();
        if (!verify_csrf()) {
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
            exit;
        }

        $productService = new ProductService();
        $existing = $productService->getProductById($id);
        if (!$existing) {
            set_flash('error', 'Không tìm thấy sản phẩm.');
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
            exit;
        }

        $product = $this->buildProductFromPost($id, $existing->getImage());
        $productService->updateProduct($product);

        set_flash('success', 'Đã cập nhật mô hình "' . $product->getName() . '".');
        header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
        exit;
    }

    public function deleteProductConfirm($id)
    {
        $this->requireAdmin();
        $productService = new ProductService();
        $product = $productService->getProductById($id);
        if (!$product) {
            set_flash('error', 'Không tìm thấy sản phẩm.');
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
            exit;
        }

        $pageTitle = 'Xác nhận xóa mô hình';
        include APP_ROOT . '/app/views/product/delete.php';
    }

    public function destroyProduct($id)
    {
        $this->requireAdmin();
        if (verify_csrf()) {
            $productService = new ProductService();
            $productService->deleteProduct($id);
            set_flash('success', 'Đã xóa mô hình.');
        }
        header('Location: ' . route_url(['controller' => 'admin', 'action' => 'products']));
        exit;
    }

    public function orders()
    {
        $this->requireAdmin();
        $orderService = new OrderService();
        $orders = $orderService->getAllOrdersForAdmin(100);

        $pageTitle = 'Quản lý đơn hàng';
        include APP_ROOT . '/app/views/admin/orders.php';
    }

    public function updateOrderStatus($id)
    {
        $this->requireAdmin();
        if (verify_csrf()) {
            $status = (string) ($_POST['status'] ?? 'pending');
            $orderService = new OrderService();
            if ($orderService->updateOrderStatus($id, $status)) {
                set_flash('success', 'Đã cập nhật trạng thái đơn hàng.');
            } else {
                set_flash('error', 'Trạng thái không hợp lệ.');
            }
        }
        header('Location: ' . route_url(['controller' => 'admin', 'action' => 'orders']));
        exit;
    }

    private function buildProductFromPost($id, $fallbackImage = 'gundam-rx78.jpg')
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $sku = trim((string) ($_POST['sku'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') {
            $slug = slugify($name) . '-' . strtolower(substr(bin2hex(random_bytes(2)), 0, 4));
        }

        $image = trim((string) ($_POST['image_choice'] ?? $fallbackImage));
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                $uploadDir = APP_ROOT . '/public/assets/images/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $filename = slugify($name ?: 'model') . '-' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . '/' . $filename)) {
                    $image = 'uploads/' . $filename;
                }
            }
        }

        $saleRaw = trim((string) ($_POST['sale_price'] ?? ''));
        $salePrice = ($saleRaw !== '' && (int) $saleRaw > 0) ? (int) $saleRaw : null;

        $specs = [
            'Chiều cao'     => trim((string) ($_POST['spec_height'] ?? '~18 cm')),
            'Chất liệu'     => trim((string) ($_POST['spec_material'] ?? 'PS, ABS')),
            'Độ khó / Loại' => trim((string) ($_POST['spec_difficulty'] ?? 'Trung bình')),
            'Xuất xứ'       => trim((string) ($_POST['spec_origin'] ?? 'Nhật Bản')),
        ];

        return new Product(
            $id,
            (int) ($_POST['category_id'] ?? 1),
            $sku !== '' ? $sku : ('MV-' . strtoupper(bin2hex(random_bytes(3)))),
            $name,
            $slug,
            trim((string) ($_POST['brand'] ?? 'Bandai Namco')),
            trim((string) ($_POST['grade'] ?? 'MG')),
            trim((string) ($_POST['scale'] ?? '1/100')),
            max(0, (int) ($_POST['price'] ?? 0)),
            $salePrice,
            max(0, (int) ($_POST['stock'] ?? 0)),
            $image !== '' ? $image : $fallbackImage,
            trim((string) ($_POST['description'] ?? '')),
            json_encode($specs, JSON_UNESCAPED_UNICODE),
            !empty($_POST['is_featured']) ? 1 : 0,
            !empty($_POST['is_active']) ? 1 : 0
        );
    }

    private function getAvailableImages()
    {
        $dir = APP_ROOT . '/public/assets/images';
        if (!is_dir($dir)) {
            return [];
        }
        $files = scandir($dir) ?: [];
        return array_values(array_filter($files, function ($f) use ($dir) {
            if ($f === '.' || $f === '..' || is_dir($dir . '/' . $f) || $f === 'hero-mecha.jpg') {
                return false;
            }
            return in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);
        }));
    }
}
