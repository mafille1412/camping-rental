<?php
// Khai báo đường dẫn: $router->get('/duong-dan/{id}', [Controller::class, 'method']);
use App\Controllers\Admin\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/dang-ky', [AuthController::class, 'showRegister']);
$router->post('/dang-ky', [AuthController::class, 'register']);
$router->get('/dang-nhap', [AuthController::class, 'showLogin']);
$router->post('/dang-nhap', [AuthController::class, 'login']);
$router->post('/dang-xuat', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);
