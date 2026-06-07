<?php use function Medika\e; ?>
<section class="page">
    <div class="wrap narrow">
        <div class="success">
            <div class="success-icon">✓</div>
            <h1>Запись принята</h1>
            <?php if ($booking): ?>
                <p>Номер заявки: <strong>№<?= (int)$booking['id'] ?></strong></p>
                <p>Мы перезвоним на номер <strong><?= e($booking['phone']) ?></strong>
                    в течение 10 минут, чтобы подтвердить запись на <strong><?= e($booking['preferred_date']) ?></strong>.</p>
            <?php else: ?>
                <p>Ваша заявка принята. Мы перезвоним в течение 10 минут.</p>
            <?php endif; ?>
            <div class="cta-row">
                <a class="btn btn-primary" href="/">На главную</a>
                <a class="btn btn-ghost" href="/account">Мои записи</a>
            </div>
        </div>
    </div>
</section>
