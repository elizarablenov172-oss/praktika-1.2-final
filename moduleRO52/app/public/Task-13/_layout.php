<?php
/** @var string $content */
/** @var string $page  */
$u = current_user();
$f = flash();
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>13 · Колледж «Байтайн» — учебная система</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>

    <header class="task__head">
        <div class="task__num">Задание № 13 · Учебная система</div>
        <h1 class="task__title">Колледж «Байтайн»</h1>
        <p class="task__desc">Мини-приложение с маршрутизацией через <code class="code--inline">?p=</code>.
            Регистрация, профиль, кабинет курсов, админка с CRUD.</p>
    </header>

    <div class="user-bar">
        <?php if ($u): ?>
            <div class="user-bar__name">
                <?= e($u['name']) ?>
                <small><?= e($u['email']) ?><?= $u['is_admin'] ? ' · admin' : '' ?></small>
            </div>
            <nav>
                <a href="?p=home"   class="<?= $page==='home'   ?'active':'' ?>">Главная</a>
                <a href="?p=profile" class="<?= $page==='profile'?'active':'' ?>">Профиль</a>
                <?php if ($u['is_admin']): ?>
                    <a href="?p=admin" class="<?= $page==='admin' ?'active':'' ?>">Админка</a>
                <?php endif; ?>
                <a href="?p=logout">Выход</a>
            </nav>
        <?php else: ?>
            <div class="user-bar__guest">Гость</div>
            <nav>
                <a href="?p=home"     class="<?= $page==='home'     ?'active':'' ?>">Главная</a>
                <a href="?p=login"    class="<?= $page==='login'    ?'active':'' ?>">Вход</a>
                <a href="?p=register" class="<?= $page==='register' ?'active':'' ?>">Регистрация</a>
            </nav>
        <?php endif; ?>
    </div>

    <?php if ($f): ?>
        <div class="alert alert--<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endif; ?>

    <?= $content ?>
</div>
</body>
</html>
