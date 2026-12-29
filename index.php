<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $file = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$configFile = __DIR__ . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Thiếu config/config.php. Hãy chép từ config/config.example.php.');
}
$config = require $configFile;

ini_set('display_errors', $config['debug'] ? '1' : '0');
error_reporting(E_ALL);
date_default_timezone_set('Asia/Ho_Chi_Minh');

require __DIR__ . '/app/Core/helpers.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$router = new App\Core\Router();
require __DIR__ . '/app/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$base = $config['base_url'];
if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
    $path = substr($path, strlen($base));
}
$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
