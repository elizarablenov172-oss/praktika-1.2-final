<?php
declare(strict_types=1);
require_once __DIR__ . '/_bootstrap.php';

$page = $_GET['p'] ?? 'home';
$valid = ['home','login','register','profile','admin','logout'];
if (!in_array($page, $valid, true)) $page = 'home';

ob_start();

switch ($page) {

    // ============ HOME ============
    case 'home':
        $u = current_user();
        $courses = db()->query(<<<SQL
            SELECT c.id, c.title, c.description,
                   COUNT(uc.user_id) AS students_count
              FROM courses c
              LEFT JOIN user_courses uc ON uc.course_id = c.id
             GROUP BY c.id, c.title, c.description
             ORDER BY c.id
SQL)->fetchAll();

        $my_ids = [];
        if ($u) {
            $stmt = db()->prepare('SELECT course_id FROM user_courses WHERE user_id = :u');
            $stmt->execute([':u' => $u['id']]);
            $my_ids = array_map('intval', array_column($stmt->fetchAll(), 'course_id'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $u) {
            $action = $_POST['action'] ?? '';
            $cid = (int)($_POST['course_id'] ?? 0);
            if ($action === 'enroll') {
                db()->prepare('INSERT IGNORE INTO user_courses (user_id, course_id) VALUES (:u, :c)')
                    ->execute([':u' => $u['id'], ':c' => $cid]);
                flash('Вы записались на курс', 'ok');
            } elseif ($action === 'unenroll') {
                db()->prepare('DELETE FROM user_courses WHERE user_id=:u AND course_id=:c')
                    ->execute([':u' => $u['id'], ':c' => $cid]);
                flash('Запись отменена', 'ok');
            }
            redirect('?p=home');
        }
        ?>
        <h2>Каталог курсов</h2>
        <?php if (!$u): ?>
            <div class="alert alert--info">Чтобы записаться на курс, <a href="?p=login">войдите</a>
                или <a href="?p=register">зарегистрируйтесь</a>.</div>
        <?php endif; ?>

        <?php foreach ($courses as $c): $cid = (int)$c['id']; $in = in_array($cid, $my_ids, true); ?>
            <div class="panel">
                <div style="display:flex; justify-content: space-between; gap: var(--s-4); align-items: start;">
                    <div>
                        <h3 style="margin: 0 0 6px;"><?= e($c['title']) ?></h3>
                        <p style="margin: 0; color: var(--text-muted);"><?= e($c['description']) ?></p>
                        <p style="margin: var(--s-2) 0 0;" class="muted">Студентов: <strong><?= (int)$c['students_count'] ?></strong></p>
                    </div>
                    <?php if ($u): ?>
                        <form method="post" style="margin:0">
                            <input type="hidden" name="action" value="<?= $in ? 'unenroll' : 'enroll' ?>">
                            <input type="hidden" name="course_id" value="<?= $cid ?>">
                            <button class="btn <?= $in ? 'btn--danger' : '' ?>" type="submit">
                                <?= $in ? 'Отписаться' : 'Записаться' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php
        break;

    // ============ LOGIN ============
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string)($_POST['email'] ?? ''));
            $pass  = (string)($_POST['password'] ?? '');
            if (attempt_login($email, $pass)) {
                flash('Здравствуй, ' . current_user()['name'], 'ok');
                redirect(is_admin() ? '?p=admin' : '?p=home');
            } else {
                flash('Неверный email или пароль', 'err');
            }
        }
        ?>
        <h2>Вход</h2>
        <div class="panel">
            <form method="post" action="?p=login">
                <div class="field"><label class="field__label" for="le">Email</label>
                    <input class="field__input" id="le" name="email" type="email" required autofocus></div>
                <div class="field"><label class="field__label" for="lp">Пароль</label>
                    <input class="field__input" id="lp" name="password" type="password" required></div>
                <button class="btn" type="submit">Войти</button>
            </form>
        </div>
        <div class="alert alert--info" style="margin-top: var(--s-4);">
            <strong>Демо-учётка администратора</strong>
            <code class="code--inline">admin@bytain.local</code> / <code class="code--inline">admin123</code>
        </div>
        <?php
        break;

    // ============ REGISTER ============
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim((string)($_POST['name']  ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $pass  = (string)($_POST['password'] ?? '');
            if (attempt_register($name, $email, $pass)) {
                flash('Регистрация прошла', 'ok');
                redirect('?p=home');
            }
        }
        ?>
        <h2>Регистрация</h2>
        <div class="panel">
            <form method="post" action="?p=register">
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
        <?php
        break;

    // ============ PROFILE ============
    case 'profile':
        require_login();
        $u = current_user();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim((string)($_POST['name']  ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $np    = (string)($_POST['new_password'] ?? '');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash('Имя и корректный email обязательны', 'err');
            } else {
                try {
                    if ($np !== '') {
                        if (strlen($np) < 6) throw new \RuntimeException('Новый пароль должен быть от 6 символов');
                        db()->prepare('UPDATE users SET name=:n, email=:e, password_hash=:h WHERE id=:id')
                            ->execute([':n'=>$name, ':e'=>$email,
                                ':h'=>password_hash($np, PASSWORD_BCRYPT), ':id'=>$u['id']]);
                    } else {
                        db()->prepare('UPDATE users SET name=:n, email=:e WHERE id=:id')
                            ->execute([':n'=>$name, ':e'=>$email, ':id'=>$u['id']]);
                    }
                    $_SESSION['user_13']['name']  = $name;
                    $_SESSION['user_13']['email'] = $email;
                    flash('Профиль обновлён' . ($np !== '' ? ' (включая пароль)' : ''), 'ok');
                    redirect('?p=profile');
                } catch (\PDOException $e) {
                    flash((int)$e->errorInfo[1] === 1062 ? 'Email уже занят' : $e->getMessage(), 'err');
                } catch (\Throwable $e) {
                    flash($e->getMessage(), 'err');
                }
            }
        }

        $stmt = db()->prepare(
            'SELECT c.title FROM courses c
               JOIN user_courses uc ON uc.course_id = c.id
              WHERE uc.user_id = :u
              ORDER BY uc.enrolled_at DESC'
        );
        $stmt->execute([':u' => $u['id']]);
        $my_courses = $stmt->fetchAll();
        ?>
        <h2>Мой профиль</h2>
        <div class="panel">
            <form method="post" action="?p=profile">
                <div class="cols">
                    <div class="field"><label class="field__label" for="pn">Имя</label>
                        <input class="field__input" id="pn" name="name" type="text" value="<?= e($u['name']) ?>" required></div>
                    <div class="field"><label class="field__label" for="pe">Email</label>
                        <input class="field__input" id="pe" name="email" type="email" value="<?= e($u['email']) ?>" required></div>
                </div>
                <div class="field"><label class="field__label" for="np">Новый пароль <small style="text-transform:none">(если хотите сменить)</small></label>
                    <input class="field__input" id="np" name="new_password" type="password" minlength="6" placeholder="оставьте пустым, чтобы не менять"></div>
                <button class="btn" type="submit">Сохранить</button>
            </form>
        </div>

        <h2 style="margin-top: var(--s-6);">Мои курсы (<?= count($my_courses) ?>)</h2>
        <?php if (!$my_courses): ?>
            <div class="alert alert--info">Вы пока не записаны ни на один курс. <a href="?p=home">Каталог</a></div>
        <?php else: ?>
            <ul class="list-plain">
                <?php foreach ($my_courses as $c): ?>
                    <li><strong><?= e($c['title']) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php
        break;

    // ============ ADMIN ============
    case 'admin':
        require_admin();
        $action = $_POST['action'] ?? '';

        try {
            if ($action === 'course_create') {
                $title = trim((string)($_POST['title'] ?? ''));
                $desc  = trim((string)($_POST['description'] ?? ''));
                if ($title === '') throw new \RuntimeException('Название обязательно');
                db()->prepare('INSERT INTO courses (title, description) VALUES (:t, :d)')
                    ->execute([':t'=>$title, ':d'=>$desc]);
                flash('Курс создан', 'ok'); redirect('?p=admin');
            } elseif ($action === 'course_update') {
                $id = (int)$_POST['id'];
                $title = trim((string)($_POST['title'] ?? ''));
                $desc  = trim((string)($_POST['description'] ?? ''));
                db()->prepare('UPDATE courses SET title=:t, description=:d WHERE id=:id')
                    ->execute([':t'=>$title, ':d'=>$desc, ':id'=>$id]);
                flash('Курс обновлён', 'ok'); redirect('?p=admin');
            } elseif ($action === 'course_delete') {
                $id = (int)$_POST['id'];
                db()->prepare('DELETE FROM courses WHERE id=:id')->execute([':id'=>$id]);
                flash('Курс удалён (вместе с связями)', 'ok'); redirect('?p=admin');
            }
        } catch (\Throwable $e) { flash($e->getMessage(), 'err'); redirect('?p=admin'); }

        $q = trim((string)($_GET['q'] ?? ''));
        $edit = (int)($_GET['edit'] ?? 0);

        $courses = db()->query(
            'SELECT c.id, c.title, c.description,
                    (SELECT COUNT(*) FROM user_courses uc WHERE uc.course_id = c.id) AS students_count
               FROM courses c ORDER BY c.id'
        )->fetchAll();

        $edit_row = null;
        if ($edit) {
            $stmt = db()->prepare('SELECT * FROM courses WHERE id=:id');
            $stmt->execute([':id'=>$edit]);
            $edit_row = $stmt->fetch() ?: null;
        }

        // Поиск по users + courses
        $search_rows = [];
        if ($q !== '') {
            $sql = <<<SQL
                SELECT 'user' AS kind, u.id, u.name AS title, u.email AS extra
                  FROM users u WHERE u.name LIKE :q OR u.email LIKE :q
                UNION ALL
                SELECT 'course' AS kind, c.id, c.title, LEFT(c.description, 100) AS extra
                  FROM courses c WHERE c.title LIKE :q OR c.description LIKE :q
                 ORDER BY kind, id
SQL;
            $stmt = db()->prepare($sql);
            $stmt->execute([':q' => "%{$q}%"]);
            $search_rows = $stmt->fetchAll();
        }

        // Сводка через GROUP_CONCAT
        $sql_summary = <<<SQL
            SELECT u.id, u.name, u.email,
                   COUNT(uc.course_id) AS cnt,
                   GROUP_CONCAT(c.title ORDER BY c.title SEPARATOR ', ') AS courses_list
              FROM users u
              LEFT JOIN user_courses uc ON uc.user_id = u.id
              LEFT JOIN courses c       ON c.id = uc.course_id
             GROUP BY u.id, u.name, u.email
             ORDER BY cnt DESC, u.id
SQL;
        $summary = db()->query($sql_summary)->fetchAll();
        ?>
        <h2>Админка</h2>

        <section>
            <h3>Поиск (users + courses через LIKE)</h3>
            <div class="panel">
                <form method="get" action="">
                    <input type="hidden" name="p" value="admin">
                    <div class="cols">
                        <div class="field">
                            <label class="field__label" for="aq">Запрос</label>
                            <input class="field__input" id="aq" name="q" value="<?= e($q) ?>" type="text" placeholder="например: anna, PHP, @bytain">
                        </div>
                        <div class="field" style="display:flex; align-items:end; gap: var(--s-2);">
                            <button class="btn" type="submit">Искать</button>
                            <a class="btn btn--ghost" href="?p=admin">Сброс</a>
                        </div>
                    </div>
                </form>
                <?php if ($q !== ''): ?>
                    <?php if (!$search_rows): ?>
                        <div class="alert alert--info" style="margin: var(--s-3) 0 0;">Ничего не найдено.</div>
                    <?php else: ?>
                        <table class="table" style="margin-top: var(--s-3);">
                            <thead><tr><th>Тип</th><th>ID</th><th>Название</th><th>Дополнительно</th></tr></thead>
                            <tbody>
                                <?php foreach ($search_rows as $r): ?>
                                    <tr>
                                        <td><span class="badge <?= $r['kind']==='user' ? '' : 'badge--ok' ?>"><?= e($r['kind']) ?></span></td>
                                        <td><?= (int)$r['id'] ?></td>
                                        <td><strong><?= e($r['title']) ?></strong></td>
                                        <td><?= e((string)$r['extra']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>

        <section style="margin-top: var(--s-6);">
            <h3>Курсы — CRUD</h3>
            <div class="cols">
                <div class="panel">
                    <h3 style="margin:0 0 var(--s-3); font-size:16px;">
                        <?= $edit_row ? 'Редактировать #' . (int)$edit_row['id'] : 'Новый курс' ?>
                    </h3>
                    <form method="post" action="?p=admin">
                        <input type="hidden" name="action" value="<?= $edit_row ? 'course_update' : 'course_create' ?>">
                        <?php if ($edit_row): ?>
                            <input type="hidden" name="id" value="<?= (int)$edit_row['id'] ?>">
                        <?php endif; ?>
                        <div class="field"><label class="field__label" for="ct">Название</label>
                            <input class="field__input" id="ct" name="title" type="text" value="<?= e($edit_row['title'] ?? '') ?>" required></div>
                        <div class="field"><label class="field__label" for="cd">Описание</label>
                            <textarea class="field__input" id="cd" name="description" rows="4"><?= e($edit_row['description'] ?? '') ?></textarea></div>
                        <div class="btn-group">
                            <button class="btn" type="submit"><?= $edit_row ? 'Сохранить' : 'Создать' ?></button>
                            <?php if ($edit_row): ?>
                                <a class="btn btn--ghost" href="?p=admin">Отмена</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="panel">
                    <h3 style="margin:0 0 var(--s-3); font-size:16px;">Все курсы (<?= count($courses) ?>)</h3>
                    <table class="table table--compact">
                        <thead><tr><th>#</th><th>Название</th><th>Студентов</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($courses as $c): ?>
                            <tr>
                                <td><?= (int)$c['id'] ?></td>
                                <td><?= e($c['title']) ?></td>
                                <td><span class="badge <?= (int)$c['students_count'] > 0 ? 'badge--ok' : '' ?>"><?= (int)$c['students_count'] ?></span></td>
                                <td class="btn-group">
                                    <a class="btn btn--ghost btn--sm" href="?p=admin&edit=<?= (int)$c['id'] ?>">изм.</a>
                                    <form method="post" style="margin:0" onsubmit="return confirm('Удалить курс «<?= e(addslashes($c['title'])) ?>»?\nВсе связи также удалятся.');">
                                        <input type="hidden" name="action" value="course_delete">
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                        <button class="btn btn--danger btn--sm" type="submit">удал.</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section style="margin-top: var(--s-6);">
            <h3>Сводка: каждый пользователь и его курсы (JOIN + GROUP_CONCAT)</h3>
            <table class="table">
                <thead><tr><th>#</th><th>Имя</th><th>Email</th><th>Кол-во</th><th>Курсы</th></tr></thead>
                <tbody>
                <?php foreach ($summary as $s): ?>
                    <tr>
                        <td><?= (int)$s['id'] ?></td>
                        <td><strong><?= e($s['name']) ?></strong></td>
                        <td><code class="code--inline"><?= e($s['email']) ?></code></td>
                        <td><span class="badge <?= (int)$s['cnt'] > 0 ? 'badge--ok' : '' ?>"><?= (int)$s['cnt'] ?></span></td>
                        <td><?= e($s['courses_list'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <?php
        break;

    // ============ LOGOUT ============
    case 'logout':
        do_logout();
        flash('Вы вышли', 'ok');
        redirect('?p=home');
}

$content = ob_get_clean();
require __DIR__ . '/_layout.php';
