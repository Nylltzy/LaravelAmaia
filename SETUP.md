# Setup Guide

This document explains how to set up the AmaiaLaravel application on a fresh Windows laptop using XAMPP and MySQL.

## 1. Open CMD

The first step is always to open the terminal.

- Press `Win + R`
- Type `cmd`
- Press `Enter`

If you want the terminal directly in the project folder instead:

- Open File Explorer, go to `c:\xampp\htdocs\AmaiaLaravel`
- Hold `Shift`, right-click an empty area, and choose `Open command window here`

## 2. Install system dependencies

Use CMD for the following commands whenever possible.

1. Install Git
   - If you have `winget`, run:

```cmd
winget install --id Git.Git -e --source winget
```

2. Install XAMPP
   - Download and install XAMPP manually or with the installer.
   - XAMPP provides Apache, PHP, and MySQL together.
   - Use a version with PHP 8.2.
   - https://www.apachefriends.org/download_success.html
   - Paste the link to a browser and you'll see this on the screen "Your download will start automatically. If it doesn't, click here.", click the 'click here'.
   - After installing, it'll go to the set-up page, just walk through the steps and wait.

3. Install Composer
   - If you have `winget`, run:

```cmd
winget install --id GitHub.Composer -e --source winget
```

4. Install Node.js and npm
   - If you have `winget`, run:

```cmd
winget install --id OpenJS.NodeJS.LTS -e --source winget
```

## 3. Open the project folder

From CMD, run:

```cmd
cd c:\xampp\htdocs\AmaiaLaravel
```

## 4. Install PHP dependencies

```cmd
composer install
```

## 5. Install Node dependencies

```cmd
npm install
```

## 6. Configure environment

Create the environment file and generate the application key:

```cmd
copy .env.example .env
php artisan key:generate
```

then copy the .env file sent on the facebook groupchat

## 7. Database setup

Before continuing, start Apache and MySQL from the XAMPP Control Panel.

Update `.env` with the MySQL connection details for XAMPP (or replace the values with the `.env` file shared in your group chat):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=amaialaravel
DB_USERNAME=root
DB_PASSWORD=
```

Then create the database using phpMyAdmin or the MySQL command line.

### Create the database in phpMyAdmin

1. Open `http://127.0.0.1/phpmyadmin`
2. Create a database named `amaialaravel`
3. Leave collation as `utf8mb4_unicode_ci`

## 8. Run database migrations

```cmd
php artisan migrate
```

Set the first super admin password in `.env` before you seed:

```env
SUPER_ADMIN_EMAIL=amaiastepsmandauerms@gmail.com
SUPER_ADMIN_PASSWORD=<choose your own strong password>
```

Then create the default super admin account:

```cmd
php artisan db:seed
```

If `SUPER_ADMIN_PASSWORD` is empty, the seeder skips the account. It never resets the password of an account that already exists.

## 9. Build frontend assets

```cmd
npm run build
```

## 10. Start the application

Use the same serve command that opens the app on all interfaces.

```cmd
php artisan serve --host=0.0.0.0 --port=8000
```

Before accessing the application, you need to know the IP Address of the Wi-Fi Network that you're currently connected to.

```cmd
ipconfig
```

Look for the `IPv4 Address` under the active wireless adapter, copy the 'IPv4 Address', then open and paste this in browser:

```
http://<your-ip-address>:8000

sample format:
http://192.168.0.10:8000
```

## Quick command checklist

```cmd
cd c:\xampp\htdocs\AmaiaLaravel
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

## Notes

- The app is built with Laravel 12.
- Set `SUPER_ADMIN_PASSWORD` in `.env` before `php artisan db:seed`. The seeder has no password in the code.
- Use XAMPP's Apache and MySQL for the local environment.
- Point the web root to `c:\xampp\htdocs\AmaiaLaravel\public` only if you host it directly via Apache.
