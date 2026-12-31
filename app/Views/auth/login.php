<section class="auth">
    <h1>Đăng nhập</h1>
    <?php if ($error !== null): ?>
        <p class="auth__error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/dang-nhap')) ?>">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required>

        <label for="password">Mật khẩu</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button type="submit">Đăng nhập</button>
    </form>
    <p>Chưa có tài khoản? <a href="<?= e(url('/dang-ky')) ?>">Đăng ký</a></p>
</section>
