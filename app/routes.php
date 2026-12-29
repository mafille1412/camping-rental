<?php
// Khai báo đường dẫn: $router->get('/duong-dan/{id}', [Controller::class, 'method']);
use App\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);
