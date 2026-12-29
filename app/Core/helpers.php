<?php
declare(strict_types=1);

function config(string $key): mixed
{
    return $GLOBALS['config'][$key];
}

/** Escape dữ liệu trước khi in ra HTML để chống XSS. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = '/'): string
{
    return config('base_url') . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Hiển thị app/Views/{$name}.php bên trong layout chung. */
function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/../Views/{$name}.php";
    $content = ob_get_clean();
    require __DIR__ . '/../Views/layouts/main.php';
}

/** Đặt <?= csrf_field() ?> trong mọi form POST. */
function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Phiên làm việc đã hết hạn. Hãy tải lại trang và thử lại.');
    }
}
