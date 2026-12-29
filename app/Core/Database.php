<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

final class Database
{
    private static ?PDO $pdo = null;

    /** Dùng chung một kết nối cho cả request, cần thiết để transaction hoạt động đúng. */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $db = config('db');
            self::$pdo = new PDO(
                "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4",
                $db['user'],
                $db['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            // Để NOW() và CURDATE() trong MySQL khớp giờ Việt Nam
            self::$pdo->exec("SET time_zone = '+07:00'");
        }
        return self::$pdo;
    }
}
