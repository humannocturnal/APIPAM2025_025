@echo off
title HRD Management API Server
color 0A
echo ========================================
echo    HRD Management API Server
echo ========================================
echo.
echo Server URL: http://0.0.0.0:8000
echo Android Emulator: http://10.0.2.2:8000
echo.
echo Press Ctrl+C to stop server
echo ========================================
echo.
cd /d "%~dp0"
php -S 0.0.0.0:8000 index.php
pause
