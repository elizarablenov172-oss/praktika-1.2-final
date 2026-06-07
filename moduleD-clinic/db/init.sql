-- ===========================================================================
-- МЕДИКА · схема и наполнение БД
-- Идемпотентно: CREATE IF NOT EXISTS + ON CONFLICT DO NOTHING.
-- Все цены — в КОПЕЙКАХ (INTEGER).
-- ===========================================================================

CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- ---------------------------------------------------------------------------
-- Пользователи
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            SERIAL PRIMARY KEY,
    email         TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    name          TEXT NOT NULL,
    role          TEXT NOT NULL DEFAULT 'client' CHECK (role IN ('client', 'admin')),
    created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- ---------------------------------------------------------------------------
-- Врачи
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS doctors (
    id               SERIAL PRIMARY KEY,
    name             TEXT NOT NULL,
    specialty        TEXT NOT NULL,
    description      TEXT NOT NULL DEFAULT '',
    full_description TEXT NOT NULL DEFAULT '',
    image            TEXT NOT NULL DEFAULT '',
    experience_years INTEGER NOT NULL DEFAULT 0,
    education        TEXT NOT NULL DEFAULT '',
    schedule         TEXT NOT NULL DEFAULT '',
    sort_order       INTEGER NOT NULL DEFAULT 0
);

-- ---------------------------------------------------------------------------
-- Новости / статьи
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS articles (
    id         SERIAL PRIMARY KEY,
    title      TEXT NOT NULL,
    excerpt    TEXT NOT NULL DEFAULT '',
    date_label TEXT NOT NULL DEFAULT '',
    image      TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0
);

-- ---------------------------------------------------------------------------
-- Услуги
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS services (
    id            SERIAL PRIMARY KEY,
    name          TEXT NOT NULL,
    price_kopecks INTEGER NOT NULL CHECK (price_kopecks >= 0),
    description   TEXT NOT NULL DEFAULT '',
    category      TEXT NOT NULL DEFAULT 'Прочее',
    duration_min  INTEGER NOT NULL DEFAULT 30,
    image         TEXT NOT NULL DEFAULT '',
    sort_order    INTEGER NOT NULL DEFAULT 0
);

-- ---------------------------------------------------------------------------
-- Партнёры
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS partners (
    id         SERIAL PRIMARY KEY,
    name       TEXT NOT NULL,
    kind       TEXT NOT NULL DEFAULT 'Партнёр',
    sort_order INTEGER NOT NULL DEFAULT 0
);

-- ---------------------------------------------------------------------------
-- Слайды hero-карусели
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS hero_slides (
    id         SERIAL PRIMARY KEY,
    image      TEXT NOT NULL DEFAULT '',
    caption    TEXT NOT NULL DEFAULT '',
    subtitle   TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0
);

-- ---------------------------------------------------------------------------
-- Записи (заказы)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
    id             SERIAL PRIMARY KEY,
    user_id        INTEGER REFERENCES users(id) ON DELETE SET NULL,
    patient_name   TEXT NOT NULL,
    email          TEXT NOT NULL,
    phone          TEXT NOT NULL,
    preferred_date DATE NOT NULL,
    total_kopecks  INTEGER NOT NULL DEFAULT 0,
    status         TEXT NOT NULL DEFAULT 'new'
        CHECK (status IN ('new', 'confirmed', 'done', 'cancelled')),
    created_at     TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS bookings_user_idx ON bookings(user_id);
CREATE INDEX IF NOT EXISTS bookings_status_idx ON bookings(status);

CREATE TABLE IF NOT EXISTS booking_items (
    id             SERIAL PRIMARY KEY,
    booking_id     INTEGER NOT NULL REFERENCES bookings(id) ON DELETE CASCADE,
    service_id     INTEGER,
    service_name   TEXT NOT NULL,
    price_kopecks  INTEGER NOT NULL,
    quantity       INTEGER NOT NULL DEFAULT 1
);
CREATE INDEX IF NOT EXISTS booking_items_booking_idx ON booking_items(booking_id);

