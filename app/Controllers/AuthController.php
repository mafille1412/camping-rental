<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

final class AuthController
{
    public function showRegister(): void
    {
        $this->redirectIfLoggedIn();
        $this->registerForm();
    }

    public function register(): void
    {
        $this->redirectIfLoggedIn();
        $old = [
            'name' => post('name'),
            'email' => mb_strtolower(post('email')),
            'phone' => preg_replace('/[\s.-]/', '', post('phone')) ?? '',
        ];
        $password = post('password', false);
        $errors = $this->validate($old, $password, post('password_confirm', false));

        if ($errors === []) {
            $id = User::createCustomer($old['name'], $old['email'], $old['phone'], $password);
            if ($id !== null) {
                Auth::login($id);
                flash('Đăng ký thành công. Chào mừng bạn đến với CAMPORA!');
                redirect($this->pullReturnPath('/'));
            }
            $errors['email'] = 'Email này đã được đăng ký.';
        }
        http_response_code(422);
        $this->registerForm($old, $errors);
    }

    public function showLogin(): void
    {
        $this->redirectIfLoggedIn();
        $this->loginForm();
    }

    public function login(): void
    {
        $this->redirectIfLoggedIn();
        $email = mb_strtolower(post('email'));
        $user = User::findForLogin($email);

        if ($user === null || !password_verify(post('password', false), $user['password_hash'])) {
            http_response_code(422);
            // Không nói rõ sai email hay sai mật khẩu, để không lộ email nào đã đăng ký
            $this->loginForm($email, 'Email hoặc mật khẩu không đúng.');
            return;
        }
        Auth::login($user['id']);
        redirect($this->pullReturnPath($user['role'] === 'admin' ? '/admin' : '/'));
    }

    public function logout(): void
    {
        Auth::logout();
        flash('Bạn đã đăng xuất.');
        redirect('/');
    }

    private function validate(array $input, string $password, string $confirm): array
    {
        $errors = [];
        if ($input['name'] === '' || mb_strlen($input['name']) > 100) {
            $errors['name'] = 'Nhập họ tên, tối đa 100 ký tự.';
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL) || strlen($input['email']) > 150) {
            $errors['email'] = 'Email không hợp lệ.';
        }
        if (!preg_match('/^0\d{9}$/D', $input['phone'])) {
            $errors['phone'] = 'Số điện thoại gồm 10 số và bắt đầu bằng 0.';
        }
        // password_hash() với bcrypt chỉ dùng 72 byte đầu
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Mật khẩu cần từ 8 đến 72 ký tự.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại không khớp.';
        }
        return $errors;
    }

    private function registerForm(array $old = [], array $errors = []): void
    {
        view('auth/register', [
            'title' => 'Đăng ký', 'css' => ['auth.css'], 'old' => $old, 'errors' => $errors,
        ]);
    }

    private function loginForm(string $email = '', ?string $error = null): void
    {
        view('auth/login', [
            'title' => 'Đăng nhập', 'css' => ['auth.css'], 'email' => $email, 'error' => $error,
        ]);
    }

    private function redirectIfLoggedIn(): void
    {
        if (Auth::user() !== null) {
            redirect('/');
        }
    }

    /** Trang khách định vào trước khi bị yêu cầu đăng nhập. */
    private function pullReturnPath(string $default): string
    {
        $path = $_SESSION['return_to'] ?? $default;
        unset($_SESSION['return_to']);
        return $path;
    }
}
