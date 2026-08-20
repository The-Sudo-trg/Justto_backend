# Hostinger Production Deployment Guide

> **Complete guide for deploying and maintaining Justto on Hostinger shared hosting**

---

## Table of Contents

1. [Prerequisites](#1-prerequisites)
2. [Initial Setup](#2-initial-setup)
3. [Domain Configuration](#3-domain-configuration)
4. [Database Setup](#4-database-setup)
5. [Backend (Laravel) Deployment](#5-backend-laravel-deployment)
6. [Frontend (Flutter Web) Deployment](#6-frontend-flutter-web-deployment)
7. [SSL Configuration](#7-ssl-configuration)
8. [PHP Configuration](#8-php-configuration)
9. [Cron Jobs](#9-cron-jobs)
10. [Firebase Setup](#10-firebase-setup)
11. [Payment Gateway Setup](#11-payment-gateway-setup)
12. [Performance Optimization](#12-performance-optimization)
13. [Backup Strategy](#13-backup-strategy)
14. [Updating the Application](#14-updating-the-application)
15. [Post-Deployment Checklist](#15-post-deployment-checklist)

---

## 1. Prerequisites

### Hostinger Plan Requirements

| Requirement | Minimum | Recommended |
|-------------|---------|-------------|
| **Plan** | Business Shared | Cloud Hosting / VPS |
| **PHP Version** | 8.2 | 8.2+ |
| **MySQL** | 8.0 | 8.0 |
| **Storage** | 10 GB | 50+ GB |
| **Bandwidth** | Unlimited | Unlimited |
| **SSL Certificate** | Free (Let's Encrypt) | Free |

### Required PHP Extensions

```
curl, json, mbstring, openssl, pdo, pdo_mysql, 
xml, tokenizer, bcmath, gd, fileinfo, zip, 
intl, sodium, redis (optional)
```

Check in Hostinger Panel: **PHP Configuration** > **Extensions**

---

## 2. Initial Setup

### Step 1: Access Hostinger hPanel

1. Go to [hpanel.hostinger.com](https://hpanel.hostinger.com)
2. Log in with your Hostinger account
3. Select your hosting plan

### Step 2: Upload Files

**Option A: File Manager (Recommended for small files)**
1. Go to **Files** > **File Manager**
2. Navigate to `public_html/`
3. Upload the project files

**Option B: SSH/FTP (Recommended for large deployments)**
```bash
# Connect via SSH
ssh u280046187@your-server-address

# Navigate to public_html
cd ~/public_html

# Upload via SCP from local machine
scp -r ./public_html/* u280046187@your-server:~/public_html/
```

**Option C: Git (Recommended for CI/CD)**
```bash
# In Hostinger Terminal
cd ~/public_html
git clone <your-repo-url> .
```

### Step 3: Set File Permissions

```bash
# Via SSH in Hostinger Terminal
cd ~/public_html

# Laravel backend permissions
chmod -R 755 login/
chmod -R 775 login/storage/
chmod -R 775 login/bootstrap/cache/

# Web directory permissions
chmod 644 .htaccess
chmod 644 index.php
chmod 644 manifest.json
chmod 644 robots.txt
```

---

## 3. Domain Configuration

### Primary Domain: justto.in

1. **hPanel** > **Domains** > **justto.in**
2. Set **DNS Records:**

| Type | Name | Value | TTL |
|------|------|-------|-----|
| A | @ | Server IP | 14400 |
| A | www | Server IP | 14400 |
| CNAME | login | justto.in | 14400 |

### Subdomain: login.justto.in

1. **hPanel** > **Domains** > **Subdomains**
2. Create subdomain: `login`
3. Point to: `public_html/login/public/`

### Alternative: Single Domain Setup

If you want both frontend and backend on the same domain:

1. Frontend: `justto.in/` (root)
2. Backend: `justto.in/login/` (subdirectory)

Update `.env`:
```env
APP_URL=https://justto.in/login
```

---

## 4. Database Setup

### Step 1: Create Database

1. **hPanel** > **Databases** > **MySQL Databases**
2. Create new database:
   - **Database Name:** `u280046187_justto`
   - **Username:** `u280046187_justto`
   - **Password:** Generate strong password

### Step 2: Import Database

**Option A: phpMyAdmin**
1. **hPanel** > **Databases** > **phpMyAdmin**
2. Select the database
3. Click **Import**
4. Upload the `.sql` file
5. Click **Go**

**Option B: SSH Import**
```bash
# Upload SQL file first
scp database.sql u280046187@server:~/

# Import via SSH
mysql -u u280046187_justto -p u280046187_justto < ~/database.sql
```

### Step 3: Update .env

Edit `/login/.env`:

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u280046187_justto
DB_USERNAME=u280046187_justto
DB_PASSWORD=your_new_password_here
```

---

## 5. Backend (Laravel) Deployment

### Step 1: Upload Laravel Files

Upload the `login/` directory contents to the appropriate location.

### Step 2: Configure Web Root

**For subdomain (login.justto.in):**
1. **hPanel** > **Domains** > **Subdomains**
2. Set document root to: `public_html/login/public`

**For subdirectory (justto.in/login/):**
1. Create `.htaccess` in `public_html/login/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### Step 3: Run Laravel Setup Commands

Via **Hostinger SSH Terminal**:

```bash
cd ~/public_html/login

# Install dependencies
composer install --no-dev --optimize-autoloader

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed --force

# Create storage link
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 4: Configure .htaccess

The Laravel `.htaccess` in `login/public/` handles routing. Ensure it's properly configured:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Hide .env file
<Files .env>
    Order allow,deny
    Deny from all
</Files>
```

### Step 5: Set Environment

```env
APP_ENV=live
APP_DEBUG=false
APP_MODE=live
APP_URL=https://login.justto.in
```

---

## 6. Frontend (Flutter Web) Deployment

### Step 1: Build Flutter Web App

On your local machine:

```bash
# Navigate to Flutter project
cd /path/to/flutter/project

# Get dependencies
flutter pub get

# Build for web
flutter build web --release --web-renderer canvaskit

# Output is in build/web/
```

### Step 2: Upload to Hostinger

Upload these files/directories to `public_html/`:

```
public_html/
├── index.php              # Flutter entry point
├── main.dart.js           # Compiled Flutter app
├── flutter.js             # Flutter engine
├── flutter_bootstrap.js   # Bootstrap script
├── flutter_service_worker.js  # PWA service worker
├── firebase-messaging-sw.js   # FCM service worker
├── manifest.json          # PWA manifest
├── style.css              # Loading styles
├── favicon.png            # App icon
├── logo.png               # Brand logo
├── robots.txt             # SEO config
├── .htaccess              # URL rewriting
├── assets/                # Flutter assets
├── canvaskit/             # CanvasKit WASM
└── web/                   # (optional)
```

### Step 3: Configure .htaccess

The root `.htaccess` handles SPA routing:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteRule ^index.php$ - [L]
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule . index.php [L]
</IfModule>
```

### Step 4: Update API URL

In `index.php`, ensure the backend URL is correct:

```javascript
const backendUrl = 'https://login.justto.in';
```

---

## 7. SSL Configuration

### Enable Free SSL

1. **hPanel** > **SSL** > **SSL/TLS**
2. Select **Let's Encrypt**
3. Choose domain: `justto.in`
4. Click **Install**
5. Enable **Force HTTPS**

### Force HTTPS

Add to root `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### Verify SSL

```bash
# Check SSL status
curl -I https://justto.in
curl -I https://login.justto.in
```

---

## 8. PHP Configuration

### Increase PHP Limits

**hPanel** > **PHP Configuration** > **PHP Options**:

```ini
memory_limit = 512M
max_execution_time = 300
max_input_time = 300
post_max_size = 100M
upload_max_filesize = 100M
max_file_uploads = 20
```

### Required PHP Extensions

Enable these in **PHP Configuration** > **Extensions**:

```
curl
json
mbstring
openssl
pdo
pdo_mysql
xml
tokenizer
bcmath
gd
fileinfo
zip
intl
sodium
exif
```

---

## 9. Cron Jobs

### Laravel Scheduler

1. **hPanel** > **Advanced** > **Cron Jobs**
2. Add new cron job:

| Setting | Value |
|---------|-------|
| **Command** | `cd /home/u280046187/public_html/login && php artisan schedule:run >> /dev/null 2>&1` |
| **Frequency** | Every 1 minute |

### Queue Worker (if using database queue)

```bash
# Via SSH
cd ~/public_html/login
nohup php artisan queue:work --sleep=3 --tries=3 &
```

**Note:** On shared hosting, queue workers may not persist. Consider using `sync` driver or upgrading to VPS/Cloud hosting.

---

## 10. Firebase Setup

### Step 1: Create Firebase Project

1. Go to [Firebase Console](https://console.firebase.google.com)
2. Create new project: `justto-45779`
3. Enable services:
   - Cloud Messaging
   - Analytics
   - Authentication (Phone)

### Step 2: Register Web App

1. **Firebase Console** > **Project Settings** > **Add App** > **Web**
2. Register app with nickname: `justto-web`
3. Copy the config object:

```javascript
const firebaseConfig = {
    apiKey: "AIzaSy...",
    authDomain: "justto-45779.firebaseapp.com",
    projectId: "justto-45779",
    storageBucket: "justto-45779.firebasestorage.app",
    messagingSenderId: "932231614342",
    appId: "1:932231614342:web:..."
};
```

### Step 3: Download Service Account Key

1. **Firebase Console** > **Project Settings** > **Service Accounts**
2. Click **Generate New Private Key**
3. Save as `login/app/Http/Controllers/firebase-service-account.json`
4. Update `login/config/firebase.php`:

```php
'credentials' => [
    'file' => env('FIREBASE_CREDENTIALS', app_path('Http/Controllers/firebase-service-account.json')),
],
```

### Step 4: Configure Cloud Messaging

1. **Firebase Console** > **Cloud Messaging** > **Web Push Certificates**
2. Upload VAPID key pair (if needed)

---

## 11. Payment Gateway Setup

### Stripe

1. Go to [Stripe Dashboard](https://dashboard.stripe.com)
2. Get API keys (Publishable + Secret)
3. **Admin Panel** > **Settings** > **Payment Method** > **Stripe**
4. Enter keys and save

### PayPal

1. Go to [PayPal Developer](https://developer.paypal.com)
2. Create app, get Client ID + Secret
3. **Admin Panel** > **Settings** > **Payment Method** > **PayPal**
4. Enter credentials

### RazorPay

1. Go to [RazorPay Dashboard](https://dashboard.razorpay.com)
2. Get API Key + Secret
3. **Admin Panel** > **Settings** > **Payment Method** > **RazorPay**
4. Enter credentials

### SSLCommerz

1. Go to [SSLCommerz](https://www.sslcommerz.com)
2. Get Store ID + Store Password
3. **Admin Panel** > **Settings** > **Payment Method** > **SSLCommerz**
4. Enter credentials

### bKash

1. Go to [bKash Developer](https://developer.bkash.com)
2. Get App Key + App Secret + Username + Password
3. **Admin Panel** > **Settings** > **Payment Method** > **bKash**
4. Enter credentials

---

## 12. Performance Optimization

### Enable Caching

```bash
cd ~/public_html/login
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Optimize Autoloader

```bash
composer dump-autoload --optimize --no-dev
```

### Enable Gzip Compression

Add to `.htaccess`:

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css
    AddOutputFilterByType DEFLATE application/javascript application/json
    AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>
```

### Enable Browser Caching

Add to `.htaccess`:

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/wasm "access plus 1 year"
</IfModule>
```

### CDN for Static Assets

Consider using Cloudflare or similar CDN for:
- `main.dart.js` (~2-5 MB)
- `canvaskit.wasm` (~5-10 MB)
- `assets/` directory

---

## 13. Backup Strategy

### Database Backup

```bash
# Via SSH (daily cron job)
mysqldump -u u280046187_justto -p u280046187_justto > ~/backup/db_$(date +%Y%m%d).sql

# Compress
gzip ~/backup/db_$(date +%Y%m%d).sql
```

### File Backup

```bash
# Backup key files
tar -czf ~/backup/files_$(date +%Y%m%d).tar.gz \
    ~/public_html/index.php \
    ~/public_html/main.dart.js \
    ~/public_html/login/.env \
    ~/public_html/login/app \
    ~/public_html/login/config \
    ~/public_html/login/routes \
    ~/public_html/login/database
```

### Automated Backup Script

Create `~/backup/backup.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d)
BACKUP_DIR=~/backup

# Database backup
mysqldump -u u280046187_justto -p'password' u280046187_justto | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# File backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz ~/public_html/login/.env ~/public_html/login/app ~/public_html/login/config ~/public_html/login/routes

# Remove backups older than 30 days
find $BACKUP_DIR -name "*.gz" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
```

Add to cron:
```bash
0 2 * * * ~/backup/backup.sh
```

### Hostinger Backup

1. **hPanel** > **Advanced** > **Backups**
2. Enable **Daily Backups**
3. Keep at least 7 days of backups

---

## 14. Updating the Application

### Backend Updates (Laravel)

```bash
# SSH into server
ssh u280046187@server

# Navigate to login directory
cd ~/public_html/login

# Put in maintenance mode
php artisan down

# Pull latest changes (if using Git)
git pull origin main

# Install new dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear and rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Bring back online
php artisan up
```

### Frontend Updates (Flutter Web)

```bash
# Local machine: rebuild Flutter app
flutter build web --release --web-renderer canvaskit

# Upload new build files to public_html/
# Files to update:
# - main.dart.js
# - flutter.js
# - flutter_bootstrap.js
# - flutter_service_worker.js
# - assets/
# - canvaskit/
```

### Update Checklist

- [ ] Backup database before updates
- [ ] Backup `.env` file
- [ ] Test on staging environment first
- [ ] Check PHP version compatibility
- [ ] Review changelog for breaking changes
- [ ] Update API version if needed
- [ ] Test payment gateways after update
- [ ] Verify push notifications
- [ ] Clear all caches
- [ ] Monitor error logs for 24 hours

---

## 15. Post-Deployment Checklist

### Immediate Checks

- [ ] Frontend loads at `https://justto.in`
- [ ] Backend loads at `https://login.justto.in`
- [ ] SSL certificate is valid
- [ ] Database connection works
- [ ] Admin login works
- [ ] Vendor login works
- [ ] Customer app loads
- [ ] Push notifications work
- [ ] Payment gateways configured
- [ ] Google Maps loads
- [ ] Email sending works
- [ ] File uploads work

### Security Checks

- [ ] `.env` is not publicly accessible
- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=live`
- [ ] Obfuscated files removed (`vx.php`, `x.php`)
- [ ] `wp-blog.php` removed or secured
- [ ] HTTPS forced
- [ ] CORS configured properly
- [ ] Rate limiting enabled
- [ ] SQL injection protection active

### Performance Checks

- [ ] Page load time < 3 seconds
- [ ] Images optimized
- [ ] Gzip compression enabled
- [ ] Browser caching configured
- [ ] CDN configured (if applicable)
- [ ] Database queries optimized

---

## Quick Reference

### Hostinger Panel Navigation

| Task | Location |
|------|----------|
| File Manager | hPanel > Files > File Manager |
| Database | hPanel > Databases > MySQL Databases |
| phpMyAdmin | hPanel > Databases > phpMyAdmin |
| SSH Terminal | hPanel > Advanced > Terminal |
| Cron Jobs | hPanel > Advanced > Cron Jobs |
| PHP Settings | hPanel > PHP Configuration |
| SSL | hPanel > SSL > SSL/TLS |
| Backups | hPanel > Advanced > Backups |
| Subdomains | hPanel > Domains > Subdomains |

### Common SSH Commands

```bash
# Check disk usage
du -sh ~/public_html/*

# Check PHP version
php -v

# Check Laravel status
cd ~/public_html/login && php artisan --version

# View error logs
tail -f ~/public_html/login/storage/logs/laravel.log

# Restart queue worker
php artisan queue:restart

# Clear all caches
php artisan cache:clear && php artisan config:cache && php artisan route:cache
```

---

*For CI/CD pipeline setup, see `CI_CD_GUIDE.md`*
