<?php use function Medika\e; use function Medika\price; ?>
<section class="page admin">
    <div class="wrap">
        <header class="admin-head">
            <h1>Админка <span class="badge">МЕДИКА</span></h1>
            <nav class="admin-nav">
                <a class="active" href="/admin">Дашборд</a>
                <a href="/admin/services">Услуги</a>
                <a href="/admin/bookings">Записи</a>
            </nav>
        </header>

        <div class="stats">
            <div class="stat"><span>Новые записи</span><strong><?= (int)$stats['bookings_new'] ?></strong></div>
            <div class="stat"><span>Всего записей</span><strong><?= (int)$stats['bookings_total'] ?></strong></div>
            <div class="stat"><span>Услуг в каталоге</span><strong><?= (int)$stats['services'] ?></strong></div>
            <div class="stat"><span>Пользователей</span><strong><?= (int)$stats['users'] ?></strong></div>
            <div class="stat span2"><span>Выручка (подтв./выполн.)</span><strong><?= e(price((int)$stats['revenue'])) ?></strong></div>
        </div>
    </div>
</section>
