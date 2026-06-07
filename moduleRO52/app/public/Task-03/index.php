<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$a   = isset($_GET['a'])  ? (float)$_GET['a']  : null;
$b   = isset($_GET['b'])  ? (float)$_GET['b']  : null;
$op  = $_GET['op'] ?? '+';
$valid_ops = ['+','-','*','/'];
if (!in_array($op, $valid_ops, true)) { $op = '+'; }

function calc_if(float $a, float $b, string $op): float|string {
    if ($op === '+') return $a + $b;
    elseif ($op === '-') return $a - $b;
    elseif ($op === '*') return $a * $b;
    elseif ($op === '/') {
        if ($b == 0.0) return 'деление на ноль';
        return $a / $b;
    }
    return 'неизвестная операция';
}

function calc_switch(float $a, float $b, string $op): float|string {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/':
            if ($b == 0.0) return 'деление на ноль';
            return $a / $b;
        default:  return 'неизвестная операция';
    }
}

$result_if = ($a !== null && $b !== null) ? calc_if($a, $b, $op) : null;
$result_sw = ($a !== null && $b !== null) ? calc_switch($a, $b, $op) : null;
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>03 · Калькулятор</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 03</div>
        <h1 class="task__title">Калькулятор: if-elseif против switch</h1>
        <p class="task__desc">Один и тот же расчёт реализован двумя способами. Защита от деления на ноль
            и валидация оператора. Ниже — таблица умножения для введённого числа A.</p>
    </header>

    <section>
        <h2>Введите выражение</h2>
        <div class="panel">
            <form method="get" action="" class="cols">
                <div class="field">
                    <label class="field__label" for="a">A</label>
                    <input class="field__input" id="a" type="number" step="any" name="a" value="<?= e((string)($a ?? '')) ?>" placeholder="например, 12">
                </div>
                <div class="field">
                    <label class="field__label" for="b">B</label>
                    <input class="field__input" id="b" type="number" step="any" name="b" value="<?= e((string)($b ?? '')) ?>" placeholder="например, 4">
                </div>
                <div class="field">
                    <label class="field__label" for="op">Операция</label>
                    <select class="field__select" id="op" name="op">
                        <?php foreach ($valid_ops as $o): ?>
                            <option value="<?= e($o) ?>"<?= $o === $op ? ' selected' : '' ?>><?= e($o) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field" style="display:flex; align-items:end;">
                    <button class="btn" type="submit">Вычислить</button>
                </div>
            </form>
        </div>
    </section>

    <?php if ($result_if !== null): ?>
        <section>
            <h2>Результат</h2>
            <div class="cols">
                <div class="alert alert--ok">
                    <strong>через if-elseif</strong>
                    <?= e((string)$a) ?> <?= e($op) ?> <?= e((string)$b) ?> = <strong><?= e((string)$result_if) ?></strong>
                </div>
                <div class="alert alert--ok">
                    <strong>через switch</strong>
                    <?= e((string)$a) ?> <?= e($op) ?> <?= e((string)$b) ?> = <strong><?= e((string)$result_sw) ?></strong>
                </div>
            </div>
        </section>

        <?php if ($a !== null && $a > 0 && $a < 1000): ?>
            <section>
                <h2>Таблица умножения для A = <?= e((string)$a) ?></h2>
                <table class="table table--compact" style="max-width: 380px;">
                    <thead><tr><th>×</th><th>результат</th></tr></thead>
                    <tbody>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <tr><td><?= $i ?></td><td><?= e((string)($a * $i)) ?></td></tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <section>
        <h2>Исходный код</h2>
        <h3>через if-elseif</h3>
        <pre class="code">function calc_if(float $a, float $b, string $op): float|string {
    if ($op === '+') return $a + $b;
    elseif ($op === '-') return $a - $b;
    elseif ($op === '*') return $a * $b;
    elseif ($op === '/') {
        if ($b == 0.0) return 'деление на ноль';
        return $a / $b;
    }
    return 'неизвестная операция';
}</pre>
        <h3>через switch</h3>
        <pre class="code">function calc_switch(float $a, float $b, string $op): float|string {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/':
            if ($b == 0.0) return 'деление на ноль';
            return $a / $b;
        default:  return 'неизвестная операция';
    }
}</pre>
    </section>
</div>
</body>
</html>
