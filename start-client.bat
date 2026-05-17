@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Start Client
REM  Opens the application connecting to the server PC
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Client
color 0B

cd /d "%~dp0"

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║        EasyClinique - Mode Client                     ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Read server IP from .env
for /f "tokens=2 delims==" %%a in ('findstr "EASYCLINIQUE_SERVER_IP" .env') do set SERVER_IP=%%a

echo  [INFO] Connexion au serveur: %SERVER_IP%
echo  [INFO] Demarrage de l'application locale...
echo.

REM Start the local Laravel instance (it connects to the remote MySQL)
php artisan serve --host=127.0.0.1 --port=8000

pause
