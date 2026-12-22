# Zaayka Desi Kitchen — User Manual

**Version:** 1.0 (Laravel 13 Edition)  
**Application Type:** Restaurant Online Ordering, Table Reservation, Catering & Admin Management System  

---

## 1. Introduction to the Web Application

**Zaayka Desi Kitchen** is a full-featured restaurant web application designed for customers and restaurant staff.  
- **Customers** can browse the menu by category or keyword, check spice levels, add dishes to their shopping cart without page reloads, place delivery orders (with optional GPS location), track their order status in real time, reserve a table, submit catering enquiries, read kitchen blog stories, browse the photo gallery, view branch locations on Google Maps, and leave reviews.
- **Administrators & Managers** can monitor daily/monthly revenue and active orders from the dashboard, update order statuses, print receipts, manage menu items and categories, moderate customer reviews, respond to contact messages, and approve/reject table reservations.

---

## 2. System Requirements

- **Operating System:** Windows 10/11 (or macOS / Linux)
- **Local Server Stack:** XAMPP (Apache + MariaDB/MySQL)
- **PHP:** Version 8.3 or higher (verified on PHP 8.5.12)
- **Composer:** Version 2.x
- **Database:** MySQL / MariaDB (`zaayka_db` on `127.0.0.1:3306`)
- **Web Browser:** Google Chrome, Microsoft Edge, Mozilla Firefox, or Safari (with JavaScript enabled)

---

## 3. How to Access and Run the Web Application

1. Open the **XAMPP Control Panel** and click **Start** next to **MySQL**.
2. Ensure the database `zaayka_db` is imported (from `database/zaayka_backup.sql`).
3. Open a terminal in the project root (`c:\Users\Administrator\Desktop\zaayka`) and start the Laravel server:
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```
4. Open your browser and visit:
   - **Customer Website:** `http://127.0.0.1:8000`
   - **Admin Panel:** `http://127.0.0.1:8000/admin`

*(Alternatively, if hosted under XAMPP `htdocs`, Apache serves `public/` via the root `.htaccess` file.)*

---

## 4. Login Accounts and Credentials

All test accounts below are active and verified against `zaayka_db`:

| Account Type / Role | Username / Email | Password | Login URL | Access Level |
|---|---|---|---|---|
| **Super Admin** | `admin` | `password` | `http://127.0.0.1:8000/admin/login` | Full admin panel access, delete orders, manage staff accounts |
| **Manager (Staff)** | `manager` | `password123` | `http://127.0.0.1:8000/admin/login` | Manage orders, menu, bookings, content, and site settings (cannot delete orders or manage staff) |
| **Regular Customer** | `customer@zaayka.pk` | `password123` | `http://127.0.0.1:8000/login` | Place orders, view order history, edit profile, change password |

---

## 5. Step-by-Step Instructions for Using the System

### 5.1 Customer Ordering Flow
1. **Browse Menu:** Click **Menu** in the top navigation bar (or **Order Online** on the homepage).
2. **Filter & Search:** Click any category pill (`BBQ`, `Chicken`, `Mutton`, `Handi`, `Karahi`, `Rice & Biryani`, `Appetizers`, `Drinks`, `Desserts`) or type a dish name in the **Search dishes...** box.
3. **Add to Cart:** Click the **Add** button on any available dish. The dish animates into the cart icon in the header, and the cart counter badge updates immediately.
4. **Review Cart (`/cart`):** Click the cart icon in the header. Use the **`-` / `+`** stepper buttons to adjust quantities, **Remove** to delete an item, or **Clear cart** to empty the cart. The progress bar shows how much more is needed to unlock free delivery.
5. **Checkout (`/order`):** Click **Proceed to Checkout**. (If not logged in, you will be prompted to log in first.)
   - Enter or confirm your **Full Name**, **Phone**, **Email**, **Full Delivery Address**, and **Area / Nearest Landmark**.
   - Optionally click **Use GPS** to attach your browser's latitude/longitude coordinates.
   - Choose a payment method: **Cash on Delivery**, **JazzCash**, or **EasyPaisa** (simulated).
   - Click **Place Order**.
