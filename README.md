# AURA LUXE — Premium E-Commerce Platform

A modern, high-end e-commerce website built with **Static HTML5, Modern Vanilla JavaScript, PHP 8 REST API**, and a **MySQL / MariaDB database designed for XAMPP**.

Features a **light and premium UI design system** with bespoke typography, smooth micro-interactions, responsive sliding bag drawer, checkout system, order invoice generator, and live **Open Image Library API** integration.

---

## 🌟 Key Features

- **Light & Premium Aesthetic**: Warm ivory (`#fbfaf8`), crisp white cards, obsidian typography, and champagne gold (`#c5a880`) accents.
- **Open Image Library API**: Integrates dynamic high-resolution imagery via Unsplash Open CDN and DummyJSON Open Library, featuring an interactive search modal to find and swap product visuals on the fly.
- **XAMPP MySQL Database Ready**: Complete schema with auto-increment keys, foreign key constraints, timestamps, and realistic sample data.
- **1-Click Database Installer (`api/setup_db.php`)**: Run a single click in your browser to automatically create the `ecommerce_store` database, create all tables, and seed curated products!
- **Interactive Shopping Bag Drawer**: Sliding drawer with real-time subtotal, free shipping progress meter ($150 target), quantity steppers, and LocalStorage persistence.
- **Promotional Coupon Engine**: Server-side and client-side coupon verification (`WELCOME10` for 10% off, `LUXURY20` for 20% off).
- **Checkout & Invoice Generator**: Multi-step checkout with address validation, credit card form, order confirmation, and printable receipt.
- **Admin Concierge (`admin.html`)**: View live registered orders and add new catalog products with integrated Open Image API photo search.
- **Zero-Friction Fallback**: If XAMPP is booting or offline, the frontend seamlessly runs with an in-memory fallback catalog so you can test all UI interactions immediately.

---

## 📁 Project Structure

```
c:\excel\website\
├── index.html                 # Main storefront (Hero, collections, search, bag drawer, modals)
├── product-detail.html        # Individual product view with reviews and specifications
├── checkout.html              # Luxury checkout with shipping, card payment, coupon validation
├── order-success.html         # Order confirmation & printable luxury invoice
├── admin.html                 # Admin portal to add products with Open Image API & view DB orders
├── README.md                  # Complete documentation and setup instructions
├── css/
│   └── style.css              # Custom light & premium CSS design system
├── js/
│   ├── app.js                 # Storefront catalog, filters, debounced search, shopping bag
│   ├── checkout.js            # Checkout logic, coupon application, order submission
│   └── image-api.js           # Open Image Library API connector (Unsplash / DummyJSON)
├── config/
│   └── db.php                 # PHP PDO database connection for standard XAMPP defaults
├── api/
│   ├── setup_db.php           # 1-Click database & tables & seed data installer
│   ├── status.php             # XAMPP MySQL and PHP connection health check
│   ├── products.php           # Products query (filter, search, sort) & POST new piece
│   ├── categories.php         # Categories endpoint with product counts
│   ├── checkout.php           # Order placement, stock deduction, and receipt generation
│   ├── orders.php             # Order retrieval and admin listing
│   ├── coupons.php            # Promo code validator (WELCOME10, LUXURY20, VIP30)
│   └── image_search.php       # Server-side open image search proxy
└── database/
    ├── schema.sql             # SQL schema for tables: categories, products, orders, order_items, coupons, reviews
    └── seed.sql               # Curated seed data with high-res Unsplash CDN imagery
```

---

## 🚀 How to Run with XAMPP

### Step 1: Start XAMPP Control Panel
1. Open the **XAMPP Control Panel** on your Windows PC.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.

### Step 2: Serve the Files
You have two easy ways to serve the website:

#### Option A: Built-in PHP Server (Fastest — 5 seconds)
Open PowerShell or Command Prompt in `C:\excel\website` and run:
```bash
C:\xampp\php\php.exe -S localhost:8000
```
Then visit: **`http://localhost:8000`** in your browser.

#### Option B: Via XAMPP `htdocs`
Copy or link the folder to `C:\xampp\htdocs\website`:
```cmd
xcopy /E /I C:\excel\website C:\xampp\htdocs\website
```
Then visit: **`http://localhost/website/`** in your browser.

---

## ⚡ 1-Click Database Setup

Once Apache and MySQL are running:
1. Open your browser to:
   **`http://localhost:8000/api/setup_db.php?format=html`**
   *(or `http://localhost/website/api/setup_db.php?format=html` if using htdocs)*
2. The script will automatically:
   - Create database: `ecommerce_store`
   - Create 6 tables: `categories`, `products`, `orders`, `order_items`, `coupons`, `reviews`
   - Insert luxury seed products with verified high-res open images.
3. You will see a green confirmation badge: **"✓ Database Initialized"**.
4. You can also click the **"Initialize DB"** button directly in the storefront header or inside `admin.html`!

### Manual Import via phpMyAdmin (Alternative)
If you prefer phpMyAdmin:
1. Open `http://localhost/phpmyadmin/`.
2. Click **Import** in the top navigation.
3. Choose file: `database/schema.sql` and click **Go**.
4. Choose file: `database/seed.sql` and click **Go**.

---

## 🏷️ Test Coupons

You can test these codes during checkout in `checkout.html` or the shopping bag:
- **`WELCOME10`**: 10% discount on orders of $50 or more.
- **`LUXURY20`**: 20% discount on orders of $200 or more.
- **`VIP30`**: 30% discount on orders of $500 or more.
- Orders over **$150.00** receive **Complimentary Worldwide Shipping** automatically!

---

## 🖼️ Open Image Library API Details

The website is wired to open image sources:
- **Unsplash Open CDN**: High-resolution curated photography formatted for ultra-fast load (`auto=format&fit=crop&w=900&q=80`).
- **Interactive Image API Explorer**: Click the **"Open Image API"** button in the header or product viewer to query photography by keyword (e.g. `watch`, `perfume`, `bag`, `jewelry`, `decor`, `cashmere`).
- **Admin Image Finder**: In `admin.html`, you can search any keyword and click an image thumbnail to populate the image URL for a new product with zero manual copying.
- **Backend Proxy (`api/image_search.php`)**: Provides structured JSON search responses with fallback support.
