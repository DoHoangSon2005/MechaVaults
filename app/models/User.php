<?php

class User
{
    private $id;
    private $name;
    private $email;
    private $phone;
    private $passwordHash;
    private $role;

    public function __construct($id, $name, $email, $phone, $passwordHash = '', $role = 'customer')
    {
        $this->id = $id !== null ? (int) $id : null;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getEmail() { return $this->email; }
    public function getPhone() { return $this->phone; }
    public function getPasswordHash() { return $this->passwordHash; }
    public function getRole() { return $this->role; }
}
