@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Clean and Rebuild
REM ══════════════════════════════════════════════════════════════
cd /d "%~dp0"

echo Killing old processes...
taskkill /f /im easyclinique.exe 2>nul

echo Removing old dist folder...
rmdir /s /q dist 2>nul

echo Setting build environment...
set CSC_IDENTITY_AUTO_DISCOVERY=false

echo Starting build...
php artisan config:clear
php artisan native:build win x64 --no-interaction

echo.
echo ========================================
echo   BUILD COMPLETE
echo   Check dist\win-unpacked\ for your app
echo ========================================
pause
