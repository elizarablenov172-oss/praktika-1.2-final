<?php use function Medika\e; use function Medika\setting; ?>
<footer class="foot">
    <!-- Верх: 3 колонки с информацией -->
    <div class="foot-inner">

        <div class="foot-col foot-col--brand">
            <div class="foot-brand">
                <span class="brand-mark" aria-hidden="true">+</span>
                <span class="foot-brand-name"><?= e(setting('clinic_name', 'МЕДИКА')) ?></span>
            </div>
            <p>Многопрофильная поликлиника для всей семьи в самом сердце Москвы.
                Терапия, кардиология, педиатрия, стоматология.</p>
            <div class="foot-licenses">
                <small>Лицензия №ЛО-77-01-000000</small>
            </div>
        </div>

        <div class="foot-col">
            <h4>Клиника</h4>
            <ul>
                <li><a href="/#doctors">Наши врачи</a></li>
                <li><a href="/#services">Услуги и цены</a></li>
                <li><a href="/#news">Новости</a></li>
                <li><a href="/#partners">Партнёры</a></li>
                <li><a href="/account">Личный кабинет</a></li>
            </ul>
        </div>

        <div class="foot-col">
            <h4>Контакты</h4>
            <ul class="foot-contacts">
                <li>
                    <span class="foot-ico" aria-hidden="true">📍</span>
                    <?= e(setting('address', 'Москва, ул. Тверская, 18')) ?>
                </li>
                <li>
                    <span class="foot-ico" aria-hidden="true">📞</span>
                    <a href="tel:<?= e(preg_replace('/\D+/', '', setting('phone'))) ?>">
                        <?= e(setting('phone', '+7 (495) 000-00-00')) ?>
                    </a>
                </li>
                <li>
                    <span class="foot-ico" aria-hidden="true">🕐</span>
                    <?= e(setting('working_hours', 'Ежедневно, 08:00–22:00')) ?>
                </li>
            </ul>
        </div>
    </div>

    <!-- Средняя полоса: приложение слева, соцсети справа -->
    <div class="foot-strip">
        <div class="foot-strip-inner">
            <div class="foot-app">
                <h4>Скачайте приложение</h4>
                <div class="apps">
                    <a href="#" class="app-badge" aria-label="Google Play">
                        <span class="app-badge__icon">▶</span>
                        <span class="app-badge__txt">
                            <small>ДОСТУПНО В</small>
                            <strong>Google Play</strong>
                        </span>
                    </a>
                    <a href="#" class="app-badge" aria-label="App Store">
                        <span class="app-badge__icon">⌂</span>
                        <span class="app-badge__txt">
                            <small>ЗАГРУЗИТЕ В</small>
                            <strong>App Store</strong>
                        </span>
                    </a>
                </div>
            </div>

            <div class="foot-social">
                <h4>Мы в соцсетях</h4>
                <div class="socials">
                    <a href="#" aria-label="ВКонтакте" title="ВКонтакте"><span>В</span></a>
                    <a href="#" aria-label="Telegram" title="Telegram"><span>✈</span></a>
                    <a href="#" aria-label="YouTube" title="YouTube"><span>▶</span></a>
                    <a href="#" aria-label="Музыка" title="Музыка"><span>♪</span></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Нижняя плашка с копирайтом -->
    <div class="foot-bottom">
        <div class="foot-bottom-inner">
            <span>© <?= date('Y') ?> <?= e(setting('clinic_name', 'МЕДИКА')) ?>. Все права защищены.</span>
            <span class="foot-bottom-links">
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Пользовательское соглашение</a>
            </span>
        </div>
    </div>
</footer>
