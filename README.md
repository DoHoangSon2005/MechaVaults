<<<<<<< HEAD
# MECHA VAULT — Website Mua Bán Mô Hình Gundam & Transformers (PHP MVC)

Ứng dụng thương mại điện tử bán mô hình lắp ráp **Gundam / Gunpla** và robot biến hình **Transformers**, tổ chức theo đúng cấu trúc PHP MVC (`config`, `libs/DBConnection`, `models`, `services`, `controllers`, `views`, `public/index.php` định tuyến qua `?controller=...&action=...`).

## Cấu trúc thư mục PHP MVC

```text
├── app/
│   ├── config/
│   │   └── config.php          # APP_ROOT, DOMAIN, DB_DRIVER, DB_HOST, DB_USER, DB_PASS, DB_NAME
│   ├── libs/
│   │   ├── DBConnection.php    # Kết nối PDO (hỗ trợ SQLite mặc định & MySQL cho XAMPP)
│   │   └── helpers.php         # Session, CSRF, route_url(), asset_url(), format_price()
│   ├── models/                 # Entity classes: Category, Product, User, Order, Review
│   ├── services/               # Service layer truy vấn CSDL qua DBConnection
│   ├── controllers/            # HomeController, ProductController, CartController, CheckoutController, AuthController, AdminController
│   └── views/                  # layouts/, home/, product/ (index, show, add, edit, delete), cart/, checkout/, auth/, admin/
├── database/
│   ├── schema_sqlite.sql
│   ├── schema_mysql.sql
│   └── seeder.php
├── public/
│   ├── index.php               # Front controller (?controller=...&action=...)
│   └── assets/                 # css/, js/, images/
├── storage/
│   ├── database.sqlite         # Tự động khởi tạo & seed dữ liệu mẫu ở lần chạy đầu
│   └── sessions/
└── index.php                   # Điểm vào dự phòng khi chạy `php -S` từ thư mục gốc
```

## Hướng dẫn chạy nhanh

### Cách 1: Chạy ngay bằng PHP Built-in Server
```powershell
php -S localhost:8000 -t public
```
Truy cập trình duyệt tại: `http://localhost:8000`

### Cách 2: Chạy với XAMPP / MySQL
1. Import file `database/schema_mysql.sql` vào phpMyAdmin để tạo database `mecha_vault`.
2. Mở `app/config/config.php` và đổi `DB_DRIVER` thành `'mysql'` (cập nhật `DB_USER`, `DB_PASS`, `DB_NAME` nếu cần).
3. Truy cập `http://localhost/<ten-thu-muc>/public/`.

## Tài khoản đăng nhập mẫu
- **Admin (`?controller=admin&action=dashboard`)**: `admin@mechavault.vn` / `admin123`
- **Khách hàng**: `khach@mechavault.vn` / `123456`
=======

