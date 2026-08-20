# CI/CD Pipeline & Update Guide

> **Automated deployment and update procedures for Justto**

---

## Table of Contents

1. [Overview](#1-overview)
2. [Git Setup](#2-git-setup)
3. [GitHub Actions Pipeline](#3-github-actions-pipeline)
4. [Deployment Methods](#4-deployment-methods)
5. [Update Procedures](#5-update-procedures)
6. [Database Migrations](#6-database-migrations)
7. [Rollback Procedures](#7-rollback-procedures)
8. [Environment Management](#8-environment-management)
9. [Monitoring & Alerts](#9-monitoring--alerts)
10. [Maintenance Mode](#10-maintenance-mode)

---

## 1. Overview

### Deployment Flow

```
Developer pushes code
        |
        v
GitHub Repository
        |
        v
GitHub Actions (CI)
        |
        ├── Run tests
        ├── Lint code
        ├── Build assets
        └── Create release
        |
        v
Deployment to Hostinger (CD)
        |
        ├── SSH to server
        ├── Pull changes
        ├── Run migrations
        ├── Clear caches
        └── Verify deployment
```

### Environments

| Environment | URL | Purpose |
|-------------|-----|---------|
| **Development** | localhost | Local development |
| **Staging** | staging.justto.in | Pre-production testing |
| **Production** | justto.in / login.justto.in | Live application |

---

## 2. Git Setup

### Initialize Repository

```bash
# Create repository
git init
git remote add origin https://github.com/your-username/justto-project.git

# Create .gitignore
cat > .gitignore << 'EOF'
# Laravel
login/vendor/
login/node_modules/
login/.env
login/storage/logs/*
login/storage/framework/cache/*
login/storage/framework/sessions/*
login/storage/framework/views/*
login/bootstrap/cache/*.php

# Flutter
build/
.dart_tool/
.packages

# IDE
.idea/
.vscode/
*.swp
*.swo

# OS
.DS_Store
Thumbs.db

# Sensitive files
*.pem
*.key
firebase-service-account.json
EOF

# Initial commit
git add .
git commit -m "Initial commit: Justto project setup"
git push -u origin main
```

### Branch Strategy

```
main (production)
  |
  ├── develop (staging)
  |     |
  |     ├── feature/login-flow
  |     ├── feature/payment-integration
  |     └── bugfix/order-status
  |
  └── hotfix/critical-fix
```

### Branch Protection

In GitHub: **Settings** > **Branches** > **Add rule**

- Branch name pattern: `main`
- Require pull request reviews
- Require status checks to pass
- Require branches to be up to date
- Include administrators

---

## 3. GitHub Actions Pipeline

### Backend Pipeline (Laravel)

Create `.github/workflows/backend.yml`:

```yaml
name: Backend CI/CD

on:
  push:
    branches: [main, develop]
    paths:
      - 'login/**'
  pull_request:
    branches: [main]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: test_db
          MYSQL_USER: test_user
          MYSQL_PASSWORD: test_pass
        ports:
          - 3306:3306
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3

    steps:
      - uses: actions/checkout@v3

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          extensions: mbstring, xml, ctype, json, bcmath, gd, pdo, pdo_mysql
          coverage: xdebug

      - name: Cache Composer
        uses: actions/cache@v3
        with:
          path: vendor
          key: ${{ runner.os }}-composer-${{ hashFiles('**/composer.lock') }}

      - name: Install Dependencies
        working-directory: ./login
        run: composer install --no-progress --prefer-dist

      - name: Copy Environment File
        working-directory: ./login
        run: cp .env.example .env

      - name: Generate Application Key
        working-directory: ./login
        run: php artisan key:generate

      - name: Run Migrations
        working-directory: ./login
        env:
          DB_CONNECTION: mysql
          DB_HOST: 127.0.0.1
          DB_PORT: 3306
          DB_DATABASE: test_db
          DB_USERNAME: test_user
          DB_PASSWORD: test_pass
        run: php artisan migrate --force

      - name: Run Tests
        working-directory: ./login
        run: php artisan test

      - name: Run PHPStan (Static Analysis)
        working-directory: ./login
        run: vendor/bin/phpstan analyse --memory-limit=2G
        continue-on-error: true

  deploy-staging:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/develop'

    steps:
      - uses: actions/checkout@v3

      - name: Deploy to Staging
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.STAGING_HOST }}
          username: ${{ secrets.STAGING_USER }}
          key: ${{ secrets.STAGING_SSH_KEY }}
          script: |
            cd ~/public_html/login
            git pull origin develop
            composer install --no-dev --optimize-autoloader
            php artisan migrate --force
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache

  deploy-production:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'

    steps:
      - uses: actions/checkout@v3

      - name: Deploy to Production
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.PRODUCTION_HOST }}
          username: ${{ secrets.PRODUCTION_USER }}
          key: ${{ secrets.PRODUCTION_SSH_KEY }}
          script: |
            cd ~/public_html/login
            
            # Enable maintenance mode
            php artisan down
            
            # Backup database
            mysqldump -u ${{ secrets.DB_USER }} -p${{ secrets.DB_PASSWORD }} ${{ secrets.DB_NAME }} > ~/backup/db_$(date +%Y%m%d_%H%M).sql
            
            # Pull changes
            git pull origin main
            
            # Install dependencies
            composer install --no-dev --optimize-autoloader
            
            # Run migrations
            php artisan migrate --force
            
            # Clear and rebuild caches
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache
            php artisan event:cache
            
            # Disable maintenance mode
            php artisan up
```

### Frontend Pipeline (Flutter Web)

Create `.github/workflows/frontend.yml`:

```yaml
name: Frontend CI/CD

on:
  push:
    branches: [main]
    paths:
      - 'flutter_app/**'

jobs:
  build:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v3

      - name: Setup Flutter
        uses: subosito/flutter-action@v2
        with:
          flutter-version: '3.16.0'
          channel: 'stable'

      - name: Get Dependencies
        working-directory: ./flutter_app
        run: flutter pub get

      - name: Run Tests
        working-directory: ./flutter_app
        run: flutter test

      - name: Build Web App
        working-directory: ./flutter_app
        run: flutter build web --release --web-renderer canvaskit

      - name: Upload Build Artifacts
        uses: actions/upload-artifact@v3
        with:
          name: flutter-web-build
          path: flutter_app/build/web/

  deploy:
    needs: build
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v3

      - name: Download Build Artifacts
        uses: actions/download-artifact@v3
        with:
          name: flutter-web-build
          path: ./build/web/

      - name: Deploy to Hostinger
        uses: easingtheme/ssh-upload-action@main
        with:
          host: ${{ secrets.PRODUCTION_HOST }}
          username: ${{ secrets.PRODUCTION_USER }}
          key: ${{ secrets.PRODUCTION_SSH_KEY }}
          source: "./build/web/"
          target: "~/public_html/"
          overwrite: true
```

### GitHub Secrets Configuration

Go to **GitHub** > **Settings** > **Secrets** > **Actions**:

| Secret Name | Description |
|-------------|-------------|
| `PRODUCTION_HOST` | Hostinger server IP |
| `PRODUCTION_USER` | SSH username |
| `PRODUCTION_SSH_KEY` | SSH private key |
| `STAGING_HOST` | Staging server IP |
| `STAGING_USER` | Staging SSH user |
| `STAGING_SSH_KEY` | Staging SSH key |
| `DB_USER` | Database username |
| `DB_PASSWORD` | Database password |
| `DB_NAME` | Database name |

---

## 4. Deployment Methods

### Method 1: Git-Based Deployment (Recommended)

```bash
# On server
cd ~/public_html/login
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
```

### Method 2: FTP Deployment

```bash
# Local machine
cd login
lftp -u username,password ftp://your-server.com -e "mirror -R --delete . /public_html/login; quit"

# Or using rsync
rsync -avz --delete ./login/ u280046187@server:~/public_html/login/
```

### Method 3: SSH Deployment Script

Create `deploy.sh`:

```bash
#!/bin/bash

# Configuration
REMOTE_HOST="your-server.com"
REMOTE_USER="u280046187"
REMOTE_DIR="~/public_html/login"
LOCAL_DIR="./login"

echo "🚀 Starting deployment..."

# Sync files
echo "📦 Syncing files..."
rsync -avz --delete \
    --exclude='.env' \
    --exclude='vendor/' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    $LOCAL_DIR/ $REMOTE_USER@$REMOTE_HOST:$REMOTE_DIR/

# Run remote commands
echo "🔧 Running remote setup..."
ssh $REMOTE_USER@$REMOTE_HOST << 'EOF'
    cd ~/public_html/login
    
    # Install dependencies
    composer install --no-dev --optimize-autoloader
    
    # Run migrations
    php artisan migrate --force
    
    # Clear caches
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    # Set permissions
    chmod -R 755 storage/
    chmod -R 755 bootstrap/cache/
    
    echo "✅ Deployment complete!"
EOF
```

Make executable and run:
```bash
chmod +x deploy.sh
./deploy.sh
```

### Method 4: Deployer (PHP Deployment Tool)

```bash
# Install Deployer
composer global require deployer/deployer

# Initialize in project
cd login
dep init

# Configure deploy.php
cat > deploy.php << 'EOF'
<?php
namespace Deployer;

require 'recipe/laravel.php';

// Configuration
set('repository', 'git@github.com:your-username/justto.git');
set('shared_files', ['.env']);
set('shared_dirs', ['storage']);
set('writable_dirs', ['storage', 'bootstrap/cache']);

// Hosts
host('justto.in')
    ->set('deploy_path', '/home/u280046187/public_html/login')
    ->set('http_user', 'u280046187')
    ->set('keep_releases', 3);

// Hooks
after('deploy:failed', 'deploy:unlock');
EOF

# Deploy
dep deploy
```

---

## 5. Update Procedures

### Backend Update (Minor Version)

```bash
# 1. Create update branch
git checkout -b update/v3.3.1

# 2. Pull latest changes
git pull origin main

# 3. Update dependencies
cd login
composer update

# 4. Test locally
php artisan test

# 5. Push to develop
git push origin update/v3.3.1

# 6. Create PR to main
# 7. After merge, deploy via pipeline
```

### Backend Update (Major Version)

```bash
# 1. Read changelog and breaking changes
# 2. Create update branch
git checkout -b update/v4.0

# 3. Backup database
mysqldump -u user -p database > backup_before_update.sql

# 4. Update composer.json if needed
# 5. Run update
composer update

# 6. Run migrations
php artisan migrate --force

# 7. Update any deprecated code
# 8. Test thoroughly
# 9. Deploy to staging first
# 10. After verification, deploy to production
```

### Frontend Update (Flutter Web)

```bash
# Local machine
cd flutter_app

# Update dependencies
flutter pub get

# Check for outdated packages
flutter pub outdated

# Update packages
flutter pub upgrade

# Run tests
flutter test

# Build for web
flutter build web --release --web-renderer canvaskit

# Upload to server
rsync -avz build/web/ u280046187@server:~/public_html/
```

### Configuration Update

```bash
# On server
cd ~/public_html/login

# Update .env if needed (carefully!)
nano .env

# Clear config cache
php artisan config:clear
php artisan config:cache

# Test configuration
php artisan tinker --execute="dump(config('database.connections.mysql'))"
```

---

## 6. Database Migrations

### Running Migrations

```bash
# Standard migration
php artisan migrate --force

# Migrate specific table
php artisan migrate --path=database/migrations/2024_01_01_create_orders_table.php

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations (DANGEROUS)
php artisan migrate:reset

# Fresh start (DANGEROUS - drops all tables)
php artisan migrate:fresh
```

### Migration Best Practices

1. **Always backup before migrations**
2. **Test on staging first**
3. **Use `--force` in production**
4. **Never delete migrations after deployment**
5. **Write reversible migrations**

### Adding New Migrations

```bash
# Create migration
php artisan make:migration add_column_to_orders_table

# Edit the migration file
# Run it
php artisan migrate
```

---

## 7. Rollback Procedures

### Code Rollback

```bash
# Rollback to previous commit
git revert HEAD

# Rollback to specific commit
git revert <commit-hash>

# Push changes
git push origin main
```

### Database Rollback

```bash
# Rollback last batch of migrations
php artisan migrate:rollback

# Rollback specific migration
php artisan migrate:rollback --path=database/migrations/specific_migration.php

# Rollback 5 steps
php artisan migrate:rollback --step=5
```

### Full Rollback (Emergency)

```bash
# 1. Enable maintenance mode
php artisan down

# 2. Restore database from backup
mysql -u user -p database < backup_before_update.sql

# 3. Restore code from backup
git checkout <last-known-good-commit>

# 4. Restore .env
cp ~/backup/.env .

# 5. Clear caches
php artisan config:clear
php artisan cache:clear

# 6. Disable maintenance mode
php artisan up
```

### File Rollback

```bash
# Restore specific file from git
git checkout HEAD~1 -- path/to/file

# Restore entire directory
git checkout HEAD~1 -- login/app/
```

---

## 8. Environment Management

### Environment Files

| File | Environment | Purpose |
|------|-------------|---------|
| `.env` | Production | Live configuration |
| `.env.staging` | Staging | Staging configuration |
| `.env.local` | Local | Local development |
| `.env.example` | Template | Example configuration |

### Environment Variables

```env
# Application
APP_NAME=Justto
APP_ENV=live          # live | local | testing
APP_DEBUG=false       # true | false
APP_MODE=live         # live | demo
APP_URL=https://login.justto.in

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u280046187_justto
DB_USERNAME=u280046187_justto
DB_PASSWORD=secure_password_here

# Cache & Sessions
CACHE_DRIVER=database
SESSION_DRIVER=file
QUEUE_DRIVER=sync

# Firebase
FIREBASE_PROJECT_ID=justto-45779

# Payment Gateways
STRIPE_KEY=pk_live_xxx
STRIPE_SECRET=sk_live_xxx
```

### Environment Switching

```bash
# Check current environment
php artisan env

# Set environment
APP_ENV=live php artisan config:clear

# Or edit .env directly
nano .env
```

---

## 9. Monitoring & Alerts

### Error Monitoring

```bash
# View Laravel logs
tail -f ~/public_html/login/storage/logs/laravel.log

# Search for errors
grep -i "error" ~/public_html/login/storage/logs/laravel.log

# Check for exceptions
grep "Exception" ~/public_html/login/storage/logs/laravel.log
```

### Performance Monitoring

```bash
# Check database size
mysql -u user -p -e "SELECT table_schema AS 'Database', ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)' FROM information_schema.tables WHERE table_schema = 'u280046187_justto';"

# Check disk usage
du -sh ~/public_html/*

# Check PHP memory usage
php -r "echo memory_get_peak_usage(true)/1024/1024 . ' MB';"
```

### Uptime Monitoring

Set up monitoring with:
- **UptimeRobot** (free): https://uptimerobot.com
- **Pingdom**: https://pingdom.com
- **StatusCake**: https://statuscake.com

Monitor these URLs:
- `https://justto.in`
- `https://login.justto.in`
- `https://login.justto.in/api/v1/config`

### Log Rotation

Add to cron:
```bash
# Weekly log rotation
0 0 * * 0 find ~/public_html/login/storage/logs -name "*.log" -mtime +30 -delete
```

---

## 10. Maintenance Mode

### Enable Maintenance Mode

```bash
# Basic maintenance page
php artisan down

# Custom message
php artisan down --message="System maintenance. We'll be back shortly."

# With retry header (for SEO)
php artisan down --retry=60

# Allow specific IPs
php artisan down --allow=127.0.0.1 --allow=192.168.1.0/24
```

### Disable Maintenance Mode

```bash
php artisan up
```

### Maintenance Page Customization

Edit `resources/views/errors/503.blade.php`:

```html
<!DOCTYPE html>
<html>
<head>
    <title>Maintenance</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; }
        h1 { color: #2A9849; }
    </style>
</head>
<body>
    <h1>We'll be back soon!</h1>
    <p>Our system is currently undergoing maintenance.</p>
    <p>Expected downtime: 2 hours</p>
</body>
</html>
```

---

## Quick Reference Commands

### Development

```bash
# Start local server
php artisan serve

# Run tests
php artisan test

# Clear all caches
php artisan optimize:clear

# Check routes
php artisan route:list
```

### Deployment

```bash
# Deploy backend
git pull origin main
composer install --no-dev
php artisan migrate --force
php artisan config:cache

# Deploy frontend
flutter build web --release
rsync -avz build/web/ server:~/public_html/
```

### Emergency

```bash
# Enable maintenance
php artisan down

# Check logs
tail -f storage/logs/laravel.log

# Restart queue
php artisan queue:restart

# Disable maintenance
php artisan up
```

---

*For Hostinger-specific deployment, see `HOSTINGER_DEPLOYMENT.md`*
