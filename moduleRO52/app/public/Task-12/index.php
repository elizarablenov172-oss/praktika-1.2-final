<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

session_start();

$message = '';
$message_type = 'info';
$db_error = null;
$action = $_POST['action'] ?? '';

try {
    if ($action === 'register') {
        $name  = trim((string)($_POST['name']  ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            throw new \RuntimeException('Имя, корректный email, пароль ≥ 6');
        }
        $stmt = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (:n,:e,:h)');
        try {
            $stmt->execute([':n'=>$name, ':e'=>$email, ':h'=>password_hash($pass, PASSWORD_BCRYPT)]);
            $id = (int)db()->lastInsertId();
        } catch (\PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) throw new \RuntimeException('Этот email уже зарегистрирован');
            throw $e;
        }
        $_SESSION['user_12'] = ['id' => $id, 'name' => $name, 'email' => $email];
        $message = 'Регистрация прошла. Вы вошли как ' . $name;
        $message_type = 'ok';
    } elseif ($action === 'login') {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT id, name, email, password_hash FROM users WHERE email=:e');
        $stmt->execute([':e' => $email]);
        $u = $stmt->fetch();
        if (!$u || !password_verify($pass, $u['password_hash'])) {
            throw new \RuntimeException('Неверный email или пароль');
        }
        $_SESSION['user_12'] = ['id'=>(int)$u['id'], 'name'=>$u['name'], 'email'=>$u['email']];
        $message = 'Здравствуй, ' . $u['name'];
        $message_type = 'ok';
    } elseif ($action === 'logout') {
        unset($_SESSION['user_12']);
        $message = 'Вы вышли';
        $message_type = 'ok';
    } elseif ($action === 'enroll' && isset($_SESSION['user_12'])) {
        $cid = (int)($_POST['course_id'] ?? 0);
        db()->prepare('INSERT IGNORE INTO user_courses (user_id, course_id) VALUES (:u, :c)')
            ->execute([':u' => $_SESSION['user_12']['id'], ':c' => $cid]);
        $message = 'Записаны на курс';
        $message_type = 'ok';
    } elseif ($action === 'unenroll' && isset($_SESSION['user_12'])) {
        $cid = (int)($_POST['course_id'] ?? 0);
        db()->prepare('DELETE FROM user_courses WHERE user_id=:u AND course_id=:c')
            ->execute([':u' => $_SESSION['user_12']['id'], ':c' => $cid]);
        $message = 'Запись отменена';
        $message_type = 'ok';
    }
} catch (\Throwable $e) {
    $message = $e->getMessage();
    $message_type = 'err';
}

$user = $_SESSION['user_12'] ?? null;
$courses = [];
$my_ids = [];
try {
    $sql = <<<SQL
SELECT c.id, c.title, c.description,
       COUNT(uc.user_id) AS students_count
  FROM courses c
  LEFT JOIN user_courses uc ON uc.course_id = c.id
 GROUP BY c.id, c.title, c.description
 ORDER BY c.id
SQL;
    $courses = db()->query($sql)->fetchAll();
    if ($user) {
        $stmt = db()->prepare('SELECT course_id FROM user_courses WHERE user_id = :u');
        $stmt->execute([':u' => $user['id']]);
        $my_ids = array_map('intval', array_column($stmt->fetchAll(), 'course_id'));
    }
} catch (\Throwable $e) { $db_error = $e->getMessage(); }
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>12 · Мои курсы (БД)</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 12</div>
        <h1 class="task__title">Мои курсы: регистрация в БД + запись на курсы</h1>
        <p class="task__desc">В отличие от Task-07 (файл) — учётка хранится в БД. Студент может
            записаться/отписаться от курса. Для каждого курса видно число студентов через
            <code class="code--inline">LEFT JOIN + COUNT</code>.</p>
    </header>

    <div class="user-bar">
        <?php if ($user): ?>
            <div class="user-bar__name"><?= e($user['name']) ?><small><?= e($user['email']) ?></small></div>
            <form method="post" style="margin:0">
                <input type="hidden" name="action" value="logout">
                <button class="btn btn--ghost btn--sm" type="submit">Выйти</button>
            </form>
        <?php else: ?>
            <div class="user-bar__guest">Гость · войдите или зарегистрируйтесь ниже</div>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert--<?= e($message_type) ?>"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($db_error): ?>
        <div class="alert alert--err"><?= e($db_error) ?></div>
    <?php endif; ?>

    <?php if (!$user): ?>
        <section>
            <h2>Регистрация</h2>
            <div class="panel">
                <form method="post">
                    <input type="hidden" name="action" value="register">
                    <div class="cols">
                        <div class="field"><label class="field__label" for="rn">Имя</label>
                            <input class="field__input" id="rn" name="name" type="text" required></div>
                        <div class="field"><label class="field__label" for="re">Email</label>
                            <input class="field__input" id="re" name="email" type="email" required></div>
                    </div>
                    <div class="field"><label class="field__label" for="rp">Пароль (≥ 6)</label>
                        <input class="field__input" id="rp" name="password" type="password" required minlength="6"></div>
                    <button class="btn" type="submit">Зарегистрироваться</button>
                </form>
            </div>

            <h2 style="margin-top: var(--s-6);">Вход</h2>
            <div class="panel">
                <form method="post">
                    <input type="hidden" name="action" value="login">
                    <div class="field"><label class="field__label" for="le">Email</label>
                        <input class="field__input" id="le" name="email" type="email" required></div>
                    <div class="field"><label class="field__label" for="lp">Пароль</label>
                        <input class="field__input" id="lp" name="password" type="password" required></div>
                    <button class="btn" type="submit">Войти</button>
                </form>
            </div>
        </section>
    <?php endif; ?>

    <section>
        <h2>Каталог курсов</h2>
        <?php if (!$courses): ?>
            <div class="alert alert--info">Курсов нет.</div>
        <?php else: ?>
            <?php foreach ($courses as $c): $cid = (int)$c['id']; $i_am_in = in_array($cid, $my_ids, true); ?>
                <div class="panel">
                    <div style="display:flex; justify-content: space-between; align-items: start; gap: var(--s-4);">
                        <div>
                            <h3 style="margin: 0 0 6px;"><?= e($c['title']) ?></h3>
                            <p style="margin: 0; color: var(--text-muted);"><?= e($c['description']) ?></p>
                            <p style="margin: var(--s-2) 0 0;" class="muted">
                                Студентов: <strong><?= (int)$c['students_count'] ?></strong>
                            </p>
                        </div>
                        <?php if ($user): ?>
                            <form method="post" style="margin:0">
                                <input type="hidden" name="action" value="<?= $i_am_in ? 'unenroll' : 'enroll' ?>">
                                <input type="hidden" name="course_id" value="<?= $cid ?>">
                                <button class="btn <?= $i_am_in ? 'btn--danger' : '' ?>" type="submit">
                                    <?= $i_am_in ? 'Отписаться' : 'Записаться' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php if ($user && $my_ids): ?>
        <section>
            <h2>Мои курсы (<?= count($my_ids) ?>)</h2>
            <ul class="list-plain">
                <?php foreach ($courses as $c): if (!in_array((int)$c['id'], $my_ids, true)) continue; ?>
                    <li><strong><?= e($c['title']) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>
</body>
</html>
