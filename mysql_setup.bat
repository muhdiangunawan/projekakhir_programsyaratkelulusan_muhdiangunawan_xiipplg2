@echo off
REM MySQL Database Setup for Laravel - Run as Administrator if needed

echo Starting MySQL service if installed...
net start mysql
if %errorlevel% neq 0 (
    echo MySQL service not found. Check if installed/using XAMPP.
    pause
    exit /b 1
)

echo Connected to MySQL. Creating database and user...

REM Replace with your root password if set (default empty)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS laravel_installations;"
mysql -u root -p -e "CREATE USER IF NOT EXISTS 'laravel_user'@'localhost' IDENTIFIED BY 'password123';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON laravel_installations.* TO 'laravel_user'@'localhost';"
mysql -u root -p -e "FLUSH PRIVILEGES;"

echo.
echo Database 'laravel_installations' created with user 'laravel_user' / 'password123'.
echo Update your .env:
echo DB_DATABASE=laravel_installations
echo DB_USERNAME=laravel_user  
echo DB_PASSWORD=password123
echo.
echo Then run: php artisan key:generate ^&^& php artisan config:clear ^&^& php artisan migrate
pause
