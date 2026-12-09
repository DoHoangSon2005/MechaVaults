<?php

class Order
{
    private $id;
    private $orderCode;
    private $userId;
    private $customerName;
    private $customerEmail;
    private $customerPhone;
    private $shippingAddress;
    private $city;
    private $paymentMethod;
    private $status;
    private $subtotal;
    private $shippingFee;
    private $total;
    private $note;
    private $createdAt;
    private $items;
    private $itemCount;

    public function __construct(
        $id,
        $orderCode,
        $userId,
        $customerName,
        $customerEmail,
        $customerPhone,
        $shippingAddress,
        $city,
        $paymentMethod,
        $status,
        $subtotal,
        $shippingFee,
        $total,
        $note = '',
        $createdAt = '',
        $items = [],
        $itemCount = 0
    ) {
        $this->id = $id !== null ? (int) $id : null;
        $this->orderCode = $orderCode;
        $this->userId = $userId !== null ? (int) $userId : null;
        $this->customerName = $customerName;
        $this->customerEmail = $customerEmail;
        $this->customerPhone = $customerPhone;
        $this->shippingAddress = $shippingAddress;
        $this->city = $city;
        $this->paymentMethod = $paymentMethod;
        $this->status = $status;
        $this->subtotal = (int) $subtotal;
        $this->shippingFee = (int) $shippingFee;
        $this->total = (int) $total;
        $this->note = $note;
        $this->createdAt = $createdAt;
        $this->items = $items;
        $this->itemCount = (int) $itemCount;
    }

    public function getId() { return $this->id; }
    public function getOrderCode() { return $this->orderCode; }
    public function getUserId() { return $this->userId; }
    public function getCustomerName() { return $this->customerName; }
    public function getCustomerEmail() { return $this->customerEmail; }
    public function getCustomerPhone() { return $this->customerPhone; }
    public function getShippingAddress() { return $this->shippingAddress; }
    public function getCity() { return $this->city; }
    public function getPaymentMethod() { return $this->paymentMethod; }
    public function getStatus() { return $this->status; }
    public function getSubtotal() { return $this->subtotal; }
    public function getShippingFee() { return $this->shippingFee; }
    public function getTotal() { return $this->total; }
    public function getNote() { return $this->note; }
    public function getCreatedAt() { return $this->createdAt; }
    public function getItems() { return $this->items; }
    public function getItemCount() { return $this->itemCount; }
    public function setItems($items) { $this->items = $items; }
}
