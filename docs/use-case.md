# Use case

![Use case diagram](use-case.png)

File gốc để chỉnh sửa: [use-case.drawio](use-case.drawio), mở bằng <https://app.diagrams.net/>.

## Cách đọc sơ đồ

- **Khách hàng** là khách đã đăng nhập, làm được mọi việc của **Khách vãng lai** (mũi tên tam giác rỗng).
- `«include»`: luôn xảy ra. Đặt thuê lúc nào cũng phải kiểm tra lịch trống.
- `«extend»`: chỉ xảy ra khi có điều kiện. Thanh toán online chỉ có khi khách chọn VNPAY.
- **Admin** cũng phải đăng nhập trước. Sơ đồ không vẽ đường này để dễ nhìn.

## UC1: Đặt thuê

| Mục | Nội dung |
| --- | --- |
| Actor | Khách hàng, VNPAY |
| Điều kiện trước | Đã đăng nhập, giỏ thuê có ít nhất một món |
| Kết quả | Đơn được tạo và món đồ được giữ |

**Luồng chính**

1. Khách mở giỏ thuê, kiểm tra ngày nhận và ngày trả.
2. Hệ thống hiển thị tiền thuê, giảm giá và tiền cọc.
3. Khách chọn cách trả tiền thuê và bấm đặt đơn.
4. Hệ thống kiểm tra lại lịch trống, tạo đơn và giữ món đồ.
5. Nếu chọn VNPAY, khách thanh toán. Thành công thì đơn chuyển sang "Đã xác nhận".
6. Nếu trả khi nhận đồ, đơn ở trạng thái "Chờ xác nhận", hệ thống giữ đồ 24 giờ.

**Ngoại lệ**

- 4a. Một món vừa được người khác thuê: hệ thống báo rõ món nào và không tạo đơn.
- 5a. Thanh toán lỗi: khách thử lại trong 15 phút, quá hạn thì hệ thống nhả lịch.
- 6a. Admin không xác nhận trong 24 giờ: đơn hết hiệu lực, hệ thống nhả lịch.

## UC2: Nhận trả đồ

| Mục | Nội dung |
| --- | --- |
| Actor | Admin |
| Điều kiện trước | Đơn ở trạng thái "Đang thuê" |
| Kết quả | Đơn "Hoàn tất", món đồ cho thuê lại được sau 1 ngày đệm |

**Luồng chính**

1. Admin mở đơn và nhập ngày trả thực tế.
2. Hệ thống tính phí trễ: mỗi ngày trễ bằng 150% giá thuê ngày.
3. Admin kiểm tra đồ, nhập phí hư hỏng và ghi chú nếu có.
4. Hệ thống tính tiền hoàn = tiền cọc − phí trễ − phí hư hỏng.
5. Admin hoàn tiền cho khách và xác nhận, đơn chuyển sang "Hoàn tất".

**Ngoại lệ**

- 3a. Đồ hỏng, không cho thuê tiếp được: admin chuyển món đồ sang "Bảo trì".
- 4a. Tổng phí lớn hơn tiền cọc: hệ thống hiển thị số tiền khách phải trả thêm.

## UC3: Hủy đơn

| Mục | Nội dung |
| --- | --- |
| Actor | Khách hàng |
| Điều kiện trước | Đơn "Chờ xác nhận" hoặc "Đã xác nhận", chưa tới ngày nhận |
| Kết quả | Đơn "Đã hủy", hệ thống nhả lịch |

**Luồng chính**

1. Khách mở chi tiết đơn và bấm hủy.
2. Hệ thống hỏi xác nhận.
3. Khách đồng ý, hệ thống chuyển đơn sang "Đã hủy" và nhả lịch.
4. Nếu khách đã trả online, đơn vào danh sách cần hoàn tiền của admin (đề xuất hoàn 100% tiền thuê).

**Ngoại lệ**

- 1a. Đã tới ngày nhận: hệ thống không cho hủy, hướng dẫn khách liên hệ cửa hàng.
- 2a. Khách không đồng ý: đơn giữ nguyên.
