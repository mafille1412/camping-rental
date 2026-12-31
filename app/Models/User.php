<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
    /** Không lấy password_hash, để không vô tình in ra giao diện. */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, email, phone, role FROM users WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Chỉ dùng khi đăng nhập, có kèm password_hash. */
    public static function findForLogin(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, role, password_hash FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    /** Tạo tài khoản khách hàng. Trả về id mới, hoặc null nếu email đã được dùng. */
    public static function createCustomer(string $name, string $email, string $phone, string $password): ?int
    {
        $db = Database::connection();
        $stmt = $db->prepare(
            "INSERT INTO users (name, email, phone, password_hash, role)
             VALUES (:name, :email, :phone, :hash, 'customer')"
        );
        try {
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (\PDOException $ex) {
            if (($ex->errorInfo[1] ?? null) === 1062) { // Trùng cột UNIQUE
                return null;
            }
            throw $ex;
        }
        return (int) $db->lastInsertId();
    }
}
