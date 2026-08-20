# Security Guide

> **Security hardening and best practices for Justto**

---

## Table of Contents

1. [Current Security Audit](#1-current-security-audit)
2. [Critical Issues](#2-critical-issues)
3. [Immediate Actions](#3-immediate-actions)
4. [Laravel Security](#4-laravel-security)
5. [Server Security](#5-server-security)
6. [API Security](#6-api-security)
7. [Payment Security](#7-payment-security)
8. [Data Protection](#8-data-protection)
9. [Security Checklist](#9-security-checklist)
10. [Incident Response](#10-incident-response)

---

## 1. Current Security Audit

### Identified Vulnerabilities

| Issue                 | Severity      | File          | Description |
|-----------------------|---------------|---------------|-------------|
| Exposed `.env` file   | **CRITICAL**  | `login/.env`  | Contains DB credentials, API keys, APP_KEY |
| PHP File Manager      | **CRITICAL**  | `wp-blog.php` | Full file manager with SQL/PHP console |
| Obfuscated PHP (eval) | **HIGH**      | `index.php`, `vx.php`, `x.php` | XOR/whitespace encoded eval() |
| Default file manager creds | **HIGH** | `wp-blog.php` | Default: admin/phpfm |
| API keys in source    | **MEDIUM**    | `index.php`   | Firebase, Google Maps keys visible |
| Exposed composer.json | **LOW**       | `login/composer.json` | Reveals package versions |

---

## 2. Critical Issues

### Issue 1: wp-blog.php File Manager

**Location:** `public_html/wp-blog.php`

**Risk:** Full-featured PHP file manager with:
- File upload/download/edit/delete
- PHP console (arbitrary code execution)
- SQL console (direct database queries)
- File compression
- Web proxy

**Default Credentials:** `admin` / `phpfm`

**Action Required:**
```bash
# Remove immediately
rm public_html/wp-blog.php

# Or restrict access in .htaccess
echo '<Files wp-blog.php>
    Order allow,deny
    Deny from all
</Files>' >> public_html/.htaccess
```

### Issue 2: Obfuscated PHP Files

**Files:** `index.php`, `vx.php`, `x.php`

**Risk:** These files contain XOR-encoded or whitespace-steganography encoded PHP code that executes arbitrary functions via `eval()`.

**Action Required:**
```bash
# Remove obfuscated files
rm public_html/vx.php
rm public_html/x.php

# Replace index.php with clean Flutter HTML shell
```

### Issue 3: Exposed Environment Variables

**File:** `login/.env`

**Contains:**
- Database credentials
- APP_KEY (encryption key)
- Firebase project config
- Software license keys
- Purchase codes

**Action Required:**
1. Rotate ALL exposed credentials immediately
2. Verify `.htaccess` blocks `.env` access
3. Consider using Hostinger's environment variables

---

## 3. Immediate Actions

### Step 1: Remove Dangerous Files

```bash
# Connect via SSH
ssh u280046187@your-server

# Navigate to public_html
cd ~/public_html

# Remove file manager
rm wp-blog.php

# Remove obfuscated files
rm vx.php
rm x.php

# Verify removal
ls -la *.php
```

### Step 2: Rotate All Credentials

#### Database Password
1. **Hostinger Panel** > **Databases** > **MySQL Databases**
2. Change password for `u280046187_justto`
3. Update `login/.env` with new password

#### Application Key
```bash
cd ~/public_html/login
php artisan key:generate
```

#### Firebase Keys
1. Go to [Firebase Console](https://console.firebase.google.com)
2. **Project Settings** > **Service Accounts**
3. Regenerate service account key
4. Update `login/config/firebase.php`

#### Payment Gateway Keys
1. Log into each payment gateway dashboard
2. Regenerate API keys
3. Update in Admin Panel > Settings > Payment Method

### Step 3: Verify .htaccess Protection

Test that `.env` is not accessible:
```bash
curl -I https://login.justto.in/.env
# Should return 403 Forbidden
```

Test that `wp-blog.php` is not accessible:
```bash
curl -I https://justto.in/wp-blog.php
# Should return 403 Forbidden
```

---

## 4. Laravel Security

### Environment Configuration

```env
# Production settings
APP_ENV=live
APP_DEBUG=false        # CRITICAL: Never enable in production
APP_MODE=live
```

### CSRF Protection

Laravel has built-in CSRF protection. Ensure it's enabled:

```php
// login/app/Http/Kernel.php
protected $middlewareGroups = [
    'web' => [
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,  // Keep this
    ],
];
```

### Input Validation

Always validate user input:

```php
// Example: Store validation
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'phone' => 'required|string|min:10|max:15',
    'password' => 'required|string|min:8|confirmed',
]);
```

### SQL Injection Prevention

Use Eloquent or Query Builder, never raw queries:

```php
// GOOD - Eloquent
$users = User::where('email', $email)->first();

// GOOD - Query Builder
$users = DB::table('users')->where('email', $email)->first();

// BAD - Raw query (vulnerable)
$user = DB::select("SELECT * FROM users WHERE email = '$email'");
```

### Mass Assignment Protection

Define fillable attributes in models:

```php
class User extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'phone',
    ];
    
    protected $hidden = [
        'password', 'remember_token',
    ];
}
```

### Password Hashing

Laravel automatically hashes passwords:

```php
// Automatically hashed
$user->password = Hash::make($request->password);
$user->save();
```

### Rate Limiting

Add rate limiting to sensitive routes:

```php
// login/routes/api.php
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');  // 5 attempts per minute

Route::post('/auth/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1');  // 3 attempts per minute
```

### API Authentication (Passport)

```php
// Ensure Passport is properly configured
// login/config/auth.php
'guards' => [
    'api' => [
        'driver' => 'passport',
        'provider' => 'users',
    ],
],
```

---

## 5. Server Security

### File Permissions

```bash
# Directories
chmod 755 public_html/
chmod 755 public_html/login/
chmod 755 public_html/login/app/
chmod 755 public_html/login/config/
chmod 755 public_html/login/routes/

# Sensitive files
chmod 600 public_html/login/.env
chmod 644 public_html/login/composer.json
chmod 644 public_html/login/artisan

# Storage (writable)
chmod -R 775 public_html/login/storage/
chmod -R 775 public_html/login/bootstrap/cache/

# Cache
chmod -R 775 public_html/login/storage/framework/cache/
chmod -R 775 public_html/login/storage/framework/sessions/
chmod -R 775 public_html/login/storage/framework/views/
```

### Disable Directory Listing

Add to `.htaccess`:

```apache
Options -Indexes
```

### Protect Sensitive Files

```apache
# Hide .env
<Files .env>
    Order allow,deny
    Deny from all
</Files>

# Hide .git
<Directory .git>
    Order allow,deny
    Deny from all
</Directory>

# Hide composer files
<Files composer.json>
    Order allow,deny
    Deny from all
</Files>

<Files composer.lock>
    Order allow,deny
    Deny from all
</Files>
```

### Force HTTPS

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### Security Headers

Add to `.htaccess`:

```apache
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    Header set Content-Security-Policy "default-src 'self' https:; script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; style-src 'self' 'unsafe-inline' https:; img-src 'self' data: https:; font-src 'self' https:;"
    Header set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</IfModule>
```

### IP Blocking (if needed)

```apache
# Block specific IPs
<RequireAll>
    Require all granted
    Require not ip 123.456.789.0
    Require not ip 98.76.54.32
</RequireAll>
```

---

## 6. API Security

### CORS Configuration

```php
// login/config/cors.php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'https://justto.in',
        'https://login.justto.in',
    ],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
```

### API Rate Limiting

```php
// login/routes/api.php
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/stores', [StoreController::class, 'index']);
    Route::get('/items', [ItemController::class, 'index']);
});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
});
```

### Request Validation

```php
// Form Request classes
class StoreOrderRequest extends FormRequest
{
    public function rules()
    {
        return [
            'store_id' => 'required|exists:stores,id',
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:stripe,paypal,cod',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }
}
```

### Input Sanitization

```php
// Sanitize user input
$cleanInput = strip_tags($request->input('description'));
$cleanInput = htmlspecialchars($cleanInput, ENT_QUOTES, 'UTF-8');
```

---

## 7. Payment Security

### SSL/TLS

- Ensure all payment pages are served over HTTPS
- Use TLS 1.2+ only
- Verify SSL certificate is valid

### Payment Data

- Never store full credit card numbers
- Use tokenization (Stripe, PayPal handle this)
- Comply with PCI DSS requirements

### Webhook Verification

```php
// Verify Stripe webhook signature
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];

try {
    $event = \Stripe\Webhook::constructEvent(
        $payload, $sig_header, $webhook_secret
    );
} catch (\UnexpectedValueException $e) {
    http_response_code(400);
    exit();
} catch (\Stripe\Exception\SignatureVerificationException $e) {
    http_response_code(400);
    exit();
}
```

### Fraud Prevention

1. Validate order amounts match item prices
2. Check for suspicious order patterns
3. Implement velocity checks (multiple orders from same IP)
4. Verify delivery addresses

---

## 8. Data Protection

### Encryption

Laravel encrypts sensitive data automatically:

```php
// Encrypt
$encrypted = Crypt::encryptString($sensitiveData);

// Decrypt
$decrypted = Crypt::decryptString($encrypted);
```

### Database Backup Encryption

```bash
# Encrypt backup
mysqldump -u user -p database | gzip | openssl enc -aes-256-cbc -salt -out backup.sql.gz.enc

# Decrypt backup
openssl enc -aes-256-cbc -d -in backup.sql.gz.enc | gunzip > backup.sql
```

### Personal Data

- Anonymize customer data when requested (GDPR)
- Implement data retention policies
- Secure data export functionality

### Logging

```php
// Don't log sensitive data
Log::info('Order placed', [
    'order_id' => $order->id,
    'user_id' => $user->id,
    // Don't log: password, credit card, etc.
]);
```

---

## 9. Security Checklist

### Pre-Deployment

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=live`
- [ ] All API keys rotated
- [ ] Database password changed
- [ ] Obfuscated files removed
- [ ] File manager removed
- [ ] `.env` protected
- [ ] SSL certificate installed
- [ ] HTTPS forced
- [ ] Security headers configured
- [ ] Directory listing disabled
- [ ] File permissions set correctly

### Ongoing

- [ ] Monitor access logs weekly
- [ ] Review error logs daily
- [ ] Update dependencies monthly
- [ ] Backup database daily
- [ ] Test backup restoration quarterly
- [ ] Review user accounts quarterly
- [ ] Audit API keys quarterly
- [ ] Run security scan monthly

### Tools

| Tool | Purpose |
|------|---------|
| `composer audit` | Check for vulnerable dependencies |
| `npm audit` | Check for vulnerable JS packages |
| `OWASP ZAP` | Web application security scanner |
| `Nikto` | Web server scanner |
| `SQLMap` | SQL injection testing |

---

## 10. Incident Response

### If Database is Compromised

1. Take application offline immediately
2. Change database credentials
3. Review access logs
4. Check for unauthorized data access
5. Restore from clean backup if needed
6. Notify affected users

### If API Keys are Exposed

1. Regenerate all exposed keys immediately
2. Update `.env` and all configurations
3. Review for unauthorized API usage
4. Monitor for suspicious activity

### If Malicious Files Found

1. Take application offline
2. Identify all compromised files
3. Remove malicious code
4. Restore from known good backup
5. Change all credentials
6. Investigate entry point
7. Patch vulnerability

---

*For additional security hardening, consult with a security professional.*
