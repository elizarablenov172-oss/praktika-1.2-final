<?php
declare(strict_types=1);
require_once __DIR__ . '/_db.php';

$tasks = [
    [
        'num' => '01', 'href' => 'Task-01/',
        'title' => 'HTML-форма: GET и POST',
        'desc'  => 'Две формы и таблица сравнения. Демонстрация $_GET и $_POST, print_r результата.',
        'tags'  => [['html','HTML'], ['form','FORM'], ['easy','EASY']],
    ],
    [
        'num' => '02', 'href' => 'Task-02/',
        'title' => 'Hello PHP — а как ASP?',
        'desc'  => 'PHP-страница с echo и date(), рядом — ASP Classic для сравнения. Таблица различий.',
        'tags'  => [['php','PHP'], ['html','HTML'], ['easy','EASY']],
    ],
    [
        'num' => '03', 'href' => 'Task-03/',
        'title' => 'Калькулятор: if-elseif vs switch',
        'desc'  => 'Две реализации одного и того же. Деление на ноль, валидация. Цикл for — таблица умножения.',
        'tags'  => [['php','PHP'], ['easy','EASY']],
    ],
    [
        'num' => '04', 'href' => 'Task-04/',
        'title' => 'Массив студентов: usort, filter, search',
        'desc'  => 'Восемь студентов. Сортировка по баллу, фильтр по группе, поиск через str_contains.',
        'tags'  => [['php','PHP'], ['medium','MEDIUM']],
    ],
    [
        'num' => '05', 'href' => 'Task-05/',
        'title' => 'Класс User в стиле PHP 8',
        'desc'  => 'Constructor promotion, приватные поля, методы register / login / getProfile. Два экземпляра.',
        'tags'  => [['php','PHP'], ['ооп','ООП'], ['medium','MEDIUM']],
    ],
    [
        'num' => '06', 'href' => 'Task-06/',
        'title' => 'Регистрация: валидация на сервере',
        'desc'  => 'FILTER_VALIDATE_EMAIL, длина пароля. Ошибки под полями, введённое не теряется.',
        'tags'  => [['form','FORM'], ['php','PHP'], ['medium','MEDIUM']],
    ],
    [
        'num' => '07', 'href' => 'Task-07/',
        'title' => 'users.txt + $_SESSION',
        'desc'  => 'Файл «имя|email|bcrypt». Регистрация append-ом, вход через password_verify, шапка с именем.',
        'tags'  => [['sess','SESS'], ['php','PHP'], ['medium','MEDIUM']],
    ],
    [
        'num' => '08', 'href' => 'Task-08/',
        'title' => 'Cookies, IP и история входов',
        'desc'  => '«Запомнить меня», счётчик визитов, чёрный список IP, лог входов в history.txt.',
        'tags'  => [['cookie','COOKIE'], ['sess','SESS'], ['hard','HARD']],
    ],
    [
        'num' => '09', 'href' => 'Task-09/',
        'title' => 'PDO + MySQL: добавление users',
        'desc'  => 'Подключение через PDO, форма регистрации, обработка дубликата email. Показ SQL.',
        'tags'  => [['pdo','PDO'], ['mysql','MYSQL'], ['medium','MEDIUM']],
    ],
    [
        'num' => '10', 'href' => 'Task-10/',
        'title' => 'CRUD + поиск через LIKE',
        'desc'  => 'SELECT, поиск по name/email, UPDATE через форму, DELETE с JS-подтверждением.',
        'tags'  => [['pdo','PDO'], ['mysql','MYSQL'], ['medium','MEDIUM']],
    ],
    [
        'num' => '11', 'href' => 'Task-11/',
        'title' => 'user_courses: JOIN и GROUP_CONCAT',
        'desc'  => 'Привязка студента к курсу. Таблица «пользователь → все курсы через запятую, count».',
        'tags'  => [['join','JOIN'], ['mysql','MYSQL'], ['hard','HARD']],
    ],
    [
        'num' => '12', 'href' => 'Task-12/',
        'title' => 'Мои курсы: регистрация в БД',
        'desc'  => 'Регистрация в users, запись/отмена курса, COUNT студентов на курсе через LEFT JOIN.',
        'tags'  => [['pdo','PDO'], ['mysql','MYSQL'], ['hard','HARD']],
    ],
    [
        'num' => '13', 'href' => 'Task-13/',
        'title' => 'Учебная система: home / login / profile / admin',
        'desc'  => 'Полное мини-приложение через ?p=. Профиль, кабинет курсов, админка с CRUD и поиском.',
        'tags'  => [['admin','ADMIN'], ['ооп','ООП'], ['hard','HARD']],
    ],
    [
        'num' => '14', 'href' => 'Task-14/',
        'title' => 'Отчёт по тестированию + нагрузка',
        'desc'  => '16 функциональных проверок, count БД, нагрузочный тест на 10 юзеров с замером времени.',
        'tags'  => [['qa','QA'], ['hard','HARD']],
    ],
];

$dbStatus = '— нет соединения';
$dbStatusClass = 'badge--err';
try {
    $row = db()->query('SELECT COUNT(*) c FROM courses')->fetch();
    $dbStatus = 'БД активна · курсов: ' . (int)$row['c'];
    $dbStatusClass = 'badge--ok';
} catch (\Throwable $e) { /* nothing */ }
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Колледж «Байтайн» · РО 5.2 — Учебная практика</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="landing">
<div class="landing__wrap">

    <header class="landing__head">
        <div>
            <div class="landing__meta" style="text-align:left; margin-bottom: var(--s-2);">
                <strong>РО 5.2 · Учебная практика</strong>
                Разработка back-end веб-ресурсов
            </div>
            <h1>Колледж «Байтайн»</h1>
            <p class="subtitle">Четырнадцать практических заданий и финальная учебная система —
                чистый PHP, MySQL через PDO, без фреймворков. Каждое задание — отдельная страница
                с кодом, демонстрацией и комментариями.</p>
        </div>
        <div class="landing__meta">
            <strong>14 заданий</strong>
            PHP 8.2 · MySQL 8<br>
            Apache + Docker<br>
            <span class="badge <?= e($dbStatusClass) ?>" style="margin-top:8px;"><?= e($dbStatus) ?></span>
        </div>
    </header>

    <section class="grid">
        <?php foreach ($tasks as $t): ?>
            <a class="card" href="<?= e($t['href']) ?>">
                <div class="card__num">Задание № <?= e($t['num']) ?></div>
                <h3><?= e($t['title']) ?></h3>
                <p><?= e($t['desc']) ?></p>
                <div class="card__tags">
                    <?php foreach ($t['tags'] as $tag): ?>
                        <span class="card__tag card__tag--<?= e($tag[0]) ?>"><?= e($tag[1]) ?></span>
                    <?php endforeach; ?>
                </div>
                <span class="card__arrow">→</span>
            </a>
        <?php endforeach; ?>
    </section>

    <footer class="landing__foot">
        <span><strong>Колледж «Байтайн»</strong> · 2026 учебный год · РО 5.2</span>
        <span>
            <a href="http://localhost:8293" target="_blank" rel="noopener">phpMyAdmin</a>
            &nbsp;·&nbsp;
            <a href="Task-14/">Отчёт по тестированию</a>
        </span>
    </footer>
</div>
</body>
</html>
