<?php

require_once APP_ROOT . '/app/services/UserService.php';
require_once APP_ROOT . '/app/services/OrderService.php';

class AuthController
{
    public function loginForm()
    {
        if (is_logged_in()) {
            header('Location: ' . route_url(['controller' => 'home']));
            exit;
        }
        $pageTitle = 'Đăng nhập';
        include APP_ROOT . '/app/views/auth/login.php';
    }

    public function login()
    {
        if (!verify_csrf()) {
            set_flash('error', 'Phiên làm việc không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'login']));
            exit;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $userService = new UserService();
        $user = $userService->findByEmail($email);

        if (!$user || !password_verify($password, $user->getPasswordHash())) {
            set_flash('error', 'Email hoặc mật khẩu không chính xác.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'login']));
            exit;
        }

        $_SESSION['user'] = [
            'id'    => $user->getId(),
            'name'  => $user->getName(),
            'email' => $user->getEmail(),
            'phone' => $user->getPhone(),
            'role'  => $user->getRole(),
        ];

        set_flash('success', 'Chào mừng trở lại, ' . $user->getName() . '!');

        if ($user->getRole() === 'admin') {
            header('Location: ' . route_url(['controller' => 'admin', 'action' => 'dashboard']));
            exit;
        }

        header('Location: ' . route_url(['controller' => 'home']));
        exit;
    }

    public function registerForm()
    {
        if (is_logged_in()) {
            header('Location: ' . route_url(['controller' => 'home']));
            exit;
        }
        $pageTitle = 'Đăng ký thành viên';
        include APP_ROOT . '/app/views/auth/register.php';
    }

    public function register()
    {
        if (!verify_csrf()) {
            set_flash('error', 'Phiên làm việc không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'register']));
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');

        if ($name === '' || $email === '' || strlen($password) < 6) {
            set_flash('error', 'Vui lòng nhập đầy đủ họ tên, email và mật khẩu tối thiểu 6 ký tự.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'register']));
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Email không hợp lệ.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'register']));
            exit;
        }

        if ($password !== $confirm) {
            set_flash('error', 'Mật khẩu xác nhận không khớp.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'register']));
            exit;
        }

        $userService = new UserService();
        if ($userService->findByEmail($email)) {
            set_flash('error', 'Email này đã tồn tại trong hệ thống.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'register']));
            exit;
        }

        $userId = $userService->registerUser($name, $email, $phone, $password);

        $_SESSION['user'] = [
            'id'    => $userId,
            'name'  => $name,
            'email' => mb_strtolower($email),
            'phone' => $phone,
            'role'  => 'customer',
        ];

        set_flash('success', 'Đăng ký tài khoản thành công!');
        header('Location: ' . route_url(['controller' => 'home']));
        exit;
    }

    public function logout()
    {
        if (verify_csrf()) {
            unset($_SESSION['user']);
            set_flash('success', 'Bạn đã đăng xuất.');
        }
        header('Location: ' . route_url(['controller' => 'home']));
        exit;
    }

    public function orders()
    {
        if (!is_logged_in()) {
            set_flash('warning', 'Vui lòng đăng nhập để xem đơn hàng.');
            header('Location: ' . route_url(['controller' => 'auth', 'action' => 'login']));
            exit;
        }

        $user = current_user();
        $orderService = new OrderService();
        $orders = $orderService->getOrdersByUser($user['id']);

        $pageTitle = 'Đơn hàng của tôi';
        include APP_ROOT . '/app/views/auth/orders.php';
    }
}
