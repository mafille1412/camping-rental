# ERD

```mermaid
erDiagram
    users ||--o{ rentals : "đặt"
    categories ||--o{ products : "gồm"
    products ||--o{ product_units : "có"
    rentals ||--|{ rental_items : "gồm"
    product_units ||--o{ rental_items : "được thuê trong"
    rentals ||--o{ payments : "thanh toán"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar phone
        enum role "customer, admin"
    }
    categories {
        int id PK
        varchar name
        varchar slug UK
    }
    products {
        int id PK
        int category_id FK
        varchar name
        int price_per_day
        int item_value "để tính tiền cọc"
        tinyint is_active
    }
    product_units {
        int id PK
        int product_id FK
        varchar code UK
        enum status "available, maintenance, retired"
    }
    rentals {
        int id PK
        int user_id FK
        date start_date
        date end_date
        date returned_date
        enum status "pending, confirmed, renting, completed, cancelled"
        enum payment_method "store, vnpay"
        int discount_percent
        int rental_total
        int deposit_total
        int late_fee
        int damage_fee
    }
    rental_items {
        int id PK
        int rental_id FK
        int unit_id FK
        int price_per_day "giá lúc đặt"
        int deposit "cọc lúc đặt"
    }
    payments {
        int id PK
        int rental_id FK
        varchar txn_ref UK
        int amount
        enum status "pending, success, failed"
        varchar vnp_response_code
        varchar vnp_transaction_no
        datetime paid_at
        datetime refunded_at
    }
```

## Vì sao thiết kế như vậy

- **`products` và `product_units` tách riêng:** khách chọn loại sản phẩm, hệ thống tự gán chiếc còn trống. Nhờ đó kiểm tra trùng lịch cho từng chiếc và biết chiếc nào đang hỏng.
- **`rental_items` lưu lại giá và cọc:** admin đổi giá sản phẩm thì đơn cũ vẫn đúng.
- **Không có trạng thái "quá hạn":** đơn quá hạn là đơn `renting` có `end_date` nhỏ hơn hôm nay, nên không cần tác vụ chạy nền để cập nhật.
- **`payments` tách khỏi `rentals`:** một đơn có thể thanh toán lỗi rồi thử lại, mỗi lần là một dòng để đối chiếu với VNPAY.
