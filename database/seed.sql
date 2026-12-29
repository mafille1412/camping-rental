-- Dữ liệu mẫu, import một lần sau schema.sql. Ngày thuê tính theo CURDATE() nên demo ngày nào cũng còn hợp lệ.
-- Mật khẩu của cả 3 tài khoản là demo1234. Phải đổi mật khẩu admin khi đưa lên hosting.

SET NAMES utf8mb4;

INSERT INTO users (id, name, email, password_hash, phone, role) VALUES
(1, 'Quản trị viên', 'admin@example.com',  '$2y$10$d55q86kozBfFaeLzut9Iy.ZC/ZmT/.yybw5CjksaXuDKetKW4lu0u', '0900000001', 'admin'),
(2, 'Khách Một',     'khach1@example.com', '$2y$10$d55q86kozBfFaeLzut9Iy.ZC/ZmT/.yybw5CjksaXuDKetKW4lu0u', '0900000002', 'customer'),
(3, 'Khách Hai',     'khach2@example.com', '$2y$10$d55q86kozBfFaeLzut9Iy.ZC/ZmT/.yybw5CjksaXuDKetKW4lu0u', '0900000003', 'customer');

INSERT INTO categories (id, name, slug) VALUES
(1, 'Lều',               'leu'),
(2, 'Túi ngủ và đệm',    'tui-ngu-dem'),
(3, 'Bếp và nấu ăn',     'bep-nau-an'),
(4, 'Đèn',               'den'),
(5, 'Bàn ghế',           'ban-ghe');

INSERT INTO products (id, category_id, name, description, price_per_day, item_value) VALUES
(1,  1, 'Lều 4 người',            'Lều hai lớp chống mưa, dựng trong khoảng 10 phút.', 100000, 2000000),
(2,  1, 'Lều 2 người',            'Lều nhẹ, hợp cho chuyến đi bộ.',                    70000, 1200000),
(3,  1, 'Lều 8 người',            'Lều lớn cho gia đình hoặc nhóm bạn.',              200000, 4500000),
(4,  2, 'Túi ngủ mùa đông',       'Giữ ấm khi trời lạnh.',                             40000,  700000),
(5,  2, 'Đệm hơi đôi',            'Kèm bơm tay.',                                      35000,  500000),
(6,  3, 'Bếp gas mini',           'Chưa kèm bình gas.',                                30000,  400000),
(7,  3, 'Bộ nồi dã ngoại',        'Hai nồi, một chảo và ấm nước.',                     25000,  450000),
(8,  4, 'Đèn lều sạc điện',       'Ba mức sáng, sạc qua cổng USB.',                    20000,  300000),
(9,  5, 'Bàn xếp nhôm',           'Gấp gọn, có túi đựng.',                             35000,  600000),
(10, 5, 'Ghế xếp dã ngoại',       'Có tựa lưng và chỗ để cốc.',                        20000,  350000);

INSERT INTO product_units (id, product_id, code, status) VALUES
(1, 1, 'LEU4-01', 'available'), (2, 1, 'LEU4-02', 'available'), (3, 1, 'LEU4-03', 'maintenance'),
(4, 2, 'LEU2-01', 'available'), (5, 2, 'LEU2-02', 'available'),
(6, 3, 'LEU8-01', 'available'),
(7, 4, 'TUI-01', 'available'),  (8, 4, 'TUI-02', 'available'),  (9, 4, 'TUI-03', 'available'), (10, 4, 'TUI-04', 'available'),
(11, 5, 'DEM-01', 'available'), (12, 5, 'DEM-02', 'available'),
(13, 6, 'BEP-01', 'available'), (14, 6, 'BEP-02', 'available'),
(15, 7, 'NOI-01', 'available'), (16, 7, 'NOI-02', 'available'),
(17, 8, 'DEN-01', 'available'), (18, 8, 'DEN-02', 'available'), (19, 8, 'DEN-03', 'available'),
(20, 9, 'BAN-01', 'available'), (21, 9, 'BAN-02', 'available'),
(22, 10, 'GHE-01', 'available'), (23, 10, 'GHE-02', 'available'), (24, 10, 'GHE-03', 'available'), (25, 10, 'GHE-04', 'available');

