<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

session_start();

const HISTORY_FILE  = __DIR__ . '/../data/history-08.txt';
const IP_BLACKLIST  = ['10.0.0.66', '192.168.1.13'];

if (!is_dir(dirname(HISTORY_FILE))) @mkdir(dirname(HISTORY_FILE), 0777, true);
if (!is_file(HISTORY_FILE)) @file_put_contents(HISTORY_FILE, '');

$client_ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$blocked   = in_array($client_ip, IP_BLACKLIST, true);

if ($blocked) {
    http_response_code(403);
    echo '<!doctype html><meta charset=utf-8><title>403</title>';
    echo '<link rel=stylesheet href=/style.css>';
    echo '<div class="task"><div class="alert alert--err"><strong>403 — IP в чёрном списке</strong>'
       . 'Ваш IP <code class="code--inline">' . e($client_ip) . '</code> отклонён.</div></div>';
    exit;
}

// Счётчик визитов
$_SESSION['visits_08'] = ($_SESSION['visits_08'] ?? 0) + 1;

// «Запомнить меня» — псевдо-логин для демонстрации cookie
$action = $_POST['action'] ?? '';
$remember_cookie = $_COOKIE['remember_08'] ?? null;

$message = '';
$message_type = 'info';

if ($action === 'remember_me') {
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name !== '') {
        $token = bin2hex(random_bytes(16));
        setcookie('remember_08', $name . ':' . $token, [
            'expires'  => time() + 7 * 86400,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        // Лог
        file_put_contents(HISTORY_FILE,
            date('Y-m-d H:i:s') . ' | ' . $client_ip . ' | ' . $name . " | вход\n",
            FILE_APPEND | LOCK_EX);
        $message = 'Cookie «remember_08» установлена на 7 дней. Имя: ' . $name;
        $message_type = 'ok';
        $remember_cookie = $name . ':' . $token;
    }
} elseif ($action === 'forget') {
    setcookie('remember_08', '', [
        'expires' => time() - 3600,
        'path'    => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE['remember_08']);
    $remember_cookie = null;
    $message = 'Cookie «remember_08» удалена';
    $message_type = 'ok';
}

// История — последние 5
$lines = file(HISTORY_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$history = array_slice(array_reverse($lines), 0, 5);

$remembered_name = null;
if ($remember_cookie && str_contains($remember_cookie, ':')) {
    [$remembered_name] = explode(':', $remember_cookie, 2);
}
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>08 · Cookies, IP и история</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 08</div>
        <h1 class="task__title">Cookies, IP и история входов</h1>
        <p class="task__desc">Четыре механики на одной странице: «Запомнить меня» через httponly-cookie на 7 дней,
            счётчик визитов в сессии, чёрный список IP, лог в <code class="code--inline">history.txt</code>.</p>
    </header>

    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <section>
        <h2>1. Запомнить меня (cookie)</h2>
        <div class="panel">
            <?php if ($remembered_name): ?>
                <div class="alert alert--ok" style="margin-bottom: var(--s-3);">
                    <strong>Здравствуй, <?= e($remembered_name) ?>!</strong>
                    Cookie <code class="code--inline">remember_08</code> найдена в браузере.
                </div>
                <form method="post" style="margin:0">
                    <input type="hidden" name="action" value="forget">
                    <button class="btn btn--danger" type="submit">Забыть меня</button>
                </form>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="action" value="remember_me">
                    <div class="field">
                        <label class="field__label" for="rn">Имя</label>
                        <input class="field__input" id="rn" type="text" name="name" required placeholder="Анна">
                    </div>
                    <button class="btn" type="submit">Запомнить на 7 дней</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <h2>2. Счётчик визитов (сессия)</h2>
        <div class="panel">
            <p style="font-size: 22px; margin: 0;">
                Это посещение №&nbsp;<strong><?= (int)$_SESSION['visits_08'] ?></strong> в этой сессии.
            </p>
            <p class="muted" style="margin: var(--s-2) 0 0; font-family: var(--font-mono); font-size: 13px;">
                Session ID: <?= e(session_id()) ?>
            </p>
        </div>
    </section>

    <section>
        <h2>3. IP-фильтр</h2>
        <table class="table table--compact">
            <tbody>
                <tr><td>Ваш IP</td><td><code class="code--inline"><?= e($client_ip) ?></code></td></tr>
                <tr><td>В чёрном списке</td><td>
                    <span class="badge badge--ok">нет</span>
                </td></tr>
                <tr><td>Чёрный список</td><td><code class="code--inline"><?= e(implode(', ', IP_BLACKLIST)) ?></code></td></tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>4. История последних 5 входов</h2>
        <?php if (!$history): ?>
            <div class="alert alert--info">История пуста. Нажмите «Запомнить меня» — добавится запись.</div>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>Время</th><th>IP</th><th>Имя</th><th>Действие</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $line):
                        $parts = array_map('trim', explode('|', $line, 4));
                        if (count($parts) < 4) continue;
                    ?>
                        <tr>
                            <td><code class="code--inline"><?= e($parts[0]) ?></code></td>
                            <td><code class="code--inline"><?= e($parts[1]) ?></code></td>
                            <td><?= e($parts[2]) ?></td>
                            <td><span class="badge"><?= e($parts[3]) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Что важно про cookies</h2>
        <ul class="list-plain">
            <li><strong>httponly</strong> — JavaScript не сможет прочитать через <code class="code--inline">document.cookie</code>.</li>
            <li><strong>samesite=Lax</strong> — защита от CSRF при переходах с других сайтов.</li>
            <li><strong>expires</strong> — UNIX-время; <code class="code--inline">time() + 7*86400</code> = неделя.</li>
            <li><strong>secure</strong> — на HTTPS. В нашей dev-среде HTTPS нет.</li>
        </ul>
    </section>
</div>
</body>
</html>
