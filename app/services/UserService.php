<?php

require_once APP_ROOT . '/app/models/User.php';

class UserService
{
    public function findByEmail($email)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => mb_strtolower(trim($email))]);
            $row = $stmt->fetch();
            if ($row) {
                return new User(
                    $row['id'],
                    $row['name'],
                    $row['email'],
                    $row['phone'],
                    $row['password_hash'],
                    $row['role']
                );
            }
        }
        return null;
    }

    public function registerUser($name, $email, $phone, $password)
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();

        if ($conn != null) {
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, password_hash, role) VALUES (:name, :email, :phone, :hash, 'customer')"
            );
            $stmt->execute([
                ':name'  => trim($name),
                ':email' => mb_strtolower(trim($email)),
                ':phone' => trim($phone),
                ':hash'  => password_hash($password, PASSWORD_DEFAULT),
            ]);
            return (int) $conn->lastInsertId();
        }
        return 0;
    }

    public function countCustomers()
    {
        $dbConnection = new DBConnection();
        $conn = $dbConnection->getConnection();
        if ($conn != null) {
            return (int) $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        }
        return 0;
    }
}
