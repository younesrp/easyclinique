@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Client Setup Script
REM  Run this on OTHER PCs (not the main server)
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Configuration Client
color 0B
echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║        EasyClinique - Configuration Client            ║
echo  ║        Connexion au PC serveur du cabinet             ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

cd /d "%~dp0"

REM Ask for the server IP
echo  Entrez l'adresse IP du PC serveur principal.
echo  (Vous la trouverez sur l'ecran du PC serveur)
echo.
set /p SERVER_IP="  Adresse IP du serveur: "

echo.
echo [1/4] Installation des dependances...
call composer install --no-dev --optimize-autoloader
echo.

echo [2/4] Compilation des assets...
call npm install
call npm run build
echo.

echo [3/4] Configuration de l'environnement...
copy .env.client .env
echo    Fichier .env cree a partir de .env.client

REM Replace the server IP in .env
powershell -Command "(Get-Content .env) -replace '192.168.1.100', '%SERVER_IP%' | Set-Content .env"
echo    IP du serveur configure: %SERVER_IP%

echo [4/4] Generation de la cle...
call php artisan key:generate --force
echo.

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║             Configuration terminee !                  ║
echo  ╠═══════════════════════════════════════════════════════╣
echo  ║                                                       ║
echo  ║  Serveur connecte: %SERVER_IP%                        ║
echo  ║                                                       ║
echo  ║  Pour demarrer l'application:                         ║
echo  ║  > start-client.bat                                   ║
echo  ║                                                       ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.
pause
