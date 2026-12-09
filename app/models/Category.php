<?php

class Category
{
    private $id;
    private $name;
    private $slug;
    private $brandGroup;
    private $description;
    private $productCount;

    public function __construct($id, $name, $slug, $brandGroup, $description = '', $productCount = 0)
    {
        $this->id = $id;
        $this->name = $name;
        $this->slug = $slug;
        $this->brandGroup = $brandGroup;
        $this->description = $description;
        $this->productCount = (int) $productCount;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getSlug() { return $this->slug; }
    public function getBrandGroup() { return $this->brandGroup; }
    public function getDescription() { return $this->description; }
    public function getProductCount() { return $this->productCount; }
}
