@echo off
title EasyClinique - Serveur Medical
color 0A
cd /d "%~dp0"

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║       EasyClinique - Demarrage du Serveur             ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Detect local IP address
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4"') do (
    set LOCAL_IP=%%a
)
set LOCAL_IP=%LOCAL_IP: =%

echo  Votre adresse IP locale: %LOCAL_IP%
echo.
echo  ══════════════════════════════════════════════════════════
echo  Les autres PC du cabinet doivent ouvrir dans leur navigateur:
echo.
echo       http://%LOCAL_IP%:8000
echo.
echo  ══════════════════════════════════════════════════════════
echo.
echo  NE FERMEZ PAS cette fenetre pendant l'utilisation!
echo.

php artisan serve --host=0.0.0.0 --port=8000
