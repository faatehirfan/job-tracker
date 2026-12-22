[← Back to README](../README.md)

## Getting Started

### Prerequisites

- PHP 8.3 or higher
- Composer
- Node.js and npm
- SQLite or MySQL
- Git

---

### Installation

Clone the repository:

```bash
git clone https://github.com/faatehirfan/job-tracker.git

cd job-tracker
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database connection in `.env`, then run migrations:

```bash
php artisan migrate
```

Build frontend assets:

```bash
npm run build
```

Start the local development server:

```bash
composer run dev
```

The application will be available at `http://localhost:8000` if using Laravel's default development server configuration.

## Testing

Run the automated test suite:

```bash
php artisan test
```

Run Laravel Pint to check code formatting:

```bash
./vendor/bin/pint --test
```

## Deployment Guide

This document outlines the steps used to deploy the application to an AWS Lightsail Ubuntu VPS.

## 1. Infrastructure

| Component | Configuration |
|---|---|
| Cloud Provider | AWS Lightsail |
| Operating System | Ubuntu 24.04 LTS |
| Web Server | Apache |
| Backend | PHP / Laravel |
| Database | MySQL |
| Dependency Manager | Composer |
| Frontend Build | Vite / Node.js |
| SSL | Let's Encrypt (Certbot) |

## 2. Server Prerequisites

Connect to the server through SSH:

```bash
ssh -i your-key.pem ubuntu@YOUR_SERVER_IP
```

Update system packages:

```bash
sudo apt update && sudo apt upgrade -y
```

Install required packages:

```bash
sudo apt install apache2 mysql-server git unzip curl -y
```

Install PHP and required extensions according to the application's Laravel and PHP version requirements.

Install Composer and Node.js according to their official installation instructions.

## 3. Application Deployment

Clone the repository:

```bash
cd /var/www

sudo git clone YOUR_REPOSITORY_URL job-tracker

cd job-tracker
```

Install production dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

Install frontend dependencies and build assets:

```bash
npm ci
npm run build
```

## 4. Environment Configuration

Create the production environment file:

```bash
cp .env.example .env
nano .env
```

Configure the production environment variables:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
SESSION_SECURE_COOKIE=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_database_user
DB_PASSWORD=your_secure_password
```

*(If editing `.env` after setting `www-data` ownership and `chmod 600` in Section 6, open it with `sudo nano .env`.)*

Generate the application key:

```bash
php artisan key:generate
```

**Important:** Never commit the production `.env` file or expose database credentials, SSH private keys or other sensitive information in GitHub.

## 5. Database Configuration

Create the production database and a dedicated database user through MySQL.

Run database migrations:

```bash
php artisan migrate --force
```

Only run seeders if the application requires production seed data.

## 6. File Permissions

Configure ownership and permissions for Laravel:

```bash
sudo chown -R www-data:www-data /var/www/job-tracker

sudo chmod -R 775 storage bootstrap/cache

sudo chmod 600 .env
```

## 7. Apache Web Server Configuration

Create an Apache Virtual Host configuration for the Laravel application:

```bash
sudo nano /etc/apache2/sites-available/job-tracker.conf
```

Configure the Virtual Host:

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    ServerAdmin webmaster@localhost

    DocumentRoot /var/www/job-tracker/public

    <Directory /var/www/job-tracker/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/job-tracker_error.log
    CustomLog ${APACHE_LOG_DIR}/job-tracker_access.log combined
</VirtualHost>
```

Enable Apache's rewrite module for Laravel URL routing:

```bash
sudo a2enmod rewrite
```

Enable the application Virtual Host:

```bash
sudo a2ensite job-tracker.conf
```

Disable the default Apache site if it is no longer needed:

```bash
sudo a2dissite 000-default.conf
```

Test the Apache configuration for syntax errors:

```bash
sudo apache2ctl configtest
```

If the configuration is valid, reload Apache:

```bash
sudo systemctl reload apache2
```

Verify Apache is running:

```bash
sudo systemctl status apache2

```

## 8. SSL Configuration

Before issuing a certificate:

- Open **HTTPS (TCP port 443)** in your AWS Lightsail instance's **Networking → IPv4 Firewall**.
- If you use **Cloudflare**, temporarily set the DNS record to **DNS only (grey cloud)** while running Certbot. After the certificate is issued, you can switch back to **Proxied (orange cloud)** and set Cloudflare's **SSL/TLS** mode to **Full (strict)**.

Install Certbot and its Apache integration:

```bash
sudo apt install certbot python3-certbot-apache -y
```

Configure HTTPS:

```bash
sudo certbot --apache -d your-domain.com
```

Verify automatic certificate renewal:

```bash
sudo certbot renew --dry-run
```

## 9. Laravel Production Optimization

Clear old cached configurations and generate production caches (run as `www-data` so Apache keeps file ownership):

```bash
sudo -u www-data php artisan optimize:clear

sudo -u www-data php artisan optimize
```

Ensure the application is running with production settings:

```bash
sudo -u www-data php artisan about
```

## 10. Deployment Updates

When deploying a new version of the application:

```bash
cd /var/www/job-tracker

sudo -u www-data git pull origin main

sudo -u www-data composer install --no-dev --optimize-autoloader

npm ci

npm run build

sudo -u www-data php artisan migrate --force

sudo -u www-data php artisan optimize:clear

sudo -u www-data php artisan optimize
```

Restart queue workers if the application uses Laravel queues:

```bash
sudo -u www-data php artisan queue:restart
```

## 11. Troubleshooting

Check Apache status:

```bash
sudo systemctl status apache2
```

View Laravel application logs:

```bash
sudo tail -f storage/logs/laravel.log
```

View Apache error logs:

```bash
sudo tail -f /var/log/apache2/job-tracker_error.log
```
