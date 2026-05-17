@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Build Windows Executable (No Code Signing)
REM  Creates the .exe installer using NativePHP + Electron
REM  Skips code signing for local/LAN deployment
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Build .exe
color 0E

cd /d "%~dp0"

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║   EasyClinique - Build Windows Desktop Application    ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Skip code signing for local deployment
set CSC_IDENTITY_AUTO_DISCOVERY=false
set WIN_CSC_LINK=
set WIN_CSC_KEY_PASSWORD=
set DEBUG=electron-builder

echo [1/4] Killing old processes...
taskkill /f /im easyclinique.exe 2>nul

echo [2/4] Clearing ALL caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan event:clear
php artisan cache:clear 2>nul
del /q bootstrap\cache\config.php 2>nul
echo.

echo [3/4] Building assets...
call npm run build
echo.

echo [4/4] Building Windows executable (x64)...
echo        This may take several minutes...
echo.

REM Remove old dist to avoid access denied errors
rmdir /s /q dist 2>nul

php artisan native:build win x64 --no-interaction

echo.
if exist "dist\EasyClinique-1.0.0-setup.exe" (
    echo  ╔═══════════════════════════════════════════════════════╗
    echo  ║              BUILD SUCCESSFUL!                        ║
    echo  ╠═══════════════════════════════════════════════════════╣
    echo  ║  Installer:  dist\EasyClinique-1.0.0-setup.exe        ║
    echo  ║  Portable:   dist\win-unpacked\easyclinique.exe        ║
    echo  ╚═══════════════════════════════════════════════════════╝
) else (
    echo  [!] Build may have failed. Check for errors above.
)
echo.
pause
