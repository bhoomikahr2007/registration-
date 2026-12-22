@echo off
title Hassan Academic Portal - Local PHP Server
cd /d "%~dp0"
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo PHP was not found in PATH. Please install PHP 8+ or open this folder inside XAMPP htdocs.
    pause
    exit /b 1
)
echo Starting Hassan Academic Portal at http://localhost:8000 ...
start "" http://localhost:8000
php -S localhost:8000
