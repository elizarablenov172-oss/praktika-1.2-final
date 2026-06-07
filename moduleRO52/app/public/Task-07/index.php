<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

session_start();

const USERS_FILE = __DIR__ . '/../data/users-07.txt';
if (!is_dir(dirname(USERS_FILE))) @mkdir(dirname(USERS_FILE), 0777, true);
if (!is_file(USERS_FILE)) @file_put_contents(USERS_FILE, '');

function load_users(): array {
    $rows = [];
    foreach (file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $parts = explode('|', $line, 3);
        if (count($parts) === 3) $rows[] = ['name' => $parts[0], 'email' => $parts[1], 'hash' => $parts[2]];
    }
    return $rows;
}
function find_user(string $email): ?array {
    foreach (load_users() as $u) if (strcasecmp($u['email'], $email) === 0) return $u;
    return null;
}
function append_user(string $name, string $email, string $hash): void {
    file_put_contents(USERS_FILE, "{$name}|{$email}|{$hash}\n", FILE_APPEND | LOCK_EX);
}

$action = $_POST['action'] ?? '';
$message = '';
$message_type = 'info';

if ($action === 'register') {
    $name  = trim((string)($_POST['name']  ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $message = 'Проверь поля: имя ≥ 2 символа, корректный email, пароль ≥ 6';
        $message_type = 'err';
    } elseif (find_user($email)) {
        $message = 'Этот email уже зарегистрирован';
        $message_type = 'err';
    } else {
        append_user($name, $email, password_hash($pass, PASSWORD_BCRYPT));
        $_SESSION['user_07'] = ['name' => $name, 'email' => $email];
        $message = 'Регистрация прошла. Вы вошли как ' . $name;
        $message_type = 'ok';
    }
} elseif ($action === 'login') {
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');
    $u = find_user($email);
    if ($u && password_verify($pass, $u['hash'])) {
        $_SESSION['user_07'] = ['name' => $u['name'], 'email' => $u['email']];
        $message = 'Здравствуй, ' . $u['name'];
        $message_type = 'ok';
    } else {
        $message = 'Неверный email или пароль';
        $message_type = 'err';
    }
} elseif ($action === 'logout') {
    unset($_SESSION['user_07']);
    $message = 'Вы вышли из системы';
    $message_type = 'ok';
}

$user = $_SESSION['user_07'] ?? null;
$total_users = count(load_users());
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>07 · users.txt + сессии</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 07</div>
        <h1 class="task__title">users.txt и $_SESSION</h1>
        <p class="task__desc">Регистрация дописывает строку <code class="code--inline">имя|email|bcrypt-хеш</code>
            в файл. Вход — <code class="code--inline">password_verify</code> против файла. Состояние сессии в шапке.</p>
    </header>

    <div class="user-bar">
        <?php if ($user): ?>
            <div class="user-bar__name">
                <?= e($user['name']) ?>
                <small><?= e($user['email']) ?></small>
            </div>
            <nav>
                <form method="post" style="margin:0">
                    <input type="hidden" name="action" value="logout">
                    <button class="btn btn--ghost btn--sm" type="submit">Выйти</button>
                </form>
            </nav>
        <?php else: ?>
            <div class="user-bar__guest">Гость · войдите или зарегистрируйтесь ниже</div>
            <nav><a href="#login">Вход</a><a href="#register">Регистрация</a></nav>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if (!$user): ?>
        <section>
            <h2 id="register">Регистрация</h2>
            <div class="panel">
                <form method="post">
                    <input type="hidden" name="action" value="register">
                    <div class="cols">
                        <div class="field"><label class="field__label" for="r_name">Имя</label>
                            <input class="field__input" id="r_name" type="text" name="name" required></div>
                        <div class="field"><label class="field__label" for="r_email">Email</label>
                            <input class="field__input" id="r_email" type="email" name="email" required></div>
                    </div>
                    <div class="field"><label class="field__label" for="r_pass">Пароль (≥ 6)</label>
                        <input class="field__input" id="r_pass" type="password" name="password" required minlength="6"></div>
                    <button class="btn" type="submit">Зарегистрироваться</button>
                </form>
            </div>

            <h2 id="login" style="margin-top: var(--s-6);">Вход</h2>
            <div class="panel">
                <form method="post">
                    <input type="hidden" name="action" value="login">
                    <div class="field"><label class="field__label" for="l_email">Email</label>
                        <input class="field__input" id="l_email" type="email" name="email" required></div>
                    <div class="field"><label class="field__label" for="l_pass">Пароль</label>
                        <input class="field__input" id="l_pass" type="password" name="password" required></div>
                    <button class="btn" type="submit">Войти</button>
                </form>
            </div>
        </section>
    <?php endif; ?>

    <section>
        <h2>Состояние</h2>
        <table class="table table--compact">
            <tbody>
                <tr><td>Файл</td><td><code class="code--inline"><?= e(USERS_FILE) ?></code></td></tr>
                <tr><td>Всего записей</td><td><strong><?= $total_users ?></strong></td></tr>
                <tr><td>Сессия</td><td><code class="code--inline"><?= e(session_id()) ?></code></td></tr>
                <tr><td>$_SESSION['user_07']</td><td><code class="code--inline"><?= e($user ? json_encode($user, JSON_UNESCAPED_UNICODE) : 'null') ?></code></td></tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Формат файла</h2>
        <pre class="code">Анна|anna@bytain.local|$2y$10$Yk... (bcrypt-хеш)
Борис|boris@bytain.local|$2y$10$Rq...</pre>
        <div class="alert alert--info">
            <strong>Почему bcrypt</strong>
            Никогда не храним пароли в открытом виде. <code class="code--inline">password_hash($pass, PASSWORD_BCRYPT)</code>
            добавляет случайную «соль» и считает медленный хеш. Сравниваем через <code class="code--inline">password_verify</code>.
        </div>
    </section>
</div>
</body>
</html>