-- ---------------------------------------------------------------------------
-- Настройки
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    key   TEXT PRIMARY KEY,
    value TEXT NOT NULL
);

-- ===========================================================================
-- НАПОЛНЕНИЕ ДАННЫМИ
-- ===========================================================================

-- Админ (admin@medika.local / admin123)
INSERT INTO users (email, password_hash, name, role)
VALUES ('admin@medika.local', crypt('admin123', gen_salt('bf', 10)), 'Администратор', 'admin')
ON CONFLICT (email) DO NOTHING;

-- Демо-клиент
INSERT INTO users (email, password_hash, name, role)
VALUES ('client@medika.local', crypt('client123', gen_salt('bf', 10)), 'Иван Петров', 'client')
ON CONFLICT (email) DO NOTHING;

-- Врачи
INSERT INTO doctors (id, name, specialty, description, full_description, image, experience_years, education, schedule, sort_order)
VALUES
(1, 'Соколова Анна Михайловна', 'Терапевт, врач высшей категории',
 'Ведущий терапевт клиники. Профилактика, диагностика, ведение хронических заболеваний.',
 'Анна Михайловна — кандидат медицинских наук, специализируется на профилактической медицине и комплексном ведении пациентов с гипертонией, диабетом и заболеваниями ЖКТ. Участник международных конференций по доказательной медицине.',
 '/assets/img/doctors/sokolova.jpg', 18,
 'Сеченовский Университет (2006), ординатура — терапия (2008), кандидат мед. наук (2014)',
 'Пн–Пт, 09:00–18:00', 1),

(2, 'Бекетов Дмитрий Сергеевич', 'Кардиолог, к.м.н.',
 'Эксперт по нарушениям ритма сердца и гипертонии. Холтер-мониторинг, эхокардиография.',
 'Дмитрий Сергеевич ведёт пациентов с ИБС, аритмиями и артериальной гипертензией. Делает интерпретацию холтеровского мониторирования, проводит эхокардиографию. Член Российского кардиологического общества.',
 '/assets/img/doctors/beketov.jpg', 22,
 'РНИМУ им. Пирогова (2002), ординатура — кардиология (2004), к.м.н. (2010)',
 'Пн, Ср, Пт — 10:00–19:00', 2),

(3, 'Жукова Елена Викторовна', 'Педиатр',
 'Приём детей от 0 до 18 лет. Диспансеризация, вакцинация, ведение часто болеющих.',
 'Елена Викторовна — педиатр с многолетней практикой в стационаре. Ведёт детей с рождения, специализируется на адаптации к детскому саду, частых ОРВИ, грудном вскармливании.',
 '/assets/img/doctors/zhukova.jpg', 14,
 'РНИМУ им. Пирогова (2010), ординатура — педиатрия (2012)',
 'Пн–Сб, 08:00–14:00', 3),

(4, 'Гарипов Тимур Альбертович', 'Стоматолог-терапевт',
 'Терапия зубов, эстетическая реставрация, лечение под микроскопом.',
 'Тимур Альбертович — стоматолог-терапевт с фокусом на эндодонтии. Работает под микроскопом, владеет современными методиками реставрации и отбеливания. Стажировался в Германии.',
 '/assets/img/doctors/garipov.jpg', 11,
 'МГМСУ им. Евдокимова (2013), сертификация — эндодонтия (2017)',
 'Вт–Сб, 11:00–20:00', 4)
ON CONFLICT (id) DO NOTHING;

-- Новости
INSERT INTO articles (id, title, excerpt, date_label, image, sort_order)
VALUES
(1, 'Открыли отделение МРТ 1.5 Тесла',
 'Новый аппарат позволяет проводить высокоточную диагностику головного мозга, позвоночника и суставов без очередей.',
 '14 мая 2026', '/assets/img/news/news-mri.jpg', 1),
(2, 'Акция: чекап «Здоровое сердце» — −20%',
 'До конца июня — комплексное обследование сердца со скидкой: ЭКГ, эхо-КГ, консультация кардиолога.',
 '02 июня 2026', '/assets/img/news/news-heart.jpg', 2),
