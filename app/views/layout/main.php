<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Фотогалерея') ?> — Фотогалерея</title>
    <link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head>
<body>
<header class="top">
    <div class="wrap top-in">
        <a class="logo" href="<?= url() ?>">Фотогалерея</a>
        <nav class="nav">
            <a href="<?= url() ?>">Галерея</a>
            <a href="<?= url('upload') ?>">Загрузить</a>
            <?php if (current_user()): ?>
                <a href="<?= url('admin/users') ?>">Пользователи</a>
                <a href="<?= url('admin/comments') ?>">Комментарии</a>
            <?php endif; ?>
        </nav>
        <div class="account">
            <?php if ($u = current_user()): ?>
                <span class="who"><?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
                <form method="post" action="<?= url('logout') ?>" class="inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-ghost btn-sm">Выйти</button>
                </form>
            <?php else: ?>
                <a href="<?= url('login') ?>">Войти</a>
                <a class="btn btn-sm" href="<?= url('register') ?>">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="wrap">
    <?php foreach (flash() as [$type, $msg]): ?>
        <div class="flash <?= e($type) ?>" role="status"><?= e($msg) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>

<footer class="foot wrap">Лабораторная работа №8 · PHP, MySQL, MVC · Кириллов Данил ИВТ-3</footer>
<script src="<?= url('js/app.js') ?>"></script>
</body>
</html>
