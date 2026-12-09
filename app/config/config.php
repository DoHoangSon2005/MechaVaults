<?php

define('APP_ROOT', dirname(__FILE__, 3));
define('DOMAIN', '/');

define('APP_NAME', 'MECHA VAULT');
define('FREE_SHIPPING_THRESHOLD', 2000000);
define('DEFAULT_SHIPPING_FEE', 35000);

// 'sqlite' (chạy ngay không cần cấu hình MySQL) hoặc 'mysql' (XAMPP / MySQL Server)
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'sqlite');
define('DB_SQLITE_PATH', APP_ROOT . '/storage/database.sqlite');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mecha_vault');
