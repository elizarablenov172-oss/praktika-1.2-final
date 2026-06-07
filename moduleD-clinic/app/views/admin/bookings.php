<?php
use Medika\Csrf;
use function Medika\e;
use function Medika\price;

$statusLabels = [
    'new'       => 'Новая',
    'confirmed' => 'Подтверждена',
    'done'      => 'Выполнена',
    'cancelled' => 'Отменена',
];
?>
<section class="page admin">
    <div class="wrap">
        <header class="admin-head">
            <h1>Записи</h1>
            <nav class="admin-nav">
                <a href="/admin">Дашборд</a>
                <a href="/admin/services">Услуги</a>
                <a class="active" href="/admin/bookings">Записи</a>
            </nav>
        </header>

        <?php if (!$bookings): ?>
            <div class="empty">Записей пока нет.</div>
        <?php else: ?>
            <div class="adm-bookings">
                <?php foreach ($bookings as $b):
                    $items = is_string($b['items']) ? json_decode($b['items'], true) : ($b['items'] ?? []);
                    if (!is_array($items)) $items = [];
                ?>
                    <article class="adm-bk">
                        <div class="adm-bk-head">
                            <div>
                                <span class="bk-id">№<?= (int)$b['id'] ?></span>
                                <span class="bk-status st-<?= e($b['status']) ?>"><?= e($statusLabels[$b['status']] ?? $b['status']) ?></span>
                            </div>
                            <span class="bk-date"><?= e(date('d.m.Y H:i', strtotime((string)$b['created_at']))) ?></span>
                        </div>
                        <div class="adm-bk-grid">
                            <div><span>Пациент</span><strong><?= e($b['patient_name']) ?></strong></div>
                            <div><span>Email</span><strong><?= e($b['email']) ?></strong></div>
                            <div><span>Телефон</span><strong><?= e($b['phone']) ?></strong></div>
                            <div><span>Приём</span><strong><?= e($b['preferred_date']) ?></strong></div>
                            <div><span>Аккаунт</span><strong><?= e($b['user_email'] ?? 'гость') ?></strong></div>
                            <div><span>Сумма</span><strong><?= e(price((int)$b['total_kopecks'])) ?></strong></div>
                        </div>
                        <?php if ($items): ?>
                            <ul class="adm-items">
                                <?php foreach ($items as $it): ?>
                                    <li><?= e($it['name'] ?? '') ?> × <?= (int)($it['qty'] ?? 1) ?>
                                        — <?= e(price((int)($it['price'] ?? 0) * (int)($it['qty'] ?? 1))) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <form method="post" action="/admin/bookings/status" class="adm-status">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                            <select name="status">
                                <?php foreach ($statusLabels as $k => $v): ?>
                                    <option value="<?= e($k) ?>"<?= $b['status'] === $k ? ' selected' : '' ?>><?= e($v) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary">Сохранить</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
