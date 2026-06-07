<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$message = '';
$message_type = 'info';
$action = $_POST['action'] ?? '';

try {
    if ($action === 'update') {
        $id    = (int)($_POST['id'] ?? 0);
        $name  = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        if ($id <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Имя и email обязательны');
        }
        $stmt = db()->prepare('UPDATE users SET name = :n, email = :e WHERE id = :id');
        $stmt->execute([':n' => $name, ':e' => $email, ':id' => $id]);
        $message = "Пользователь #{$id} обновлён";
        $message_type = 'ok';
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) throw new \RuntimeException('id?');
        db()->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $id]);
        $message = "Пользователь #{$id} удалён";
        $message_type = 'ok';
    }
} catch (\Throwable $e) {
    $message = $e->getMessage();
    $message_type = 'err';
}

$q = trim((string)($_GET['q'] ?? ''));
$edit_id = (int)($_GET['edit'] ?? 0);

$users = [];
$last_sql = '';
$edit_row = null;
$db_error = null;
try {
    if ($q !== '') {
        $last_sql = 'SELECT id, name, email FROM users WHERE name LIKE :q OR email LIKE :q ORDER BY id DESC';
        $stmt = db()->prepare($last_sql);
        $stmt->execute([':q' => "%{$q}%"]);
        $users = $stmt->fetchAll();
    } else {
        $last_sql = 'SELECT id, name, email FROM users ORDER BY id DESC LIMIT 100';
        $users = db()->query($last_sql)->fetchAll();
    }
    if ($edit_id) {
        $stmt = db()->prepare('SELECT id, name, email FROM users WHERE id = :id');
        $stmt->execute([':id' => $edit_id]);
        $edit_row = $stmt->fetch() ?: null;
    }
} catch (\Throwable $e) { $db_error = $e->getMessage(); }
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>10 · CRUD + LIKE</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 10</div>
        <h1 class="task__title">CRUD пользователей и поиск через LIKE</h1>
        <p class="task__desc">SELECT, поиск по name и email, форма редактирования (UPDATE),
            удаление с JS-подтверждением (DELETE).</p>
    </header>

    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($db_error): ?>
        <div class="alert alert--err"><?= e($db_error) ?></div>
    <?php endif; ?>

    <section>
        <h2>Поиск</h2>
        <div class="panel">
            <form method="get" action="">
                <div class="cols">
                    <div class="field">
                        <label class="field__label" for="q">Имя или email (подстрока)</label>
                        <input class="field__input" id="q" type="text" name="q" value="<?= e($q) ?>" placeholder="anna, @bytain.local">
                    </div>
                    <div class="field" style="display:flex; align-items:end; gap: var(--s-2);">
                        <button class="btn" type="submit">Найти</button>
                        <a class="btn btn--ghost" href="?">Сброс</a>
                    </div>
                </div>
            </form>
        </div>
        <h3>Запрос</h3>
        <pre class="code"><?= e($last_sql) ?></pre>
    </section>

    <?php if ($edit_row): ?>
        <section>
            <h2>Редактирование #<?= (int)$edit_row['id'] ?></h2>
            <div class="panel">
                <form method="post" action="">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$edit_row['id'] ?>">
                    <div class="cols">
                        <div class="field"><label class="field__label" for="en">Имя</label>
                            <input class="field__input" id="en" type="text" name="name" value="<?= e($edit_row['name']) ?>" required></div>
                        <div class="field"><label class="field__label" for="ee">Email</label>
                            <input class="field__input" id="ee" type="email" name="email" value="<?= e($edit_row['email']) ?>" required></div>
                    </div>
                    <div class="btn-group">
                        <button class="btn" type="submit">Сохранить</button>
                        <a class="btn btn--ghost" href="?<?= e(http_build_query(['q' => $q])) ?>">Отмена</a>
                    </div>
                </form>
            </div>
        </section>
    <?php endif; ?>

    <section>
        <h2>Результаты (<?= count($users) ?>)</h2>
        <?php if (!$users): ?>
            <div class="alert alert--info">Ничего не найдено.</div>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong><?= (int)$u['id'] ?></strong></td>
                            <td><?= e($u['name']) ?></td>
                            <td><code class="code--inline"><?= e($u['email']) ?></code></td>
                            <td class="btn-group">
                                <a class="btn btn--ghost btn--sm" href="?<?= e(http_build_query(['edit' => (int)$u['id'], 'q' => $q])) ?>">Изменить</a>
                                <form method="post" style="margin:0" onsubmit="return confirm('Удалить пользователя <?= e(addslashes($u['name'])) ?>?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                    <button class="btn btn--danger btn--sm" type="submit">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
