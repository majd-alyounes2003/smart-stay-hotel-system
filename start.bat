@echo off
setlocal
title Smart Stay - server
rem Double-click to run the Smart Stay website.
rem The first run also installs everything; later runs just start the server.
cd /d "%~dp0backend"

where php >nul 2>nul || (
  echo PHP was not found. Install PHP 8.2 or newer and add it to PATH.
  pause
  exit /b 1
)

if not exist vendor\autoload.php (
  echo Installing PHP packages - first run only, please wait...
  call composer install --no-interaction || goto :failed
)

if not exist .env (
  echo Creating the settings file .env ...
  copy /y .env.example .env >nul
  php artisan key:generate --force || goto :failed
)

if not exist database\database.sqlite (
  echo Creating the database with demo data...
  type nul > database\database.sqlite
  php artisan migrate --seed --force || goto :failed
) else (
  rem Applies new database changes after an update; does nothing otherwise.
  php artisan migrate --force || goto :failed
)

php artisan optimize:clear >nul

cls
echo.
echo   =============================================
echo     Smart Stay is running
echo   =============================================
echo.
echo   On this computer:   http://localhost:8000
echo.
echo   On the phone (same Wi-Fi), use this computer's address:
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4"') do (
  for /f "tokens=1" %%b in ("%%a") do echo       http://%%b:8000
)
echo.
echo   Keep this window open while you use the site.
echo   To stop the site, close this window.
echo.

rem Open the website in the browser once the server is up.
start "" cmd /c "timeout /t 3 /nobreak >nul & start http://localhost:8000"

php artisan serve --host=0.0.0.0 --port=8000
echo.
echo The server stopped. If port 8000 is busy, close the other server window first.
pause
exit /b 0

:failed
echo.
echo Something went wrong - see the message above.
pause
exit /b 1
