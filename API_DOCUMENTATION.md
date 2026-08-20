# API Documentation

> **Complete REST API reference for Justto (6amMart)**

---

## Table of Contents

1. [Overview](#1-overview)
2. [Authentication](#2-authentication)
3. [Error Handling](#3-error-handling)
4. [API Endpoints](#4-api-endpoints)
5. [Webhooks](#5-webhooks)

---

## 1. Overview

### Base URLs

| Environment | Base URL |
|-------------|----------|
| **Production** | `https://login.justto.in/api/v1` |
| **V2** | `https://login.justto.in/api/v2` |
| **Local** | `http://localhost:8000/api/v1` |

### API Versioning

- **v1**: Stable, production API
- **v2**: Latest features, may have breaking changes

### Request Format

All requests should include:

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer <token>  (for authenticated requests)
```

### Response Format

```json
{
    "status": "success|error",
    "message": "Human readable message",
    "data": { }
}
```

---

## 2. Authentication

### Register

```
POST /api/v1/auth/register
```

**Request:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "password": "password123",
    "password_confirmation": "password123",
    "fcm_token": "firebase_token_here"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Registration successful",
    "data": {
        "token": "eyJhbGciOiJIUzI1NiIs...",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890"
        }
    }
}
```

### Login

```
POST /api/v1/auth/login
```

**Request:**
```json
{
    "email": "john@example.com",
    "password": "password123",
    "fcm_token": "firebase_token_here"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Login successful",
    "data": {
        "token": "eyJhbGciOiJIUzI1NiIs...",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "wallet_balance": 500.00,
            "loyalty_points": 120
        }
    }
}
```

### Social Login

```
POST /api/v1/auth/social-login
```

**Request:**
```json
{
    "provider": "google|facebook|apple",
    "token": "social_platform_token",
    "fcm_token": "firebase_token_here"
}
```

### Send OTP

```
POST /api/v1/auth/send-otp
```

**Request:**
```json
{
    "phone": "+1234567890"
}
```

### Verify OTP

```
POST /api/v1/auth/verify-otp
```

**Request:**
```json
{
    "phone": "+1234567890",
    "otp": "123456"
}
```

### Logout

```
POST /api/v1/auth/logout
```

**Headers:** `Authorization: Bearer <token>`

---

## 3. Error Handling

### HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 429 | Too Many Requests |
| 500 | Server Error |

### Error Response Format

```json
{
    "status": "error",
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

---

## 4. API Endpoints

### Configuration

#### Get App Config
```
GET /api/v1/config
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "app_name": "Justto",
        "currency": "INR",
        "currency_symbol": "₹",
        "minimum_order_value": 100,
        "delivery_charge": 30,
        "tax": 5,
        "service_charge": 0,
        "modules": {
            "food": true,
            "grocery": true,
            "pharmacy": true,
            "parcel": true,
            "ecommerce": true
        },
        "payment_methods": ["stripe", "paypal", "cod"],
        "social_login": {
            "google": true,
            "facebook": true,
            "apple": false
        }
    }
}
```

#### Get Maps Config
```
GET /api/v1/config/maps
```

#### Get Currency Config
```
GET /api/v1/config/currency
```

---

### Stores

#### List Stores
```
GET /api/v1/stores
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `zone_id` | int | Filter by delivery zone |
| `latitude` | float | User latitude |
| `longitude` | float | User longitude |
| `type` | string | Store type (food, grocery, etc.) |
| `search` | string | Search by name |
| `sort_by` | string | Sort field (rating, distance, etc.) |
| `page` | int | Pagination page |
| `limit` | int | Items per page (default: 20) |

**Response:**
```json
{
    "status": "success",
    "data": {
        "stores": [
            {
                "id": 1,
                "name": "Pizza Palace",
                "logo": "https://domain.com/storage/logos/pizza.png",
                "cover": "https://domain.com/storage/covers/pizza.jpg",
                "rating": 4.5,
                "rating_count": 250,
                "delivery_time": "25-30 min",
                "delivery_fee": 30,
                "minimum_order": 100,
                "discount": 10,
                "discount_type": "percent",
                "schedule": {
                    "opening": "09:00",
                    "closing": "22:00"
                },
                "location": {
                    "latitude": 28.6139,
                    "longitude": 77.2090,
                    "address": "123 Main St, New Delhi"
                }
            }
        ],
        "total": 150,
        "current_page": 1,
        "last_page": 8
    }
}
```

#### Get Store Details
```
GET /api/v1/stores/{id}
```

#### Get Store Items
```
GET /api/v1/stores/{id}/items
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `category_id` | int | Filter by category |
| `search` | string | Search items |
| `sort_by` | string | Sort field |
| `page` | int | Pagination |
| `limit` | int | Items per page |

#### Store Search
```
GET /api/v1/stores/search
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `name` | string | Store name |
| `latitude` | float | User latitude |
| `longitude` | float | User longitude |

---

### Items

#### List Items
```
GET /api/v1/items
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `store_id` | int | Filter by store |
| `category_id` | int | Filter by category |
| `search` | string | Search items |
| `sort_by` | string | Sort field |
| `page` | int | Pagination |
| `limit` | int | Items per page |

#### Get Item Details
```
GET /api/v1/items/{id}
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Margherita Pizza",
        "description": "Classic tomato and mozzarella",
        "image": "https://domain.com/storage/items/pizza.jpg",
        "price": 299,
        "discounted_price": 269,
        "discount": 10,
        "discount_type": "percent",
        "stock": 50,
        "is_stock_limited": true,
        "store_id": 1,
        "store_name": "Pizza Palace",
        "category_id": 1,
        "category_name": "Pizzas",
        "variations": [
            {
                "id": 1,
                "name": "Size",
                "options": [
                    {"id": 1, "name": "Small", "price": 0},
                    {"id": 2, "name": "Medium", "price": 50},
                    {"id": 3, "name": "Large", "price": 100}
                ]
            }
        ],
        "add_ons": [
            {
                "id": 1,
                "name": "Extra Cheese",
                "price": 40
            }
        ],
        "rating": 4.5,
        "rating_count": 120,
        "reviews_count": 85
    }
}
```

#### Popular Items
```
GET /api/v1/items/popular
```

#### Recommended Items
```
GET /api/v1/items/recommended
```

#### Search Items
```
GET /api/v1/items/search
```

---

### Categories

#### List Categories
```
GET /api/v1/categories
```

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "name": "Pizzas",
            "image": "https://domain.com/storage/categories/pizza.png",
            "items_count": 45,
            "sub_categories": [
                {
                    "id": 11,
                    "name": "Veg Pizzas",
                    "image": "https://domain.com/storage/categories/veg.png"
                }
            ]
        }
    ]
}
```

---

### Cart

#### Get Cart
```
GET /api/v1/cart
```

#### Add to Cart
```
POST /api/v1/cart/add
```

**Request:**
```json
{
    "item_id": 1,
    "store_id": 1,
    "quantity": 2,
    "variations": [
        {
            "id": 1,
            "option_id": 2
        }
    ],
    "add_ons": [1, 2],
    "note": "Extra spicy please"
}
```

#### Update Cart Item
```
POST /api/v1/cart/update
```

**Request:**
```json
{
    "cart_id": 1,
    "quantity": 3
}
```

#### Remove from Cart
```
POST /api/v1/cart/remove
```

**Request:**
```json
{
    "cart_id": 1
}
```

#### Clear Cart
```
POST /api/v1/cart/clear
```

---

### Orders

#### Place Order
```
POST /api/v1/orders
```

**Request:**
```json
{
    "store_id": 1,
    "address_id": 1,
    "payment_method": "stripe|paypal|cod",
    "coupon_code": "SAVE10",
    "order_note": "Please ring the bell",
    "delivery_instruction": "Leave at door"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Order placed successfully",
    "data": {
        "order_id": 12345,
        "subtotal": 598,
        "discount": 59.80,
        "tax": 26.91,
        "delivery_fee": 30,
        "total": 595.11,
        "payment_status": "pending",
        "estimated_delivery": "30-40 min"
    }
}
```

#### List Orders
```
GET /api/v1/orders
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `status` | string | pending, confirmed, processing, delivered, cancelled |
| `page` | int | Pagination |
| `limit` | int | Items per page |

#### Get Order Details
```
GET /api/v1/orders/{id}
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "id": 12345,
        "status": "processing",
        "subtotal": 598,
        "discount": 59.80,
        "tax": 26.91,
        "delivery_fee": 30,
        "total": 595.11,
        "payment_method": "stripe",
        "payment_status": "paid",
        "created_at": "2024-01-15T10:30:00Z",
        "store": {
            "id": 1,
            "name": "Pizza Palace",
            "phone": "+1234567890"
        },
        "delivery_address": {
            "address": "123 Main St, New Delhi",
            "latitude": 28.6139,
            "longitude": 77.2090
        },
        "delivery_man": {
            "id": 5,
            "name": "Raj Kumar",
            "phone": "+9876543210"
        },
        "items": [
            {
                "id": 1,
                "name": "Margherita Pizza",
                "quantity": 2,
                "price": 269,
                "total": 538,
                "variations": [{"Size": "Medium"}]
            }
        ],
        "status_history": [
            {"status": "pending", "time": "2024-01-15T10:30:00Z"},
            {"status": "confirmed", "time": "2024-01-15T10:35:00Z"},
            {"status": "processing", "time": "2024-01-15T10:40:00Z"}
        ]
    }
}
```

#### Cancel Order
```
POST /api/v1/orders/{id}/cancel
```

**Request:**
```json
{
    "reason": "Changed my mind"
}
```

#### Track Order
```
GET /api/v1/orders/{id}/track
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "order_id": 12345,
        "status": "on_the_way",
        "delivery_man": {
            "name": "Raj Kumar",
            "phone": "+9876543210",
            "location": {
                "latitude": 28.6149,
                "longitude": 77.2100
            }
        },
        "estimated_delivery": "2024-01-15T11:15:00Z"
    }
}
```

---

### Addresses

#### List Addresses
```
GET /api/v1/address/list
```

#### Add Address
```
POST /api/v1/address/add
```

**Request:**
```json
{
    "address": "123 Main St, New Delhi",
    "latitude": 28.6139,
    "longitude": 77.2090,
    "contact_person_name": "John Doe",
    "contact_person_number": "+1234567890",
    "address_type": "home",
    "street": "Main Street",
    "house": "123",
    "floor": "2nd Floor",
    "road": "MG Road"
}
```

#### Update Address
```
POST /api/v1/address/update
```

#### Delete Address
```
POST /api/v1/address/delete
```

**Request:**
```json
{
    "id": 1
}
```

---

### Wallet

#### Get Wallet Balance
```
GET /api/v1/wallet
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "balance": 1500.00,
        "currency": "INR",
        "symbol": "₹"
    }
}
```

#### Get Wallet Transactions
```
GET /api/v1/wallet/transactions
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `page` | int | Pagination |
| `limit` | int | Items per page |

