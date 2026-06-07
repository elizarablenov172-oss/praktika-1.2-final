<?php
use Medika\Csrf;
use function Medika\e;
use function Medika\price;
$old = $old ?? [];
$errors = $errors ?? [];
?>
<section class="page">
    <div class="wrap narrow">
        <h1>Оформление записи</h1>

        <?php if ($errors): ?>
            <div class="errors">
                <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <div class="checkout-grid">
            <form method="post" action="/checkout" class="co-form">
                <?= Csrf::field() ?>

                <label>
                    <span>Имя пациента *</span>
                    <input type="text" name="patient_name" required
                           value="<?= e($old['patient_name'] ?? ($user['name'] ?? '')) ?>">
                </label>

                <label>
                    <span>Email *</span>
                    <input type="email" name="email" required
                           value="<?= e($old['email'] ?? ($user['email'] ?? '')) ?>">
                </label>

                <label>
                    <span>Телефон *</span>
                    <input type="tel" name="phone" required placeholder="+7 (___) ___-__-__"
                           value="<?= e($old['phone'] ?? '') ?>">
                </label>

                <label>
                    <span>Желаемая дата приёма *</span>
                    <input type="date" name="preferred_date" required
                           min="<?= e(date('Y-m-d')) ?>"
                           value="<?= e($old['preferred_date'] ?? date('Y-m-d', strtotime('+1 day'))) ?>">
                </label>

                <button type="submit" class="btn btn-primary btn-big">Подтвердить запись</button>
                <p class="legal">Нажимая кнопку, вы соглашаетесь с обработкой персональных данных
                    и подтверждаете информированное согласие на медицинское вмешательство.</p>
            </form>

            <aside class="co-summary">
                <h3>Ваши услуги</h3>
                <ul>
                    <?php foreach ($rows as $r): ?>
                        <li>
                            <span><?= e($r['name']) ?><?php if ($r['quantity'] > 1): ?> × <?= (int)$r['quantity'] ?><?php endif; ?></span>
                            <strong><?= e(price((int)$r['subtotal'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="co-total">
                    <span>Итого</span>
                    <strong><?= e(price((int)$total)) ?></strong>
                </div>
            </aside>
        </div>
    </div>
</section>
