<?php

require_once APP_ROOT . '/app/services/ProductService.php';
require_once APP_ROOT . '/app/services/CategoryService.php';
require_once APP_ROOT . '/app/services/ReviewService.php';

class ProductController
{
    public function index()
    {
        $productService = new ProductService();
        $categoryService = new CategoryService();

        $filters = [
            'q'           => $_GET['q'] ?? '',
            'category'    => $_GET['category'] ?? '',
            'brand_group' => $_GET['brand_group'] ?? '',
            'grade'       => $_GET['grade'] ?? '',
            'min_price'   => $_GET['min_price'] ?? '',
            'max_price'   => $_GET['max_price'] ?? '',
            'sort'        => $_GET['sort'] ?? 'newest',
        ];

        $products = $productService->filterProducts($filters);
        $categories = $categoryService->getAllCategoriesWithCounts();
        $grades = $productService->getDistinctGrades();

        $pageTitle = 'Kho mô hình Gundam & Transformers';
        include APP_ROOT . '/app/views/product/index.php';
    }

    public function show($slug)
    {
        $productService = new ProductService();
        $product = $productService->getProductBySlug($slug);

        if (!$product) {
            set_flash('error', 'Không tìm thấy mô hình bạn yêu cầu.');
            header('Location: ' . route_url(['controller' => 'product', 'action' => 'index']));
            exit;
        }

        $reviewService = new ReviewService();
        $reviews = $reviewService->getReviewsByProduct($product->getId());
        $ratingSummary = $reviewService->getAverageRating($product->getId());
        $related = $productService->getRelatedProducts($product->getCategoryId(), $product->getId(), 4);

        $pageTitle = $product->getName();
        include APP_ROOT . '/app/views/product/show.php';
    }

    public function addReview($slug)
    {
        if (!verify_csrf()) {
            set_flash('error', 'Phiên làm việc không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'product', 'action' => 'show', 'slug' => $slug]));
            exit;
        }

        $productService = new ProductService();
        $product = $productService->getProductBySlug($slug);
        if (!$product) {
            header('Location: ' . route_url(['controller' => 'product', 'action' => 'index']));
            exit;
        }

        $user = current_user();
        $authorName = $user ? $user['name'] : trim((string) ($_POST['author_name'] ?? ''));
        $rating = (int) ($_POST['rating'] ?? 5);
        $comment = trim((string) ($_POST['comment'] ?? ''));

        if ($authorName === '' || $comment === '') {
            set_flash('error', 'Vui lòng nhập tên và nội dung đánh giá.');
            header('Location: ' . route_url(['controller' => 'product', 'action' => 'show', 'slug' => $slug]));
            exit;
        }

        $reviewService = new ReviewService();
        $review = new Review(null, $product->getId(), $user['id'] ?? null, $authorName, $rating, $comment);
        $reviewService->addReview($review);

        set_flash('success', 'Cảm ơn bạn đã gửi đánh giá!');
        header('Location: ' . route_url(['controller' => 'product', 'action' => 'show', 'slug' => $slug]));
        exit;
    }
}
