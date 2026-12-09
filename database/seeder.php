<?php

declare(strict_types=1);

return function (PDO $pdo): void {
    // 1. Seed Users (Admin & Demo Customer)
    $userStmt = $pdo->prepare(
        'INSERT INTO users (name, email, phone, password_hash, role) VALUES (:name, :email, :phone, :hash, :role)'
    );

    $users = [
        [
            'name' => 'Quản trị viên Mecha Vault',
            'email' => 'admin@mechavault.vn',
            'phone' => '0901234567',
            'hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
        ],
        [
            'name' => 'Nguyễn Minh Khôi',
            'email' => 'khach@mechavault.vn',
            'phone' => '0987654321',
            'hash' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
        ],
    ];

    foreach ($users as $u) {
        $userStmt->execute($u);
    }

    // 2. Seed Categories
    $catStmt = $pdo->prepare(
        'INSERT INTO categories (name, slug, brand_group, description) VALUES (:name, :slug, :brand_group, :description)'
    );

    $categories = [
        [
            'name' => 'Gundam Gunpla',
            'slug' => 'gundam-gunpla',
            'brand_group' => 'Gundam',
            'description' => 'Mô hình lắp ráp Bandai chính hãng các dòng HG, RG, MG, MGEX, PG.',
        ],
        [
            'name' => 'Transformers',
            'slug' => 'transformers',
            'brand_group' => 'Transformers',
            'description' => 'Robot biến hình Masterpiece, Studio Series, Threezero DLX chính hãng.',
        ],
        [
            'name' => 'Gundam Ver.Ka & Hi-End',
            'slug' => 'gundam-ver-ka',
            'brand_group' => 'Gundam',
            'description' => 'Phiên bản thiết kế Hajime Katoki và các dòng giới hạn cao cấp.',
        ],
        [
            'name' => 'Autobots & Decepticons DLX',
            'slug' => 'transformers-dlx',
            'brand_group' => 'Transformers',
            'description' => 'Dòng mô hình khung kim loại Die-cast tỉ lệ cao chi tiết điện ảnh.',
        ],
    ];

    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }

    // Fetch category IDs
    $catIds = [];
    foreach ($pdo->query('SELECT id, slug FROM categories')->fetchAll() as $row) {
        $catIds[$row['slug']] = (int) $row['id'];
    }

    // 3. Seed Products
    $prodStmt = $pdo->prepare(
        'INSERT INTO products (category_id, sku, name, slug, brand, grade, scale, price, sale_price, stock, image, description, specs, is_featured, is_active)
         VALUES (:category_id, :sku, :name, :slug, :brand, :grade, :scale, :price, :sale_price, :stock, :image, :description, :specs, :is_featured, 1)'
    );

    $products = [
        [
            'category_id' => $catIds['gundam-gunpla'],
            'sku' => 'BAN-MGEX-SF01',
            'name' => 'MGEX 1/100 Strike Freedom Gundam',
            'slug' => 'mgex-1-100-strike-freedom-gundam',
            'brand' => 'Bandai Namco',
            'grade' => 'MGEX',
            'scale' => '1/100',
            'price' => 3850000,
            'sale_price' => 3490000,
            'stock' => 12,
            'image' => 'gundam-strike-freedom.jpg',
            'description' => 'Kiệt tác Master Grade Extreme với khung xương mạ vàng 3 lớp ánh kim cực kỳ sắc nét. Hệ thống cánh Super DRAGOON có thể xòe rộng ấn tượng cùng bộ decal nước và đế trưng bày đi kèm.',
            'specs' => json_encode([
                'Chiều cao' => '~19 cm',
                'Chất liệu' => 'PS, ABS, PE, Mạ kim loại',
                'Độ khó' => 'Cao (30+ runner)',
                'Xuất xứ' => 'Nhật Bản',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['gundam-gunpla'],
            'sku' => 'BAN-PGU-RX78',
            'name' => 'PG Unleashed 1/60 RX-78-2 Gundam',
            'slug' => 'pg-unleashed-1-60-rx-78-2-gundam',
            'brand' => 'Bandai Namco',
            'grade' => 'PG',
            'scale' => '1/60',
            'price' => 6500000,
            'sale_price' => 5990000,
            'stock' => 6,
            'image' => 'gundam-rx78.jpg',
            'description' => 'Phiên bản Perfect Grade kỷ niệm 40 năm Gunpla với cấu trúc khung xương đa tầng, chi tiết kim loại CNC, LED mắt và buồng lái. Trải nghiệm lắp ráp đỉnh cao nhất của dòng RX-78-2.',
            'specs' => json_encode([
                'Chiều cao' => '~30 cm',
                'Chất liệu' => 'PS, ABS, Etched Metal, LED',
                'Độ khó' => 'Chuyên nghiệp',
                'Xuất xứ' => 'Nhật Bản',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['gundam-ver-ka'],
            'sku' => 'BAN-MGVK-SAZABI',
            'name' => 'MG 1/100 MSN-04 Sazabi Ver.Ka',
            'slug' => 'mg-1-100-msn-04-sazabi-ver-ka',
            'brand' => 'Bandai Namco',
            'grade' => 'MG Ver.Ka',
            'scale' => '1/100',
            'price' => 2450000,
            'sale_price' => 2190000,
            'stock' => 15,
            'image' => 'gundam-sazabi.svg',
            'description' => 'Thiết kế bởi huyền thoại Hajime Katoki với cơ chế mở giáp (Open Hatch) phô diễn chi tiết cơ khí bên trong. Kích thước đồ sộ vượt trội so với các mẫu MG thông thường.',
            'specs' => json_encode([
                'Chiều cao' => '~23 cm',
                'Chất liệu' => 'PS, ABS',
                'Độ khó' => 'Trung bình - Cao',
                'Xuất xứ' => 'Nhật Bản',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['gundam-gunpla'],
            'sku' => 'BAN-RG-UNICORN',
            'name' => 'RG 1/144 RX-0 Unicorn Gundam',
            'slug' => 'rg-1-144-rx-0-unicorn-gundam',
            'brand' => 'Bandai Namco',
            'grade' => 'RG',
            'scale' => '1/144',
            'price' => 980000,
            'sale_price' => 890000,
            'stock' => 24,
            'image' => 'gundam-unicorn.svg',
            'description' => 'Real Grade với khả năng biến hình hoàn chỉnh từ Unicorn Mode sang Destroy Mode mà không cần tháo lắp part. Khung MS Joint vững chắc và hiệu ứng Psycho-Frame hồng rực rỡ.',
            'specs' => json_encode([
                'Chiều cao' => '~14.5 cm',
                'Chất liệu' => 'PS, ABS, PP',
                'Độ khó' => 'Trung bình',
                'Xuất xứ' => 'Nhật Bản',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 0,
        ],
        [
            'category_id' => $catIds['gundam-gunpla'],
            'sku' => 'BAN-MG-BARBATOS',
            'name' => 'MG 1/100 Gundam Barbatos',
            'slug' => 'mg-1-100-gundam-barbatos',
            'brand' => 'Bandai Namco',
            'grade' => 'MG',
            'scale' => '1/100',
            'price' => 1350000,
            'sale_price' => null,
            'stock' => 18,
            'image' => 'gundam-barbatos.jpg',
            'description' => 'Mẫu Gundam thuộc series Iron-Blooded Orphans với bộ khung Gundam Frame tái hiện đầy đủ hệ thống piston thủy lực chuyển động thực tế khi tạo dáng cùng chùy khổng lồ.',
            'specs' => json_encode([
                'Chiều cao' => '~18.5 cm',
                'Chất liệu' => 'PS, ABS',
                'Độ khó' => 'Trung bình',
                'Xuất xứ' => 'Nhật Bản',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['transformers'],
            'sku' => 'TAK-MP-OP44',
            'name' => 'Transformers Masterpiece MP-44 Optimus Prime',
            'slug' => 'transformers-masterpiece-mp-44-optimus-prime',
            'brand' => 'Takara Tomy',
            'grade' => 'Masterpiece',
            'scale' => 'MP Scale',
            'price' => 8900000,
            'sale_price' => 8250000,
            'stock' => 5,
            'image' => 'tf-optimus.jpg',
            'description' => 'Phiên bản Masterpiece Ver 3.0 tối thượng của thủ lĩnh Autobot Optimus Prime. Biến hình mượt mà từ robot sang xe đầu kéo Freightliner kèm thùng container và Matrix of Leadership.',
            'specs' => json_encode([
                'Chiều cao' => '~24 cm',
                'Chất liệu' => 'ABS, Die-cast, PVC',
                'Biến hình' => 'Có (Robot ↔ Xe đầu kéo)',
                'Hãng sản xuất' => 'Takara Tomy',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['transformers-dlx'],
            'sku' => 'HAS-SS-BUMBLE',
            'name' => 'Transformers Studio Series SS-100 Bumblebee',
            'slug' => 'transformers-studio-series-ss-100-bumblebee',
            'brand' => 'Hasbro',
            'grade' => 'Studio Series',
            'scale' => 'Deluxe',
            'price' => 850000,
            'sale_price' => 760000,
            'stock' => 20,
            'image' => 'tf-bumblebee.jpg',
            'description' => 'Mô hình Bumblebee phiên bản Rise of the Beasts thuộc dòng Studio Series với độ chi tiết chuẩn phim điện ảnh, biến hình thành siêu xe Chevrolet Camaro Off-road trong 23 bước.',
            'specs' => json_encode([
                'Chiều cao' => '~12.5 cm',
                'Chất liệu' => 'ABS cao cấp',
                'Biến hình' => 'Có (23 bước)',
                'Hãng sản xuất' => 'Hasbro / Takara',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 1,
        ],
        [
            'category_id' => $catIds['transformers'],
            'sku' => 'TAK-MP-MEG36',
            'name' => 'Transformers Masterpiece MP-36 Megatron',
            'slug' => 'transformers-masterpiece-mp-36-megatron',
            'brand' => 'Takara Tomy',
            'grade' => 'Masterpiece',
            'scale' => 'MP Scale',
            'price' => 5900000,
            'sale_price' => 5450000,
            'stock' => 7,
            'image' => 'tf-megatron.jpg',
            'description' => 'Thủ lĩnh tối cao phe Decepticon với lớp sơn bạc ánh kim sang trọng, nhiều khuôn mặt biểu cảm thay thế, pháo Fusion Cannon tích hợp hiệu ứng âm thanh và khớp cử động linh hoạt.',
            'specs' => json_encode([
                'Chiều cao' => '~24.5 cm',
                'Chất liệu' => 'ABS, Die-cast',
                'Biến hình' => 'Có (Masterpiece)',
                'Hãng sản xuất' => 'Takara Tomy',
            ], JSON_UNESCAPED_UNICODE),
            'is_featured' => 0,
        ],
    ];

    foreach ($products as $prod) {
        $prodStmt->execute($prod);
    }

    // 4. Seed initial sample reviews
    $firstProductId = (int) $pdo->query("SELECT id FROM products WHERE slug = 'mgex-1-100-strike-freedom-gundam'")->fetchColumn();
    $secondProductId = (int) $pdo->query("SELECT id FROM products WHERE slug = 'transformers-masterpiece-mp-44-optimus-prime'")->fetchColumn();

    $revStmt = $pdo->prepare(
        'INSERT INTO reviews (product_id, user_id, author_name, rating, comment) VALUES (:product_id, NULL, :author_name, :rating, :comment)'
    );

    if ($firstProductId > 0) {
        $revStmt->execute([
            'product_id' => $firstProductId,
            'author_name' => 'Trần Hoàng Nam',
            'rating' => 5,
            'comment' => 'Khung vàng mạ cực đẹp, hộp đóng gói 2 lớp chống sốc cẩn thận. Giao hàng nhanh đúng hẹn!',
        ]);
    }
    if ($secondProductId > 0) {
        $revStmt->execute([
            'product_id' => $secondProductId,
            'author_name' => 'Lê Gia Bảo',
            'rating' => 5,
            'comment' => 'Hàng Takara Tomy chính hãng tem chuẩn, khớp chắc chắn, sơn sắc nét từng chi tiết.',
        ]);
    }

    // 5. Seed one sample order so Admin Dashboard looks lively immediately
    $customerId = (int) $pdo->query("SELECT id FROM users WHERE email = 'khach@mechavault.vn'")->fetchColumn();
    if ($customerId > 0 && $firstProductId > 0) {
        $orderStmt = $pdo->prepare(
            'INSERT INTO orders (order_code, user_id, customer_name, customer_email, customer_phone, shipping_address, city, payment_method, status, subtotal, shipping_fee, total, note)
             VALUES (:order_code, :user_id, :customer_name, :customer_email, :customer_phone, :shipping_address, :city, :payment_method, :status, :subtotal, :shipping_fee, :total, :note)'
        );
        $orderStmt->execute([
            'order_code' => 'MV-20261210-001',
            'user_id' => $customerId,
            'customer_name' => 'Nguyễn Minh Khôi',
            'customer_email' => 'khach@mechavault.vn',
            'customer_phone' => '0987654321',
            'shipping_address' => '128 Nguyễn Huệ, Phường Bến Nghé, Quận 1',
            'city' => 'TP. Hồ Chí Minh',
            'payment_method' => 'cod',
            'status' => 'completed',
            'subtotal' => 3490000,
            'shipping_fee' => 0,
            'total' => 3490000,
            'note' => 'Giao giờ hành chính, bọc chống sốc kỹ giúp mình.',
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, line_total)
             VALUES (:order_id, :product_id, :product_name, :product_image, :price, :quantity, :line_total)'
        );
        $itemStmt->execute([
            'order_id' => $orderId,
            'product_id' => $firstProductId,
            'product_name' => 'MGEX 1/100 Strike Freedom Gundam',
            'product_image' => 'gundam-strike-freedom.png',
            'price' => 3490000,
            'quantity' => 1,
            'line_total' => 3490000,
        ]);
    }
};
