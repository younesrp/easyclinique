@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Windows Firewall Configuration
REM  Run this as Administrator on the SERVER PC
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Firewall Setup
color 0C

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║   EasyClinique - Configuration Pare-feu Windows       ║
echo  ║   (Executez en tant qu'Administrateur)                ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.

REM Check for admin privileges
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERREUR] Ce script doit etre execute en tant qu'Administrateur.
    echo Cliquez droit ^> Executer en tant qu'administrateur
    pause
    exit /b 1
)

echo [1/3] Ouverture du port 8000 (serveur web Laravel)...
netsh advfirewall firewall add rule name="EasyClinique - Serveur Web" dir=in action=allow protocol=tcp localport=8000 profile=private
echo      Port 8000 ouvert pour le reseau prive.

echo.
echo [2/3] Ouverture du port 3306 (MySQL)...
netsh advfirewall firewall add rule name="EasyClinique - MySQL" dir=in action=allow protocol=tcp localport=3306 profile=private
echo      Port 3306 ouvert pour le reseau prive.

echo.
echo [3/3] Ouverture du port 9876 (decouverte LAN)...
netsh advfirewall firewall add rule name="EasyClinique - LAN Discovery" dir=in action=allow protocol=udp localport=9876 profile=private
echo      Port 9876 ouvert pour le reseau prive.

echo.
echo  ╔═══════════════════════════════════════════════════════╗
echo  ║              Pare-feu configure !                     ║
echo  ║                                                       ║
echo  ║  Ports ouverts (reseau prive uniquement):             ║
echo  ║  - 8000/TCP  (serveur web)                            ║
echo  ║  - 3306/TCP  (base de donnees MySQL)                  ║
echo  ║  - 9876/UDP  (decouverte automatique)                 ║
echo  ║                                                       ║
echo  ║  NOTE: Ces regles s'appliquent uniquement au          ║
echo  ║  profil reseau "Prive" (pas public).                  ║
echo  ╚═══════════════════════════════════════════════════════╝
echo.
pause
