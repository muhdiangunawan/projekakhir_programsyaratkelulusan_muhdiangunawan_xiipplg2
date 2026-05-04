@echo off
setlocal
rem Always load user php.ini (pdo_mysql, mbstring, suppress vendor deprecations on PHP 8.4)
set "PHPRC=%USERPROFILE%\php-8.4-cli"
php "%~dp0artisan" %*
