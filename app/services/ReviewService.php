<?php

require_once APP_ROOT . '/app/models/Review.php';

class ReviewService
{
    public function getReviewsByProduct($productId)
    {
        $reviews = [];
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare("SELECT * FROM reviews WHERE product_id = :pid ORDER BY created_at DESC, id DESC");
            $stmt->execute([':pid' => (int) $productId]);
            while ($row = $stmt->fetch()) {
                $reviews[] = new Review(
                    $row['id'],
                    $row['product_id'],
                    $row['user_id'],
                    $row['author_name'],
                    $row['rating'],
                    $row['comment'],
                    $row['created_at']
                );
            }
        }
        return $reviews;
    }

    public function getAverageRating($productId)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn != null) {
            $stmt = $conn->prepare("SELECT COUNT(*) AS count, COALESCE(AVG(rating), 0) AS avg_rating FROM reviews WHERE product_id = :pid");
            $stmt->execute([':pid' => (int) $productId]);
            $row = $stmt->fetch();
            if ($row) {
                return [
                    'count' => (int) $row['count'],
                    'avg'   => round((float) $row['avg_rating'], 1),
                ];
            }
        }
        return ['count' => 0, 'avg' => 0];
    }

    public function addReview(Review $review)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn != null) {
            $stmt = $conn->prepare(
                "INSERT INTO reviews (product_id, user_id, author_name, rating, comment)
                 VALUES (:product_id, :user_id, :author_name, :rating, :comment)"
            );
            $stmt->execute([
                ':product_id'  => $review->getProductId(),
                ':user_id'     => $review->getUserId(),
                ':author_name' => trim($review->getAuthorName()),
                ':rating'      => max(1, min(5, $review->getRating())),
                ':comment'     => trim($review->getComment()),
            ]);
        }
    }
}
