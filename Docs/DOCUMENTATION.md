# Justto (6amMart) - Complete Project Documentation

> **Version:** 3.3  
> **Domain:** justto.in | login.justto.in  
> **Last Updated:** July 2026

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [Architecture](#3-architecture)
4. [Directory Structure](#4-directory-structure)
5. [Frontend (Flutter Web App)](#5-frontend-flutter-web-app)
6. [Backend (Laravel Admin Panel & API)](#6-backend-laravel-admin-panel--api)
7. [Database](#7-database)
8. [Firebase Configuration](#8-firebase-configuration)
9. [Payment Gateways](#9-payment-gateways)
10. [Modules & Features](#10-modules--features)
11. [API Reference](#11-api-reference)
12. [Configuration Files](#12-configuration-files)
13. [Security Notes](#13-security-notes)
14. [Troubleshooting](#14-troubleshooting)
15. [Deployment](#15-deployment)

---

## 1. Project Overview

**Justto** is a multi-vendor delivery platform built on the **6amMart** framework. It supports multiple business models under one roof:

| Module        | Description |
|---------------|-------------|
| Food Delivery | Restaurant ordering with real-time tracking |
| Grocery       | Online grocery shopping |
| eCommerce     | Multi-vendor marketplace |
| Pharmacy      | Medicine delivery |
| Parcel Service| Package pickup and delivery |
| Taxi/Ride     | Ride-hailing and vehicle rental |

### How It Works

1. A customer visits **justto.in** (Flutter Web App)
2. The app communicates with the backend API at **login.justto.in**
3. Vendors manage their stores via the admin panel at **login.justto.in**
4. Orders are processed, assigned to delivery men, and tracked in real-time
5. Payments flow through 12+ integrated gateways

---

## 2. Tech Stack

| Layer                 | Technology                   | Version |
|-----------------------|------------------------------|---------|
| **Frontend**          | Flutter Web (compiled to JS) | dart2js + CanvasKit |
| **Backend**           | Laravel                      | 10.x |
| **PHP**               | PHP                          | 8.2+ |
| **Database**          | MySQL                        | 8.x |
| **Server**            | Apache (Hostinger Shared)    | mod_rewrite |
| **Push Notifications**| Firebase Cloud Messaging     | SDK 8.10.1 |
| **Maps**              | Google Maps JavaScript API   | Latest |
| **Authentication**    | Laravel Passport             | 11.x |
| **WebSockets**        | beyondcode/laravel-websockets| 1.14 |
| **PDF Generation**    | mPDF                         | 8.x |
| **Excel Export**      | Maatwebsite Excel            | 3.1 |

### Key Packages (Backend)

| Package | Purpose |
|---------|---------|
| `kreait/firebase-php` | Firebase Admin SDK |
| `stripe/stripe-php` | Stripe payments |
| `razorpay/razorpay` | RazorPay payments |
| `paypal/paypal-checkout-sdk` | PayPal payments |
| `twilio/sdk` | SMS/OTP via Twilio |
| `intervention/image` | Image processing |
| `nwidart/laravel-modules` | Modular architecture |
| `laravel/passport` | API authentication |
| `beyondcode/laravel-websockets` | Real-time WebSocket |
| `matanyadaev/laravel-eloquent-spatial` | Geographic queries |
| `mpdf/mpdf` | PDF invoice generation |

---

## 3. Architecture

```
                    +-----------------------+
                    |   justto.in (Root)    |
                    |   Flutter Web App     |
                    |   (Customer Facing)   |
                    +-----------+-----------+
                                |
                                | API Calls
                                v
                    +-----------------------+
                    | login.justto.in       |
                    | Laravel Backend       |
                    | (Admin + API)         |
                    +-----------+-----------+
                                |
                    +-----------+-----------+
                    |                       |
                    v                       v
            +---------------+     +------------------+
            | MySQL Database|     | Firebase Project |
            | u280046187_   |     | justto-45779     |
            | justto        |     | (FCM + Analytics)|
            +---------------+     +------------------+
```

### Request Flow

```
Customer Browser
      |
      v
Apache (.htaccess rewrites to index.php)
      |
      v
Flutter Web App (main.dart.js via CanvasKit)
      |
      v
REST API calls to login.justto.in/api/v1/* or /api/v2/*
      |
      v
Laravel Router -> Controller -> Service/Logic -> Model -> MySQL
      |
      v
Response (JSON) -> Flutter App renders UI
```

---

## 4. Directory Structure

### Root Directory (Flutter Web Frontend)

```
public_html/
├── index.php                  # Entry point (PHP + Flutter HTML shell)
├── main.dart.js               # Compiled Flutter app (Dart -> JS)
├── flutter.js                 # Flutter engine loader
├── flutter_bootstrap.js       # App bootstrap script
├── flutter_service_worker.js  # PWA offline caching
├── firebase-messaging-sw.js   # Push notification service worker
├── manifest.json              # PWA manifest
├── style.css                  # Loading screen styles
├── favicon.png                # App icon
├── logo.png                   # Brand logo
├── robots.txt                 # SEO sitemap config
├── version.json               # App version info
├── .htaccess                  # Apache URL rewriting
├── assets/                    # Flutter assets
│   ├── assets/font/           # Roboto fonts
│   ├── assets/image/          # 270+ UI images
│   ├── assets/json/           # Lottie animations
│   ├── assets/language/       # i18n (ar, bn, en, es, hi)
│   ├── assets/map/            # Map styles (dark, light, taxi)
│   ├── fonts/                 # Material Icons
│   ├── packages/              # Country code picker
│   └── shaders/               # Flutter shaders
├── canvaskit/                 # CanvasKit WASM renderer
│   ├── canvaskit.js / .wasm
│   ├── skwasm.js / .wasm
│   └── chromium/              # Chromium-optimized variant
└── web/                       # (empty)
```

### Backend Directory (Laravel)

```
public_html/login/
├── .env                       # Environment config (DB, Firebase, keys)
├── composer.json              # PHP dependencies
├── artisan                    # Laravel CLI
├── index.php                  # Laravel entry point
├── server.php                 # PHP built-in server entry
├── modules_statuses.json      # Enabled/disabled modules
├── .htaccess                  # Laravel URL rewriting
├── app/
│   ├── CentralLogics/         # Core business logic
│   │   ├── banner.php         # Banner logic
│   │   ├── category.php       # Category logic
│   │   ├── campaign.php       # Campaign logic
│   │   ├── item.php           # Item/product logic
│   │   ├── store.php          # Store/vendor logic
│   │   ├── order.php          # Order processing logic
│   │   ├── coupon.php         # Coupon/discount logic
│   │   ├── customer.php       # Customer logic
│   │   ├── helpers.php        # Helper functions
│   │   ├── sms_module.php     # SMS integration
│   │   └── filemanager.php    # File manager
│   ├── Http/
│   │   ├── Controllers/       # All controllers
│   │   │   ├── Admin/         # Admin panel controllers
│   │   │   ├── Vendor/        # Vendor panel controllers
│   │   │   └── API/           # REST API controllers
│   │   ├── Middleware/         # Auth, CSRF, module checks
│   │   └── Requests/          # Form validation
│   ├── Models/                # Eloquent models
│   ├── Services/              # Service layer
│   ├── Repositories/          # Repository pattern
│   ├── Traits/                # Reusable traits
│   ├── Utils/                 # Settings, language, constants
│   └── WebSockets/            # WebSocket handlers
├── config/                    # 28 config files
│   ├── app.php                # App configuration
│   ├── firebase.php           # Firebase config
│   ├── database.php           # Database config
│   ├── paypal.php             # PayPal config
│   ├── razor.php              # RazorPay config
│   ├── sslcommerz.php         # SSLCommerz config
│   ├── flutterwave.php        # Flutterwave config
│   └── websockets.php         # WebSocket config
├── routes/
│   ├── web.php                # Web routes
│   ├── admin.php              # Admin panel routes
│   ├── vendor.php             # Vendor panel routes
│   ├── api/v1/api.php         # REST API v1
│   ├── api/v2/api.php         # REST API v2
│   ├── rest_api/              # Additional REST routes
│   ├── install.php            # Installation routes
│   └── update.php             # Update routes
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── Modules/
│   └── TaxModule/             # Tax module addon
├── public/                    # Laravel public assets
├── storage/                   # Logs, cache, uploads
├── vendor/                    # Composer dependencies
└── installation/              # Installation scripts
```

---

## 5. Frontend (Flutter Web App)

### Technology

- **Framework:** Flutter (compiled to JavaScript via dart2js)
- **Renderer:** CanvasKit (WebAssembly-based Skia rendering)
- **PWA:** Yes - installable as a standalone app
- **Languages:** English, Arabic, Bengali, Spanish, Hindi

### Key Features

| Feature | Implementation |
|---------|---------------|
| Real-time order tracking | Firebase Cloud Messaging + WebSockets |
| Maps integration | Google Maps JavaScript API |
| Push notifications | Firebase Cloud Messaging (FCM) |
| Offline support | Service Worker caching |
| Dark/Light theme | Flutter theme system |
| Multi-language | JSON-based i18n files |

### How to Update the Frontend

The Flutter web app is pre-compiled. To update:

1. Make changes in the Flutter source code (Dart)
2. Build for web: `flutter build web --release`
3. Copy the build output to replace:
   - `main.dart.js`
   - `flutter.js`
   - `flutter_bootstrap.js`
   - `flutter_service_worker.js`
   - `assets/` directory
   - `canvaskit/` directory
4. Upload to Hostinger via File Manager or FTP

### PWA Configuration

The app is configured as a PWA via `manifest.json`:

```json
{
    "name": "6amMart",
    "short_name": "6amMart",
    "display": "standalone",
    "background_color": "#2A9849",
    "theme_color": "#2A9849"
}
```

Users can install the app on their phones/desktops from the browser.

---

## 6. Backend (Laravel Admin Panel & API)

### Access Points

| URL | Purpose |
|-----|---------|
| `https://login.justto.in` | Admin/Vendor Login |
| `https://login.justto.in/admin` | Admin Dashboard |
| `https://login.justto.in/vendor` | Vendor Dashboard |
| `https://login.justto.in/api/v1/*` | REST API (Customer App) |
| `https://login.justto.in/api/v2/*` | REST API v2 |

### Admin Panel Features

- **Dashboard:** Overview with charts, order stats, revenue
- **Store Management:** Approve/reject stores, manage vendors
- **Item Management:** CRUD products, bulk import/export
- **Order Management:** View/manage all orders, refunds
- **Customer Management:** Customer list, wallet, loyalty points
- **Campaign Management:** Promotional campaigns, flash sales
- **Reports:** Order, item-wise, day-wise, stock, expense reports
- **Business Settings:** Payment, SMS, email, Firebase config
- **Language Management:** Multi-language support
- **POS System:** Point-of-sale for walk-in customers

### Vendor Panel Features

- **Dashboard:** Store-specific stats
- **Store Setup:** Business hours, delivery zones, images
- **Item Management:** Add/edit/delete products
- **Order Management:** Accept/reject orders, update status
- **Delivery Man Management:** Add/manage delivery staff
- **Wallet & Earnings:** View balance, request withdrawals
- **Coupon Management:** Create promotional coupons
- **Advertisement:** In-app store promotions
- **Reports:** Expense, disbursement, tax reports

### API Endpoints (Summary)

| Endpoint Group | Routes | Purpose |
|---------------|--------|---------|
| `/api/v1/config` | GET | App configuration |
| `/api/v1/auth` | POST | Login, register, OTP |
| `/api/v1/stores` | GET | Store listing, search |
| `/api/v1/items` | GET | Product listing, details |
| `/api/v1/cart` | POST | Cart operations |
| `/api/v1/orders` | POST/GET | Order placement, tracking |
| `/api/v1/payment` | POST | Payment processing |
| `/api/v1/address` | CRUD | Delivery addresses |
| `/api/v1/wallet` | GET/POST | Wallet operations |
| `/api/v1/coupon` | POST | Apply coupons |
| `/api/v1/chat` | WS | Real-time messaging |
| `/api/v1/review` | POST | Product reviews |

---

## 7. Database

### Connection Details

| Setting | Value |
|---------|-------|
| **Host** | localhost |
| **Port** | 3306 |
| **Database** | u280046187_justto |
| **Username** | u280046187_justto |
| **Charset** | utf8mb4 |
| **Collation** | utf8mb4_unicode_ci |

### Key Tables

| Table | Description |
|-------|-------------|
| `users` | Customer accounts |
| `sellers` | Vendor accounts |
| `delivery_man` | Delivery personnel |
| `stores` | Vendor stores/restaurants |
| `items` | Products/menu items |
| `item_variations` | Product variants |
| `orders` | Customer orders |
| `order_details` | Order line items |
| `payments` | Payment records |
| `addresses` | Delivery addresses |
| `conversations` | Chat threads |
| `messages` | Chat messages |
| `business_settings` | System configuration |
| `languages` | Language translations |
| `wallets` | User wallet balances |
| `withdraw_requests` | Withdrawal requests |
| `reviews` | Product/store reviews |
| `banners` | Promotional banners |
| `campaigns` | Marketing campaigns |
| `coupons` | Discount coupons |

---

## 8. Firebase Configuration

### Project Details

| Setting | Value |
|---------|-------|
| **Project ID** | justto-45779 |
| **Auth Domain** | justto-45779.firebaseapp.com |
| **Storage Bucket** | justto-45779.firebasestorage.app |
| **Measurement ID** | G-SZ2TJ3844T |

### Services Used

| Service | Purpose |
|---------|---------|
| **Firebase Analytics** | User behavior tracking |
| **Firebase Cloud Messaging** | Push notifications |
| **Firebase Auth** | OTP-based phone authentication |
| **Firebase Admin SDK** | Server-side notification management |

### Frontend Integration

```javascript
// In index.php
firebase.initializeApp({
    apiKey: "AIzaSyCskl4gb67u8zlgzEQLQHcf0TOkaEQj6l0",
    authDomain: "justto-45779.firebaseapp.com",
    projectId: "justto-45779",
    storageBucket: "justto-45779.firebasestorage.app",
    messagingSenderId: "932231614342",
    appId: "1:932231614342:web:36ea0b0483738cfe71e607"
});
```

### Service Workers

- **`flutter_service_worker.js`** - Caches Flutter app assets for offline use
- **`firebase-messaging-sw.js`** - Handles push notification delivery in background

---

## 9. Payment Gateways

### Supported Payment Methods

| Gateway | Region | Status |
|---------|--------|--------|
| **Stripe** | Global | Active |
| **PayPal** | Global | Active |
| **RazorPay** | India | Active |
| **bKash** | Bangladesh | Active |
| **SSLCommerz** | Bangladesh | Active |
| **Flutterwave** | Africa | Active |
| **Paystack** | Africa | Active |
| **MercadoPago** | Latin America | Active |
| **Paymob** | Egypt/MENA | Active |
| **Paytabs** | MENA | Active |
| **Paytm** | India | Active |
| **SenangPay** | Malaysia | Active |
| **LiqPay** | Ukraine | Active |
| **Offline Payment** | Global | Active |

### Payment Flow

1. Customer places order via Flutter app
2. Backend creates order record
3. Customer is redirected to payment gateway
4. Gateway processes payment
5. Callback route updates order status
6. Customer sees confirmation

### Configuration

Payment gateway credentials are configured in the Admin Panel:

```
Admin Panel > Settings > Third Party > Payment Method
```

Each gateway has its own config file in `/login/config/`:
- `config/paypal.php`
- `config/razor.php`
- `config/sslcommerz.php`
- `config/flutterwave.php`

---

## 10. Modules & Features

### Enabled Modules

From `modules_statuses.json`:

```json
{
    "Gateways": true,
    "Rental": true,
    "Controller": true,
    "DashboardController": true,
    "TaxModule": true
}
```

### Feature Modules

| Module | Description | Admin Control |
|--------|-------------|---------------|
| Store Management | Vendor onboarding, approval | `module:store` |
| Item Management | Product CRUD, variants, stock | `module:item` |
| Order Processing | Full order lifecycle | `module:order` |
| Delivery Management | Assignment, tracking | `module:deliveryman` |
| Campaign System | Promotions, flash sales | `module:campaign` |
| Banner System | Promotional banners | `module:banner` |
| Coupon System | Discount codes | `module:coupon` |
| Wallet System | User wallets, transactions | `module:wallet` |
| POS System | Point-of-sale | `module:pos` |
| Parcel Service | Package delivery | `module:parcel` |
| Customer Management | User accounts, loyalty | `module:customer_management` |
| Reviews & Ratings | Product/store reviews | `module:reviews` |
| Subscription Plans | Vendor subscription tiers | `module:business_plan` |
| Tax Module | Tax calculations | TaxModule addon |
| Advertisement | In-app promotions | `module:advertisement` |
| Employee Management | Vendor staff | `module:employee` |
| Custom Roles | Role-based access | `module:role` |

---

## 11. API Reference

### Base URLs

| Environment | URL |
|-------------|-----|
| **Production** | `https://login.justto.in/api/v1` |
| **V2** | `https://login.justto.in/api/v2` |

### Authentication

All API requests require a Bearer token:

```
Authorization: Bearer <token>
```

Tokens are obtained via:
```
POST /api/v1/auth/login
POST /api/v1/auth/register
POST /api/v1/auth/social-login
```

### Common Endpoints

#### Configuration
```
GET /api/v1/config          # App config, zones, modules
GET /api/v1/config/maps     # Google Maps API key
GET /api/v1/config/currency # Currency settings
```

#### Stores
```
GET  /api/v1/stores         # List stores (with filters)
GET  /api/v1/stores/{id}    # Store details
GET  /api/v1/stores/search  # Search stores
```

#### Items
```
GET  /api/v1/items          # List items
GET  /api/v1/items/{id}     # Item details
GET  /api/v1/items/popular  # Popular items
GET  /api/v1/items/recommended  # Recommended items
```

#### Orders
```
POST /api/v1/orders         # Place order
GET  /api/v1/orders         # List user orders
GET  /api/v1/orders/{id}    # Order details
POST /api/v1/orders/{id}/cancel  # Cancel order
```

#### Cart
```
POST /api/v1/cart/add       # Add item to cart
POST /api/v1/cart/remove    # Remove item
GET  /api/v1/cart           # Get cart contents
```

#### Addresses
```
GET    /api/v1/address/list      # List addresses
POST   /api/v1/address/add       # Add address
PUT    /api/v1/address/update    # Update address
DELETE /api/v1/address/delete    # Delete address
```

### Response Format

```json
{
    "status": "success",
    "message": "Order placed successfully",
    "data": {
        "order_id": 12345,
        "total": 599.00
    }
}
```

---

## 12. Configuration Files

### Environment Variables (`.env`)

Key settings in `/login/.env`:

```env
APP_NAME=6ammart1757340609APP
APP_ENV=live
APP_DEBUG=false
APP_MODE=live
APP_URL=https://login.justto.in

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u280046187_justto
DB_USERNAME=u280046187_justto
DB_PASSWORD=<password>

CACHE_DRIVER=database
SESSION_DRIVER=file
QUEUE_DRIVER=sync

SOFTWARE_VERSION=3.3
```

### Important Notes

- `APP_DEBUG=false` in production (hides error details)
- `APP_MODE=live` (production mode)
- `CACHE_DRIVER=database` (no Redis on shared hosting)
- `SESSION_DRIVER=file` (file-based sessions)

---

## 13. Security Notes

### Current Security Concerns

| Issue | Severity | Description |
|-------|----------|-------------|
| Exposed `.env` file | **Critical** | Contains DB credentials, API keys, APP_KEY |
| `wp-blog.php` file manager | **Critical** | Full PHP file manager with default credentials |
| Obfuscated PHP files | **High** | `index.php`, `vx.php`, `x.php` contain eval() code |
| API keys in source | **Medium** | Firebase, Google Maps keys in JS source |

### Recommended Actions

1. **Remove or secure `wp-blog.php`** - This is a full file manager with SQL console
2. **Remove obfuscated PHP files** - `vx.php`, `x.php` serve no legitimate purpose
3. **Restrict `.env` access** - Already blocked by `.htaccess`
4. **Use environment variables** - Never hardcode secrets in source
5. **Enable HTTPS** - Force SSL for all routes
6. **Update API keys** - Rotate any exposed keys
7. **Rate limiting** - Add API rate limiting
8. **Input validation** - Sanitize all user inputs

---

## 14. Troubleshooting

### Common Issues

#### 1. Page Shows 404
**Cause:** `.htaccess` not working or mod_rewrite disabled
**Fix:** Check Apache mod_rewrite is enabled. Verify `.htaccess` in root.

#### 2. API Returns 401 Unauthorized
**Cause:** Token expired or invalid
**Fix:** Re-login to get fresh token. Check Passport setup.

#### 3. Payment Gateway Fails
**Cause:** Incorrect credentials or callback URL
**Fix:** Verify gateway credentials in Admin Panel. Check callback URLs.

#### 4. Push Notifications Not Working
**Cause:** FCM configuration mismatch
**Fix:** Verify Firebase config matches between frontend and backend.

#### 5. Database Connection Error
**Cause:** Wrong credentials or MySQL service down
**Fix:** Check `.env` database settings. Verify MySQL is running.

#### 6. Storage/Cache Issues
**Cause:** Permission issues on storage directory
**Fix:** Run `chmod -R 775 storage/` and `chmod -R 775 bootstrap/cache/`

#### 7. Composer Issues
**Cause:** Missing PHP extensions or outdated composer
**Fix:** Run `composer update` in the login directory.

#### 8. Module Not Found
**Cause:** Module disabled in `modules_statuses.json`
**Fix:** Set module to `true` in `modules_statuses.json`.

---

## 15. Deployment

See `HOSTINGER_DEPLOYMENT.md` for detailed production deployment instructions.

---

## Additional Documentation

| File | Description |
|------|-------------|
| `HOSTINGER_DEPLOYMENT.md` | Production deployment on Hostinger |
| `CI_CD_GUIDE.md` | CI/CD pipeline and update procedures |
| `API_DOCUMENTATION.md` | Detailed API reference |
| `SECURITY.md` | Security hardening guide |
| `TROUBLESHOOTING.md` | Detailed troubleshooting guide |

---

*This documentation is maintained by the development team. For questions, contact the project administrator.*
