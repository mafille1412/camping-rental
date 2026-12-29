-- Cấu trúc database. Tạo database trống (utf8mb4_unicode_ci) rồi import file này, sau đó import seed.sql.
-- Chỉ N2 sửa file này. Ai cần thay đổi thì mở issue cho N2.

SET NAMES utf8mb4;

CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(15)  NOT NULL,
    role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Loại sản phẩm, ví dụ "Lều 4 người". Tiền lưu bằng số nguyên, đơn vị đồng.
CREATE TABLE products (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id   INT UNSIGNED NOT NULL,
    name          VARCHAR(150) NOT NULL,
    description   TEXT NULL,
    image         VARCHAR(255) NULL,
    price_per_day INT UNSIGNED NOT NULL,
    item_value    INT UNSIGNED NOT NULL COMMENT 'Giá trị món đồ, dùng để tính tiền cọc',
    is_active     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = ẩn khỏi trang khách',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id),
    INDEX idx_products_list (is_active, category_id, price_per_day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Từng món đồ thật trong kho. 5 chiếc lều cùng loại = 1 products và 5 product_units.
CREATE TABLE product_units (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    code       VARCHAR(30) NOT NULL UNIQUE,
    status     ENUM('available', 'maintenance', 'retired') NOT NULL DEFAULT 'available'
               COMMENT 'Tình trạng món đồ. Đang cho thuê hay không thì xem ở rentals',
    CONSTRAINT fk_units_product FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rentals (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id          INT UNSIGNED NOT NULL,
    start_date       DATE NOT NULL,
    end_date         DATE NOT NULL,
    returned_date    DATE NULL,
    status           ENUM('pending', 'confirmed', 'renting', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_method   ENUM('store', 'vnpay') NOT NULL DEFAULT 'store' COMMENT 'Cách trả tiền thuê. Tiền cọc luôn thu tại cửa hàng',
    discount_percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
    rental_total     INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Tiền thuê sau giảm giá',
    deposit_total    INT UNSIGNED NOT NULL DEFAULT 0,
    late_fee         INT UNSIGNED NOT NULL DEFAULT 0,
    damage_fee       INT UNSIGNED NOT NULL DEFAULT 0,
    damage_note      VARCHAR(255) NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rentals_user FOREIGN KEY (user_id) REFERENCES users (id),
    CONSTRAINT chk_rentals_dates CHECK (end_date >= start_date),
    INDEX idx_rentals_status (status, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Giá và tiền cọc được chép lại lúc đặt, để đổi giá sản phẩm không làm sai đơn cũ.
CREATE TABLE rental_items (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rental_id     INT UNSIGNED NOT NULL,
    unit_id       INT UNSIGNED NOT NULL,
    price_per_day INT UNSIGNED NOT NULL,
    deposit       INT UNSIGNED NOT NULL,
    CONSTRAINT fk_items_rental FOREIGN KEY (rental_id) REFERENCES rentals (id) ON DELETE CASCADE,
    CONSTRAINT fk_items_unit FOREIGN KEY (unit_id) REFERENCES product_units (id),
    UNIQUE KEY uq_items_rental_unit (rental_id, unit_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mỗi lần khách bấm thanh toán VNPAY là một dòng, nên một đơn có thể có nhiều lần thử.
-- Cần hoàn tiền = payments.status 'success', rentals.status 'cancelled', refunded_at còn NULL.
CREATE TABLE payments (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rental_id            INT UNSIGNED NOT NULL,
    txn_ref              VARCHAR(100) NOT NULL UNIQUE COMMENT 'Mã gửi sang VNPAY (vnp_TxnRef)',
    amount               INT UNSIGNED NOT NULL COMMENT 'Đơn vị đồng. Khi gửi VNPAY phải nhân 100',
    status               ENUM('pending', 'success', 'failed') NOT NULL DEFAULT 'pending',
    vnp_response_code    VARCHAR(2)  NULL,
    vnp_transaction_no   VARCHAR(20) NULL,
    paid_at              DATETIME NULL,
    refunded_at          DATETIME NULL COMMENT 'Admin đánh dấu sau khi hoàn tiền cho khách',
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_rental FOREIGN KEY (rental_id) REFERENCES rentals (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
