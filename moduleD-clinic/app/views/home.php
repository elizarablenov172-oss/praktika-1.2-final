<?php
use Medika\Csrf;
use function Medika\e;
use function Medika\price;
use function Medika\setting;
?>

<!-- HERO -->
<section class="hero" id="hero" data-countdown-to="<?= e(setting('countdown_to', '2026-12-01 09:00')) ?>">
    <div class="hero-slider" aria-roledescription="carousel" aria-label="Главная карусель">
        <?php foreach ($slides as $i => $s): ?>
            <article class="slide<?= $i === 0 ? ' active' : '' ?>" role="group" aria-label="Слайд <?= $i+1 ?> из <?= count($slides) ?>">
                <div class="slide-bg" style="background-image: url('<?= e($s['image']) ?>')"></div>
                <div class="slide-content">
                    <h2><?= e($s['caption']) ?></h2>
                    <p><?= e($s['subtitle']) ?></p>
                    <div class="hero-cta">
                        <a class="btn btn-primary" href="#services">Выбрать услугу</a>
                        <a class="btn btn-ghost" href="#doctors">Наши врачи</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

        <button class="slide-arrow prev" aria-label="Предыдущий слайд">‹</button>
        <button class="slide-arrow next" aria-label="Следующий слайд">›</button>

        <div class="slide-dots" role="tablist" aria-label="Слайды">
            <?php foreach ($slides as $i => $s): ?>
                <button class="slide-dot<?= $i === 0 ? ' active' : '' ?>" role="tab" aria-label="Слайд <?= $i+1 ?>" data-idx="<?= $i ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Обратный отсчёт -->
    <div class="countdown" id="countdown" hidden>
        <div class="cd-title">До открытия нового корпуса</div>
        <div class="cd-grid">
            <div><strong data-cd="d">--</strong><span>дней</span></div>
            <div><strong data-cd="h">--</strong><span>часов</span></div>
            <div><strong data-cd="m">--</strong><span>минут</span></div>
            <div><strong data-cd="s">--</strong><span>секунд</span></div>
        </div>
    </div>
</section>

<!-- ПРЕИМУЩЕСТВА -->
<section class="features">
    <div class="wrap">
        <div class="feature">
            <div class="f-icon">⚕️</div>
            <h3>Врачи высшей категории</h3>
            <p>Кандидаты наук, члены профессиональных ассоциаций.</p>
        </div>
        <div class="feature">
            <div class="f-icon">🕐</div>
            <h3>Без очередей</h3>
            <p>Точный тайминг записи. Среднее ожидание — менее 5 минут.</p>
        </div>
        <div class="feature">
            <div class="f-icon">🧪</div>
            <h3>Собственная лаборатория</h3>
            <p>Результаты анализов в день обращения.</p>
        </div>
        <div class="feature">
            <div class="f-icon">🛡</div>
            <h3>Работаем по ДМС</h3>
            <p>Принимаем все ведущие страховые компании.</p>
        </div>
    </div>
</section>

<!-- НОВОСТИ -->
<section class="news" id="news">
    <div class="wrap">
        <header class="section-head">
            <h2>Новости клиники</h2>
            <a href="#" class="head-link">Все новости →</a>
        </header>
        <div class="news-grid">
            <?php foreach ($articles as $a): ?>
                <article class="news-card">
                    <div class="news-img"><img src="<?= e($a['image']) ?>" alt="" loading="lazy"></div>
                    <div class="news-body">
                        <div class="news-date"><?= e($a['date_label']) ?></div>
                        <h3><?= e($a['title']) ?></h3>
                        <p><?= e($a['excerpt']) ?></p>
                        <a href="#" class="news-more">Читать →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ВРАЧИ -->
