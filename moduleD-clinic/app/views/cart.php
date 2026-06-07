<?php
use Medika\Csrf;
use function Medika\e;
use function Medika\price;
?>
<section class="page">
    <div class="wrap">
        <h1>Корзина услуг</h1>

        <?php if (!$rows): ?>
            <div class="empty">
                <p>Корзина пуста. Перейдите к <a href="/#services">списку услуг</a>.</p>
            </div>
        <?php else: ?>
            <div class="cart-table">
                <div class="cart-head">
                    <span>Услуга</span>
                    <span>Цена</span>
                    <span>Количество</span>
                    <span>Сумма</span>
                    <span></span>
                </div>
                <?php foreach ($rows as $r): ?>
                    <div class="cart-row">
                        <div class="ct-name">
                            <img src="<?= e($r['image']) ?>" alt="" class="ct-img">
                            <span><?= e($r['name']) ?></span>
                        </div>
                        <div class="ct-price"><?= e(price((int)$r['price_kopecks'])) ?></div>
                        <form method="post" action="/cart/update" class="ct-qty">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="service_id" value="<?= (int)$r['id'] ?>">
                            <input type="number" name="qty" min="0" max="20" value="<?= (int)$r['quantity'] ?>">
                            <button type="submit">↻</button>
                        </form>
                        <div class="ct-sub"><?= e(price((int)$r['subtotal'])) ?></div>
                        <form method="post" action="/cart/remove" class="ct-rm">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="service_id" value="<?= (int)$r['id'] ?>">
                            <button type="submit" aria-label="Удалить">×</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-total">
                <div>
                    <span class="ct-total-label">Итого</span>
                    <span class="ct-total-value"><?= e(price((int)$total)) ?></span>
                </div>
                <a class="btn btn-primary btn-big" href="/checkout">Оформить запись →</a>
            </div>
        <?php endif; ?>
    </div>
</section>
