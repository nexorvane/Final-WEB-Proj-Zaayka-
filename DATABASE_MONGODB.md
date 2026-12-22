# Zaayka Desi Kitchen — Database Architecture & MongoDB Specification

## 1. Website Overview

**Zaayka Desi Kitchen** is a restaurant ordering, table reservation, catering, and content management web application built on **Laravel 13** (`PHP 8.5`).

- **Customer Features:** Browse menu by category & spice level, AJAX cart, checkout (COD / JazzCash / EasyPaisa + GPS coordinates), live order tracking, customer accounts & order history, table reservations, catering enquiries, contact form, customer reviews, gallery, blog, and branch locations.
- **Admin Panel (`/admin`) — Role-Separated RBAC:**
  - **Super Admin (`super_admin`):** Executive revenue & order KPIs, 7-day sales chart, best-selling dishes, order status management & deletion, menu/category CRUD, gallery/blog/review/message management, reservations & catering workflows, customer analytics (`/admin/customers`), branch management (`/admin/branches`), website business settings, and staff accounts (`/admin/settings`).
  - **Manager (`manager`):** Kitchen & floor operations dashboard (pending, preparing, out-for-delivery, today's guests, live order queue), order processing, menu availability/specials, content/bookings/reviews/messages management, and own password change (no access to revenue figures, customers, branches, website settings, staff accounts, or order deletion).

> **Current vs. Target Database:** The live application currently runs on XAMPP MySQL/MariaDB (`zaayka_db`). This document defines the **MongoDB** database architecture, document schemas, indexes, and SQL-to-MongoDB mapping for Zaayka.

---

## 2. Relational (MySQL) to MongoDB Collection Mapping

| Current MySQL Table | MongoDB Collection | Design Strategy |
|---|---|---|
| `users` | `users` | Top-level collection; embeds saved delivery `location` object |
| `admins` | `admins` | Top-level collection with `role` enum (`super_admin`, `manager`) |
| `categories` | `categories` | Top-level collection ordered by `sort_order` |
| `menu_items` | `menu_items` | Top-level collection; references `categories._id` (plus optional denormalized `category_slug`) |
| `orders` + `order_items` | `orders` | **Embedded:** `order_items` are stored as an `items` array inside each `orders` document |
| `reservations` | `reservations` | Top-level collection |
| `catering_inquiries` | `catering_inquiries` | Top-level collection |
| `branches` | `branches` | Top-level collection |
| `contact_messages` | `contact_messages` | Top-level collection |
| `reviews` | `reviews` | Top-level collection |
| `gallery` | `gallery` | Top-level collection |
| `blogs` | `blogs` | Top-level collection with unique `slug` |
| `settings` | `settings` | Key-value documents (`_id` or unique `setting_key`) |

---

## 3. MongoDB Collection Schemas

### 3.1 `users`
Stores registered customers and their saved delivery address/GPS coordinates.

```json
{
  "_id": "ObjectId",
  "full_name": "String (required, max 100)",
  "email": "String (required, unique, max 150)",
  "phone": "String (required, max 20)",
  "password_hash": "String (required, bcrypt)",
  "delivery": {
    "address": "String | null (max 255)",
    "location_note": "String | null (max 255)",
    "latitude": "Double | null (-90 to 90)",
    "longitude": "Double | null (-180 to 180)"
  },
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.2 `admins`
Stores dashboard staff accounts.

```json
{
  "_id": "ObjectId",
  "username": "String (required, unique, 3-50 chars)",
  "password_hash": "String (required, bcrypt)",
  "full_name": "String (required, max 100)",
  "role": "String (enum: 'super_admin' | 'manager', default 'manager')",
  "last_login": "ISODate | null",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.3 `categories`
Menu filter categories shown on `/menu` and the homepage.

```json
{
  "_id": "ObjectId",
  "name": "String (required, max 80)",
  "slug": "String (required, unique, max 80)",
  "sort_order": "Int32 (default 0)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.4 `menu_items`
Dishes available for ordering.

```json
{
  "_id": "ObjectId",
  "category_id": "ObjectId (ref: categories._id, required)",
  "name": "String (required, max 120)",
  "description": "String | null (max 500)",
  "price": "Decimal128 | Double (required, > 0)",
  "image": "String | null (relative path or URL)",
  "spice_level": "Int32 (0 = None, 1 = Mild, 2 = Medium, 3 = Spicy)",
  "is_available": "Boolean (default true)",
  "is_signature": "Boolean (default false)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.5 `orders` (with Embedded `items`)
In MongoDB, `order_items` is embedded directly inside `orders` as an `items` array. This eliminates joins when rendering order receipts, customer order history, and order tracking, and preserves historical item names/prices even if a menu item is later edited or deleted.

```json
{
  "_id": "ObjectId",
  "order_number": "String (required, unique, e.g. 'ZK-261218-A1B2C3')",
  "user_id": "ObjectId | null (ref: users._id)",
  "customer": {
    "name": "String (required, max 100)",
    "phone": "String (required, max 20)",
    "email": "String (required, max 150)",
    "address": "String (required, max 255)",
    "location_note": "String | null (max 255)",
    "latitude": "Double | null",
    "longitude": "Double | null"
  },
  "order_notes": "String | null (max 500)",
  "payment_method": "String (enum: 'cod' | 'jazzcash' | 'easypaisa')",
  "payment_status": "String (required, max 60)",
  "items": [
    {
      "menu_item_id": "ObjectId | null (ref: menu_items._id)",
      "item_name": "String (required, max 120)",
      "unit_price": "Double (required)",
      "quantity": "Int32 (required, >= 1)",
      "line_total": "Double (required)"
    }
  ],
  "subtotal": "Double (required)",
  "delivery_charge": "Double (default 0)",
  "total": "Double (required)",
  "status": "String (enum: 'Pending' | 'Confirmed' | 'Preparing' | 'Out for Delivery' | 'Delivered' | 'Cancelled')",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.6 `reservations`
Table booking requests from `/reservation`.

```json
{
  "_id": "ObjectId",
  "name": "String (required, max 100)",
  "email": "String (required, max 150)",
  "phone": "String (required, max 20)",
  "guests": "Int32 (1 to 50)",
  "reservation_date": "String (YYYY-MM-DD)",
  "reservation_time": "String (HH:mm)",
  "special_requests": "String | null (max 500)",
  "status": "String (enum: 'Pending' | 'Approved' | 'Rejected', default 'Pending')",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.7 `catering_inquiries`
Event catering requests from `/catering`.

```json
{
  "_id": "ObjectId",
  "name": "String (required, max 100)",
  "phone": "String (required, max 20)",
  "email": "String (required, max 150)",
  "event_type": "String (Wedding | Corporate Event | Birthday Party | Family Gathering | Private Party | Other)",
  "event_date": "String (YYYY-MM-DD)",
  "guests": "Int32 (10 to 5000)",
  "event_location": "String (required, max 255)",
  "requirements": "String | null (max 1000)",
  "status": "String (enum: 'New' | 'Contacted' | 'Closed', default 'New')",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.8 `branches`
Restaurant branch locations shown on `/locations`.

```json
{
  "_id": "ObjectId",
  "name": "String (required, max 120)",
  "city": "String (required, max 80)",
  "address": "String (required, max 255)",
  "phone": "String (max 20)",
  "opening_hours": "String (max 120)",
  "map_url": "String | null (max 500)",
  "is_active": "Boolean (default true)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.9 `contact_messages`
Customer inquiries from `/contact`.

```json
{
  "_id": "ObjectId",
  "name": "String (required, max 100)",
  "email": "String (required, max 150)",
  "phone": "String (required, max 20)",
  "subject": "String (required, max 150)",
  "message": "String (required, max 2000)",
  "is_read": "Boolean (default false)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.10 `reviews`
Customer testimonials (moderated by admin before appearing on homepage).

```json
{
  "_id": "ObjectId",
  "customer_name": "String (required, max 100)",
  "rating": "Int32 (1 to 5)",
  "review_text": "String (required, max 500)",
  "is_approved": "Boolean (default false)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.11 `gallery`
Photos displayed on `/gallery`.

```json
{
  "_id": "ObjectId",
  "category": "String (enum: 'food' | 'bbq' | 'interior' | 'events' | 'catering')",
  "title": "String (required, max 120)",
  "image": "String (required, max 255)",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.12 `blogs`
Kitchen stories and articles shown on `/blogs` and `/blog/{slug}`.

```json
{
  "_id": "ObjectId",
  "title": "String (required, max 150)",
  "slug": "String (required, unique, max 160)",
  "excerpt": "String (required, max 300)",
  "content": "String (required)",
  "image": "String | null (max 255)",
  "published_at": "ISODate",
  "created_at": "ISODate",
  "updated_at": "ISODate"
}
```

### 3.13 `settings`
Site-wide configuration (phone, WhatsApp, email, delivery charge, announcement bar, etc.).

```json
{
  "_id": "ObjectId",
  "setting_key": "String (required, unique, max 60)",
  "setting_value": "String (max 500)",
  "updated_at": "ISODate"
}
```

---

## 4. Recommended MongoDB Indexes

Run the following in `mongosh` to match the application's query patterns:

```javascript
use zaayka_db;

// Unique constraints
db.users.createIndex({ email: 1 }, { unique: true });
db.admins.createIndex({ username: 1 }, { unique: true });
db.categories.createIndex({ slug: 1 }, { unique: true });
db.orders.createIndex({ order_number: 1 }, { unique: true });
db.blogs.createIndex({ slug: 1 }, { unique: true });
db.settings.createIndex({ setting_key: 1 }, { unique: true });

// Query & filter indexes
db.categories.createIndex({ sort_order: 1, name: 1 });
db.menu_items.createIndex({ category_id: 1, is_available: -1, is_signature: -1 });
db.menu_items.createIndex({ is_signature: 1 });

db.orders.createIndex({ status: 1, created_at: -1 });
db.orders.createIndex({ user_id: 1, created_at: -1 });
db.orders.createIndex({ created_at: -1 });

db.reservations.createIndex({ reservation_date: 1, reservation_time: 1 });
db.reservations.createIndex({ status: 1 });

db.catering_inquiries.createIndex({ status: 1, created_at: -1 });
db.branches.createIndex({ is_active: 1, city: 1, name: 1 });
db.contact_messages.createIndex({ is_read: 1, created_at: -1 });
db.reviews.createIndex({ is_approved: 1, created_at: -1 });
db.gallery.createIndex({ category: 1 });
db.blogs.createIndex({ published_at: -1 });
```

---

## 5. Aggregation Pipelines Used by Admin Dashboard

In the admin dashboard (`/admin/dashboard`), MongoDB replaces SQL `GROUP BY` queries with aggregation pipelines:

- **7-Day Revenue Chart:**
  ```javascript
  db.orders.aggregate([
    { $match: { status: { $ne: "Cancelled" }, created_at: { $gte: sevenDaysAgo } } },
    { $group: {
        _id: { $dateToString: { format: "%Y-%m-%d", date: "$created_at" } },
        total: { $sum: "$total" },
        count: { $sum: 1 }
    }},
    { $sort: { _id: 1 } }
  ]);
  ```
- **Top 5 Best-Selling Dishes (from embedded `items`):**
  ```javascript
  db.orders.aggregate([
    { $match: { status: { $ne: "Cancelled" } } },
    { $unwind: "$items" },
    { $group: {
        _id: "$items.item_name",
        qty: { $sum: "$items.quantity" },
        revenue: { $sum: "$items.line_total" }
    }},
    { $sort: { qty: -1 } },
    { $limit: 5 }
  ]);
  ```

---

## 6. Switching This Laravel App to MongoDB (Reference)

If migrating from XAMPP MySQL to MongoDB in Laravel:

1. **Install the official driver & package:**
   ```sh
   composer require mongodb/laravel-mongodb
   ```
   *(Requires the PHP `mongodb` extension enabled in `C:\xampp\php\php.ini`.)*
2. **Configure `config/database.php` & `.env`:**
   ```env
   DB_CONNECTION=mongodb
   DB_URI=mongodb://127.0.0.1:27017
   DB_DATABASE=zaayka_db
   ```
3. **Update Models:** Extend `MongoDB\Laravel\Eloquent\Model` instead of `Illuminate\Database\Eloquent\Model` (and `MongoDB\Laravel\Auth\User` for `User` and `Admin`).
4. **Embed `OrderItem`:** Store cart items directly in `Order::$items` and update `OrderController::store()` and `DashboardController::index()` to read/aggregate from the embedded `items` array.