INSERT INTO rentals (id, user_id, start_date, end_date, returned_date, status, created_at) VALUES
-- 1: hoàn tất, thuê 4 ngày và trả trễ 1 ngày (ví dụ trong kế hoạch)
(1, 2, CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 17 DAY, CURDATE() - INTERVAL 16 DAY, 'completed', NOW() - INTERVAL 22 DAY),
-- 2: hoàn tất, trả đúng hạn
(2, 3, CURDATE() - INTERVAL 10 DAY, CURDATE() - INTERVAL 9 DAY,  CURDATE() - INTERVAL 9 DAY,  'completed', NOW() - INTERVAL 12 DAY),
-- 3: đang thuê, còn hạn
(3, 2, CURDATE() - INTERVAL 1 DAY,  CURDATE() + INTERVAL 1 DAY,  NULL, 'renting',   NOW() - INTERVAL 3 DAY),
-- 4: đang thuê, đã quá hạn 2 ngày
(4, 3, CURDATE() - INTERVAL 5 DAY,  CURDATE() - INTERVAL 2 DAY,  NULL, 'renting',   NOW() - INTERVAL 7 DAY),
-- 5: đã trả tiền thuê qua VNPAY nên tự xác nhận, sắp nhận đồ. Lều 8 người chỉ có 1 chiếc nên kín lịch những ngày này
(5, 2, CURDATE() + INTERVAL 3 DAY,  CURDATE() + INTERVAL 5 DAY,  NULL, 'confirmed', NOW() - INTERVAL 1 DAY),
-- 6: chờ xác nhận
(6, 3, CURDATE() + INTERVAL 7 DAY,  CURDATE() + INTERVAL 13 DAY, NULL, 'pending',   NOW()),
-- 7: đã hủy sau khi trả qua VNPAY, admin chưa hoàn tiền
(7, 2, CURDATE() + INTERVAL 3 DAY,  CURDATE() + INTERVAL 4 DAY,  NULL, 'cancelled', NOW() - INTERVAL 2 DAY);

-- Tiền cọc = 30% giá trị món đồ
INSERT INTO rental_items (rental_id, unit_id, price_per_day, deposit)
SELECT x.rental_id, u.id, p.price_per_day, ROUND(p.item_value * 0.3)
FROM (
    SELECT 1 AS rental_id, 1 AS unit_id
    UNION ALL SELECT 2, 4  UNION ALL SELECT 2, 7
    UNION ALL SELECT 3, 1  UNION ALL SELECT 3, 13 UNION ALL SELECT 3, 17
    UNION ALL SELECT 4, 5  UNION ALL SELECT 4, 8
    UNION ALL SELECT 5, 6  UNION ALL SELECT 5, 20 UNION ALL SELECT 5, 22 UNION ALL SELECT 5, 23
    UNION ALL SELECT 6, 2  UNION ALL SELECT 6, 11
    UNION ALL SELECT 7, 9
) x
JOIN product_units u ON u.id = x.unit_id
JOIN products p ON p.id = u.product_id;

-- Giảm 10% khi thuê 3-6 ngày, 20% từ 7 ngày. Phí trễ = 150% giá thuê ngày cho mỗi ngày trễ
UPDATE rentals
SET discount_percent = CASE
    WHEN DATEDIFF(end_date, start_date) + 1 >= 7 THEN 20
    WHEN DATEDIFF(end_date, start_date) + 1 >= 3 THEN 10
    ELSE 0
END;

UPDATE rentals r
JOIN (
    SELECT rental_id, SUM(price_per_day) AS day_total, SUM(deposit) AS deposit_total
    FROM rental_items
    GROUP BY rental_id
) i ON i.rental_id = r.id
SET r.rental_total  = ROUND(i.day_total * (DATEDIFF(r.end_date, r.start_date) + 1) * (100 - r.discount_percent) / 100),
    r.deposit_total = i.deposit_total,
    r.late_fee      = ROUND(i.day_total * 1.5 * GREATEST(DATEDIFF(COALESCE(r.returned_date, r.end_date), r.end_date), 0));

UPDATE rentals SET payment_method = 'vnpay' WHERE id IN (5, 7);

-- Đơn 5: lần đầu lỗi (mã 24 = khách hủy giao dịch), lần sau thành công. Mã giao dịch là số giả.
INSERT INTO payments (rental_id, txn_ref, amount, status, vnp_response_code, vnp_transaction_no, paid_at, created_at)
SELECT r.id, x.txn_ref, r.rental_total, x.status, x.code, x.transaction_no,
       IF(x.status = 'success', r.created_at + INTERVAL x.minutes_later + 2 MINUTE, NULL),
       r.created_at + INTERVAL x.minutes_later MINUTE
FROM (
    SELECT 5 AS rental_id, 'DEMO5-1' AS txn_ref, 'failed' AS status, '24' AS code, NULL AS transaction_no, 1 AS minutes_later
    UNION ALL SELECT 5, 'DEMO5-2', 'success', '00', '90000001', 5
    UNION ALL SELECT 7, 'DEMO7-1', 'success', '00', '90000002', 1
) x
JOIN rentals r ON r.id = x.rental_id;
