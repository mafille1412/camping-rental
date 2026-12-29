<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
</head>
<body>
    <header class="site-header">
        <a href="<?= e(url()) ?>">Camping Rental</a>
    </header>
    <main class="container">
        <?= $content ?>
    </main>
</body>
</html>
