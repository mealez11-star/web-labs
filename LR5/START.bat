@echo off
chcp 65001 >nul
cd /d "%~dp0"
set "LAB5_PHP=php"
if exist "C:\php\php.exe" set "LAB5_PHP=C:\php\php.exe"
echo Сначала запусти MySQL и импортируй database.sql в базу lab5_data.
echo Сайт: http://127.0.0.1:8005/index.php
echo Оставь это окно открытым. Для остановки нажми Ctrl+C.
start "" "http://127.0.0.1:8005/index.php"
"%LAB5_PHP%" -S 127.0.0.1:8005 -t "%CD%"
pause
