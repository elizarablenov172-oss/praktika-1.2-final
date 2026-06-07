<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$students = [
    ['name' => 'Анна Соколова',    'group' => 'ПР-21', 'score' => 92],
    ['name' => 'Борис Карпов',     'group' => 'ПР-22', 'score' => 78],
    ['name' => 'Вера Иванова',     'group' => 'ПР-21', 'score' => 65],
    ['name' => 'Григорий Петров',  'group' => 'ИТ-21', 'score' => 84],
    ['name' => 'Дарья Орлова',     'group' => 'ИТ-21', 'score' => 95],
    ['name' => 'Елена Жукова',     'group' => 'ПР-22', 'score' => 58],
    ['name' => 'Жанна Кузнецова',  'group' => 'ИТ-22', 'score' => 71],
    ['name' => 'Захар Лебедев',    'group' => 'ИТ-22', 'score' => 88],
];

$q     = trim((string)($_GET['q']     ?? ''));
$group = trim((string)($_GET['group'] ?? ''));
$sort  = (string)($_GET['sort']  ?? 'score_desc');
$valid_sorts = ['score_desc','score_asc','name_asc','group_asc'];
if (!in_array($sort, $valid_sorts, true)) $sort = 'score_desc';

$groups = array_values(array_unique(array_column($students, 'group')));
sort($groups);

// Фильтр по группе
$filtered = array_values(array_filter($students, fn($s) => $group === '' || $s['group'] === $group));

// Поиск
if ($q !== '') {
    $needle = mb_strtolower($q);
    $filtered = array_values(array_filter($filtered, function ($s) use ($needle) {
        return str_contains(mb_strtolower($s['name']), $needle)
            || str_contains(mb_strtolower($s['group']), $needle);
    }));
}

// Сортировка через usort
usort($filtered, function ($x, $y) use ($sort) {
    return match ($sort) {
        'score_desc' => $y['score']           <=> $x['score'],
        'score_asc'  => $x['score']           <=> $y['score'],
        'name_asc'   => strcmp($x['name'],     $y['name']),
        'group_asc'  => strcmp($x['group'],    $y['group']),
        default      => 0,
    };
});

$avg = empty($filtered) ? 0 : round(array_sum(array_column($filtered, 'score')) / count($filtered), 1);
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>04 · Массив студентов</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 04</div>
        <h1 class="task__title">Массив студентов: сортировка, фильтр, поиск</h1>
        <p class="task__desc">Восемь студентов хранятся в массиве. На лету фильтруем по группе,
            ищем по подстроке через <code class="code--inline">str_contains</code>, сортируем через
            <code class="code--inline">usort</code>. Все параметры — через GET.</p>
    </header>

    <section>
        <h2>Параметры</h2>
        <div class="panel">
            <form method="get" action="">
                <div class="cols">
                    <div class="field">
                        <label class="field__label" for="q">Поиск</label>
                        <input class="field__input" id="q" type="text" name="q" value="<?= e($q) ?>" placeholder="имя или группа…">
                    </div>
                    <div class="field">
                        <label class="field__label" for="group">Группа</label>
                        <select class="field__select" id="group" name="group">
                            <option value="">— все —</option>
                            <?php foreach ($groups as $g): ?>
                                <option value="<?= e($g) ?>"<?= $g === $group ? ' selected' : '' ?>><?= e($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="cols">
                    <div class="field">
                        <label class="field__label" for="sort">Сортировка</label>
                        <select class="field__select" id="sort" name="sort">
                            <option value="score_desc"<?= $sort==='score_desc'?' selected':'' ?>>Балл ↓</option>
                            <option value="score_asc"<?=  $sort==='score_asc' ?' selected':'' ?>>Балл ↑</option>
                            <option value="name_asc"<?=   $sort==='name_asc'  ?' selected':'' ?>>Имя А–Я</option>
                            <option value="group_asc"<?=  $sort==='group_asc' ?' selected':'' ?>>Группа А–Я</option>
                        </select>
                    </div>
                    <div class="field" style="display:flex; align-items:end; gap: var(--s-2);">
                        <button class="btn" type="submit">Применить</button>
                        <a class="btn btn--ghost" href="?">Сброс</a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section>
        <h2>Результаты <small>(<?= count($filtered) ?> из <?= count($students) ?>, средний балл: <?= e((string)$avg) ?>)</small></h2>
        <?php if (!$filtered): ?>
            <div class="alert alert--info">Ничего не найдено. Сбросьте фильтры.</div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr><th>#</th><th>Имя</th><th>Группа</th><th>Балл</th><th>Оценка</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($filtered as $i => $s):
                        $cls = $s['score'] >= 85 ? 'badge--ok' : ($s['score'] >= 60 ? 'badge--warn' : 'badge--err');
                        $lab = $s['score'] >= 85 ? 'отлично' : ($s['score'] >= 60 ? 'удовл.' : 'низкий');
                    ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($s['name']) ?></td>
                            <td><span class="badge"><?= e($s['group']) ?></span></td>
                            <td><strong><?= (int)$s['score'] ?></strong></td>
                            <td><span class="badge <?= e($cls) ?>"><?= e($lab) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Применённые функции</h2>
        <pre class="code">// фильтр по группе
$filtered = array_filter($students, fn($s) => $group === '' || $s['group'] === $group);

// поиск через str_contains
$filtered = array_filter($filtered, function ($s) use ($needle) {
    return str_contains(mb_strtolower($s['name']), $needle)
        || str_contains(mb_strtolower($s['group']), $needle);
});

// сортировка
usort($filtered, fn($x, $y) =&gt; $y['score'] &lt;=&gt; $x['score']);</pre>
    </section>
</div>
</body>
</html>
