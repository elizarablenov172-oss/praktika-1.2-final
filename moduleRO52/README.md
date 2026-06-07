# Колледж «Байтайн» — РО 5.2

Учебная практика «Разработка back-end веб-ресурсов». 14 PHP-заданий + финальная
учебная система. Чистый PHP 8.2 + MySQL 8, без фреймворков и Composer.

## Запуск

```bash
docker compose up -d --build
```

Или двойным кликом — `start.bat`.

После запуска:

- 14 заданий: <http://localhost:8292>
- phpMyAdmin: <http://localhost:8293> (root / `bytain_root_2026`)
- Админ: `admin@bytain.local` / `admin123`

## Структура

```
moduleRO52/
├── docker-compose.yml      # web + db (mysql 8) + pma
├── Dockerfile              # php:8.2-apache + pdo_mysql + mysqli + rewrite
├── .env                    # MYSQL_*, DB_*
├── db/init.sql             # users · courses · user_courses + сид 4 курсов
├── start.bat
└── app/public/
    ├── index.php           # landing с 14 карточками
    ├── style.css           # один общий стиль (Academic paper)
    ├── _db.php             # PDO + e() — общий хелпер
    └── Task-01/ ... Task-14/
```

## Технические особенности

- Имя проекта зафиксировано `name: ro52` (путь содержит кириллицу).
- Без `container_name` — Docker создаёт `ro52-web-1` и т. д.,
  чтобы не пересечься с другими активными контейнерами.
- Том `ro52_mysql_v2` хранит данные между перезапусками.
- Кодировка везде `utf8mb4_unicode_ci`.
- Пароли хешируются через `password_hash` (bcrypt).
- Идемпотентная миграция: `IF NOT EXISTS`, `INSERT IGNORE`,
  `ensure_admin()` в Task-13.

## 14 заданий

| № | Раздел | Что внутри |
|---|---|---|
| 01 | HTML / Form | Две формы GET и POST, таблица сравнения |
| 02 | PHP / HTML | Hello PHP, рядом ASP Classic, различия |
| 03 | PHP | Калькулятор: if-elseif и switch |
| 04 | PHP | Массив студентов: usort, filter, str_contains |
| 05 | PHP / ООП | Класс User (constructor promotion) |
| 06 | Form / PHP | Регистрация с серверной валидацией |
| 07 | Sess / PHP | users.txt + $_SESSION (bcrypt) |
| 08 | Cookie / Sess | «Запомнить меня», IP, история, счётчик |
| 09 | PDO / MySQL | Добавление users, UNIQUE-обработка |
| 10 | PDO / MySQL | CRUD + LIKE-поиск + JS-confirm |
| 11 | JOIN / MySQL | user_courses + GROUP_CONCAT |
| 12 | PDO / MySQL | Мои курсы — БД-регистрация, LEFT JOIN |
| 13 | Admin / ООП | Учебная система: ?p=home/login/profile/admin/logout |
| 14 | QA | 16 проверок + нагрузочный тест (load.php) |

## Что делает нагрузочный тест

Кнопка в Task-14 → `load.php` создаёт 10 учётных записей в одной транзакции,
каждой даёт случайные 3–4 курса, потом пингует все 14 страниц
с замером через `microtime(true)`. Оценки:

- зелёная — `< 100 мс`
- жёлтая — `< 500 мс`
- красная — медленнее

## Остановка / возобновление

```bash
docker compose down       # остановить (том данных остаётся)
docker compose up -d      # снова поднять
```

Полная очистка с данными:

```bash
docker compose down -v    # ВНИМАНИЕ: удаляет том ro52_mysql_v2
```
