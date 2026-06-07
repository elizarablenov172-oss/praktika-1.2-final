<?php
use Medika\Csrf;
use function Medika\e;
$old = $old ?? [];
$error = $error ?? null;
$from = $from ?? '/';
?>
<section class="page">
    <div class="wrap narrow">
        <div class="auth-card">
            <h1>Вход</h1>
            <?php if ($error): ?><div class="errors"><?= e($error) ?></div><?php endif; ?>
            <form method="post" action="/login" class="auth-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="from" value="<?= e($from) ?>">
                <label>
                    <span>Email</span>
                    <input type="email" name="email" required autofocus value="<?= e($old['email'] ?? '') ?>">
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="password" required minlength="6">
                </label>
                <button type="submit" class="btn btn-primary btn-big">Войти</button>
            </form>
            <div class="auth-foot">
                Нет аккаунта? <a href="/register">Зарегистрироваться</a>
            </div>
            <details class="demo-creds">
                <summary>Демо-доступы</summary>
                <p>Админ: <code>admin@medika.local</code> / <code>admin123</code></p>
                <p>Клиент: <code>client@medika.local</code> / <code>client123</code></p>
            </details>
        </div>
    </div>
</section>
