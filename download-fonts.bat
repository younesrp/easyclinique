@echo off
REM ══════════════════════════════════════════════════════════════
REM  EasyClinique — Download Fonts for Offline Use
REM  Downloads DM Sans and JetBrains Mono from Google Fonts
REM ══════════════════════════════════════════════════════════════

title EasyClinique - Font Download
echo.
echo  Downloading fonts for offline use...
echo.

cd /d "%~dp0\public\fonts"

REM Download DM Sans
echo  [1/6] DM Sans Regular...
curl -L -o DMSans-Regular.woff2 "https://fonts.gstatic.com/s/dmsans/v15/rP2tp2ywxg089UriI5-g4vlH9VoD8CmcqZG40F9JadbnoEwAopxhS2f3ZQ.woff2" 2>nul
if exist DMSans-Regular.woff2 (echo      OK) else (echo      FAILED - download manually)

echo  [2/6] DM Sans Medium...
curl -L -o DMSans-Medium.woff2 "https://fonts.gstatic.com/s/dmsans/v15/rP2tp2ywxg089UriI5-g4vlH9VoD8CmcqZG40F9JadbnoEwAkJxhS2f3ZQ.woff2" 2>nul
if exist DMSans-Medium.woff2 (echo      OK) else (echo      FAILED - download manually)

echo  [3/6] DM Sans SemiBold...
curl -L -o DMSans-SemiBold.woff2 "https://fonts.gstatic.com/s/dmsans/v15/rP2tp2ywxg089UriI5-g4vlH9VoD8CmcqZG40F9JadbnoEwAfJthS2f3ZQ.woff2" 2>nul
if exist DMSans-SemiBold.woff2 (echo      OK) else (echo      FAILED - download manually)

echo  [4/6] DM Sans Bold...
curl -L -o DMSans-Bold.woff2 "https://fonts.gstatic.com/s/dmsans/v15/rP2tp2ywxg089UriI5-g4vlH9VoD8CmcqZG40F9JadbnoEwARZthS2f3ZQ.woff2" 2>nul
if exist DMSans-Bold.woff2 (echo      OK) else (echo      FAILED - download manually)

echo  [5/6] JetBrains Mono Regular...
curl -L -o JetBrainsMono-Regular.woff2 "https://fonts.gstatic.com/s/jetbrainsmono/v18/tDbY2o-flEEny0FZhsfKu5WU4zr3E_BX0PnT8RD8yKxjPVmUsaaDhw.woff2" 2>nul
if exist JetBrainsMono-Regular.woff2 (echo      OK) else (echo      FAILED - download manually)

echo  [6/6] JetBrains Mono Medium...
curl -L -o JetBrainsMono-Medium.woff2 "https://fonts.gstatic.com/s/jetbrainsmono/v18/tDbY2o-flEEny0FZhsfKu5WU4zr3E_BX0PnT8RD8yKxTPVmUsaaDhw.woff2" 2>nul
if exist JetBrainsMono-Medium.woff2 (echo      OK) else (echo      FAILED - download manually)

echo.
echo  Font download complete!
echo  Files are in: public\fonts\
echo.
pause
