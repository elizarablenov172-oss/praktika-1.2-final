<?php
declare(strict_types=1);

namespace Medika;

final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        $t = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf" value="' . $t . '">';
    }

    public static function verify(?string $candidate): bool
    {
        $expected = $_SESSION[self::SESSION_KEY] ?? null;
        if (!is_string($expected) || !is_string($candidate)) {
            return false;
        }
        return hash_equals($expected, $candidate);
    }

    /** Жёсткая проверка с прерыванием. */
    public static function requireValid(): void
    {
        $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!self::verify(is_string($token) ? $token : null)) {
            http_response_code(419);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'CSRF token invalid. Обновите страницу.';
            exit;
        }
    }
}
