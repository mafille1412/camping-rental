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

### Tạo database

1. Mở <http://localhost/phpmyadmin>, tạo database `camping_rental` với collation `utf8mb4_unicode_ci`.
2. Import `database/schema.sql`, sau đó import `database/seed.sql`.

Tài khoản mẫu (mật khẩu `demo1234`): `admin@example.com`, `khach1@example.com`, `khach2@example.com`. Phải đổi mật khẩu admin khi đưa lên hosting.

Muốn làm lại từ đầu thì xóa database, tạo lại rồi import hai file trên.

## Thêm một trang mới

1. Khai báo đường dẫn trong `app/routes.php`.
2. Viết controller trong `app/Controllers/`.
3. Viết giao diện trong `app/Views/`, gọi bằng `view('thu-muc/ten-file', ['title' => '...'])`.

Mọi dữ liệu in ra HTML phải qua `e()`. Mọi form POST phải có `<?= csrf_field() ?>`.

## Đăng nhập và phân quyền

Gọi ở dòng đầu của action:

- `$user = Auth::requireLogin();` cho trang cần đăng nhập. `$user['id']` là khách hiện tại.
- `Auth::requireAdmin();` cho mọi action của trang admin, kể cả action POST.

Hiện thông báo ở trang kế tiếp bằng `flash('...')`, đọc ô trong form bằng `post('ten_o')`.

## Quy trình

- Không push thẳng vào `main`. Mỗi issue một branch: `feature/<số issue>-<tên ngắn>`.
- Pull request ghi `Closes #<số issue>` và cần một người khác approve.
- Commit bắt đầu bằng `feat:`, `fix:`, `docs:`, `style:` hoặc `refactor:`.
