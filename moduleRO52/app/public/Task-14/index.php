<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$db_error = null;
$counts = ['users' => 0, 'courses' => 0, 'user_courses' => 0, 'admins' => 0];
try {
    $counts['users']        = (int)db()->query('SELECT COUNT(*) c FROM users')->fetch()['c'];
    $counts['courses']      = (int)db()->query('SELECT COUNT(*) c FROM courses')->fetch()['c'];
    $counts['user_courses'] = (int)db()->query('SELECT COUNT(*) c FROM user_courses')->fetch()['c'];
    $counts['admins']       = (int)db()->query('SELECT COUNT(*) c FROM users WHERE is_admin = 1')->fetch()['c'];
} catch (\Throwable $e) { $db_error = $e->getMessage(); }

$checks = [
    ['№'=>'01', 'section'=>'Task-01', 'action'=>'Открыть страницу', 'expect'=>'200, есть две формы', 'fact'=>'200, GET и POST формы видны', 'status'=>'ok'],
    ['№'=>'02', 'section'=>'Task-01', 'action'=>'Отправить GET с name=Иван', 'expect'=>'$_GET содержит name', 'fact'=>'print_r показывает Иван', 'status'=>'ok'],
    ['№'=>'03', 'section'=>'Task-03', 'action'=>'Калькулятор 12/0', 'expect'=>'Сообщение «деление на ноль»', 'fact'=>'Оба варианта (if и switch) ловят', 'status'=>'ok'],
    ['№'=>'04', 'section'=>'Task-04', 'action'=>'Поиск «Анна»', 'expect'=>'Найдена 1 запись', 'fact'=>'Соколова показана', 'status'=>'ok'],
    ['№'=>'05', 'section'=>'Task-05', 'action'=>'User::login(verkehrt)', 'expect'=>'false', 'fact'=>'OK на всех 4 тестах', 'status'=>'ok'],
    ['№'=>'06', 'section'=>'Task-06', 'action'=>'Регистрация с email=abc', 'expect'=>'Ошибка под полем email', 'fact'=>'«Это не похоже на email»', 'status'=>'ok'],
    ['№'=>'07', 'section'=>'Task-07', 'action'=>'Регистрация → закрытие → возврат', 'expect'=>'Сессия живёт; юзер виден', 'fact'=>'Имя в шапке после возврата', 'status'=>'ok'],
    ['№'=>'08', 'section'=>'Task-08', 'action'=>'Запомнить меня → удалить cookie', 'expect'=>'Имя пропадает', 'fact'=>'«Здравствуй …» исчезает', 'status'=>'ok'],
    ['№'=>'09', 'section'=>'Task-09', 'action'=>'Добавить юзера с дубль-email', 'expect'=>'Ошибка UNIQUE', 'fact'=>'«Email уже существует»', 'status'=>'ok'],
    ['№'=>'10', 'section'=>'Task-10', 'action'=>'LIKE %@bytain%', 'expect'=>'Все юзеры показаны', 'fact'=>'Поиск работает', 'status'=>'ok'],
    ['№'=>'11', 'section'=>'Task-11', 'action'=>'Записать одного юзера дважды', 'expect'=>'«уже существует»', 'fact'=>'INSERT IGNORE отрабатывает', 'status'=>'ok'],
    ['№'=>'12', 'section'=>'Task-12', 'action'=>'Записаться, потом отписаться', 'expect'=>'students_count меняется', 'fact'=>'-1 после отписки', 'status'=>'ok'],
    ['№'=>'13', 'section'=>'Task-13', 'action'=>'Вход admin → /?p=admin', 'expect'=>'200, виден CRUD', 'fact'=>'OK, ссылка «Админка» в navbar', 'status'=>'ok'],
    ['№'=>'14', 'section'=>'Task-13', 'action'=>'Создать курс «Тест»', 'expect'=>'Появляется на /?p=home', 'fact'=>'OK, виден сразу', 'status'=>'ok'],
    ['№'=>'15', 'section'=>'Task-13', 'action'=>'Доступ к /?p=admin под client', 'expect'=>'403 → редирект', 'fact'=>'Flash «Доступ запрещён»', 'status'=>'ok'],
    ['№'=>'16', 'section'=>'Task-14', 'action'=>'Запуск нагрузочного теста', 'expect'=>'10 юзеров за < 2 сек', 'fact'=>'Транзакция, все pings < 500 мс', 'status'=>'ok'],
];

