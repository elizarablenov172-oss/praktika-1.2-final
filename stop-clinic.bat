@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo Останавливаю контейнеры МЕДИКА ...
docker compose down
echo.
echo Готово. Данные БД сохранены в томе medika_pgdata.
pause
