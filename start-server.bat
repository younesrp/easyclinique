@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Start Server
REM  Starts the Laravel server accessible on the local network
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Serveur
color 0A

cd /d "%~dp0"

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║        EasyClinique - Serveur Local                   ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Detect local IP
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    set LOCAL_IP=%%a
)
set LOCAL_IP=%LOCAL_IP: =%

echo  [INFO] Adresse IP locale detectee: %LOCAL_IP%
echo  [INFO] Le serveur sera accessible sur: http://%LOCAL_IP%:8000
echo.
echo  Partagez cette adresse avec les autres PC du cabinet.
echo  ─────────────────────────────────────────────────────────
echo  Appuyez sur Ctrl+C pour arreter le serveur.
echo.

REM Start the server on 0.0.0.0 so it's accessible from other PCs
php artisan serve --host=0.0.0.0 --port=8000

pause