(3, 'История пациента: возвращение к спорту после операции',
 'Андрею 34, он вернулся к марафонам через 6 месяцев после артроскопии. Делимся протоколом реабилитации.',
 '20 мая 2026', '/assets/img/news/news-recovery.jpg', 3),
(4, 'Профилактика гриппа: гид от наших терапевтов',
 'Простые правила, которые работают: режим сна, гигиена, вакцинация и базовая поддержка иммунитета.',
 '08 мая 2026', '/assets/img/news/news-flu.jpg', 4)
ON CONFLICT (id) DO NOTHING;

-- Услуги (цены в копейках) — только консультации
INSERT INTO services (id, name, price_kopecks, description, category, duration_min, image, sort_order)
VALUES
(1, 'Приём терапевта',          180000, 'Первичный приём, осмотр, постановка диагноза, план лечения.', 'Консультации', 30, '/assets/img/services/therapy.svg',  1),
(2, 'Приём кардиолога',         250000, 'Консультация кардиолога с расшифровкой ЭКГ.',                  'Консультации', 40, '/assets/img/services/cardio.svg',   2),
(3, 'Приём педиатра',           190000, 'Осмотр ребёнка, рекомендации по уходу и питанию.',             'Консультации', 30, '/assets/img/services/pediatry.svg', 3),
(4, 'Консультация стоматолога', 150000, 'Осмотр, план лечения, профессиональная гигиена.',              'Консультации', 30, '/assets/img/services/dental.svg',   4)
ON CONFLICT (id) DO NOTHING;

-- Слайды hero
INSERT INTO hero_slides (id, image, caption, subtitle, sort_order)
VALUES
(1, '/assets/img/hero/hero-1.jpg', 'Современная медицина для всей семьи', 'Многопрофильный медицинский центр в самом сердце Москвы.', 1),
(2, '/assets/img/hero/hero-2.jpg', 'Запись онлайн за 60 секунд',          'Выберите услугу, оставьте номер — мы перезвоним за 5 минут.', 2),
(3, '/assets/img/hero/hero-3.jpg', 'Новое отделение МРТ 1.5 Тесла',       'Высокоточная диагностика без очередей.', 3)
ON CONFLICT (id) DO NOTHING;

-- Партнёры
INSERT INTO partners (id, name, kind, sort_order)
VALUES
(1, 'СОГАЗ-Мед',     'Страховая', 1),
(2, 'РЕСО-Гарантия', 'Страховая', 2),
(3, 'ВТБ Медицина',  'Страховая', 3),
(4, 'AllianzМед',    'Страховая', 4),
(5, 'Аптека 36,6',   'Партнёр',   5),
(6, 'Lab.Diagnostic','Партнёр',   6)
ON CONFLICT (id) DO NOTHING;

-- Настройки
INSERT INTO settings (key, value) VALUES
('clinic_name',    'МЕДИКА'),
('clinic_city',    'Москва'),
('phone',          '+7 (495) 123-45-67'),
('address',        'Москва, ул. Тверская, 18'),
('working_hours',  'Ежедневно, 08:00–22:00'),
('countdown_to',   '2026-12-01 09:00')
ON CONFLICT (key) DO NOTHING;

-- Поправим автоинкременты после явных id
SELECT setval(pg_get_serial_sequence('doctors',     'id'), (SELECT COALESCE(MAX(id), 0) FROM doctors));
SELECT setval(pg_get_serial_sequence('articles',    'id'), (SELECT COALESCE(MAX(id), 0) FROM articles));
SELECT setval(pg_get_serial_sequence('services',    'id'), (SELECT COALESCE(MAX(id), 0) FROM services));
SELECT setval(pg_get_serial_sequence('partners',    'id'), (SELECT COALESCE(MAX(id), 0) FROM partners));
SELECT setval(pg_get_serial_sequence('hero_slides', 'id'), (SELECT COALESCE(MAX(id), 0) FROM hero_slides));
