<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>01 · HTML-форма GET и POST</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 01</div>
        <h1 class="task__title">HTML-форма: GET и POST</h1>
        <p class="task__desc">Две одинаковые формы — одна отправляет данные методом GET (видимы в адресной
            строке), вторая POST (в теле запроса). Сравните: что увидел сервер.</p>
    </header>

    <section>
        <h2>Две формы</h2>
        <div class="cols">
            <div class="panel">
                <h3>Метод GET</h3>
                <form method="get" action="">
                    <div class="field">
                        <label class="field__label" for="g_name">Имя</label>
                        <input class="field__input" id="g_name" type="text" name="name" value="<?= e($_GET['name'] ?? '') ?>" placeholder="Иван">
                    </div>
                    <div class="field">
                        <label class="field__label" for="g_age">Возраст</label>
                        <input class="field__input" id="g_age" type="number" name="age" min="0" max="120" value="<?= e($_GET['age'] ?? '') ?>" placeholder="25">
                    </div>
                    <button class="btn" type="submit">Отправить GET</button>
                </form>
            </div>

            <div class="panel">
                <h3>Метод POST</h3>
                <form method="post" action="">
                    <div class="field">
                        <label class="field__label" for="p_name">Имя</label>
                        <input class="field__input" id="p_name" type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" placeholder="Мария">
                    </div>
                    <div class="field">
                        <label class="field__label" for="p_age">Возраст</label>
                        <input class="field__input" id="p_age" type="number" name="age" min="0" max="120" value="<?= e($_POST['age'] ?? '') ?>" placeholder="32">
                    </div>
                    <button class="btn" type="submit">Отправить POST</button>
                </form>
            </div>
        </div>
    </section>

    <?php if ($_GET || $_POST): ?>
        <section>
            <h2>Что увидел сервер</h2>
            <?php if ($_GET): ?>
                <h3>$_GET</h3>
                <pre class="code"><?= e(print_r($_GET, true)) ?></pre>
            <?php endif; ?>
            <?php if ($_POST): ?>
                <h3>$_POST</h3>
                <pre class="code"><?= e(print_r($_POST, true)) ?></pre>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section>
        <h2>Сравнение GET и POST</h2>
        <table class="table">
            <thead>
                <tr><th>Свойство</th><th>GET</th><th>POST</th></tr>
            </thead>
            <tbody>
                <tr><td>Где данные</td><td>в URL (<code class="code--inline">?name=...</code>)</td><td>в теле запроса</td></tr>
                <tr><td>Длина</td><td>ограничена (≈ 2 KB)</td><td>практически без лимита</td></tr>
                <tr><td>Кэширование</td><td>да, можно</td><td>обычно нет</td></tr>
                <tr><td>Закладки / история</td><td>сохраняется</td><td>нельзя «забукмаркать»</td></tr>
                <tr><td>Безопасность</td><td>видно всё, в т. ч. в логах</td><td>скрыто от логов URL</td></tr>
                <tr><td>Идемпотентность</td><td>да (по REST-семантике)</td><td>нет</td></tr>
                <tr><td>Когда применять</td><td>поиск, фильтры, ссылки</td><td>формы, изменяющие данные</td></tr>
            </tbody>
        </table>
    </section>
</div>
</body>
</html>
