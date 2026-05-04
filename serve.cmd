@echo off
setlocal
set "PHPRC=%USERPROFILE%\php-8.4-cli"
rem Use 8080 if 8000 is already taken by another artisan serve
php "%~dp0artisan" serve --host=127.0.0.1 --port=8080 %*
