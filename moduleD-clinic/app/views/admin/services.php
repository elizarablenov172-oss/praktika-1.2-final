<?php
use Medika\Csrf;
use function Medika\e;
use function Medika\price;

$editId = isset($edit) ? (int)$edit : 0;
$editRow = null;
if ($editId) {
    foreach ($services as $s) if ((int)$s['id'] === $editId) { $editRow = $s; break; }
}
?>
<section class="page admin">
    <div class="wrap">
        <header class="admin-head">
            <h1>Услуги</h1>
            <nav class="admin-nav">
                <a href="/admin">Дашборд</a>
                <a class="active" href="/admin/services">Услуги</a>
                <a href="/admin/bookings">Записи</a>
            </nav>
        </header>

        <div class="admin-grid">
            <form method="post" action="/admin/services" class="admin-form">
                <h3><?= $editRow ? 'Редактировать услугу' : 'Новая услуга' ?></h3>
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">
                <label><span>Название</span>
                    <input type="text" name="name" required value="<?= e($editRow['name'] ?? '') ?>"></label>
                <label><span>Цена, ₽</span>
                    <input type="number" step="0.01" name="price_rub" required
                           value="<?= e($editRow ? number_format(((int)$editRow['price_kopecks']) / 100, 2, '.', '') : '') ?>"></label>
                <label><span>Категория</span>
                    <input type="text" name="category" value="<?= e($editRow['category'] ?? 'Прочее') ?>"></label>
                <label><span>Длительность, мин</span>
                    <input type="number" name="duration_min" value="<?= (int)($editRow['duration_min'] ?? 30) ?>"></label>
                <label><span>Сортировка</span>
                    <input type="number" name="sort_order" value="<?= (int)($editRow['sort_order'] ?? 0) ?>"></label>
                <label class="full"><span>Описание</span>
                    <textarea name="description" rows="3"><?= e($editRow['description'] ?? '') ?></textarea></label>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?= $editRow ? 'Сохранить' : 'Добавить' ?></button>
                    <?php if ($editRow): ?><a href="/admin/services" class="btn btn-ghost">Отмена</a><?php endif; ?>
                </div>
            </form>

            <div class="admin-list">
                <h3>Все услуги (<?= count($services) ?>)</h3>
                <table>
                    <thead><tr><th>Название</th><th>Категория</th><th>Цена</th><th>Длит.</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($services as $s): ?>
                        <tr>
                            <td><?= e($s['name']) ?></td>
                            <td><?= e($s['category']) ?></td>
                            <td><?= e(price((int)$s['price_kopecks'])) ?></td>
                            <td><?= (int)$s['duration_min'] ?> мин</td>
                            <td class="row-actions">
                                <a href="/admin/services?edit=<?= (int)$s['id'] ?>">Изм.</a>
                                <form method="post" action="/admin/services/delete" onsubmit="return confirm('Удалить услугу?')">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                    <button type="submit">Удал.</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
