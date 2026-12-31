<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
    <?php foreach ($css ?? [] as $file): ?>
        <link rel="stylesheet" href="<?= e(url("assets/css/{$file}")) ?>">
    <?php endforeach; ?>
</head>
<body>
    <header class="site-header">
        <a href="<?= e(url()) ?>">CAMPORA</a>
        <nav class="site-nav" aria-label="Tài khoản">
            <?php if ($currentUser = App\Core\Auth::user()): ?>
                <span>Chào, <?= e($currentUser['name']) ?></span>
                <?php if (App\Core\Auth::isAdmin()): ?>
                    <a href="<?= e(url('/admin')) ?>">Quản trị</a>
                <?php endif; ?>
                <form method="post" action="<?= e(url('/dang-xuat')) ?>">
                    <?= csrf_field() ?>
                    <button class="link-button" type="submit">Đăng xuất</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('/dang-nhap')) ?>">Đăng nhập</a>
                <a href="<?= e(url('/dang-ky')) ?>">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?php if ($message = pull_flash()): ?>
            <p class="flash" role="status"><?= e($message) ?></p>
        <?php endif; ?>
        <?= $content ?>
    </main>
</body>
</html>
