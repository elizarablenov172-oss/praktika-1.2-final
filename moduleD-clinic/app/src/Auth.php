<?php
declare(strict_types=1);

namespace Medika;

final class Auth
{
    public static function attempt(string $email, string $password): ?array
    {
        $email = mb_strtolower(trim($email));
        $user  = Database::selectOne(
            'SELECT id, email, password_hash, name, role FROM users WHERE email = :e',
            [':e' => $email]
        );
        if (!$user) {
            return null;
        }
        if (!password_verify($password, (string)$user['password_hash'])) {
            return null;
        }

        // Anti-fixation
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'email' => $user['email'],
            'name'  => $user['name'],
            'role'  => $user['role'],
        ];
        return $_SESSION['user'];
    }

    public static function register(string $email, string $password, string $name): array
    {
        $email = mb_strtolower(trim($email));
        $name  = trim($name);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Некорректный email.');
        }
        if (mb_strlen($password) < 6) {
            throw new \InvalidArgumentException('Пароль должен быть от 6 символов.');
        }
        if ($name === '') {
            throw new \InvalidArgumentException('Укажите имя.');
        }

        $exists = Database::selectOne('SELECT id FROM users WHERE email = :e', [':e' => $email]);
        if ($exists) {
            throw new \InvalidArgumentException('Пользователь с таким email уже зарегистрирован.');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        Database::exec(
            'INSERT INTO users (email, password_hash, name, role) VALUES (:e, :h, :n, :r)',
            [':e' => $email, ':h' => $hash, ':n' => $name, ':r' => 'client']
        );

        $user = Database::selectOne('SELECT id, email, name, role FROM users WHERE email = :e', [':e' => $email]);
        if (!$user) {
            throw new \RuntimeException('Не удалось создать пользователя.');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'email' => $user['email'],
            'name'  => $user['name'],
            'role'  => $user['role'],
        ];
        return $_SESSION['user'];
    }

    public static function logout(): void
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

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool { return self::user() !== null; }
    public static function isAdmin(): bool { return (self::user()['role'] ?? null) === 'admin'; }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login?from=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            echo '403 — Доступ запрещён';
            exit;
        }
    }
}
