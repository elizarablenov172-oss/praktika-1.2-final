<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>02 · Hello PHP — а как ASP?</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 02</div>
        <h1 class="task__title">Hello PHP, и как это выглядит на ASP</h1>
        <p class="task__desc">Простейший скрипт «Привет, мир» средствами PHP. Рядом — эквивалент
            на ASP Classic для сравнения. PHP исполняется по-настоящему, ASP — только текстом.</p>
    </header>

    <section>
        <h2>PHP — живой результат</h2>
        <div class="panel">
            <?php
            $now = date('d.m.Y H:i:s');
            $day = ['воскресенье','понедельник','вторник','среда','четверг','пятница','суббота'][(int)date('w')];
            ?>
            <p style="font-size: 22px; margin-bottom: var(--s-2);">
                Привет, мир! Сегодня <strong><?= e($day) ?>, <?= e($now) ?></strong>.
            </p>
            <p class="muted" style="margin:0">
                PHP-версия: <code class="code--inline"><?= e(PHP_VERSION) ?></code>,
                сервер: <code class="code--inline"><?= e($_SERVER['SERVER_SOFTWARE'] ?? '?') ?></code>
            </p>
        </div>

        <h3>Исходный код</h3>
        <pre class="code">&lt;?php
echo 'Привет, мир! Сегодня '
   . ['воскресенье','понедельник','вторник',
      'среда','четверг','пятница','суббота'][(int)date('w')]
   . ', ' . date('d.m.Y H:i:s');
?&gt;</pre>
    </section>

    <section>
        <h2>То же самое на ASP Classic</h2>
        <p class="muted">ASP здесь работать не будет (Apache + PHP), приводим только для сравнения синтаксиса:</p>
        <pre class="code">&lt;%@ Language="VBScript" %&gt;
&lt;%
    Dim days, todayIdx
    days = Array("воскресенье","понедельник","вторник", _
                 "среда","четверг","пятница","суббота")
    todayIdx = Weekday(Now) - 1
    Response.Write "Привет, мир! Сегодня " &amp; days(todayIdx) _
                 &amp; ", " &amp; FormatDateTime(Now, vbGeneralDate)
%&gt;</pre>
    </section>

    <section>
        <h2>В чём различия</h2>
        <table class="table">
            <thead><tr><th>Критерий</th><th>PHP</th><th>ASP Classic</th></tr></thead>
            <tbody>
                <tr><td>Теги</td><td><code class="code--inline">&lt;?php ... ?&gt;</code></td><td><code class="code--inline">&lt;% ... %&gt;</code></td></tr>
                <tr><td>Язык</td><td>C-подобный, динамическая типизация</td><td>VBScript / JScript</td></tr>
                <tr><td>Сервер</td><td>Apache / Nginx + PHP-FPM</td><td>IIS на Windows</td></tr>
                <tr><td>Платформа</td><td>любая ОС</td><td>только Windows</td></tr>
                <tr><td>Объявление переменных</td><td>без объявления, <code class="code--inline">$name</code></td><td>через <code class="code--inline">Dim name</code></td></tr>
                <tr><td>Вывод</td><td><code class="code--inline">echo</code></td><td><code class="code--inline">Response.Write</code></td></tr>
                <tr><td>Конкатенация строк</td><td><code class="code--inline">.</code></td><td><code class="code--inline">&amp;</code></td></tr>
                <tr><td>Актуальность в 2026</td><td>живой язык, PHP 8.x</td><td>устарел, ASP.NET его заменил</td></tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Вывод</h2>
        <div class="alert alert--info">
            ASP Classic был популярен в конце 1990-х. Microsoft давно перевела ставку на ASP.NET / C#.
            Для современных серверных проектов на Windows используют ASP.NET Core, на Linux — PHP, Node.js,
            Python, Go. Знать ASP Classic полезно при поддержке унаследованных систем.
        </div>
    </section>
</div>
</body>
</html>
