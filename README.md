<p align="center">
  <img src="logo.png" alt="Justto Logo" width="120" />
</p>

<h1 align="center">Justto Backend</h1>

<p align="center">
  <strong>Multi-vendor Food, Grocery, eCommerce, Pharmacy & Parcel Delivery Platform</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Flutter-Web-02569B?style=for-the-badge&logo=flutter&logoColor=white" />
  <img src="https://img.shields.io/badge/Firebase-FCM-FFCA28?style=for-the-badge&logo=firebase&logoColor=black" />
</p>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Architecture](#-architecture)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Prerequisites](#-prerequisites)
- [Installation](#-installation)
- [Environment Configuration](#-environment-configuration)
- [API Documentation](#-api-documentation)
- [Payment Gateways](#-payment-gateways)
- [Modules](#-modules)
- [Database Models](#-database-models)
- [WebSockets & Real-Time](#-websockets--real-time)
- [Deployment](#-deployment)
- [Troubleshooting](#-troubleshooting)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🚀 Overview

**Justto** is a comprehensive multi-vendor delivery platform (based on 6amMart) that supports multiple business verticals — **Food**, **Grocery**, **eCommerce**, **Pharmacy**, and **Parcel delivery** — all under one unified backend.

The platform serves four user roles:
- **Customers** — Browse stores, place orders, track deliveries
- **Vendors/Store Owners** — Manage stores, products, orders, and earnings
- **Delivery Riders** — Accept deliveries, navigate routes, manage earnings
- **Admins** — Full platform management, analytics, and configuration

### 🌐 Live URLs

| Service | URL |
|---------|-----|
| **Production API** | `https://login.justto.in/api/v1` |
| **API v2** | `https://login.justto.in/api/v2` |
| **Admin Panel** | `https://login.justto.in/admin` |
| **Vendor Panel** | `https://login.justto.in/vendor` |
| **Customer Web App** | `https://justto.in` |

---

## 🏗️ Architecture

```
┌─────────────────────────────────────────────────────┐
│                   Flutter Web App                    │
│              (Customer-facing Frontend)              │
└──────────────────────┬──────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────┐
│              Laravel 10 Backend (API)                │
│  ┌─────────────┐  ┌──────────┐  ┌───────────────┐  │
│  │  REST API    │  │  Admin   │  │  Vendor       │  │
│  │  v1 / v2    │  │  Panel   │  │  Panel        │  │
│  └──────┬──────┘  └────┬─────┘  └──────┬────────┘  │
│         │              │               │            │
│  ┌──────▼──────────────▼───────────────▼────────┐  │
│  │           Business Logic Layer                │  │
│  │  (Controllers, Services, CentralLogics)       │  │
│  └──────────────────┬───────────────────────────┘  │
│                     │                               │
│  ┌──────────────────▼───────────────────────────┐  │
│  │              Data Layer (Eloquent ORM)         │  │
│  │         124 Models · MySQL · Redis            │  │
│  └───────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────┘
         │              │               │
         ▼              ▼               ▼
   ┌──────────┐  ┌──────────┐  ┌──────────────┐
   │ Firebase  │  │ Payment  │  │  File Storage │
   │ FCM/Auth  │  │ Gateways │  │  (S3/Local)   │
   └──────────┘  └──────────┘  └──────────────┘
```

---

## ✨ Features

### 🛍️ Multi-Module Support
- **Food Delivery** — Restaurant ordering with real-time tracking
- **Grocery** — Daily essentials with scheduled delivery
- **eCommerce** — Product catalog with variations & inventory
- **Pharmacy** — Medicine ordering with prescriptions
- **Parcel** — Package delivery service

### 👥 User Management
- Customer registration & social login (Google, Facebook, Apple)
- OTP-based phone verification (Twilio, Firebase)
- Vendor onboarding with subscription packages
- Delivery man management with vehicle assignment
- Role-based admin access with employee roles

### 🛒 Order Management
- Cart with variations and add-ons
- Multi-store ordering
- Real-time order tracking with WebSockets
- Order status lifecycle (pending → confirmed → processing → on the way → delivered)
- Cancel & refund management
- POS (Point of Sale) for in-store ordering

### 💰 Financial System
- Customer wallet with top-up
- Loyalty points & cashback system
- Coupon & discount management
- Flash sales
- Vendor wallet with disbursements & withdrawal
- Delivery man earnings & tips
- Comprehensive tax reporting
- Expense tracking

### 📊 Admin Dashboard
- Real-time analytics & reporting
- Zone-based delivery management
- Campaign & banner management
- Notification management (push, email, SMS)
- Business configuration
- Multi-language support
- Subscription package management for vendors

### 🔔 Notifications
- Firebase Cloud Messaging (FCM) push notifications
- Email notifications with customizable templates
- SMS via Twilio / Nexmo
- WebSocket real-time updates

---

## 🛠️ Tech Stack

### Backend
| Technology | Version | Purpose |
|-----------|---------|---------|
| **PHP** | 8.2+ | Runtime |
| **Laravel** | 10.x | Framework |
| **MySQL** | 5.7+ / 8.0 | Database |
| **Laravel Passport** | 11.x | API Authentication (OAuth2) |
| **Laravel WebSockets** | 1.14 | Real-time communication |
| **Laravel Modules** | 9.0 | Modular architecture |
| **Firebase PHP** | 7.12 | Push notifications & auth |

### Frontend
| Technology | Purpose |
|-----------|---------|
| **Flutter Web** | Customer-facing web application |
| **Blade Templates** | Admin & Vendor dashboards |
| **jQuery / Bootstrap** | Admin panel UI |

### Key Dependencies
| Package | Purpose |
|---------|---------|
| `intervention/image` | Image processing & resizing |
| `maatwebsite/excel` | Excel import/export |
| `mpdf/mpdf` | PDF generation |
| `gregwar/captcha` | CAPTCHA generation |
| `matanyadaev/laravel-eloquent-spatial` | Geospatial zone queries |
| `league/flysystem-aws-s3-v3` | AWS S3 file storage |

---

## 📁 Project Structure

```
public_html/
├── 📱 Flutter Web App (Customer Frontend)
│   ├── index.php              # Entry point with Flutter bootstrap
│   ├── main.dart.js           # Compiled Flutter app
│   ├── flutter.js             # Flutter engine
│   ├── manifest.json          # PWA manifest
│   ├── favicon.png            # App icon
│   ├── assets/                # Flutter assets (fonts, images)
│   ├── canvaskit/             # Flutter rendering engine
│   └── web/                   # Additional web assets
│
├── 🔧 Backend (login/)
│   ├── app/
│   │   ├── CentralLogics/     # Shared business logic helpers
│   │   │   ├── helpers.php    # Global helper functions
│   │   │   ├── order.php      # Order processing logic
│   │   │   ├── store.php      # Store-related logic
│   │   │   ├── item.php       # Item/product logic
│   │   │   ├── coupon.php     # Coupon validation
│   │   │   ├── sms_module.php # SMS gateway integration
│   │   │   └── ...
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Admin/     # Admin panel controllers
│   │   │   │   ├── Api/       # REST API controllers (v1, v2)
│   │   │   │   ├── Vendor/    # Vendor panel controllers
│   │   │   │   ├── RestAPI/   # Additional REST controllers
│   │   │   │   └── *Controller.php  # Payment gateway controllers
│   │   │   └── Middleware/
│   │   ├── Models/            # 124 Eloquent models
│   │   ├── Library/           # Constants & response helpers
│   │   └── Utils/             # Language, settings, constants
│   │
│   ├── config/                # App configuration
│   │   ├── firebase.php       # Firebase settings
│   │   ├── paypal.php         # PayPal config
│   │   ├── razor.php          # Razorpay config
│   │   ├── flutterwave.php    # Flutterwave config
│   │   ├── sslcommerz.php     # SSLCommerz config
│   │   ├── websockets.php     # WebSocket config
│   │   └── ...
│   │
│   ├── database/              # Migrations & seeders
│   ├── installation/          # Installer & DB backups
│   ├── Modules/               # Laravel modules (TaxModule)
│   ├── public/                # Public assets (admin JS/CSS)
│   ├── resources/views/       # Blade templates
│   │   ├── admin-views/       # Admin panel views
│   │   └── vendor-views/      # Vendor panel views
│   ├── routes/
│   │   ├── api/v1/api.php     # API v1 routes
│   │   ├── api/v2/api.php     # API v2 routes
│   │   ├── admin/routes.php   # Admin routes
│   │   ├── vendor/routes.php  # Vendor routes
│   │   └── rest_api/v1/       # REST API routes
│   │       ├── customer/      # Customer endpoints
│   │       ├── rider/         # Delivery rider endpoints
│   │       └── vendor/        # Vendor endpoints
│   └── storage/               # Logs, cache, uploads
│
├── .htaccess                  # Apache rewrite rules
├── .gitignore                 # Git ignore rules
└── README.md                  # This file
```

---

## 📋 Prerequisites

- **PHP** >= 8.2 with extensions: `curl`, `json`, `simplexml`, `mbstring`, `openssl`, `pdo_mysql`, `gd`
- **Composer** >= 2.x
- **MySQL** >= 5.7 or MariaDB >= 10.3
- **Node.js** >= 16.x (for asset compilation)
- **Apache** or **Nginx** web server
- **SSL Certificate** (required for production)
- **Firebase Account** (for push notifications)

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/The-Sudo-trg/Justto_backend.git
cd Justto_backend
```

### 2. Install PHP Dependencies

```bash
cd login
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure `.env`

Edit `login/.env` and set your database, mail, and service credentials (see [Environment Configuration](#-environment-configuration)).

### 5. Database Setup

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE justto_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate

# OR import the backup SQL
mysql -u root -p justto_db < installation/backup/database.sql
```

### 6. Storage Link

```bash
php artisan storage:link
```

### 7. Generate Passport Keys

```bash
php artisan passport:install
```

### 8. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 9. Start the Server

```bash
# Development
php artisan serve

# Production: Configure Apache/Nginx to point to login/public/
```

---

## 🔐 Environment Configuration

Configure these in `login/.env`:

```env
# ─── Application ───────────────────────────
APP_NAME=Justto
APP_ENV=production
APP_DEBUG=false
APP_URL=https://login.justto.in
APP_MODE=live

# ─── Database ──────────────────────────────
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=justto_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# ─── Cache & Queue ─────────────────────────
CACHE_DRIVER=database
QUEUE_CONNECTION=sync
SESSION_DRIVER=file

# ─── Mail ──────────────────────────────────
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls

# ─── AWS S3 (Optional) ────────────────────
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=

# ─── Pusher / WebSockets ──────────────────
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1
```

> **Note:** Payment gateway keys and Firebase credentials are configured via the **Admin Panel** → **Settings** section.

---

## 📡 API Documentation

### Base URLs

| Environment | URL |
|-------------|-----|
| Production | `https://login.justto.in/api/v1` |
| V2 | `https://login.justto.in/api/v2` |
| Local | `http://localhost:8000/api/v1` |

### Authentication

All authenticated endpoints require:
```
Authorization: Bearer <token>
Content-Type: application/json
Accept: application/json
```

### Core API Endpoints

| Category | Endpoint | Method | Description |
|----------|----------|--------|-------------|
| **Auth** | `/auth/sign-up` | POST | Customer registration |
| **Auth** | `/auth/login` | POST | Customer login |
| **Auth** | `/auth/social-login` | POST | Google/Facebook/Apple login |
| **Auth** | `/auth/verify-phone` | POST | OTP verification |
| **Auth** | `/auth/forgot-password` | POST | Password reset request |
| **Config** | `/config` | GET | App configuration |
| **Zones** | `/zone/list` | GET | Available delivery zones |
| **Stores** | `/stores` | GET | List stores |
| **Stores** | `/stores/{id}` | GET | Store details |
| **Items** | `/items` | GET | List items |
| **Items** | `/items/{id}` | GET | Item details |
| **Items** | `/items/popular` | GET | Popular items |
| **Cart** | `/cart` | GET | Get cart |
| **Cart** | `/cart/add` | POST | Add to cart |
| **Orders** | `/orders` | POST | Place order |
| **Orders** | `/orders` | GET | List orders |
| **Orders** | `/orders/{id}` | GET | Order details |
| **Orders** | `/orders/{id}/track` | GET | Track order |
| **Wallet** | `/wallet` | GET | Wallet balance |
| **Wallet** | `/wallet/transactions` | GET | Transaction history |
| **Coupons** | `/coupon/apply` | POST | Apply coupon |
| **Reviews** | `/reviews/store/{id}` | GET | Store reviews |
| **Address** | `/address/list` | GET | Saved addresses |
| **Wishlist** | `/wishlist` | GET | User wishlist |

### Role-Specific APIs

| Role | Route Prefix | Description |
|------|-------------|-------------|
| **Customer** | `/api/v1/customer/` | Profile, orders, wallet, loyalty |
| **Vendor** | `/api/v1/vendor/` | Store management, products, orders |
| **Rider** | `/api/v1/delivery-man/` | Deliveries, earnings, location |

> 📖 **Full API documentation**: See [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

---

## 💳 Payment Gateways

Justto supports **15+ payment gateways** out of the box:

| Gateway | Region | Controller |
|---------|--------|------------|
| **Stripe** | Global | `StripePaymentController` |
| **PayPal** | Global | `PaypalPaymentController` |
| **Razorpay** | India | `RazorPayController` |
| **Paytm** | India | `PaytmController` |
| **PhonePe** | India | `(SDK integrated)` |
| **Flutterwave** | Africa | `FlutterwaveV3Controller` |
| **Paystack** | Africa | `PaystackController` |
| **SSLCommerz** | Bangladesh | `SslCommerzPaymentController` |
| **bKash** | Bangladesh | `BkashPaymentController` |
| **MercadoPago** | Latin America | `MercadoPagoController` |
| **Paymob** | Middle East | `PaymobController` |
| **Paytabs** | Middle East | `PaytabsController` |
| **SenangPay** | Malaysia | `SenangPayController` |
| **LiqPay** | Ukraine | `LiqPayController` |
| **Xendit** | Southeast Asia | `(SDK integrated)` |
| **iyzico** | Turkey | `(SDK integrated)` |
| **Cash on Delivery** | All | Built-in |
| **Offline Payment** | All | Built-in |

> Configure payment gateways via **Admin Panel** → **Business Settings** → **Payment Methods**

---

## 📦 Modules

The platform uses Laravel Modules for extensibility:

| Module | Status | Description |
|--------|--------|-------------|
| **TaxModule** | ✅ Active | Tax calculation and reporting |

### Business Modules (configured via Admin Panel)

| Module | Description |
|--------|-------------|
| **Food** | Restaurant food ordering & delivery |
| **Grocery** | Grocery & daily essentials |
| **eCommerce** | General product marketplace |
| **Pharmacy** | Medicine & health products |
| **Parcel** | Package/parcel delivery |

---

## 🗃️ Database Models

The application includes **124 Eloquent models**. Key models include:

### Core Models
| Model | Description |
|-------|-------------|
| `User` / `UserInfo` | Customer accounts |
| `Vendor` / `VendorEmployee` | Store owner accounts |
| `Store` / `StoreConfig` | Multi-vendor stores |
| `Item` / `ItemCampaign` | Products & campaign items |
| `Order` / `OrderDetail` | Order management |
| `DeliveryMan` | Rider accounts |
| `Zone` | Geofenced delivery zones |
| `Module` | Business module configuration |

### Financial Models
| Model | Description |
|-------|-------------|
| `WalletTransaction` | Customer wallet |
| `OrderTransaction` | Payment records |
| `StoreWallet` | Vendor earnings |
| `DeliveryManWallet` | Rider earnings |
| `Disbursement` | Payout management |
| `WithdrawRequest` | Withdrawal management |
| `LoyaltyPointTransaction` | Loyalty points |
| `CashBack` / `CashBackHistory` | Cashback system |
| `Expense` | Expense tracking |
| `AccountTransaction` | Account transactions |

### Marketing Models
| Model | Description |
|-------|-------------|
| `Coupon` | Discount coupons |
| `Banner` / `ModuleWiseBanner` | Promotional banners |
| `Campaign` | Marketing campaigns |
| `FlashSale` / `FlashSaleItem` | Flash deals |
| `Advertisement` | Advertisements |
| `Notification` | Push notifications |

### Subscription Models
| Model | Description |
|-------|-------------|
| `SubscriptionPackage` | Vendor subscription plans |
| `StoreSubscription` | Active subscriptions |
| `SubscriptionTransaction` | Subscription payments |

---

## 🔌 WebSockets & Real-Time

Real-time features powered by **Laravel WebSockets**:

- 📍 **Delivery man location tracking** — Live GPS updates
- 📦 **Order status updates** — Real-time status changes
- 💬 **In-app messaging** — Customer ↔ Vendor ↔ Rider chat

### WebSocket Configuration

```env
# In .env
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
```

```bash
# Start WebSocket server
php artisan websockets:serve
```

---

## 🚀 Deployment

### Hostinger / Shared Hosting

1. Upload the `public_html` contents to your hosting root
2. Point the domain to `public_html/`
3. Point `login.yourdomain.com` to `public_html/login/public/`
4. Import the database via phpMyAdmin
5. Configure `login/.env` with production credentials
6. Run:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### VPS / Dedicated Server

```bash
# Clone repo
git clone https://github.com/The-Sudo-trg/Justto_backend.git /var/www/justto

# Install dependencies
cd /var/www/justto/login
composer install --no-dev --optimize-autoloader

# Set permissions
chown -R www-data:www-data /var/www/justto
chmod -R 755 /var/www/justto
chmod -R 775 /var/www/justto/login/storage
chmod -R 775 /var/www/justto/login/bootstrap/cache

# Configure Nginx (example)
# Point root to /var/www/justto for the main domain
# Point root to /var/www/justto/login/public for the API subdomain

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

### Cron Job (Required)

Add this to your server's crontab for scheduled tasks:

```bash
* * * * * cd /path-to/login && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔧 Troubleshooting

Common issues and solutions are documented in [TROUBLESHOOTING.md](TROUBLESHOOTING.md).

### Quick Fixes

| Issue | Solution |
|-------|----------|
| 500 error | Check `login/storage/logs/laravel.log` |
| Permission denied | `chmod -R 775 storage bootstrap/cache` |
| Class not found | `composer dump-autoload` |
| Route not found | `php artisan route:clear` |
| Config changes not reflecting | `php artisan config:clear` |
| Storage images not loading | `php artisan storage:link` |

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is proprietary software. All rights reserved.

---

<p align="center">
  Made with ❤️ by the <strong>Justto</strong> team
</p>
