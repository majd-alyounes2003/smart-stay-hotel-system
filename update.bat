@echo off
setlocal
title Smart Stay - update
rem Double-click to get the latest version of the project, then run start.bat.
cd /d "%~dp0"

echo Getting the latest version...
git pull || goto :failed

cd backend
echo Updating PHP packages...
call composer install --no-interaction || goto :failed
if exist database\database.sqlite (
  php artisan migrate --force || goto :failed
)
php artisan optimize:clear >nul

echo.
echo Update finished. Now double-click start.bat to run the site.
pause
exit /b 0

:failed
echo.
echo Something went wrong - see the message above.
pause
exit /b 1
