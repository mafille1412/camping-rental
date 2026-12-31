<?php
$fields = [
    'name' => ['Họ tên', 'text', 'name'],
    'email' => ['Email', 'email', 'email'],
    'phone' => ['Số điện thoại', 'tel', 'tel'],
    'password' => ['Mật khẩu (ít nhất 8 ký tự)', 'password', 'new-password'],
    'password_confirm' => ['Nhập lại mật khẩu', 'password', 'new-password'],
];
?>
<section class="auth">
    <h1>Đăng ký</h1>
    <form method="post" action="<?= e(url('/dang-ky')) ?>">
        <?= csrf_field() ?>
        <?php foreach ($fields as $name => [$label, $type, $autocomplete]): ?>
            <label for="<?= e($name) ?>"><?= e($label) ?></label>
            <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>"
                   value="<?= e($old[$name] ?? '') ?>" autocomplete="<?= e($autocomplete) ?>" required
                   <?php if (isset($errors[$name])): ?>aria-invalid="true" aria-describedby="<?= e($name) ?>-error"<?php endif; ?>>
            <?php if (isset($errors[$name])): ?>
                <p class="auth__error" id="<?= e($name) ?>-error"><?= e($errors[$name]) ?></p>
            <?php endif; ?>
        <?php endforeach; ?>

        <button type="submit">Đăng ký</button>
    </form>
    <p>Đã có tài khoản? <a href="<?= e(url('/dang-nhap')) ?>">Đăng nhập</a></p>
</section>
