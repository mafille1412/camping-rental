<?php
// Chép file này thành config/config.php rồi điền thông tin máy của bạn.
// config.php không được đưa lên Git.
return [
    // Đường dẫn thư mục trên web server, ví dụ '/camping-rental' với XAMPP.
    // Để trống nếu website nằm ngay ở gốc tên miền.
    'base_url' => '/camping-rental',
    'debug' => true,
    'db' => [
        'host' => 'localhost',
        'name' => 'camping_rental',
        'user' => 'root',
        'password' => '',
    ],
];
