# Учебная практика 1.2 — три проекта в Docker

Репозиторий содержит **три независимых проекта** учебной практики:

| Папка | Что внутри | Стек | Порт |
|---|---|---|---|
| `moduleA-01/` | 10 учебных задач WorldSkills + landing | HTML / CSS / Vanilla JS | http://localhost:8181 |
| `moduleD-clinic/` | Сайт-приложение поликлиники «МЕДИКА» | PHP 8.3 + Apache + PostgreSQL 16 | http://localhost:8190 |
| `moduleRO52/` | РО 5.2 — 14 PHP-заданий + учебная система «Байтайн» | PHP 8.2 + Apache + MySQL 8 + phpMyAdmin | http://localhost:8292 / :8293 |

---

## Быстрый старт (для нового человека)

### Что нужно

- **Docker Desktop** (Windows / macOS / Linux) с Compose v2
- **Git**
- Свободные порты: **8181, 8190, 8292, 8293**

### 1. Клонируем

```bash
git clone https://github.com/elizarablenov172-oss/praktika-1.2-final.git
cd praktika-1.2-final
```

### 2. Готовим .env файлы

В двух местах есть `.env.example` — скопируй их в `.env`:

```bash
# Windows (PowerShell)
Copy-Item .env.example .env
Copy-Item moduleRO52/.env.example moduleRO52/.env

# macOS / Linux
cp .env.example .env
cp moduleRO52/.env.example moduleRO52/.env
```

### 3. Запускаем нужный проект

**МЕДИКА (Module A + Module D) — поликлиника + 10 задач:**

```bash
docker compose up -d --build
```

или двойным кликом **`start-clinic.bat`** (Windows).

Откроется:
- http://localhost:8181 — 10 учебных задач WorldSkills
- http://localhost:8190 — сайт клиники МЕДИКА
- Админ: `admin@medika.local` / `admin123`

**РО 5.2 — Колледж «Байтайн»:**

```bash
cd moduleRO52
docker compose up -d --build
```

или двойным кликом **`moduleRO52/start.bat`** (Windows).

Откроется:
- http://localhost:8292 — 14 PHP-заданий
- http://localhost:8293 — phpMyAdmin (root / `bytain_root_2026`)
- Админ учебной системы: `admin@bytain.local` / `admin123`

### 4. Остановка

```bash
docker compose down                # МЕДИКА
docker compose -f moduleRO52/docker-compose.yml down   # Байтайн
```

или **`stop-clinic.bat`** (Windows).

---

## Структура

```
praktika-1.2/
├── .env.example                # Креды БД для МЕДИКА
├── .gitignore
├── docker-compose.yml          # Корневой: nginx + postgres + php-apache
├── start-clinic.bat            # Запуск МЕДИКА одним кликом
├── stop-clinic.bat
├── README.md                   # ← это файл
│
├── moduleA-01/                 # 10 задач + landing (тёмная тема)
│   ├── index.html
│   ├── css/landing.css
│   ├── js/landing.js
│   ├── assets/
│   └── Task-01..Task-10/       # каждая со своими html/css/js
│
├── moduleD-clinic/             # Сайт клиники МЕДИКА
│   ├── .env.example
│   ├── docker-compose.yml
│   ├── Dockerfile              # php:8.3-apache + pdo_pgsql + mod_rewrite
│   ├── db/init.sql             # схема + сиды + сидов админа
│   └── app/
│       ├── public/             # DocumentRoot (index.php, assets, css, js)
│       ├── src/                # PHP-ядро: Database, Auth, Csrf, Cart, helpers
│       └── views/              # шаблоны (layout, home, cart, checkout, ...)
│
└── moduleRO52/                 # РО 5.2 — Колледж «Байтайн»
    ├── .env.example
    ├── docker-compose.yml      # web + mysql + phpmyadmin
    ├── Dockerfile              # php:8.2-apache + pdo_mysql + mysqli
    ├── db/init.sql             # users, courses, user_courses + сиды
    ├── start.bat
    └── app/public/
        ├── index.php           # landing с 14 карточками
        ├── style.css           # Academic paper эстетика
        ├── _db.php             # PDO + e()
        └── Task-01/ ... Task-14/
```

---

## Технологии

### Module A (учебные задачи)
- HTML5 / CSS3 / Vanilla JS — никаких зависимостей
- Nginx раздаёт статику
- Темы: палиндром, длинное слово, grid-template-areas, сдвиг строк,
  фильтр-сортировка врачей, CSS-счётчик, цифровые часы, мозаика отделений,
  сумма двух наибольших, CSS Steps анимация

### Module D — МЕДИКА
- PHP 8.3 + PDO + PostgreSQL 16, **без фреймворков и Composer**
- Apache + mod_rewrite, фронт-контроллер `index.php`
- Цены в копейках (INTEGER)
- CSRF на всех POST, bcrypt пароли, transactions на заказ
- Карусель, модалка врача, AJAX корзина, тосты, обратный отсчёт

### Module RO52 — Колледж «Байтайн»
- PHP 8.2 + MySQL 8 + phpMyAdmin
- Эстетика «Academic paper» — off-white, Georgia/serif, винный акцент
- 14 заданий: GET/POST, классы PHP 8, валидация, файлы, сессии, cookies,
  PDO, CRUD, JOIN + GROUP_CONCAT, учебная система с админкой,
  отчёт по тестированию + нагрузочный тест

---

## Безопасность (что сделано)

- PDO prepared statements **везде** — защита от SQL-инъекций
- `htmlspecialchars` на любом выводе — защита от XSS
- CSRF на каждую POST-форму (`hash_equals`)
- `password_hash` (bcrypt) для паролей, `pgcrypto` / `password_hash` для сидов
- `session_regenerate_id(true)` при логине/логауте — anti-fixation
- Транзакции на создание заказа (rollback при ошибке)
- Идемпотентная миграция: `CREATE IF NOT EXISTS`, `INSERT IGNORE` / `ON CONFLICT DO NOTHING`

---

## Полная очистка (если хочется заново)

```bash
docker compose down -v                                       # удалить тома МЕДИКА
docker compose -f moduleRO52/docker-compose.yml down -v      # удалить том Байтайн
```

После этого `up -d --build` поднимет всё с нуля.
