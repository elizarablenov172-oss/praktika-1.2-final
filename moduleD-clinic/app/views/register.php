<?php
use Medika\Csrf;
use function Medika\e;
$old = $old ?? [];
$error = $error ?? null;
?>
<section class="page">
    <div class="wrap narrow">
        <div class="auth-card">
            <h1>Регистрация</h1>
            <?php if ($error): ?><div class="errors"><?= e($error) ?></div><?php endif; ?>
            <form method="post" action="/register" class="auth-form">
                <?= Csrf::field() ?>
                <label>
                    <span>Имя</span>
                    <input type="text" name="name" required autofocus value="<?= e($old['name'] ?? '') ?>">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
                </label>
                <label>
                    <span>Пароль (от 6 символов)</span>
                    <input type="password" name="password" required minlength="6">
                </label>
                <button type="submit" class="btn btn-primary btn-big">Создать аккаунт</button>
            </form>
            <div class="auth-foot">
                Уже есть аккаунт? <a href="/login">Войти</a>
            </div>
        </div>
    </div>
</section>
