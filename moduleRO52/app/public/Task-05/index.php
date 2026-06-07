<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

/**
 * Класс User в стиле PHP 8: constructor promotion,
 * приватные поля, проверка пароля через bcrypt.
 */
final class User
{
    private string $passwordHash;

    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly string $email,
        string                 $password
    ) {
        $this->passwordHash = password_hash($password, PASSWORD_BCRYPT);
    }

    public static function register(int $id, string $name, string $email, string $password): self
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Некорректный email');
        }
        if (strlen($password) < 6) {
            throw new InvalidArgumentException('Пароль слишком короткий');
        }
        return new self($id, $name, $email, $password);
    }

    public function login(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function getProfile(): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'hash'  => substr($this->passwordHash, 0, 30) . '…',
        ];
    }
}

// Демонстрация:
$u1 = User::register(1, 'Анна Соколова', 'anna@bytain.local', 'secret123');
$u2 = User::register(2, 'Борис Карпов',  'boris@bytain.local', 'qwerty99');

$tries = [
    ['user' => $u1, 'pass' => 'secret123', 'expect' => true ],
    ['user' => $u1, 'pass' => 'wrong',     'expect' => false],
    ['user' => $u2, 'pass' => 'qwerty99',  'expect' => true ],
    ['user' => $u2, 'pass' => 'qwerty11',  'expect' => false],
];
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>05 · Класс User в стиле PHP 8</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="task">
    <a class="task__back" href="/">← К списку заданий</a>
    <header class="task__head">
        <div class="task__num">Задание № 05</div>
        <h1 class="task__title">Класс User в стиле PHP 8</h1>
        <p class="task__desc">Constructor promotion (поля прямо в сигнатуре), <code class="code--inline">readonly</code>,
            приватный <code class="code--inline">passwordHash</code>. Регистрация — статический фабричный метод,
            <code class="code--inline">login()</code> через <code class="code--inline">password_verify</code>.</p>
    </header>

    <section>
        <h2>Исходный код класса</h2>
        <pre class="code">final class User
{
    private string $passwordHash;

    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly string $email,
        string                 $password
    ) {
        $this->passwordHash = password_hash($password, PASSWORD_BCRYPT);
    }

    public static function register(int $id, string $name, string $email, string $password): self
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Некорректный email');
        }
        if (strlen($password) &lt; 6) {
            throw new InvalidArgumentException('Пароль слишком короткий');
        }
        return new self($id, $name, $email, $password);
    }

    public function login(string $password): bool
    {
        return password_verify($password, $this-&gt;passwordHash);
    }
}</pre>
    </section>

    <section>
        <h2>Два экземпляра — профили</h2>
        <div class="cols">
            <?php foreach ([$u1, $u2] as $u): $p = $u->getProfile(); ?>
                <div class="panel">
                    <h3><?= e($p['name']) ?></h3>
                    <table class="table table--compact" style="margin:0">
                        <tbody>
                            <tr><td>ID</td><td><code class="code--inline"><?= (int)$p['id'] ?></code></td></tr>
                            <tr><td>Email</td><td><code class="code--inline"><?= e($p['email']) ?></code></td></tr>
                            <tr><td>Хеш</td><td><code class="code--inline"><?= e($p['hash']) ?></code></td></tr>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <h2>Проверка login()</h2>
        <table class="table">
            <thead><tr><th>Пользователь</th><th>Пароль</th><th>Ожидание</th><th>Факт</th><th>Итог</th></tr></thead>
            <tbody>
                <?php foreach ($tries as $t):
                    $got = $t['user']->login($t['pass']);
                    $ok = $got === $t['expect'];
                ?>
                    <tr>
                        <td><?= e($t['user']->name) ?></td>
                        <td><code class="code--inline"><?= e($t['pass']) ?></code></td>
                        <td><?= $t['expect'] ? 'true' : 'false' ?></td>
                        <td><?= $got ? 'true' : 'false' ?></td>
                        <td><span class="badge <?= $ok ? 'badge--ok' : 'badge--err' ?>"><?= $ok ? 'OK' : 'FAIL' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Что использовали из PHP 8</h2>
        <ul class="list-plain">
            <li><strong>Constructor promotion</strong> — поля объявляются прямо в сигнатуре конструктора.</li>
            <li><strong><code class="code--inline">readonly</code></strong> — нельзя присвоить после конструктора.</li>
            <li><strong><code class="code--inline">float|string</code></strong> — union-типы (см. Task-03).</li>
            <li><strong><code class="code--inline">final</code> + <code class="code--inline">private</code></strong> — инкапсуляция; пароль не утечёт через дамп.</li>
        </ul>
    </section>
</div>
</body>
</html>
