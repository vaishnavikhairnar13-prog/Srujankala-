# Handcrafts Shop Management System

A full-stack PHP + MySQL web application for managing and purchasing handmade products online.  
The system includes:

- **User Module** (browse products, cart, checkout, order tracking, invoice)
- **Admin Module** (manage products, users, orders, bills)
- **PDF Invoice Generation** using FPDF (Composer package)

---

## 1) Project Overview

Handcrafts Shop is an e-commerce-style platform where users can:

- Register/login
- Browse handcrafted products
- Add products to cart
- Place orders
- Track order status
- Print/download invoice PDF

Admins can:

- Add/delete products with image upload
- View users
- Manage order statuses
- View generated bills
- Monitor key dashboard stats

---

## 2) Tech Stack

- **Backend:** PHP (Core PHP, procedural + prepared statements)
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5 + Bootswatch Lux theme + Bootstrap Icons
- **Server:** WAMP/XAMPP (Apache + PHP + MySQL)
- **PDF Engine:** `setasign/fpdf` (installed via Composer)
- **Version Control:** Git + GitHub

---

## 3) Key Features

### User Features
- User registration and login
- Product catalog with search
- Add-to-cart and quantity update
- Checkout process with stock validation
- Order history and status tracking
- Cancel order (when status is Pending/Processing)
- Invoice page with:
  - Print option
  - PDF download option

### Admin Features
- Dashboard with:
  - total users
  - total products
  - total orders
  - total revenue
- Product management:
  - add product
  - image upload
  - delete product
- View all users
- Manage order statuses:
  - Pending
  - Processing
  - Shipped
  - Delivered
  - Cancelled
- View all generated bills

### Security/Best Practices Implemented
- Password hashing (`password_hash`, `password_verify`)
- Prepared statements for DB queries
- CSRF protection on sensitive forms
- Session-based authentication
- Role-based access (admin/user)
- File upload validation (type + size)

---

## 4) Folder Structure

```text
handcrafts-shop/
│
├── admin/
│   ├── navbar.php
│   ├── dashboard.php
│   ├── handcrafts.php
│   ├── users.php
│   ├── orders.php
│   └── bills.php
│
├── user/
│   ├── navbar.php
│   ├── dashboard.php
│   ├── cart.php
│   ├── checkout.php
│   ├── bill.php
│   ├── track_orders.php
│   └── download_invoice.php
│
├── config/
│   ├── database.php
│   └── csrf.php
│
├── partials/
│   ├── header.php
│   └── footer.php
│
├── uploads/              # product images
├── lib/
│   └── vendor/           # composer dependencies (fpdf)
│
├── index.php
├── login.php
├── register.php
├── logout.php
└── README.md
```

---

## 5) Database Design

### Tables Used

#### 1. `users`
- `id` (PK)
- `name`
- `email` (unique)
- `password`
- `role` (`admin` or `user`)
- `created_at`

#### 2. `handcrafts`
- `id` (PK)
- `name`
- `description`
- `price`
- `stock`
- `image_path`
- `created_at`

#### 3. `orders`
- `id` (PK)
- `user_id` (FK -> users.id)
- `total_amount`
- `status`
- `created_at`

#### 4. `order_items`
- `id` (PK)
- `order_id` (FK -> orders.id)
- `handcraft_id` (FK -> handcrafts.id)
- `quantity`
- `price`

#### 5. `bills`
- `id` (PK)
- `order_id` (FK -> orders.id)
- `bill_no` (unique)
- `generated_at`

---

## 6) Setup Instructions (Local Environment)

## Prerequisites
- PHP 8.x recommended
- MySQL/MariaDB
- Apache server (WAMP/XAMPP)
- Composer
- Git (optional but recommended)

## Step-by-step

1. **Clone/Copy Project**
   - Place project in web root:
   - `D:\Softwares\wamp64\www\handcrafts-shop`

2. **Create Database**
   - Open phpMyAdmin
   - Create DB: `handcrafts_shop`
   - Import SQL file (if provided) OR create schema manually

3. **Configure DB Connection**
   - Update `config/database.php`:
   - host, username, password, db name

4. **Install Dependencies**
   - If not already installed:
   ```bash
   composer require setasign/fpdf
   ```
   - If vendor was moved to `lib/vendor`, ensure include path is:
   ```php
   require_once __DIR__ . '/../lib/vendor/autoload.php';
   ```

5. **Run Project**
   - Open browser:
   - `http://localhost/handcrafts-shop/`

---

## 7) Default Credentials

### Admin
- **Email:** `admin@handcraft.com`
- **Password:** `admin123`

> If this does not work, check users table for admin entry and password hash.

---

## 8) Main Application Flow

### User Flow
1. Register/Login
2. Browse products (`user/dashboard.php`)
3. Add items to cart
4. Checkout:
   - stock validation
   - create `orders`
   - create `order_items`
   - reduce product stock
   - generate `bills` row
5. View invoice (`user/bill.php`)
6. Download PDF (`user/download_invoice.php`)
7. Track/cancel order (`user/track_orders.php`)

### Admin Flow
1. Login as admin
2. Dashboard stats
3. Manage products (`admin/handcrafts.php`)
4. Manage orders/statuses (`admin/orders.php`)
5. View bills (`admin/bills.php`)
6. View users (`admin/users.php`)

---

## 9) Invoice Generation (FPDF)

Invoice PDF is generated in:

- `user/download_invoice.php`

It fetches:
- Order + Bill + User details
- Ordered items

Then creates structured PDF and downloads file:
- `Invoice_<bill_no>.pdf`

---

## 10) UI/UX Notes

- Theme: **Bootswatch Lux**
- Responsive grid-based product cards
- Hero section on shop page
- Modern navbars for user/admin
- Print-friendly invoice page

---

## 11) Validation Rules

- Email uniqueness on registration
- Required form fields
- Positive numeric quantity/stock checks
- File upload:
  - max 2MB
  - JPG/PNG/WEBP MIME allowed

---

## 12) Security Considerations

Implemented:
- CSRF token verification for sensitive POST forms
- Role checks in `admin/*` and `user/*` pages
- Prepared SQL statements in critical places
- Password hashing

Recommended future improvements:
- Server-side input sanitization helper layer
- Rate-limiting login attempts
- Strong password policy
- Audit logging for admin actions

---

## 13) Common Issues & Fixes

### 1) `FPDF class not found`
- Ensure autoload path is correct:
  ```php
  require_once __DIR__ . '/../lib/vendor/autoload.php';
  ```

### 2) Invoice not downloading
- Verify `order_id` belongs to logged-in user
- Check browser popup/download settings

### 3) Images not showing
- Confirm `uploads/` exists
- Confirm DB `image_path` is valid
- Ensure Apache has read permission

### 4) Login fails for admin
- Verify admin row in `users` table
- Reset hash using `password_hash` script if needed

---

## 14) GitHub Push Instructions

```bash
cd D:\Softwares\wamp64\www\handcrafts-shop
git init
git branch -M main
git add .
git commit -m "Initial commit - Handcrafts Shop"
git remote add origin https://github.com/<username>/<repo>.git
git push -u origin main
```

Suggested `.gitignore`:

```gitignore
*.log
.env
.DS_Store
Thumbs.db
/lib/vendor/
```

---

## 15) Future Enhancements

- Product categories and filters
- Wishlist
- Online payment gateway integration
- Coupon/discount engine
- Sales reports and charts (admin)
- Order email notifications
- REST API version for mobile app

---

## 16) Author

Developed as an academic/portfolio e-commerce project using PHP, MySQL, Bootstrap, and FPDF.

---