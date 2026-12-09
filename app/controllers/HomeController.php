<?php

require_once APP_ROOT . '/app/services/ProductService.php';
require_once APP_ROOT . '/app/services/CategoryService.php';

class HomeController
{
    public function index()
    {
        $productService = new ProductService();
        $categoryService = new CategoryService();

        $featured = $productService->getFeaturedProducts(6);
        $latest = $productService->getLatestProducts(8);
        $categories = $categoryService->getAllCategoriesWithCounts();
        $gundamCount = count($productService->filterProducts(['brand_group' => 'Gundam']));
        $transformerCount = count($productService->filterProducts(['brand_group' => 'Transformers']));

        $pageTitle = 'Trang chủ - Mô hình Gundam & Transformers chính hãng';
        include APP_ROOT . '/app/views/home/index.php';
    }
}