<section class="doctors" id="doctors">
    <div class="wrap">
        <header class="section-head">
            <h2>Наши врачи</h2>
            <span class="head-sub">Принимаем взрослых и детей</span>
        </header>
        <div class="doctors-grid">
            <?php foreach ($doctors as $d): ?>
                <article class="doctor-card"
                         data-id="<?= (int)$d['id'] ?>"
                         data-name="<?= e($d['name']) ?>"
                         data-specialty="<?= e($d['specialty']) ?>"
                         data-image="<?= e($d['image']) ?>"
                         data-full="<?= e($d['full_description']) ?>"
                         data-experience="<?= (int)$d['experience_years'] ?>"
                         data-education="<?= e($d['education']) ?>"
                         data-schedule="<?= e($d['schedule']) ?>"
                         tabindex="0" role="button" aria-label="Подробнее о враче <?= e($d['name']) ?>">
                    <div class="doc-img"><img src="<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>"></div>
                    <div class="doc-body">
                        <h3><?= e($d['name']) ?></h3>
                        <div class="doc-spec"><?= e($d['specialty']) ?></div>
                        <p><?= e($d['description']) ?></p>
                        <div class="doc-meta">
                            <span>Стаж: <strong><?= (int)$d['experience_years'] ?> лет</strong></span>
                            <span class="doc-more">Подробнее →</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- УСЛУГИ -->
<section class="services" id="services">
    <div class="wrap">
        <header class="section-head">
            <h2>Услуги и запись</h2>
            <span class="head-sub">Цены указаны в рублях, окончательную сумму подтверждает врач</span>
        </header>

        <?php
        $byCat = [];
        foreach ($services as $s) { $byCat[$s['category']][] = $s; }
        ?>

        <?php foreach ($byCat as $cat => $list): ?>
            <h3 class="cat-title"><?= e($cat) ?></h3>
            <div class="services-grid">
                <?php foreach ($list as $s): ?>
                    <article class="service-card">
                        <div class="srv-icon"><img src="<?= e($s['image']) ?>" alt="" loading="lazy"></div>
                        <div class="srv-body">
                            <h4><?= e($s['name']) ?></h4>
                            <p><?= e($s['description']) ?></p>
                            <div class="srv-meta">
                                <span class="srv-dur">⏱ <?= (int)$s['duration_min'] ?> мин</span>
                            </div>
                        </div>
                        <div class="srv-foot">
                            <span class="srv-price"><?= e(price((int)$s['price_kopecks'])) ?></span>
                            <form class="add-cart" data-service-id="<?= (int)$s['id'] ?>" method="post" action="/api/cart/add">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="service_id" value="<?= (int)$s['id'] ?>">
                                <button type="submit">В корзину</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ПАРТНЁРЫ -->
<section class="partners" id="partners">
    <div class="wrap">
        <header class="section-head">
            <h2>Партнёры и страховые</h2>
        </header>
        <div class="partners-grid">
            <?php foreach ($partners as $p): ?>
                <div class="partner">
                    <div class="partner-logo"><?= e(mb_substr($p['name'], 0, 1)) ?></div>
                    <div class="partner-name"><?= e($p['name']) ?></div>
                    <div class="partner-kind"><?= e($p['kind']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- МОДАЛКА ВРАЧА -->
<div class="modal" id="doc-modal" role="dialog" aria-modal="true" aria-labelledby="dm-name" hidden>
    <div class="modal-back" data-close></div>
    <div class="modal-window">
        <button class="modal-close" data-close aria-label="Закрыть">×</button>
        <div class="modal-content">
            <div class="dm-photo"><img id="dm-image" src="" alt=""></div>
            <div class="dm-body">
                <h3 id="dm-name"></h3>
                <div class="dm-spec" id="dm-spec"></div>
                <p id="dm-full"></p>
                <dl class="dm-list">
                    <div><dt>Стаж</dt><dd id="dm-experience"></dd></div>
                    <div><dt>Образование</dt><dd id="dm-education"></dd></div>
                    <div><dt>Расписание</dt><dd id="dm-schedule"></dd></div>
                </dl>
                <a class="btn btn-primary" href="#services">Записаться</a>
            </div>
        </div>
    </div>
</div>
