<?php use function Medika\e; ?>
<section class="page">
    <div class="wrap narrow">
        <div class="empty error-page">
            <div class="big-code">404</div>
            <h1>Страница не найдена</h1>
            <p>Адрес <code><?= e($route ?? '') ?></code> не существует.</p>
            <a class="btn btn-primary" href="/">На главную</a>
        </div>
    </div>
</section>
