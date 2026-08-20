# Troubleshooting Guide

> **Common issues and solutions for Justto (6amMart)**

---

## Table of Contents

1. [Frontend Issues](#1-frontend-issues)
2. [Backend Issues](#2-backend-issues)
3. [Database Issues](#3-database-issues)
4. [Payment Issues](#4-payment-issues)
5. [Firebase & Push Notifications](#5-firebase--push-notifications)
6. [Server & Hosting Issues](#6-server--hosting-issues)
7. [Performance Issues](#7-performance-issues)
8. [Deployment Issues](#8-deployment-issues)

---

## 1. Frontend Issues

### Flutter App Not Loading

**Symptoms:** White screen, blank page, or loading spinner never completes

**Possible Causes & Solutions:**

1. **JavaScript not enabled**
   - Ensure browser has JavaScript enabled
   - Test in incognito mode

2. **Cache issues**
   - Clear browser cache (Ctrl+Shift+Delete)
   - Hard refresh (Ctrl+Shift+R)

3. **File not found**
   - Check `main.dart.js` exists in root directory
   - Verify `flutter.js` and `flutter_bootstrap.js` are present
   - Check `canvaskit/` directory exists

4. **Service Worker issues**
   - Open DevTools > Application > Service Workers
   - Unregister existing service worker
   - Reload page

5. **.htaccess not working**
   - Verify Apache mod_rewrite is enabled
   - Check `.htaccess` file permissions (644)

### Images Not Loading

**Symptoms:** Broken images, 404 errors for images

**Solutions:**
```bash
# Check assets directory
ls -la public_html/assets/

# Verify image paths in Flutter
# Images should be at: assets/assets/image/
```

### PWA Not Installing

**Symptoms:** "Add to Home Screen" prompt doesn't appear

**Solutions:**
1. Verify `manifest.json` is valid JSON
2. Check `favicon.png` exists (192x192 minimum)
3. Ensure HTTPS is enabled
4. Check service worker is registered

### Slow Initial Load

**Symptoms:** App takes >10 seconds to load on first visit

**Solutions:**
1. Enable gzip compression
2. Use CDN for `main.dart.js` (2-5MB)
3. Enable browser caching
4. Optimize images in `assets/`

---

## 2. Backend Issues

### Laravel 500 Internal Server Error

**Symptoms:** "Whoops! There was an error" page

**Debug Steps:**
```bash
# Check Laravel logs
tail -50 ~/public_html/login/storage/logs/laravel.log

# Enable debug mode temporarily (DON'T leave enabled)
# Edit login/.env:
APP_DEBUG=true

# Clear caches
cd ~/public_html/login
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

**Common Causes:**
- Wrong permissions on `storage/` directory
- Missing PHP extensions
- Database connection failure
- Invalid `.env` configuration

### "Class not found" Error

**Symptoms:** Error about missing class

**Solution:**
```bash
cd ~/public_html/login
composer dump-autoload
composer install --optimize-autoloader
```

### API Returning 401 Unauthorized

**Symptoms:** All API calls return 401

**Solutions:**
1. Check Passport installation:
```bash
cd ~/public_html/login
php artisan passport:install
```

2. Verify token is valid:
```bash
php artisan tinker
>>> DB::table('oauth_personal_tokens')->count();
```

3. Check `.env` for `PASSPORT_PRIVATE_KEY` and `PASSPORT_PUBLIC_KEY`

### CSRF Token Mismatch

**Symptoms:** "419 | Page Expired" error on form submissions

**Solutions:**
1. Clear browser cookies
2. Verify CSRF middleware is enabled
3. Check session driver configuration:
```env
SESSION_DRIVER=file
```

4. Ensure `session_path` is writable:
```bash
chmod -R 775 ~/public_html/login/storage/framework/sessions/
```

### "Method Not Allowed" Error

**Symptoms:** 405 Method Not Allowed

**Solutions:**
1. Check route definition (GET vs POST)
2. Verify form method matches route:
```html
<form method="POST" action="/api/orders">
```
3. Check `.htaccess` is correctly rewriting URLs

---

## 3. Database Issues

### "Connection refused" Error

**Symptoms:** Cannot connect to database

**Solutions:**
```bash
# Test MySQL connection
mysql -u u280046187_justto -p -h localhost -P 3306

# Check if MySQL is running (on VPS/dedicated)
systemctl status mysql

# Verify .env settings
cat ~/public_html/login/.env | grep DB_
```

### "Access denied for user" Error

**Symptoms:** Database authentication fails

**Solutions:**
1. Verify username/password in `.env`
2. Check database user exists:
```bash
mysql -u root -p
SELECT user FROM mysql.user WHERE user = 'u280046187_justto';
```

3. Grant permissions:
```sql
GRANT ALL PRIVILEGES ON u280046187_justto.* TO 'u280046187_justto'@'localhost';
FLUSH PRIVILEGES;
```

### "Table doesn't exist" Error

**Symptoms:** Missing database tables

**Solutions:**
```bash
cd ~/public_html/login

# Run migrations
php artisan migrate --force

# Check migration status
php artisan migrate:status

# If tables are corrupted, re-run all migrations
php artisan migrate:fresh --seed
```

### "Maximum connections reached" Error

**Symptoms:** Too many database connections

**Solutions:**
1. Check for connection leaks in code
2. Close unused database connections
3. Increase MySQL max connections:
```sql
SET GLOBAL max_connections = 200;
```

4. Use connection pooling if available

### Slow Database Queries

**Symptoms:** Pages load slowly, timeouts

**Solutions:**
1. Add indexes to frequently queried columns
2. Optimize slow queries:
```sql
EXPLAIN SELECT * FROM orders WHERE user_id = 1;
```

3. Use `SELECT` specific columns instead of `SELECT *`
4. Implement caching for frequent queries

---

## 4. Payment Issues

### Stripe Payment Failing

**Symptoms:** Payment form doesn't load or errors

**Debug Steps:**
1. Check Stripe keys are correct (Live vs Test)
2. Verify webhook endpoint is accessible
3. Check Stripe dashboard for error logs
4. Ensure HTTPS is enabled

**Common Issues:**
- Using test keys in production
- Webhook URL not configured
- SSL certificate issues
- Incorrect currency code

### PayPal Payment Failing

**Symptoms:** Redirect to PayPal fails

**Debug Steps:**
1. Verify PayPal credentials
2. Check return/cancel URLs in PayPal dashboard
3. Ensure payment mode matches (sandbox/production)

### bKash Payment Issues

**Symptoms:** Token generation fails

**Debug Steps:**
1. Verify bKash sandbox vs production credentials
2. Check API endpoint URL
3. Verify store credentials

### SSLCommerz Issues

**Symptoms:** Payment page doesn't load

**Debug Steps:**
1. Verify Store ID and Password
2. Check if domain is whitelisted in SSLCommerz dashboard
3. Verify success/fail/cancel URLs

---

## 5. Firebase & Push Notifications

### Push Notifications Not Working

**Debug Steps:**
1. Check Firebase configuration in `index.php`:
```javascript
firebase.initializeApp({
    apiKey: "...",
    authDomain: "...",
    projectId: "justto-45779",
    ...
});
```

2. Verify FCM token is being sent to server:
```bash
cd ~/public_html/login
php artisan tinker
>>> DB::table('users')->where('fcm_token', '!=', null)->count();
```

3. Check Firebase credentials in Laravel:
```php
// login/config/firebase.php
'credentials' => [
    'file' => env('FIREBASE_CREDENTIALS'),
],
```

4. Test FCM directly:
```bash
curl -X POST https://fcm.googleapis.com/v1/projects/justto-45779/messages:send \
  -H "Authorization: Bearer $(gcloud auth print-access-token)" \
  -H "Content-Type: application/json" \
  -d '{
    "message": {
      "token": "device_token_here",
      "notification": {
        "title": "Test",
        "body": "Hello"
      }
    }
  }'
```

### Firebase Service Worker Issues

**Symptoms:** Notifications not received in background

**Solutions:**
1. Verify `firebase-messaging-sw.js` exists
2. Check service worker registration
3. Clear browser cache and service worker
4. Test with Firebase Console notification tool

---

## 6. Server & Hosting Issues

### 404 Not Found

**Symptoms:** Pages return 404

**Solutions:**
1. Check `.htaccess` is present and correct
2. Verify `mod_rewrite` is enabled:
```bash
apache2ctl -M | grep rewrite
```

3. Check document root is correct in Hostinger panel

### 403 Forbidden

**Symptoms:** Access denied to pages/files

**Solutions:**
1. Check file permissions:
```bash
ls -la public_html/
```

2. Verify `.htaccess` isn't blocking legitimate access
3. Check if file exists in correct location

### Memory Limit Exceeded

**Symptoms:** "Allowed memory size of X bytes exhausted"

**Solutions:**
```bash
# Check current limit
php -i | grep memory_limit

# Increase in php.ini or Hostinger panel
# Hostinger: PHP Configuration > PHP Options > memory_limit
# Set to: 512M
```

### Maximum Execution Time Exceeded

**Symptoms:** "Maximum execution time of 30 seconds exceeded"

**Solutions:**
1. Increase in Hostinger panel:
   - PHP Configuration > PHP Options > max_execution_time
   - Set to: 300

2. For long-running tasks, use queue workers:
```bash
php artisan queue:work --sleep=3 --tries=3
```

### Disk Space Full

**Symptoms:** Cannot write files, upload fails

**Solutions:**
```bash
# Check disk usage
df -h

# Find large files
du -sh ~/public_html/* | sort -rh | head -10

# Clean logs
find ~/public_html/login/storage/logs -name "*.log" -mtime +30 -delete

# Clean cache
php artisan cache:clear
```

---

## 7. Performance Issues

### Slow Page Load

**Diagnosis:**
```bash
# Check server response time
curl -o /dev/null -s -w "Time: %{time_total}s\n" https://justto.in

# Check database query time
# Add to Laravel:
DB::listen(function ($query) {
    Log::info($query->sql . ' (' . $query->time . 'ms)');
});
```

**Solutions:**
1. Enable Laravel caching:
```bash
cd ~/public_html/login
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. Enable gzip compression in `.htaccess`
3. Optimize database queries
4. Use CDN for static assets
5. Enable browser caching

### High CPU Usage

**Solutions:**
1. Check for infinite loops in code
2. Optimize database queries
3. Use queue workers for heavy tasks
4. Consider upgrading hosting plan

### Memory Leaks

**Symptoms:** Server becomes unresponsive over time

**Solutions:**
1. Restart PHP-FPM regularly
2. Monitor memory usage
3. Fix code that stores large data in sessions
4. Use file-based sessions instead of database

---

## 8. Deployment Issues

### Git Pull Fails

**Symptoms:** "error: Your local changes would be overwritten"

**Solution:**
```bash
cd ~/public_html/login
git stash
git pull origin main
git stash pop  # If needed
```

### Composer Install Fails

**Symptoms:** Dependency resolution errors

**Solution:**
```bash
cd ~/public_html/login
composer update
composer install --no-dev --optimize-autoloader
```

### Migration Fails

**Symptoms:** Database migration error

**Solution:**
```bash
# Check migration status
php artisan migrate:status

# If stuck, mark migration as run
php artisan migrate:install
php artisan migrate --force

# If column already exists, skip
php artisan migrate --force 2>/dev/null
```

### Cache Issues After Update

**Symptoms:** Old code running after deployment

**Solution:**
```bash
cd ~/public_html/login
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear

# Rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Storage Link Broken

**Symptoms:** Uploaded files not accessible

**Solution:**
```bash
cd ~/public_html/login
php artisan storage:link

# If link already exists
rm public/storage
php artisan storage:link
```

---

## Debug Commands Quick Reference

```bash
# Laravel
php artisan --version          # Check Laravel version
php artisan route:list         # List all routes
php artisan config:show        # Show configuration
php artisan migrate:status     # Check migrations
php artisan tinker             # Interactive shell

# PHP
php -v                         # PHP version
php -m                         # PHP modules
php -i | grep memory_limit     # Memory limit

# MySQL
mysql -u user -p -e "SHOW DATABASES;"
mysql -u user -p -e "SHOW PROCESSLIST;"

# Server
df -h                          # Disk usage
free -m                        # Memory usage
top                            # Process monitor
tail -f storage/logs/laravel.log  # Watch logs
```

---

## Getting Help

If you can't resolve an issue:

1. Check Laravel logs: `storage/logs/laravel.log`
2. Check PHP error logs in Hostinger panel
3. Search the error message online
4. Consult 6amMart documentation
5. Contact Hostinger support for server issues
6. Contact the development team

---

*For deployment-specific issues, see `HOSTINGER_DEPLOYMENT.md`*
