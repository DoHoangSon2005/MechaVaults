<?php

class Review
{
    private $id;
    private $productId;
    private $userId;
    private $authorName;
    private $rating;
    private $comment;
    private $createdAt;

    public function __construct($id, $productId, $userId, $authorName, $rating, $comment, $createdAt = '')
    {
        $this->id = $id !== null ? (int) $id : null;
        $this->productId = (int) $productId;
        $this->userId = $userId !== null ? (int) $userId : null;
        $this->authorName = $authorName;
        $this->rating = (int) $rating;
        $this->comment = $comment;
        $this->createdAt = $createdAt;
    }

    public function getId() { return $this->id; }
    public function getProductId() { return $this->productId; }
    public function getUserId() { return $this->userId; }
    public function getAuthorName() { return $this->authorName; }
    public function getRating() { return $this->rating; }
    public function getComment() { return $this->comment; }
    public function getCreatedAt() { return $this->createdAt; }
}