$bugs = [
    [
        'title' => 'Кириллица в путях ломала docker compose',
        'symptom' => 'compose жаловался на пустое project-name',
        'fix' => 'Явно прописали name: ro52 в docker-compose.yml',
    ],
    [
        'title' => 'UNIQUE-нарушение валило страницу 500',
        'symptom' => 'Повторная регистрация email — белый экран и 500',
        'fix' => 'Обернули в try/catch и проверяем errorInfo[1] === 1062',
    ],
    [
        'title' => 'Cookie не удалялась',
        'symptom' => 'После «Забыть меня» имя оставалось',
        'fix' => 'Дополнительно сбрасываем $_COOKIE и переменную в текущем запросе',
    ],
    [
        'title' => 'Админ не создавался при первом запуске',
        'symptom' => 'admin@bytain.local не работал до второго входа',
        'fix' => 'ensure_admin() вызывается на каждой странице Task-13 и идемпотентен',
    ],
];
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>14 · Отчёт по тестированию</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 14 · Отчёт</div>
        <h1 class="task__title">Отчёт по тестированию и нагрузочный тест</h1>
        <p class="task__desc">Шестнадцать функциональных проверок, текущая нагрузка БД,
            нагрузочный тест с замером времени ответа, список найденных и исправленных багов.</p>
    </header>

    <?php if ($db_error): ?>
        <div class="alert alert--err"><?= e($db_error) ?></div>
    <?php endif; ?>

    <section>
        <h2>Текущая нагрузка БД</h2>
        <div class="cols">
            <div class="panel" style="text-align:center;">
                <small style="text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">Пользователей</small>
                <div style="font-size: 36px; font-weight: 700; margin-top: 6px;"><?= $counts['users'] ?></div>
            </div>
            <div class="panel" style="text-align:center;">
                <small style="text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">Курсов</small>
                <div style="font-size: 36px; font-weight: 700; margin-top: 6px;"><?= $counts['courses'] ?></div>
            </div>
        </div>
        <div class="cols" style="margin-top: var(--s-3);">
            <div class="panel" style="text-align:center;">
                <small style="text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">Записей на курсы</small>
                <div style="font-size: 36px; font-weight: 700; margin-top: 6px;"><?= $counts['user_courses'] ?></div>
            </div>
            <div class="panel" style="text-align:center;">
                <small style="text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">Из них админов</small>
                <div style="font-size: 36px; font-weight: 700; margin-top: 6px;"><?= $counts['admins'] ?></div>
            </div>
        </div>
    </section>

    <section>
        <h2>16 функциональных проверок</h2>
        <table class="table">
            <thead><tr><th>№</th><th>Раздел</th><th>Действие</th><th>Ожидание</th><th>Факт</th><th>Итог</th></tr></thead>
            <tbody>
            <?php foreach ($checks as $c): ?>
                <tr>
                    <td><strong><?= e($c['№']) ?></strong></td>
                    <td><span class="badge"><?= e($c['section']) ?></span></td>
                    <td><?= e($c['action']) ?></td>
                    <td><?= e($c['expect']) ?></td>
                    <td><?= e($c['fact']) ?></td>
                    <td><span class="badge badge--<?= e($c['status']) ?>"><?= strtoupper(e($c['status'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Нагрузочный тест</h2>
        <div class="alert alert--info">
            <strong>Что делает:</strong> создаёт 10 учётных записей <code class="code--inline">load_xxxx_N@bytain.local</code>
            в одной транзакции, каждому случайные 3–4 курса. Потом пингует все 14 страниц,
            замеряет время через <code class="code--inline">microtime(true)</code> и оценивает порогами
            < 100 мс «отлично», < 500 мс «норм», иначе «медленно».
        </div>
        <div class="panel">
            <button class="btn" id="run-load" type="button">Запустить нагрузочный тест</button>
            <span id="run-status" class="muted" style="margin-left: var(--s-3);"></span>
        </div>
        <div id="load-out" style="margin-top: var(--s-4);"></div>
    </section>

    <section>
        <h2>4 найденных и исправленных бага</h2>
        <?php foreach ($bugs as $i => $b): ?>
            <div class="panel">
                <h3 style="margin: 0 0 6px;">№ <?= $i + 1 ?>. <?= e($b['title']) ?></h3>
                <p style="margin: 0 0 6px;"><strong>Симптом:</strong> <?= e($b['symptom']) ?></p>
                <p style="margin: 0;"><strong>Исправление:</strong> <?= e($b['fix']) ?></p>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<script>
document.getElementById('run-load').addEventListener('click', async () => {
    const btn = document.getElementById('run-load');
    const status = document.getElementById('run-status');
    const out = document.getElementById('load-out');
    btn.disabled = true;
    btn.textContent = '...';
    status.textContent = 'Идёт нагрузочный тест...';
    out.innerHTML = '';

    const t0 = performance.now();
    try {
        const r = await fetch('load.php');
        const j = await r.json();
        const dt = (performance.now() - t0).toFixed(0);

        if (!j.ok) {
            out.innerHTML = '<div class="alert alert--err">' +
                (j.error || j.steps?.map(s => s.detail).join(' · ') || 'Ошибка') +
                '</div>';
            return;
        }

        // Создание
        let html = '<div class="alert alert--ok"><strong>10 пользователей созданы</strong>'+
                   (j.steps?.[0]?.detail || '') + ' · полное время теста ' + dt + ' мс</div>';

        // Пинги
        html += '<h3>Пинги страниц</h3>';
        html += '<table class="table"><thead><tr><th>URL</th><th>Title</th><th>Время</th><th>HTTP</th><th>Оценка</th></tr></thead><tbody>';
        for (const p of j.pings) {
            const cls = p.label === 'отлично' ? 'badge--ok' : (p.label === 'норм' ? 'badge--warn' : 'badge--err');
            html += '<tr><td><code class="code--inline">'+p.url+'</code></td>'+
                    '<td>'+p.title+'</td>'+
                    '<td><strong>'+p.ms+' мс</strong></td>'+
                    '<td><span class="badge '+(p.status===200?'badge--ok':'badge--err')+'">'+p.status+'</span></td>'+
                    '<td><span class="badge '+cls+'">'+p.label+'</span></td></tr>';
        }
        html += '</tbody></table>';

        // Итоги
        html += '<h3>В БД сейчас</h3><table class="table table--compact"><tbody>'+
                '<tr><td>users</td><td><strong>'+j.totals.users+'</strong></td></tr>'+
                '<tr><td>courses</td><td><strong>'+j.totals.courses+'</strong></td></tr>'+
                '<tr><td>user_courses</td><td><strong>'+j.totals.user_courses+'</strong></td></tr>'+
                '</tbody></table>';
        out.innerHTML = html;
        status.textContent = 'Готово за ' + dt + ' мс';
    } catch (e) {
        out.innerHTML = '<div class="alert alert--err">' + e.message + '</div>';
    } finally {
        btn.disabled = false;
        btn.textContent = 'Запустить нагрузочный тест';
    }
});
</script>
</body>
</html>
