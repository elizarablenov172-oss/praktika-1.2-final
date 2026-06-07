<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

$message = '';
$message_type = 'info';
$db_error = null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'enroll') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $course_id = (int)($_POST['course_id'] ?? 0);
        if ($user_id <= 0 || $course_id <= 0) throw new \RuntimeException('Выберите и пользователя, и курс');
        $stmt = db()->prepare(
            'INSERT IGNORE INTO user_courses (user_id, course_id) VALUES (:u, :c)'
        );
        $stmt->execute([':u' => $user_id, ':c' => $course_id]);
        $message = $stmt->rowCount() ? 'Запись добавлена' : 'Эта связка уже существует';
        $message_type = $stmt->rowCount() ? 'ok' : 'info';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'unenroll') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $course_id = (int)($_POST['course_id'] ?? 0);
        db()->prepare('DELETE FROM user_courses WHERE user_id=:u AND course_id=:c')
            ->execute([':u'=>$user_id, ':c'=>$course_id]);
        $message = 'Связка удалена';
        $message_type = 'ok';
    }

    $users   = db()->query('SELECT id, name FROM users ORDER BY name')->fetchAll();
    $courses = db()->query('SELECT id, title FROM courses ORDER BY id')->fetchAll();

    $sql_join = <<<SQL
SELECT u.id, u.name, u.email,
       COUNT(uc.course_id) AS courses_count,
       GROUP_CONCAT(c.title ORDER BY c.title SEPARATOR ', ') AS courses_list
  FROM users u
  LEFT JOIN user_courses uc ON uc.user_id = u.id
  LEFT JOIN courses c       ON c.id = uc.course_id
 GROUP BY u.id, u.name, u.email
 ORDER BY courses_count DESC, u.id DESC
SQL;
    $rows = db()->query($sql_join)->fetchAll();
} catch (\Throwable $e) {
    $db_error = $e->getMessage();
    $users = $courses = $rows = [];
    $sql_join = '';
}
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>11 · user_courses + JOIN</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 11</div>
        <h1 class="task__title">Связи user_courses + JOIN + GROUP_CONCAT</h1>
        <p class="task__desc">Многие-ко-многим: студент привязан к нескольким курсам. Главная фишка —
            <code class="code--inline">GROUP_CONCAT</code>: одна строка на пользователя со всеми его курсами через запятую.</p>
    </header>

    <?php if ($db_error): ?>
        <div class="alert alert--err"><?= e($db_error) ?></div>
    <?php endif; ?>
    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <section>
        <h2>Привязать студента к курсу</h2>
        <div class="panel">
            <?php if (!$users || !$courses): ?>
                <div class="alert alert--info">
                    Нужны пользователи (Task-09) и курсы (засеяны в init.sql).
                    Сейчас: <?= count($users) ?> юзеров, <?= count($courses) ?> курсов.
                </div>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="action" value="enroll">
                    <div class="cols">
                        <div class="field">
                            <label class="field__label" for="u">Пользователь</label>
                            <select class="field__select" id="u" name="user_id" required>
                                <option value="">— выбрать —</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?> (#<?= (int)$u['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label class="field__label" for="c">Курс</label>
                            <select class="field__select" id="c" name="course_id" required>
                                <option value="">— выбрать —</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button class="btn" type="submit">Записать</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($sql_join): ?>
        <section>
            <h2>Главный запрос</h2>
            <pre class="code"><?= e($sql_join) ?>;</pre>
        </section>
    <?php endif; ?>

    <section>
        <h2>Сводка: каждый юзер и его курсы</h2>
        <?php if (!$rows): ?>
            <div class="alert alert--info">Пока никто не записан.</div>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Курсов</th><th>Список (GROUP_CONCAT)</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= (int)$r['id'] ?></td>
                            <td><strong><?= e($r['name']) ?></strong></td>
                            <td><code class="code--inline"><?= e($r['email']) ?></code></td>
                            <td>
                                <span class="badge <?= (int)$r['courses_count'] > 0 ? 'badge--ok' : '' ?>">
                                    <?= (int)$r['courses_count'] ?>
                                </span>
                            </td>
                            <td><?= e($r['courses_list'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
