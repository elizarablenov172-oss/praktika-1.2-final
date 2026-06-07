<?php
declare(strict_types=1);

require_once __DIR__ . '/../_db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Идемпотентная миграция админа: если в users нет НИ ОДНОГО админа,
 * создаём admin@bytain.local / admin123 (пароль bcrypt).
 */
function ensure_admin(): void
{
    try {
        $row = db()->query("SELECT COUNT(*) c FROM users WHERE is_admin = 1")->fetch();
        if ((int)($row['c'] ?? 0) > 0) return;
    } catch (\Throwable $e) { return; }

    try {
        db()->prepare(
            "INSERT INTO users (name, email, password_hash, is_admin) VALUES (:n, :e, :h, 1)
             ON DUPLICATE KEY UPDATE is_admin = 1, password_hash = VALUES(password_hash)"
        )->execute([
            ':n' => 'Администратор',
            ':e' => 'admin@bytain.local',
            ':h' => password_hash('admin123', PASSWORD_BCRYPT),
        ]);
    } catch (\Throwable $e) { /* nothing */ }
}
ensure_admin();

/** Текущий пользователь (массив или null). */
function current_user(): ?array
{
    return $_SESSION['user_13'] ?? null;
}

function is_admin(): bool
{
    return (bool)(current_user()['is_admin'] ?? false);
}

function require_login(): void
{
    if (!current_user()) {
        flash('Войдите, чтобы продолжить', 'err');
        redirect('?p=login');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        flash('Доступ запрещён: нужна роль admin', 'err');
        redirect('?p=home');
    }
}

function flash(?string $message = null, string $type = 'info'): ?array
{
    if ($message !== null) {
        $_SESSION['flash_13'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash_13'] ?? null;
    unset($_SESSION['flash_13']);
    return $f;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, name, email, password_hash, is_admin FROM users WHERE email = :e');
    $stmt->execute([':e' => $email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify($password, $u['password_hash'])) return false;

    // Anti-fixation
    session_regenerate_id(true);

    $_SESSION['user_13'] = [
        'id'       => (int)$u['id'],
        'name'     => $u['name'],
        'email'    => $u['email'],
        'is_admin' => (int)$u['is_admin'] === 1,
    ];
    return true;
}

function attempt_register(string $name, string $email, string $password): bool
{
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('Имя, корректный email и пароль ≥ 6 — обязательны', 'err');
        return false;
    }
    try {
        db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (:n, :e, :h)')
            ->execute([
                ':n' => $name, ':e' => $email,
                ':h' => password_hash($password, PASSWORD_BCRYPT),
            ]);
    } catch (\PDOException $e) {
        flash((int)$e->errorInfo[1] === 1062 ? 'Этот email уже зарегистрирован' : $e->getMessage(), 'err');
        return false;
    }

    $id = (int)db()->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['user_13'] = ['id'=>$id, 'name'=>$name, 'email'=>$email, 'is_admin'=>false];
    return true;
}

function do_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start();
    session_regenerate_id(true);
}
