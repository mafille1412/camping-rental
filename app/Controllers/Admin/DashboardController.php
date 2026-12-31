<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;

final class DashboardController
{
    public function index(): void
    {
        Auth::requireAdmin();
        view('admin/dashboard', ['title' => 'Quản trị']);
    }
}
