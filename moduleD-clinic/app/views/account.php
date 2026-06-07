<?php
use Medika\Auth;
use function Medika\e;
use function Medika\price;
$u = Auth::user();
$statusLabels = [
    'new'       => ['Новая', 'st-new'],
    'confirmed' => ['Подтверждена', 'st-conf'],
    'done'      => ['Выполнена', 'st-done'],
    'cancelled' => ['Отменена', 'st-cancel'],
];
?>
<section class="page">
    <div class="wrap">
        <div class="account-head">
            <h1>Личный кабинет</h1>
            <div class="account-info">
                <div class="ac-avatar"><?= e(mb_substr($u['name'] ?: '?', 0, 1)) ?></div>
                <div>
                    <div class="ac-name"><?= e($u['name']) ?></div>
                    <div class="ac-email"><?= e($u['email']) ?></div>
                </div>
            </div>
        </div>

        <h2>Мои записи</h2>
        <?php if (!$bookings): ?>
            <div class="empty">У вас пока нет записей. <a href="/#services">Записаться на приём</a></div>
        <?php else: ?>
            <div class="bookings">
                <?php foreach ($bookings as $b):
                    [$label, $cls] = $statusLabels[$b['status']] ?? [$b['status'], 'st-new'];
                ?>
                    <article class="booking">
                        <div class="bk-head">
                            <span class="bk-id">№<?= (int)$b['id'] ?></span>
                            <span class="bk-status <?= e($cls) ?>"><?= e($label) ?></span>
                        </div>
                        <div class="bk-grid">
                            <div><span>Пациент</span><strong><?= e($b['patient_name']) ?></strong></div>
                            <div><span>Телефон</span><strong><?= e($b['phone']) ?></strong></div>
                            <div><span>Дата приёма</span><strong><?= e($b['preferred_date']) ?></strong></div>
                            <div><span>Услуг</span><strong><?= (int)$b['items_count'] ?></strong></div>
                            <div><span>Создана</span><strong><?= e(date('d.m.Y H:i', strtotime((string)$b['created_at']))) ?></strong></div>
                            <div><span>Сумма</span><strong><?= e(price((int)$b['total_kopecks'])) ?></strong></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
