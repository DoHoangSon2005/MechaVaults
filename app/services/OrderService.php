<?php

require_once APP_ROOT . '/app/models/Order.php';

class OrderService
{
    private function mapRowToOrder($row, $items = [])
    {
        return new Order(
            $row['id'],
            $row['order_code'],
            $row['user_id'],
            $row['customer_name'],
            $row['customer_email'],
            $row['customer_phone'],
            $row['shipping_address'],
            $row['city'],
            $row['payment_method'],
            $row['status'],
            $row['subtotal'],
            $row['shipping_fee'],
            $row['total'],
            $row['note'] ?? '',
            $row['created_at'] ?? '',
            $items,
            $row['item_count'] ?? count($items)
        );
    }

    public function createOrder($orderData, $items)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn == null) {
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.');
        }

        $conn->beginTransaction();
        try {
            $orderCode = 'MV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

            $stmt = $conn->prepare(
                "INSERT INTO orders (order_code, user_id, customer_name, customer_email, customer_phone, shipping_address, city, payment_method, status, subtotal, shipping_fee, total, note)
                 VALUES (:order_code, :user_id, :customer_name, :customer_email, :customer_phone, :shipping_address, :city, :payment_method, 'pending', :subtotal, :shipping_fee, :total, :note)"
            );
            $stmt->execute([
                ':order_code'       => $orderCode,
                ':user_id'          => $orderData['user_id'],
                ':customer_name'    => $orderData['customer_name'],
                ':customer_email'   => $orderData['customer_email'],
                ':customer_phone'   => $orderData['customer_phone'],
                ':shipping_address' => $orderData['shipping_address'],
                ':city'             => $orderData['city'],
                ':payment_method'   => $orderData['payment_method'],
                ':subtotal'         => $orderData['subtotal'],
                ':shipping_fee'     => $orderData['shipping_fee'],
                ':total'            => $orderData['total'],
                ':note'             => $orderData['note'] ?? '',
            ]);

            $orderId = (int) $conn->lastInsertId();

            $itemStmt = $conn->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, line_total)
                 VALUES (:order_id, :product_id, :product_name, :product_image, :price, :quantity, :line_total)"
            );
            $stockStmt = $conn->prepare(
                "UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :check_qty"
            );

            foreach ($items as $item) {
                $stockStmt->execute([
                    ':qty'       => $item['quantity'],
                    ':id'        => $item['product_id'],
                    ':check_qty' => $item['quantity'],
                ]);
                if ($stockStmt->rowCount() === 0) {
                    throw new RuntimeException('Sản phẩm "' . $item['product_name'] . '" không đủ số lượng tồn kho.');
                }

                $itemStmt->execute([
                    ':order_id'      => $orderId,
                    ':product_id'    => $item['product_id'],
                    ':product_name'  => $item['product_name'],
                    ':product_image' => $item['product_image'],
                    ':price'         => $item['price'],
                    ':quantity'      => $item['quantity'],
                    ':line_total'    => $item['line_total'],
                ]);
            }

            $conn->commit();
            return $orderCode;
        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $e;
        }
    }

    public function getOrderByCode($orderCode)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare("SELECT * FROM orders WHERE order_code = :code");
            $stmt->execute([':code' => $orderCode]);
            $row = $stmt->fetch();
            if ($row) {
                $itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = :id");
                $itemsStmt->execute([':id' => $row['id']]);
                $items = $itemsStmt->fetchAll();
                return $this->mapRowToOrder($row, $items);
            }
        }
        return null;
    }

    public function getOrdersByUser($userId)
    {
        $orders = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC, id DESC");
            $stmt->execute([':uid' => (int) $userId]);
            $itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = :id");
            while ($row = $stmt->fetch()) {
                $itemsStmt->execute([':id' => $row['id']]);
                $orders[] = $this->mapRowToOrder($row, $itemsStmt->fetchAll());
            }
        }
        return $orders;
    }

    public function getAllOrdersForAdmin($limit = 100)
    {
        $orders = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT o.*, COUNT(oi.id) AS item_count
                 FROM orders o
                 LEFT JOIN order_items oi ON oi.order_id = o.id
                 GROUP BY o.id
                 ORDER BY o.created_at DESC, o.id DESC
                 LIMIT :limit"
            );
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->execute();
            while ($row = $stmt->fetch()) {
                $orders[] = $this->mapRowToOrder($row);
            }
        }
        return $orders;
    }

    public function updateOrderStatus($id, $status)
    {
        $allowed = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn != null) {
            $stmt = $conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
            return $stmt->execute([':status' => $status, ':id' => (int) $id]);
        }
        return false;
    }

    public function getOrderStats()
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn != null) {
            $row = $conn->query(
                "SELECT
                    COUNT(*) AS total_orders,
                    COALESCE(SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END), 0) AS total_revenue,
                    COALESCE(SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END), 0) AS pending_orders
                 FROM orders"
            )->fetch();
            if ($row) {
                return $row;
            }
        }
        return ['total_orders' => 0, 'total_revenue' => 0, 'pending_orders' => 0];
    }
}
