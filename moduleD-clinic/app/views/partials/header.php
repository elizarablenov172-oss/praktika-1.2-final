<?php
use Medika\Auth;
use Medika\Csrf;
use function Medika\e;
use function Medika\setting;
use function Medika\activeNav;

$user = Auth::user();
$cnt  = \Medika\Cart::count();
$route = $route ?? '/';
?>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="/" aria-label="На главную">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span class="brand-text">
                <strong><?= e(setting('clinic_name', 'МЕДИКА')) ?></strong>
                <small><?= e(setting('clinic_city', 'Москва')) ?> · <?= e(setting('working_hours', 'ежедневно')) ?></small>
            </span>
        </a>

        <nav class="topnav" aria-label="Основная навигация">
            <a href="/#doctors"<?= activeNav($route, '/#doctors') ?>>Врачи</a>
            <a href="/#services">Услуги</a>
            <a href="/#news">Новости</a>
            <a href="/#partners">Партнёры</a>
        </nav>

        <div class="top-actions">
            <a class="phone" href="tel:<?= e(preg_replace('/\D+/', '', setting('phone'))) ?>">
                <?= e(setting('phone', '+7 (495) 000-00-00')) ?>
            </a>

            <a class="cart-btn" href="/cart" aria-label="Корзина">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6h15l-2 10H8L6 6Z"/><circle cx="9" cy="20" r="1.6"/><circle cx="18" cy="20" r="1.6"/><path d="M3 3h3"/></svg>
                <span class="cart-badge" id="cart-badge" data-count="<?= (int)$cnt ?>"<?= $cnt === 0 ? ' hidden' : '' ?>><?= (int)$cnt ?></span>
            </a>

            <?php if ($user): ?>
                <div class="user-menu">
                    <a href="/account" class="user-pill" title="<?= e($user['email']) ?>">
                        <span class="user-avatar"><?= e(mb_substr($user['name'] ?: '?', 0, 1)) ?></span>
                        <span class="user-name"><?= e(explode(' ', trim($user['name'] ?? ''), 2)[0] ?: 'Кабинет') ?></span>
                    </a>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a href="/admin" class="admin-link" title="Админ">Админ</a>
                    <?php endif; ?>
                    <form method="post" action="/logout" class="logout-form">
                        <?= Csrf::field() ?>
                        <button type="submit" title="Выйти" aria-label="Выйти">↩</button>
                    </form>
                </div>
            <?php else: ?>
                <a class="login-btn" href="/login">Войти</a>
            <?php endif; ?>
        </div>
    </div>
</header>
