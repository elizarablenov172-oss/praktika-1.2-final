-- ============================================================
-- Колледж «Байтайн» — учебная система
-- MySQL 8, utf8mb4_unicode_ci
-- Идемпотентно: IF NOT EXISTS + INSERT IGNORE
-- ============================================================

SET NAMES utf8mb4;
SET character_set_server = utf8mb4;
SET collation_server = utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS bytain_school
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bytain_school;

-- ---------- users ----------
CREATE TABLE IF NOT EXISTS users (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(120) NOT NULL,
    email          VARCHAR(190) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    is_admin       TINYINT(1)   NOT NULL DEFAULT 0,
    remember_token VARCHAR(64)  NULL,
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- courses ----------
CREATE TABLE IF NOT EXISTS courses (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(190) NOT NULL,
    description TEXT NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- user_courses (M:N) ----------
CREATE TABLE IF NOT EXISTS user_courses (
    user_id     INT UNSIGNED NOT NULL,
    course_id   INT UNSIGNED NOT NULL,
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, course_id),
    CONSTRAINT fk_uc_user
        FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    CONSTRAINT fk_uc_course
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- сид курсов ----------
INSERT IGNORE INTO courses (id, title, description) VALUES
(1, 'Основы PHP',
 'Синтаксис, переменные, циклы, функции, массивы. Знакомство с экосистемой PHP 8.'),
(2, 'Базы данных MySQL',
 'SQL, индексы, JOIN, нормализация. Работа с MySQL через PDO в PHP.'),
(3, 'Веб-серверы и развёртывание',
 'Apache, Nginx, Docker. Виртуальные хосты, mod_rewrite, балансировка.'),
(4, 'Объектно-ориентированное PHP',
 'Классы, наследование, интерфейсы, traits, PSR, autoload, namespaces.');