6. **Track Order (`/track-order`):** After placing an order, you are redirected to the live tracker showing your unique order number (e.g., `ZK-261222-A1B2C3`) and the 5-stage progress bar.

### 5.2 Table Reservations, Catering & Contact
- **Reserve a Table (`/reservation`):** Fill in Name, Phone, Email, Guests (1–50), Date, Time (`12:00`–`23:00`), and Special Requests, then click **Request Reservation**.
- **Catering Enquiry (`/catering`):** Scroll to the **Send a Catering Enquiry** form, select Event Type, Event Date, Estimated Guests (10–5000), Venue, and Requirements, then click **Send Enquiry**.
- **Contact Us (`/contact`):** Submit general feedback or questions via the **Send Us a Message** form.

---

## 6. Explanation of All Menus, Buttons, Forms, and Modules

### Public Navigation Bar
- **Home (`/`):** Hero banner, story, categories, Chef's Special dishes, stats, catering banner, customer reviews + review form, and latest blog posts.
- **Menu (`/menu`):** Full menu grouped by category with live search and category filter buttons.
- **About (`/about`):** Restaurant story, mission/vision/promise cards, food philosophy, and 4-step cooking process.
- **Catering (`/catering`):** Event service cards (Weddings, Corporate, Birthdays, Family Gatherings), process steps, and enquiry form.
- **Gallery (`/gallery`):** Filterable photo grid with full-screen lightbox viewer (supports arrow keys & Escape).
- **Locations (`/locations`):** Active branch cards with embedded Google Maps, phone link, opening hours, and Directions button.
- **Blog (`/blogs` & `/blog/{slug}`):** Kitchen stories list and full article reader.
- **Contact (`/contact`):** Branch contact details and message form.
- **Header Actions:** Account icon (`/profile` or `/login`), Cart icon with live count badge (`/cart`), and **Order Now** button.

---

## 7. Instructions for User Registration and Login

1. **Register (`/register`):**
   - Click the user icon in the top-right header, then click **Create an account**.
   - Enter **Full Name**, **Email**, **Phone**, **Password** (minimum 8 characters), and **Confirm Password**.
   - Click **Create Account** to register and log in automatically.
2. **Login (`/login`):**
   - Enter your **Email** and **Password** and click **Login**.
   - Note: Login is rate-limited to 5 attempts per minute to prevent brute-force attacks.
3. **My Account (`/profile`):**
   - View total orders, total spent, and order history with **Track** links.
   - Update **Full Name**, **Phone**, and **Default Address** under **My Details**.
   - Update your password under **Change Password**.

---

## 8. Instructions for Admin and Other User Roles

1. Open `http://127.0.0.1:8000/admin/login`.
2. Enter your **Username** and **Password** and click **Sign In** (click the eye icon to toggle password visibility).
3. **Role Differences:**
   - **Super Admin (`super_admin` — Owner):** Full access to all modules, including Today's/Monthly/All-time Revenue & 7-Day Sales Chart, Best Selling Dishes, **Customers** (`/admin/customers`), **Branches** (`/admin/branches`), **Website Details** (`/admin/settings`), **Staff Accounts**, and **deleting orders**.
   - **Manager (`manager` — Kitchen & Floor Operations):** Sees the **Operations Dashboard** (`Pending Confirmation`, `In Kitchen`, `Out for Delivery`, `Confirmed Guests Today`, `Live Order Queue`, and `Manager Quick Actions`). Can process orders, update menu availability, manage categories/gallery/blogs/reviews/messages/reservations/catering, and change their own password — but **cannot** view financial/revenue charts, customer spending, branches, website business settings, staff accounts, or delete orders.

---

## 9. Adding, Updating, Deleting, Searching, and Managing Records (Admin)

