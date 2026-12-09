<?php

require_once APP_ROOT . '/app/models/Category.php';

class CategoryService
{
    public function getAllCategoriesWithCounts()
    {
        $categories = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $sql = "SELECT c.*, COUNT(p.id) AS product_count
                    FROM categories c
                    LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
                    GROUP BY c.id
                    ORDER BY c.id ASC";
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch()) {
                $categories[] = new Category(
                    $row['id'],
                    $row['name'],
                    $row['slug'],
                    $row['brand_group'],
                    $row['description'],
                    $row['product_count']
                );
            }
        }

        return $categories;
    }

    public function getAllCategories()
    {
        $categories = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->query("SELECT * FROM categories ORDER BY id ASC");
            while ($row = $stmt->fetch()) {
                $categories[] = new Category(
                    $row['id'],
                    $row['name'],
                    $row['slug'],
                    $row['brand_group'],
                    $row['description']
                );
            }
        }

        return $categories;
    }
}
