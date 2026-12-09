<?php

require_once APP_ROOT . '/app/models/Product.php';

class ProductService
{
    private function mapRowToProduct($row)
    {
        return new Product(
            $row['id'],
            $row['category_id'],
            $row['sku'],
            $row['name'],
            $row['slug'],
            $row['brand'],
            $row['grade'],
            $row['scale'],
            $row['price'],
            $row['sale_price'],
            $row['stock'],
            $row['image'],
            $row['description'],
            $row['specs'] ?? '{}',
            $row['is_featured'] ?? 0,
            $row['is_active'] ?? 1,
            $row['category_name'] ?? '',
            $row['category_slug'] ?? '',
            $row['brand_group'] ?? ''
        );
    }

    public function getFeaturedProducts($limit = 6)
    {
        $products = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.is_active = 1 AND p.is_featured = 1
                 ORDER BY p.id DESC
                 LIMIT :limit"
            );
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->execute();
            while ($row = $stmt->fetch()) {
                $products[] = $this->mapRowToProduct($row);
            }
        }

        return $products;
    }

    public function getLatestProducts($limit = 8)
    {
        $products = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.is_active = 1
                 ORDER BY p.created_at DESC, p.id DESC
                 LIMIT :limit"
            );
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->execute();
            while ($row = $stmt->fetch()) {
                $products[] = $this->mapRowToProduct($row);
            }
        }

        return $products;
    }

    public function filterProducts($filters = [])
    {
        $products = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn == null) {
            return $products;
        }

        $where = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.sku LIKE :q2 OR p.brand LIKE :q3 OR p.grade LIKE :q4)';
            $kw = '%' . trim((string) $filters['q']) . '%';
            $params[':q1'] = $kw;
            $params[':q2'] = $kw;
            $params[':q3'] = $kw;
            $params[':q4'] = $kw;
        }

        if (!empty($filters['category'])) {
            $where[] = 'c.slug = :category';
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['brand_group'])) {
            $where[] = 'c.brand_group = :brand_group';
            $params[':brand_group'] = $filters['brand_group'];
        }

        if (!empty($filters['grade'])) {
            $where[] = 'p.grade = :grade';
            $params[':grade'] = $filters['grade'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) >= :min_price';
            $params[':min_price'] = (int) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) <= :max_price';
            $params[':max_price'] = (int) $filters['max_price'];
        }

        $orderMap = [
            'price_asc'  => 'COALESCE(p.sale_price, p.price) ASC',
            'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
            'name_asc'   => 'p.name ASC',
        ];
        $orderBy = $orderMap[$filters['sort'] ?? 'newest'] ?? 'p.is_featured DESC, p.id DESC';

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY " . $orderBy;

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        while ($row = $stmt->fetch()) {
            $products[] = $this->mapRowToProduct($row);
        }

        return $products;
    }

    public function getDistinctGrades()
    {
        $grades = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->query("SELECT DISTINCT grade FROM products WHERE is_active = 1 ORDER BY grade ASC");
            while ($row = $stmt->fetch()) {
                $grades[] = $row['grade'];
            }
        }

        return $grades;
    }

    public function getProductBySlug($slug)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.slug = :slug AND p.is_active = 1"
            );
            $stmt->execute([':slug' => $slug]);
            $row = $stmt->fetch();
            if ($row) {
                return $this->mapRowToProduct($row);
            }
        }
        return null;
    }

    public function getProductById($id)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.id = :id"
            );
            $stmt->execute([':id' => (int) $id]);
            $row = $stmt->fetch();
            if ($row) {
                return $this->mapRowToProduct($row);
            }
        }
        return null;
    }

    public function getProductsByIds($ids)
    {
        $ids = array_values(array_filter(array_map('intval', $ids), function ($id) {
            return $id > 0;
        }));
        if (empty($ids)) {
            return [];
        }

        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        $indexed = [];

        if ($conn != null) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.id IN ({$placeholders}) AND p.is_active = 1"
            );
            $stmt->execute($ids);
            while ($row = $stmt->fetch()) {
                $prod = $this->mapRowToProduct($row);
                $indexed[$prod->getId()] = $prod;
            }
        }

        return $indexed;
    }

    public function getRelatedProducts($categoryId, $excludeId, $limit = 4)
    {
        $products = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.is_active = 1 AND p.category_id = :cat_id AND p.id != :exclude_id
                 ORDER BY p.is_featured DESC, p.id DESC
                 LIMIT :limit"
            );
            $stmt->bindValue(':cat_id', (int) $categoryId, PDO::PARAM_INT);
            $stmt->bindValue(':exclude_id', (int) $excludeId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->execute();
            while ($row = $stmt->fetch()) {
                $products[] = $this->mapRowToProduct($row);
            }
        }

        return $products;
    }

    public function getAllProductsForAdmin()
    {
        $products = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->query(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.brand_group
                 FROM products p
                 JOIN categories c ON c.id = p.category_id
                 ORDER BY p.id DESC"
            );
            while ($row = $stmt->fetch()) {
                $products[] = $this->mapRowToProduct($row);
            }
        }

        return $products;
    }

    public function addProduct(Product $product)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "INSERT INTO products (category_id, sku, name, slug, brand, grade, scale, price, sale_price, stock, image, description, specs, is_featured, is_active)
                 VALUES (:category_id, :sku, :name, :slug, :brand, :grade, :scale, :price, :sale_price, :stock, :image, :description, :specs, :is_featured, :is_active)"
            );
            $stmt->execute([
                ':category_id' => $product->getCategoryId(),
                ':sku'         => $product->getSku(),
                ':name'        => $product->getName(),
                ':slug'        => $product->getSlug(),
                ':brand'       => $product->getBrand(),
                ':grade'       => $product->getGrade(),
                ':scale'       => $product->getScale(),
                ':price'       => $product->getPrice(),
                ':sale_price'  => $product->getSalePrice(),
                ':stock'       => $product->getStock(),
                ':image'       => $product->getImage(),
                ':description' => $product->getDescription(),
                ':specs'       => $product->getSpecsJson(),
                ':is_featured' => $product->isFeatured() ? 1 : 0,
                ':is_active'   => $product->isActive() ? 1 : 0,
            ]);
            return (int) $conn->lastInsertId();
        }
        return 0;
    }

    public function updateProduct(Product $product)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "UPDATE products
                 SET category_id = :category_id,
                     sku = :sku,
                     name = :name,
                     slug = :slug,
                     brand = :brand,
                     grade = :grade,
                     scale = :scale,
                     price = :price,
                     sale_price = :sale_price,
                     stock = :stock,
                     image = :image,
                     description = :description,
                     specs = :specs,
                     is_featured = :is_featured,
                     is_active = :is_active
                 WHERE id = :id"
            );
            return $stmt->execute([
                ':id'          => $product->getId(),
                ':category_id' => $product->getCategoryId(),
                ':sku'         => $product->getSku(),
                ':name'        => $product->getName(),
                ':slug'        => $product->getSlug(),
                ':brand'       => $product->getBrand(),
                ':grade'       => $product->getGrade(),
                ':scale'       => $product->getScale(),
                ':price'       => $product->getPrice(),
                ':sale_price'  => $product->getSalePrice(),
                ':stock'       => $product->getStock(),
                ':image'       => $product->getImage(),
                ':description' => $product->getDescription(),
                ':specs'       => $product->getSpecsJson(),
                ':is_featured' => $product->isFeatured() ? 1 : 0,
                ':is_active'   => $product->isActive() ? 1 : 0,
            ]);
        }
        return false;
    }

    public function deleteProduct($id)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
            return $stmt->execute([':id' => (int) $id]);
        }
        return false;
    }

    public function getAdminCounts()
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn == null) {
            return ['total' => 0, 'low_stock' => 0];
        }
        $total = (int) $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $low = (int) $conn->query("SELECT COUNT(*) FROM products WHERE stock <= 5 AND is_active = 1")->fetchColumn();
        return ['total' => $total, 'low_stock' => $low];
    }
}
