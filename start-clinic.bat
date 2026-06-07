@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo ============================================
echo   МЕДИКА — запуск всех сервисов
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
timeout /t 6 /nobreak >nul
echo.
echo [3/3] Открываем сайт клиники ...
start "" "http://localhost:8190"
start "" "http://localhost:8181"
echo.
echo ============================================
echo   ГОТОВО
echo   - Поликлиника:     http://localhost:8190
echo   - Учебные задачи:  http://localhost:8181
echo   - Админ:           admin@medika.local / admin123
echo ============================================
pause
