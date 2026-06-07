<?php
declare(strict_types=1);

namespace Medika;

function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Цена из копеек → "3 800 ₽". */
function price(int $kopecks): string
{
    $rub = intdiv($kopecks, 100);
    return number_format($rub, 0, ',', ' ') . ' ₽';
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash(?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['_flash'] = $msg;
        return null;
    }
    $f = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return $f;
}

function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (Database::select('SELECT key, value FROM settings') as $r) {
            $cache[$r['key']] = $r['value'];
        }
    }
    return $cache[$key] ?? $default;
}

function view(string $name, array $data = []): string
{
    $file = __DIR__ . '/../views/' . $name . '.php';
    if (!is_file($file)) {
        throw new \RuntimeException("View не найден: $name");
    }
    extract($data, EXTR_SKIP);
    ob_start();
    require $file;
    return (string)ob_get_clean();
}

function render(string $name, array $data = [], string $layout = 'layout'): void
{
    $content = view($name, $data);
    $data['content'] = $content;
    echo view($layout, $data);
}

function json(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function input(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function activeNav(string $current, string $route): string
{
    return $current === $route ? ' class="active"' : '';
}
