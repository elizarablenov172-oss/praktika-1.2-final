<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$message = '';
$message_type = 'info';
$last_sql = '';
$old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $old['name']  = trim((string)($_POST['name']  ?? ''));
    $old['email'] = trim((string)($_POST['email'] ?? ''));
    $password     = (string)($_POST['password'] ?? '');

    if ($old['name'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $message = 'Имя, email и пароль (≥ 6) обязательны';
        $message_type = 'err';
    } else {
        $sql = 'INSERT INTO users (name, email, password_hash) VALUES (:n, :e, :h)';
        $last_sql = $sql;
        try {
            $stmt = db()->prepare($sql);
            $stmt->execute([
                ':n' => $old['name'],
                ':e' => $old['email'],
                ':h' => password_hash($password, PASSWORD_BCRYPT),
            ]);
            $message = 'Пользователь добавлен, id=' . (int)db()->lastInsertId();
            $message_type = 'ok';
            $old = ['name' => '', 'email' => ''];
        } catch (\PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) {
                $message = 'Email уже существует (UNIQUE-нарушение)';
            } else {
                $message = 'Ошибка БД: ' . $e->getMessage();
            }
            $message_type = 'err';
        }
    }
}

$users = [];
$db_error = null;
try {
    $users = db()->query('SELECT id, name, email, is_admin, created_at FROM users ORDER BY id DESC')->fetchAll();
} catch (\Throwable $e) { $db_error = $e->getMessage(); }
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>09 · PDO + MySQL</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 09</div>
        <h1 class="task__title">PDO + MySQL: добавление пользователей</h1>
        <p class="task__desc">Подключение через PDO, prepared statements, обработка уникального индекса
            (ошибка <code class="code--inline">1062</code>). SQL-запрос показан под формой.</p>
    </header>

    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($db_error): ?>
        <div class="alert alert--err"><strong>БД недоступна</strong><?= e($db_error) ?></div>
    <?php endif; ?>

    <section>
        <h2>Добавление пользователя</h2>
        <div class="panel">
            <form method="post">
                <input type="hidden" name="action" value="add">
                <div class="cols">
                    <div class="field"><label class="field__label" for="n">Имя</label>
                        <input class="field__input" id="n" type="text" name="name" value="<?= e($old['name']) ?>" required></div>
                    <div class="field"><label class="field__label" for="em">Email</label>
                        <input class="field__input" id="em" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                </div>
                <div class="field"><label class="field__label" for="pw">Пароль (≥ 6)</label>
                    <input class="field__input" id="pw" type="password" name="password" required minlength="6"></div>
                <button class="btn" type="submit">Добавить в БД</button>
            </form>
        </div>
        <?php if ($last_sql): ?>
            <h3>Выполненный SQL</h3>
            <pre class="code"><?= e($last_sql) ?></pre>
            <p class="muted" style="font-size: 13px;">
                Параметры передаются отдельно — через <code class="code--inline">PDOStatement::execute([...])</code>.
                Это защита от SQL-инъекций.
            </p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Все пользователи (<?= count($users) ?>)</h2>
        <?php if (!$users): ?>
            <div class="alert alert--info">Таблица пуста. Добавьте первого пользователя выше.</div>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Создан</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong><?= (int)$u['id'] ?></strong></td>
                            <td><?= e($u['name']) ?></td>
                            <td><code class="code--inline"><?= e($u['email']) ?></code></td>
                            <td>
                                <span class="badge <?= $u['is_admin'] ? 'badge--warn' : '' ?>">
                                    <?= $u['is_admin'] ? 'admin' : 'client' ?>
                                </span>
                            </td>
                            <td><small><?= e($u['created_at']) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Подключение к БД</h2>
        <pre class="code">$dsn = "mysql:host=db;port=3306;dbname=bytain_school;charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            =&gt; PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE =&gt; PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   =&gt; false,
]);</pre>
    </section>
</div>
</body>
</html>
