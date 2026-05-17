@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — MySQL Setup for LAN Access
REM  Run this on the SERVER PC after installing MySQL
REM ══════════════════════════════════════════════════════════════

title EasyClinique - MySQL Setup
color 0E
echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║        MySQL Setup for EasyClinique LAN               ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.
echo  This script creates the database and user for LAN access.
echo  MySQL must be installed and running on this PC.
echo.

set /p MYSQL_ROOT_PASS="  Enter MySQL root password (press Enter if none): "

echo.
echo  Creating database and user...
echo.

if "%MYSQL_ROOT_PASS%"=="" (
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS easyclinique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    mysql -u root -e "CREATE USER IF NOT EXISTS 'easyclinique_user'@'%%' IDENTIFIED BY 'easyclinique_secure_2024';"
    mysql -u root -e "GRANT ALL PRIVILEGES ON easyclinique.* TO 'easyclinique_user'@'%%';"
    mysql -u root -e "FLUSH PRIVILEGES;"
) else (
    mysql -u root -p%MYSQL_ROOT_PASS% -e "CREATE DATABASE IF NOT EXISTS easyclinique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    mysql -u root -p%MYSQL_ROOT_PASS% -e "CREATE USER IF NOT EXISTS 'easyclinique_user'@'%%' IDENTIFIED BY 'easyclinique_secure_2024';"
    mysql -u root -p%MYSQL_ROOT_PASS% -e "GRANT ALL PRIVILEGES ON easyclinique.* TO 'easyclinique_user'@'%%';"
    mysql -u root -p%MYSQL_ROOT_PASS% -e "FLUSH PRIVILEGES;"
)

if %errorlevel% equ 0 (
    echo.
    echo  [OK] Base de donnees 'easyclinique' creee
    echo  [OK] Utilisateur 'easyclinique_user' cree avec acces LAN
    echo  [OK] Privileges accordes
    echo.
    echo  ╔═══════════════════════════════════════════════════════╗
    echo  ║  IMPORTANT: Verifiez que MySQL ecoute sur 0.0.0.0    ║
    echo  ║                                                       ║
    echo  ║  Ouvrez my.ini (MySQL config) et assurez-vous que:   ║
    echo  ║  bind-address = 0.0.0.0                               ║
    echo  ║                                                       ║
    echo  ║  Puis redemarrez le service MySQL.                    ║
    echo  ╚═══════════════════════════════════════════════════════╝
) else (
    echo.
    echo  [ERREUR] Impossible de configurer MySQL.
    echo  Verifiez que MySQL est installe et en cours d'execution.
)

echo.
pause
