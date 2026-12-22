# Zaayka Desi Kitchen — Complete Project Report

**Project Title:** Zaayka Desi Kitchen — Restaurant Ordering, Reservation, Catering & Management Web Application  
**Framework:** Laravel 13 (`laravel/framework` v13.48.0) on PHP 8.5.12  
**Database:** MySQL / MariaDB via XAMPP (`zaayka_db` on `127.0.0.1:3306`)  
**Architecture:** Model–View–Controller (MVC) with Role-Based Access Control (RBAC)  
**GitHub Repository:** https://github.com/nexorvane/Final-WEB-Proj-Zaayka-

---

## 1. Executive Summary

**Zaayka Desi Kitchen** is a full-stack restaurant web application built with **Laravel 13**, **Eloquent ORM**, **Blade Templates**, **Custom CSS**, **Vanilla JavaScript**, and **MySQL/MariaDB (XAMPP)**. It provides an end-to-end digital storefront for customers—featuring an interactive menu, AJAX shopping cart, multi-payment checkout with GPS location support, live 5-stage order tracking, table reservations, catering enquiries, customer accounts, photo gallery, kitchen blog, branch locator, and customer reviews—alongside a role-separated **Admin & Operations Panel** (`/admin`) for **Super Admins (Owners)** and **Managers (Kitchen & Floor Staff)**.

---

## 2. Technology Stack & System Requirements

| Layer | Technology | Version / Details |
|---|---|---|
| **Backend Framework** | Laravel | `v13.48.0` (`laravel/laravel` v13.11.0) |
| **Language** | PHP | `8.5.12` (minimum `8.3+`) |
| **Database** | MariaDB / MySQL (XAMPP) | `zaayka_db` (`127.0.0.1:3306`) |
| **Templating Engine** | Laravel Blade | Server-side rendering with automatic HTML escaping (`{{ }}`) |
| **Frontend Styling** | Custom CSS (`style.css`, `admin.css`) | Responsive Grid/Flexbox, CSS variables, media queries (`900px`, `640px`, `560px`) |
| **Frontend Scripting** | Vanilla JavaScript (`script.js`) | AJAX `fetch()` cart, `AbortController` timeout, `IntersectionObserver` scroll animations, lightbox |
| **Dependency Manager** | Composer | `2.11.4` |
| **Testing** | PHPUnit | `12.5.50` (`tests/Feature/ZaaykaRoutesTest.php`) |

---

## 3. Login Accounts, Credentials & Roles

All passwords in `zaayka_db` are securely hashed using **bcrypt** (`PASSWORD_DEFAULT` / `password_verify`). The verified, active test accounts for evaluation and demonstration are:

### 3.1 Verified Test Accounts

| Role | Account Name | Username / Email | Password | Login URL |
|---|---|---|---|---|
| **Super Admin (Owner)** | Restaurant Admin | `admin` | `password` | `http://127.0.0.1:8000/admin/login` |
| **Manager (Staff)** | Kitchen Manager | `manager` | `password123` | `http://127.0.0.1:8000/admin/login` |
| **Regular Customer** | Test Customer | `customer@zaayka.pk` | `password123` | `http://127.0.0.1:8000/login` |

*(Note: Additional registered accounts in `zaayka_db` use one-way bcrypt hashes and cannot have plaintext passwords extracted from the database: Staff `manage` / `Mohsin` (`manager`), and Customers `70172860@student.uol.edu.pk`, `Tayyab@gmail.com`, and `Ali.riaz@gmail.com`.)*

### 3.2 Role-Based Access Control (RBAC) Matrix

The system enforces strict separation between **Guest**, **Customer**, **Manager**, and **Super Admin** roles using Laravel middleware (`customer.auth`, `admin.auth`, `admin.auth:super_admin`) and controller/view authorization checks:

