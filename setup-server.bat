@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Server Setup Script
REM  Run this on the MAIN PC (the one that hosts the database)
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Configuration du Serveur
color 0A
echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║        EasyClinique - Configuration Serveur           ║
echo  ║        Système de gestion de cabinet médical          ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Check if PHP is available
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERREUR] PHP n'est pas installe ou n'est pas dans le PATH.
    echo Veuillez installer PHP 8.2+ et reessayer.
    echo Telecharger sur: https://windows.php.net/download/
    pause
    exit /b 1
)

REM Check PHP version
echo [INFO] Verification de PHP...
php -v
echo.

REM Check if Composer is available
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERREUR] Composer n'est pas installe.
    echo Telecharger sur: https://getcomposer.org/download/
    pause
    exit /b 1
)

REM Navigate to project directory
cd /d "%~dp0"

echo [1/7] Installation des dependances PHP...
call composer install --no-dev --optimize-autoloader
echo.

echo [2/7] Installation des dependances Node.js...
call npm install
echo.

echo [3/7] Compilation des assets...
call npm run build
echo.

echo [4/7] Configuration de l'environnement...
if not exist ".env" (
    copy .env.server .env
    echo    Fichier .env cree a partir de .env.server
) else (
    echo    Fichier .env existant conserve.
)

echo [5/7] Generation de la cle d'application...
call php artisan key:generate --force
echo.

echo [6/7] Migration de la base de donnees...
call php artisan migrate --force
echo.

echo [7/7] Seeding des donnees de demonstration...
set /p SEED="Voulez-vous charger les donnees de demo? (o/n): "
if /i "%SEED%"=="o" (
    call php artisan db:seed --force
    echo    Donnees chargees.
) else (
    echo    Seed ignore.
)

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║             Configuration terminee !                  ║
echo  ╠═══════════════════════════════════════════════════════╣
echo  ║                                                       ║
echo  ║  Pour demarrer le serveur, executez:                  ║
echo  ║  > start-server.bat                                   ║
echo  ║                                                       ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.
pause