#### Add Money to Wallet
```
POST /api/v1/wallet/add-money
```

**Request:**
```json
{
    "amount": 500,
    "payment_method": "stripe"
}
```

---

### Coupons

#### Apply Coupon
```
POST /api/v1/coupon/apply
```

**Request:**
```json
{
    "code": "SAVE10",
    "store_id": 1,
    "subtotal": 500
}
```

**Response:**
```json
{
    "status": "success",
    "data": {
        "code": "SAVE10",
        "discount_type": "percent",
        "discount": 10,
        "discount_amount": 50,
        "min_purchase": 200,
        "max_discount": 100
    }
}
```

---

### Reviews

#### Get Item Reviews
```
GET /api/v1/reviews/item/{item_id}
```

#### Get Store Reviews
```
GET /api/v1/reviews/store/{store_id}
```

#### Add Review
```
POST /api/v1/reviews/add
```

**Request:**
```json
{
    "item_id": 1,
    "order_id": 12345,
    "rating": 5,
    "comment": "Excellent pizza, very tasty!"
}
```

---

### Chat / Messages

#### List Conversations
```
GET /api/v1/chat/list
```

#### Get Messages
```
GET /api/v1/chat/messages/{conversation_id}
```

#### Send Message
```
POST /api/v1/chat/send
```

