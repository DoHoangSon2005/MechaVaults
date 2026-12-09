<?php

class Product
{
    private $id;
    private $categoryId;
    private $sku;
    private $name;
    private $slug;
    private $brand;
    private $grade;
    private $scale;
    private $price;
    private $salePrice;
    private $stock;
    private $image;
    private $description;
    private $specs;
    private $isFeatured;
    private $isActive;
    private $categoryName;
    private $categorySlug;
    private $brandGroup;

    public function __construct(
        $id,
        $categoryId,
        $sku,
        $name,
        $slug,
        $brand,
        $grade,
        $scale,
        $price,
        $salePrice,
        $stock,
        $image,
        $description,
        $specs = '{}',
        $isFeatured = 0,
        $isActive = 1,
        $categoryName = '',
        $categorySlug = '',
        $brandGroup = ''
    ) {
        $this->id = $id !== null ? (int) $id : null;
        $this->categoryId = (int) $categoryId;
        $this->sku = $sku;
        $this->name = $name;
        $this->slug = $slug;
        $this->brand = $brand;
        $this->grade = $grade;
        $this->scale = $scale;
        $this->price = (int) $price;
        $this->salePrice = ($salePrice !== null && $salePrice !== '') ? (int) $salePrice : null;
        $this->stock = (int) $stock;
        $this->image = $image;
        $this->description = $description;
        $this->specs = is_array($specs) ? json_encode($specs, JSON_UNESCAPED_UNICODE) : (string) $specs;
        $this->isFeatured = (int) $isFeatured;
        $this->isActive = (int) $isActive;
        $this->categoryName = $categoryName;
        $this->categorySlug = $categorySlug;
        $this->brandGroup = $brandGroup;
    }

    public function getId() { return $this->id; }
    public function getCategoryId() { return $this->categoryId; }
    public function getSku() { return $this->sku; }
    public function getName() { return $this->name; }
    public function getSlug() { return $this->slug; }
    public function getBrand() { return $this->brand; }
    public function getGrade() { return $this->grade; }
    public function getScale() { return $this->scale; }
    public function getPrice() { return $this->price; }
    public function getSalePrice() { return $this->salePrice; }
    public function getStock() { return $this->stock; }
    public function getImage() { return $this->image; }
    public function getDescription() { return $this->description; }
    public function getSpecsJson() { return $this->specs; }
    public function getSpecsArray()
    {
        $decoded = json_decode($this->specs ?: '{}', true);
        return is_array($decoded) ? $decoded : [];
    }
    public function isFeatured() { return $this->isFeatured === 1; }
    public function isActive() { return $this->isActive === 1; }
    public function getCategoryName() { return $this->categoryName; }
    public function getCategorySlug() { return $this->categorySlug; }
    public function getBrandGroup() { return $this->brandGroup; }

    public function hasSale()
    {
        return $this->salePrice !== null && $this->salePrice > 0 && $this->salePrice < $this->price;
    }

    public function getFinalPrice()
    {
        return $this->hasSale() ? $this->salePrice : $this->price;
    }

    public function getDiscountPercent()
    {
        if (!$this->hasSale() || $this->price <= 0) {
            return 0;
        }
        return (int) round((1 - $this->salePrice / $this->price) * 100);
    }
}
