<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$old = ['name' => '', 'email' => ''];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = trim((string)($_POST['name']  ?? ''));
    $old['email'] = trim((string)($_POST['email'] ?? ''));
    $password     = (string)($_POST['password'] ?? '');
    $password2    = (string)($_POST['password2'] ?? '');

    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Имя должно быть не короче 2 символов';
    }
    if ($old['email'] === '') {
        $errors['email'] = 'Email обязателен';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Это не похоже на email';
    }
    if ($password === '') {
        $errors['password'] = 'Введите пароль';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Пароль должен быть от 6 символов';
    }
    if ($password !== $password2) {
        $errors['password2'] = 'Пароли не совпадают';
    }

    if (!$errors) $success = true;
}
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>06 · Регистрация с валидацией</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 06</div>
        <h1 class="task__title">Регистрация: серверная валидация</h1>
        <p class="task__desc"><code class="code--inline">FILTER_VALIDATE_EMAIL</code>, длина пароля,
            совпадение подтверждения. Ошибки появляются под полями, введённое — сохраняется. БД не нужна.</p>
    </header>

    <?php if ($success): ?>
        <div class="alert alert--ok">
            <strong>Форма проверена успешно</strong>
            Имя «<?= e($old['name']) ?>», email <code class="code--inline"><?= e($old['email']) ?></code> —
            данные прошли валидацию.
        </div>
    <?php endif; ?>

    <section>
        <h2>Анкета</h2>
        <div class="panel">
            <form method="post" action="">
                <div class="field">
                    <label class="field__label" for="name">Имя</label>
                    <input class="field__input<?= isset($errors['name']) ? ' field__input--err' : '' ?>"
                           id="name" type="text" name="name" value="<?= e($old['name']) ?>" placeholder="Иван Иванов">
                    <?php if (isset($errors['name'])): ?>
                        <span class="field__err"><?= e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label class="field__label" for="email">Email</label>
                    <input class="field__input<?= isset($errors['email']) ? ' field__input--err' : '' ?>"
                           id="email" type="text" name="email" value="<?= e($old['email']) ?>" placeholder="ivan@bytain.local">
                    <?php if (isset($errors['email'])): ?>
                        <span class="field__err"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="cols">
                    <div class="field">
                        <label class="field__label" for="password">Пароль</label>
                        <input class="field__input<?= isset($errors['password']) ? ' field__input--err' : '' ?>"
                               id="password" type="password" name="password" placeholder="минимум 6 символов">
                        <?php if (isset($errors['password'])): ?>
                            <span class="field__err"><?= e($errors['password']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label class="field__label" for="password2">Подтверждение</label>
                        <input class="field__input<?= isset($errors['password2']) ? ' field__input--err' : '' ?>"
                               id="password2" type="password" name="password2" placeholder="повторите пароль">
                        <?php if (isset($errors['password2'])): ?>
                            <span class="field__err"><?= e($errors['password2']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <button class="btn" type="submit">Проверить</button>
            </form>
        </div>
    </section>

    <section>
        <h2>Что проверили</h2>
        <pre class="code">// Имя
if ($name === '' || mb_strlen($name) &lt; 2) { ... }

// Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { ... }

// Пароль
if (strlen($password) &lt; 6) { ... }

// Совпадение подтверждения
if ($password !== $password2) { ... }</pre>
        <div class="alert alert--info">
            Все проверки — на сервере. HTML-атрибут <code class="code--inline">required</code> и
            <code class="code--inline">type="email"</code> в реальном проекте остаются как подсказка
            пользователю, но <strong>никогда не заменяют серверную проверку</strong>.
        </div>
    </section>
</div>
</body>
</html>
