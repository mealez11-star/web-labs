@echo off
chcp 65001 >nul
setlocal
cd /d "%~dp0"
set "LAB_PHP=php"
if exist "C:\php\php.exe" (
    set "LAB_PHP=C:\php\php.exe"
) else (
    where php >nul 2>nul
    if errorlevel 1 (
        echo PHP не найден. Помести PHP в C:\php или добавь его в PATH.
        pause
        exit /b 1
    )
)
echo Лабораторная работа 10. Анализ текста.
echo Сайт: http://127.0.0.1:8090/index.html
echo Оставь окно сервера открытым. Для остановки нажми Ctrl+C.
start "ЛР10 — сервер PHP" "%LAB_PHP%" -S 127.0.0.1:8090 -t "%CD%"
timeout /t 2 /nobreak >nul
start "" "http://127.0.0.1:8090/index.html"
