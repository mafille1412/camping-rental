# Camping Rental

Website cho thuê đồ cắm trại theo ngày. Bài tập nhóm môn Lập trình web, dùng PHP, HTML/CSS và MySQL.

## Chạy trên máy (XAMPP, PHP 8.1 trở lên)

1. Clone vào thư mục `htdocs`:
   ```bash
   git clone https://github.com/mafille1412/camping-rental.git C:/xampp/htdocs/camping-rental
   ```
2. Chép `config/config.example.php` thành `config/config.php`, sửa thông tin database nếu cần.
3. Bật Apache và MySQL trong XAMPP.
4. Mở <http://localhost/camping-rental/>.

Khi `database/schema.sql` có trong repo (issue N2-1), tạo database `camping_rental` trong phpMyAdmin rồi import file đó.

## Thêm một trang mới

1. Khai báo đường dẫn trong `app/routes.php`.
2. Viết controller trong `app/Controllers/`.
3. Viết giao diện trong `app/Views/`, gọi bằng `view('thu-muc/ten-file', ['title' => '...'])`.

Mọi dữ liệu in ra HTML phải qua `e()`. Mọi form POST phải có `<?= csrf_field() ?>`.

## Quy trình

- Không push thẳng vào `main`. Mỗi issue một branch: `feature/<số issue>-<tên ngắn>`.
- Pull request ghi `Closes #<số issue>` và cần một người khác approve.
- Commit bắt đầu bằng `feat:`, `fix:`, `docs:`, `style:` hoặc `refactor:`.