**Request:**
```json
{
    "receiver_id": 5,
    "receiver_type": "delivery_man",
    "message": "Where is my order?"
}
```

---

### User Profile

#### Get Profile
```
GET /api/v1/user/profile
```

#### Update Profile
```
POST /api/v1/user/profile/update
```

**Request:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890"
}
```

#### Change Password
```
POST /api/v1/user/password/change
```

**Request:**
```json
{
    "old_password": "current_password",
    "new_password": "new_password",
    "new_password_confirmation": "new_password"
}
```

---

## 5. Webhooks

### Order Status Update

When an order status changes, the system can send webhooks to configured URLs.

**Payload:**
```json
{
    "event": "order.status_changed",
    "data": {
        "order_id": 12345,
        "old_status": "pending",
        "new_status": "confirmed",
        "store_id": 1,
        "customer_id": 10,
        "total": 595.11,
        "timestamp": "2024-01-15T10:35:00Z"
    }
}
```

### Payment Received

**Payload:**
```json
{
    "event": "payment.received",
    "data": {
        "order_id": 12345,
        "amount": 595.11,
        "method": "stripe",
        "transaction_id": "txn_xxxxx",
        "timestamp": "2024-01-15T10:31:00Z"
    }
}
```

---

## Rate Limiting

| Endpoint Group | Limit |
|---------------|-------|
| Authentication | 5 requests/minute |
| General API | 60 requests/minute |
| Order placement | 10 requests/minute |
| File uploads | 5 requests/minute |

Rate limit headers:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1642249200
```

---

*For payment gateway specific endpoints, see `DOCUMENTATION.md` Payment Gateways section*
