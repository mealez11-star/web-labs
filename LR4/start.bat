@echo off
cd /d "%~dp0"
where php >nul 2>nul
if %errorlevel% equ 0 (
    php -S localhost:8000
) else (
    if exist "C:\PHP\php.exe" (
        "C:\PHP\php.exe" -S localhost:8000
    ) else (
        echo PHP not found. Install PHP or configure its path.
        pause
    )
)