| Module / Capability | Guest | Customer | Manager (`manager`) | Super Admin (`super_admin`) |
|---|:---:|:---:|:---:|:---:|
| Browse Homepage, Menu, About, Gallery, Blog, Locations | ✅ | ✅ | ✅ | ✅ |
| Add/Update/Remove Cart Items (`/cart`, `/cart/handle`) | ✅ | ✅ | ✅ | ✅ |
| Submit Reviews, Reservations, Catering, Contact | ✅ | ✅ | ✅ | ✅ |
| Track Order by Order Number (`/track-order`) | ✅ | ✅ | ✅ | ✅ |
| Checkout & Place Orders (`/order`) | ❌ | ✅ | — | — |
| Customer Profile, Order History & Password (`/profile`) | ❌ | ✅ | — | — |
| **Manager Operations Dashboard** (Pending/Kitchen/Delivery counts, Quick Actions) | ❌ | ❌ | ✅ | — |
| **Executive Dashboard** (Today's/Monthly/All-time Revenue, 7-Day Chart, Best Sellers) | ❌ | ❌ | ❌ | ✅ |
| Manage Orders (`/admin/orders` — view, filter, search, update status, print receipt) | ❌ | ❌ | ✅ | ✅ |
| Delete Order Records (`/admin/orders/{id}`) | ❌ | ❌ | ❌ | ✅ |
| Manage Menu Items & Categories (CRUD, images, Available/Special toggles) | ❌ | ❌ | ✅ | ✅ |
| Manage Gallery, Blogs, Reviews, Messages, Reservations, Catering | ❌ | ❌ | ✅ | ✅ |
| View Customers List & Total Spending (`/admin/customers`) | ❌ | ❌ | ❌ | ✅ |
| Manage Restaurant Branches (`/admin/branches`) | ❌ | ❌ | ❌ | ✅ |
| Edit Website Business Details & Settings (`/admin/settings` — phone, delivery, social) | ❌ | ❌ | ❌ | ✅ |
| Change Own Admin Password (`/admin/settings`) | ❌ | ❌ | ✅ | ✅ |
| Add / Delete Staff Accounts (`/admin/settings`) | ❌ | ❌ | ❌ | ✅ |

---

## 4. Complete Website Functionalities

### 4.1 Customer-Facing Website
1. **Homepage (`/` — `HomeController@index`):**
   - Announcement top bar (phone, opening hours, promo text from `settings`).
   - Animated hero section with rotating signature plate and marquee strip.
   - Restaurant story, category cards (`categories`), and up to 6 **Chef's Special** dishes (`is_signature = 1`).
   - Animated statistics counters (years, total dishes, active branches, happy guests).
   - Catering call-to-action parallax banner.
   - Approved guest reviews (`is_approved = 1`) and a **Leave a Review** form (`POST /reviews`, saved as pending until approved by staff).
   - Latest 3 blog articles (`blogs`).
2. **Menu (`/menu` — `MenuController@index`):**
   - Displays all dishes grouped by category (`sort_order`).
   - Interactive category filter buttons and live JavaScript search (`#menuSearch`).
   - Shows spice level flame icons (`Mild`, `Medium`, `Spicy`), `Chef's Special` badge, `Sold out today` badge (when `is_available = 0`), and AJAX **Add** button.
3. **Shopping Cart (`/cart`, `POST /cart/handle` — `CartController`):**
   - Server-side session cart (`session('cart')` stored in MySQL `sessions` table) so prices cannot be manipulated by the client.
   - AJAX Add-to-Cart with flying-dish animation, toast notification, and live header cart badge (`#cartCount`).
   - Quantity stepper controls (`-` / `+`), remove item, clear cart, and a live **Free Delivery Progress Bar** (`FREE_DELIVERY_MIN`).
4. **Checkout (`/order` — `OrderController@create`, `OrderController@store`):**
   - Protected by `customer.auth` middleware; pre-fills saved customer name, phone, email, address, landmark, and GPS coordinates.
   - Browser GPS Geolocation button (`Use GPS`) attaches `latitude` and `longitude`.
   - Payment methods: **Cash on Delivery (`cod`)**, **JazzCash (`jazzcash`)**, and **EasyPaisa (`easypaisa`)** (simulated wallet validation).
   - Executes inside `DB::transaction()` to atomically create the `orders` record (with generated `ZK-YYMMDD-XXXXXX` order number), `order_items` rows, and update the customer's saved delivery location.
5. **Live Order Tracking (`/track-order` — `OrderController@track`):**
   - Search any order by order number (`ZK-...`).
   - Displays a 5-stage progress tracker (`Pending` → `Confirmed` → `Preparing` → `Out for Delivery` → `Delivered`) or cancellation notice, itemized receipt, delivery address, and payment status.
6. **Customer Account (`/login`, `/register`, `/logout`, `/profile` — `CustomerAuthController`):**
   - Registration with validation (`min:8` password, unique email) and automatic login.
   - Profile dashboard showing total orders, total spent (excluding cancelled orders), order history with **Track** links, **My Details** update form, and **Change Password** form.
7. **Reservations, Catering & Contact (`InquiryController`):**
   - **Table Reservation (`/reservation`):** Validates guests (`1–50`), future date, and time (`12:00–23:00`).
   - **Catering Enquiry (`/catering`):** Event types (`Wedding`, `Corporate Event`, `Birthday Party`, `Family Gathering`, `Private Party`, `Other`), `10–5000` guests, date, venue, and requirements.
   - **Contact Form (`/contact`):** Stores customer inquiries into `contact_messages`.
8. **Gallery, Blog, Locations & Credits (`HomeController`):**
   - **Gallery (`/gallery`):** Filterable photo grid (`food`, `bbq`, `interior`, `events`, `catering`) with full-screen keyboard-accessible lightbox.
   - **Blog (`/blogs`, `/blog/{slug}`):** Published kitchen stories list and article reader with related posts.
   - **Locations (`/locations`):** Active branches with embedded Google Maps iframes, directions link, phone, and hours.
   - **Photo Credits (`/credits`):** Attribution list for sample Wikimedia Commons images.

### 4.2 Admin & Manager Panel (`/admin`)
1. **Authentication (`/admin/login`, `/admin/logout` — `AdminAuthController`):**
   - Authenticates against `admins` table, records `last_login`, locks after 5 failed attempts for 5 minutes (plus `throttle:login` rate limit).
2. **Role-Specific Dashboard (`/admin/dashboard` — `DashboardController`):**
   - **Super Admin View:** Today's Revenue, Active Orders, Monthly Revenue, Average Order, Customers (+weekly signups), 7-Day Revenue Bar Chart, Orders by Status breakdown, Best Selling Dishes, Recent Orders (with totals), and Upcoming Reservations.
   - **Manager View:** Operations-only KPIs (`Pending Confirmation`, `In Kitchen`, `Out for Delivery`, `Confirmed Guests Today`), Live Order Queue, Manager Quick Actions, Recent Orders (without financial totals), and Upcoming Reservations.
3. **Order Management (`/admin/orders`, `/admin/orders/{id}` — `OrderAdminController`):**
   - Status filter tabs with counts, search by order number/name/phone, one-click status dropdown, full order detail view with Google Maps pin, one-click WhatsApp customer message link, printable receipt (`window.print()`), and Super Admin delete option.
4. **Menu & Category Management (`/admin/menu`, `/admin/categories` — `MenuAdminController`):**
   - Add/edit/delete dishes, upload photos (JPG/PNG/WEBP up to 4 MB) or download from image URL, set spice level, toggle **Available** (`is_available`) and **Special** (`is_signature`) switches, and manage category sort order.
5. **Content & Operations Management (`ContentAdminController`, `OperationsAdminController`):**
   - **Gallery, Blogs, Reviews, Messages, Reservations, Catering:** Full CRUD, approval/moderation workflows, unread badges in sidebar, and table search.
   - **Super Admin-only Modules:** **Branches** (`/admin/branches`), **Customers** (`/admin/customers`), **Website Details** & **Staff Accounts** (`/admin/settings`).

---

## 5. System Architecture (Laravel MVC)

- **Entry Point & Routing:** `public/index.php` → `bootstrap/app.php` → `routes/web.php` (79 registered routes, including legacy `.php` redirects for backwards compatibility).
- **Middleware (`app/Http/Middleware/`):**
  - `SecurityHeaders` (global `web`)
  - `SanitizeInput` (global `web`)
  - `CustomerAuth` (`customer.auth` alias)
  - `AdminAuth` (`admin.auth` alias, supports `:super_admin` parameter)
- **Controllers:**
  - Public/Customer (`app/Http/Controllers/`): `HomeController`, `MenuController`, `CartController`, `OrderController`, `CustomerAuthController`, `InquiryController`.
  - Admin (`app/Http/Controllers/Admin/`): `AdminAuthController`, `DashboardController`, `OrderAdminController`, `MenuAdminController`, `ContentAdminController`, `OperationsAdminController`.
- **Models (`app/Models/`):** `User`, `Admin`, `Category`, `MenuItem`, `Order`, `OrderItem`, `Reservation`, `CateringInquiry`, `Branch`, `ContactMessage`, `Review`, `GalleryItem`, `Blog`, `Setting`.
- **Shared Helpers (`app/Support/helpers.php`):** Cached `setting()`, `cart_items()`, `cart_count()`, `cart_summary()`, `img_url()`, `price()`, `time_ago()`, `spice_icons()`, `status_badge()`, `save_image_input()`, `delete_upload()`, and inline SVG `icon()`.

---

## 6. Database Design (`zaayka_db`)

The application uses **XAMPP MySQL/MariaDB** (`zaayka_db`) with 14 application tables plus Laravel's `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`, and `migrations` tables:

| Table | Current Records | Purpose |
|---|---:|---|
| `categories` | 9 | Menu categories (`BBQ`, `Chicken`, `Mutton`, `Handi`, `Karahi`, `Rice & Biryani`, `Appetizers`, `Drinks`, `Desserts`) |
| `menu_items` | 21 | Dishes with `category_id` FK, price, image, `spice_level`, `is_available`, `is_signature` |
| `orders` | 8 | Customer orders (`order_number`, `user_id` FK, delivery/GPS, payment, totals, `status`) |
| `order_items` | 10 | Line items linked to `orders` (`CASCADE`) and `menu_items` (`SET NULL`) |
| `users` | 4 | Registered customer accounts |
| `admins` | 3 | Staff accounts (`super_admin` and `manager`) |
| `reservations` | 3 | Table booking requests |
| `catering_inquiries` | 0 | Event catering enquiries |
| `branches` | 3 | Active restaurant branches |
| `contact_messages` | 1 | Customer contact messages with `is_read` flag |
| `reviews` | 3 | Customer reviews with `is_approved` moderation flag |
| `gallery` | 10 | Categorized gallery photos |
| `blogs` | 3 | Kitchen stories with unique `slug` and `published_at` |
| `settings` | 10 | Site-wide configuration key-value pairs |

- **SQL Backups:** [`database/zaayka_db.sql`](database/zaayka_db.sql) (clean schema + sample data) and [`database/zaayka_backup.sql`](database/zaayka_backup.sql) (full live backup).
- **MongoDB Architecture Reference:** Documented separately in [`DATABASE_MONGODB.md`](DATABASE_MONGODB.md) with collection schemas, embedded `orders.items` design, `mongosh` indexes, and aggregation pipelines.

---

## 7. Security & Performance Protocols

1. **SQL Injection Prevention:** All queries use Eloquent ORM or parameterized PDO bindings.
2. **XSS & CSRF Protection:** Blade `{{ ... }}` auto-escapes output; all `POST` forms/AJAX requests validate `@csrf` tokens.
3. **Input Sanitization (`SanitizeInput`):** Trims strings and strips null bytes/control characters on non-password fields.
4. **Security Response Headers (`SecurityHeaders`):** `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-XSS-Protection: 1; mode=block`, `Permissions-Policy`.
5. **Rate Limiting (`AppServiceProvider`):**
   - `throttle:login`: 5 requests/min (by email/username + IP) on `/login`, `/register`, `/admin/login`.
   - `throttle:forms`: 10 requests/min (by IP) on `/reviews`, `/reservation`, `/catering`, `/contact`, `/order`.
   - `throttle:cart`: 60 requests/min (by IP) on `/cart/handle`.
6. **Performance & Slow-Network Optimization:**
   - Settings cached in Laravel cache (`zaayka.settings`, 1-hour TTL, auto-invalidated on save).
   - Database indexes added via migration `2026_12_17_000002_add_performance_indexes.php`.
   - Compiled route & view caches (`php artisan route:cache`, `php artisan view:cache`).
   - Apache Gzip compression (`mod_deflate`) and static asset caching (`mod_expires`) in `public/.htaccess`.
   - Non-blocking Google Fonts (`media="print" onload="this.media='all'"`), `loading="lazy"` + `decoding="async"` images, fast preloader dismissal (150ms DOMContentLoaded / 900ms fallback), and 12s `AbortController` timeout on AJAX cart requests.

---

## 8. Testing & Verification

Automated feature tests in [`tests/Feature/ZaaykaRoutesTest.php`](tests/Feature/ZaaykaRoutesTest.php) verify the live application against `zaayka_db`:

- **Latest Test Run:** `php artisan test tests/Feature/ZaaykaRoutesTest.php`
- **Result:** **5 tests passed, 94 assertions passed** (`1,679 ms`)
  - `test_public_pages_return_200`: Verifies all 14 public pages return HTTP 200.
  - `test_cart_operations_work_via_ajax_and_post`: Verifies AJAX add-to-cart, update, remove, and clear.
  - `test_customer_register_login_and_profile`: Verifies customer registration, profile view, logout, and login.
  - `test_admin_login_and_authenticated_pages_return_200`: Verifies Super Admin login, all 13 `/admin/*` pages, and live `Available` / `Special` dish toggle updates.
  - `test_security_headers_and_rate_limiting`: Verifies security headers, `429` rate limiting on login, `customer@zaayka.pk` login, and `manager` role restrictions (Operations Dashboard visible, revenue charts & Website Details hidden, `/admin/customers` & `/admin/branches` blocked).

---

## 9. Related Documentation

- **Setup & Quick Start:** [`README.md`](README.md)
- **Step-by-Step User Manual:** [`USER_MANUAL.md`](USER_MANUAL.md)
- **MongoDB Database Specification:** [`DATABASE_MONGODB.md`](DATABASE_MONGODB.md)
