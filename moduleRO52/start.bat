@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo ============================================
echo   Колледж «Байтайн» — РО 5.2
echo ============================================
echo.
echo [1/3] docker compose up -d --build ...
docker compose up -d --build
if errorlevel 1 (
    echo.
    echo ОШИБКА: не удалось запустить контейнеры.
    echo Проверь, что Docker Desktop запущен.
    pause
    exit /b 1
)
echo.
echo [2/3] Ждём готовность БД ...
timeout /t 8 /nobreak >nul
echo.
echo [3/3] Открываю сайт и phpMyAdmin ...
start "" "http://localhost:8292"
start "" "http://localhost:8293"
echo.
echo ============================================
echo   ГОТОВО
echo   - 14 заданий:   http://localhost:8292
echo   - phpMyAdmin:   http://localhost:8293
echo                   root / bytain_root_2026
echo   - Админ:        admin@bytain.local / admin123
echo ============================================
pause
