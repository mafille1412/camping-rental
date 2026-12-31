<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/** Ai đang đăng nhập và được vào trang nào. */
final class Auth
{
    private static ?array $user = null;

    /** Người đang đăng nhập (id, name, email, phone, role), hoặc null nếu là khách vãng lai. */
    public static function user(): ?array
    {
        if (self::$user === null && isset($_SESSION['user_id'])) {
            // Đọc lại từ database để đổi quyền hoặc xóa tài khoản có hiệu lực ngay
            self::$user = User::find($_SESSION['user_id']);
        }
        return self::$user;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'admin';
    }

    public static function login(int $userId): void
    {
        // Đổi mã phiên để người biết mã cũ không dùng lại được (session fixation)
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user_id'] = $userId;
        self::$user = null;
    }

    public static function logout(): void
    {
        // Xóa cả giỏ thuê, vì máy có thể dùng chung
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
    }

    /** Gọi ở đầu action cần đăng nhập. Trả về người đang đăng nhập. */
    public static function requireLogin(): array
    {
        $user = self::user();
        if ($user === null) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $_SESSION['return_to'] = current_path();
            }
            flash('Bạn cần đăng nhập để tiếp tục.');
            redirect('/dang-nhap');
        }
        return $user;
    }

    /** Gọi ở đầu mọi action của trang admin. */
    public static function requireAdmin(): array
    {
        $user = self::requireLogin();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            view('errors/403', ['title' => 'Không có quyền truy cập']);
            exit;
        }
        return $user;
    }
}
