<?php

function start_app_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        $sessionDir = APP_ROOT . '/storage/sessions';
        if (!is_dir($sessionDir)) {
            mkdir($sessionDir, 0775, true);
        }
        session_save_path($sessionDir);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url()
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
}

function route_url($params = [])
{
    $base = base_url();
    if (empty($params)) {
        return $base . '/';
    }
    return $base . '/?' . http_build_query($params);
}

function asset_url($path)
{
    $base = base_url();
    return $base . '/assets/' . ltrim($path, '/');
}

function format_price($amount)
{
    return number_format((float) $amount, 0, ',', '.') . '₫';
}

function csrf_token()
{
    return $_SESSION['_csrf_token'] ?? '';
}

function verify_csrf($token = null)
{
    $token = $token ?? ($_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!$token || empty($_SESSION['_csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['_csrf_token'], $token);
}

function set_flash($type, $message)
{
    $_SESSION['_flash'][$type] = $message;
}

function get_flashes()
{
    $all = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $all;
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return !empty($_SESSION['user']);
}

function is_admin()
{
    return !empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function cart_count()
{
    $cart = $_SESSION['cart'] ?? [];
    $total = 0;
    foreach ($cart as $qty) {
        $total += (int) $qty;
    }
    return $total;
}

function slugify($text)
{
    $map = [
        'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
        'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
        'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
        'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
        'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
        'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y','đ'=>'d',
    ];
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string) $text, '-');
}

function order_status_badge($status)
{
    $map = [
        'pending'   => ['text' => 'Chờ xác nhận', 'class' => 'badge-warning'],
        'confirmed' => ['text' => 'Đã xác nhận', 'class' => 'badge-info'],
        'shipping'  => ['text' => 'Đang giao hàng', 'class' => 'badge-primary'],
        'completed' => ['text' => 'Hoàn thành', 'class' => 'badge-success'],
        'cancelled' => ['text' => 'Đã hủy', 'class' => 'badge-danger'],
    ];
    return $map[$status] ?? ['text' => $status, 'class' => 'badge-muted'];
}

function payment_method_label($method)
{
    $map = [
        'cod'  => 'Thanh toán khi nhận hàng (COD)',
        'bank' => 'Chuyển khoản ngân hàng (VietQR)',
        'momo' => 'Ví điện tử MoMo',
    ];
    return $map[$method] ?? $method;
}