- **Orders (`/admin/orders`):**
  - Filter by status tabs (`All`, `Pending`, `Confirmed`, `Preparing`, `Out for Delivery`, `Delivered`, `Cancelled`).
  - Search by order number, customer name, or phone.
  - Change status directly from the table dropdown or open the eye icon (`/admin/orders/{id}`) to view GPS/Google Maps, message the customer on WhatsApp, print the receipt, or delete the order (Super Admin only).
- **Menu Items (`/admin/menu`):**
  - **Add:** Click **+ Add Dish**, fill in Name, Category, Price, Spice Level, Description, upload a photo (JPG/PNG/WEBP, max 4 MB) or paste an image URL, and click **Add Dish**.
  - **Quick Toggle:** Click the **Available** or **Special** switch in any row to toggle availability or homepage Chef's Special status.
  - **Edit / Delete:** Click the pencil icon to edit or the trash icon to delete.
  - **Filter / Search:** Use category tabs or the **Filter dishes...** search box.
- **Categories (`/admin/categories`):** Edit sort order or name inline and click the checkmark to save, or add a new category on the right panel.
- **Gallery (`/admin/gallery`), Blog Posts (`/admin/blogs`), Branches (`/admin/branches`):** Add, edit, or delete records using the forms and action buttons.
- **Reviews (`/admin/reviews`):** Approve pending customer reviews so they appear on the homepage, hide approved reviews, delete reviews, or add a review manually.
- **Reservations (`/admin/reservations`) & Catering (`/admin/catering`):** Switch tabs (`Upcoming`/`Past`/`All` or `New`/`Contacted`/`Closed`), search, approve/reject bookings, or delete entries.
- **Messages (`/admin/messages`):** Mark individual messages read/unread, click **Mark all read**, reply via email, or delete.
- **Settings (`/admin/settings`):** Update phone, WhatsApp, email, address, opening hours, delivery charge, free delivery threshold, social links, and announcement bar; change your admin password; or manage staff accounts (Super Admin).

---

## 10. Visual Walkthrough & Screenshots

> **Note for Submission:** Insert screenshots taken from `http://127.0.0.1:8000` into a `screenshots/` folder (or directly into your exported PDF/Word copy of this manual) at the markers below:

1. **Homepage (`/`):** Hero banner, category cards, and Chef's Special dishes with **Add** buttons.
2. **Menu Page (`/menu`):** Category filter bar, search input, and dish cards.
3. **Cart & Checkout (`/cart`, `/order`):** Order summary with free-delivery progress bar and GPS/payment options.
4. **Live Order Tracker (`/track-order`):** 5-step animated progress bar showing current order status.
5. **Admin Dashboard (`/admin/dashboard`):** KPI cards, 7-day revenue bar chart, and sidebar notification badges.
6. **Admin Menu Management (`/admin/menu`):** Available/Special toggle switches and Add/Edit Dish form.

---

## 11. Common Errors and Troubleshooting

| Issue / Error Message | Cause | Solution |
|---|---|---|
| `This site can't be reached` (`127.0.0.1:8000`) | The Laravel server is not running | Run `php artisan serve --host=127.0.0.1 --port=8000` in the project directory |
| `Database connection failed` / SQLSTATE error | MySQL is stopped in XAMPP or wrong port in `.env` | Start **MySQL** in XAMPP Control Panel and confirm `DB_PORT=3306` and `DB_DATABASE=zaayka_db` in `.env` |
| `419 Page Expired` on form submit | Session/CSRF token expired | Refresh the page and submit the form again |
| `429 Too Many Requests` | Rate limit reached on login (`5/min`) or forms (`10/min`) | Wait 60 seconds and try again |
| Dish shows **"Sold out today"** without Add button | `is_available` is turned OFF for that dish | Log into `/admin/menu` and turn the **Available** toggle ON |
| Uploaded image does not appear | File exceeds 4 MB or invalid format | Use JPG, PNG, or WEBP under 4 MB and ensure `public/assets/uploads/` is writable |
| Old CSS/JS changes not visible | Browser cache | Press `Ctrl + F5` (hard refresh) |
