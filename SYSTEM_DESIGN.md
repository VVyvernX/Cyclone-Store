# Cyclone Store — Frontend System Design

> Stack: PHP + Bootstrap 5 + Vanilla JS (SPA) + MySQL · Host: XAMPP (local)
> Pattern: PHP partials + `fetch()`-based content swapping into `#app`

---

## 1. Project Overview

| Field | Value |
|---|---|
| Project | Cyclone Store |
| Type | Mobile-first e-commerce watch store |
| Market | India (general public) |
| Theme | Light (dark mode optional later) |
| Vibe | Affordable & trendy |
| Auth | User login / profile / orders |
| Payment | UPI / Razorpay UI |
| Stack | PHP, Bootstrap 5, Vanilla JS, MySQL |
| Runtime | XAMPP (Apache + PHP + MySQL) |

---

## 2. Folder Structure

> Place this inside `htdocs/cyclone-store/` in XAMPP.

```
cyclone-store/
├── index.php                   # SPA shell — loads partials, has #app div
├── README.md
├── SYSTEM_DESIGN.md            # This file
├── .gitignore
│
├── api/                        # JSON API endpoints (no HTML output)
│   ├── router.php              # Page router — serves view HTML via fetch()
│   ├── products.php            # GET /api/products.php?cat=&search=&sort=
│   ├── auth.php                # POST login / register / logout
│   ├── cart.php                # GET|POST|DELETE cart via PHP sessions
│   └── orders.php              # POST place order, GET order history
│
├── pages/                      # PHP view partials (fetched into #app by JS)
│   ├── navbar.php              # Bootstrap navbar — logo, search, cart icon
│   ├── footer.php              # Footer links, Bootstrap JS scripts
│   ├── home.php                # Hero banner, featured/trending watches
│   ├── listing.php             # Product grid + filter sidebar
│   ├── product.php             # Single product detail — images, specs, CTA
│   ├── cart.php                # Session cart table, totals, checkout CTA
│   ├── checkout.php            # Address form + payment UI (UPI/card/COD)
│   └── auth.php                # Login / Register Bootstrap form tabs
│
├── database/
│   ├── connection.php          # PDO connection (require in API files)
│   ├── schema.sql              # CREATE TABLE statements
│   └── seed.sql                # Sample watch products
│
├── assets/
│   ├── css/
│   │   ├── style.css           # Brand tokens, Bootstrap overrides
│   │   └── utility.css         # Custom helpers (card-hover, btn-gradient)
│   └── js/
│       ├── app.js              # SPA router + fetch() content loader
│       └── validation.js       # Form validation helpers
│
└── temp/                       # Scratch / temporary files (gitignored)
```

---

## 3. Architecture Layers

```
┌─────────────────────────────────────────┐
│         Browser (Android / Chrome)      │
│  index.php  →  Bootstrap 5  →  #app div │
└──────────────────┬──────────────────────┘
                   │  JS fetch()
┌──────────────────▼──────────────────────┐
│          api/router.php                 │
│   ?page=home|listing|product|cart...    │
│   includes pages/{page}.php            │
└──────────────────┬──────────────────────┘
                   │  PHP require
┌──────────────────▼──────────────────────┐
│           pages/*.php  (views)          │
│   HTML rendered with Bootstrap classes  │
│   may call API endpoints via fetch()    │
└──────────────────┬──────────────────────┘
                   │  PDO queries
┌──────────────────▼──────────────────────┐
│          MySQL (XAMPP)                  │
│  products · users · orders · categories │
└─────────────────────────────────────────┘
```

---

## 4. SPA Navigation Flow

```
User clicks nav link (data-page="listing")
        ↓
app.js intercepts click → preventDefault()
        ↓
SPA.loadPage('listing')
        ↓
fetch('api/router.php?page=listing')
        ↓
router.php includes pages/listing.php
        ↓
PHP queries MySQL → echoes Bootstrap HTML
        ↓
JS: document.getElementById('app').innerHTML = html
        ↓
history.pushState({ page }, '', '#listing')
        ↓
SPA.updateActiveNav('listing')
        ↓
SPA.handlePageScripts('listing')  ← re-init Bootstrap components
```

---

## 5. File Responsibilities

### index.php — SPA Shell

- Includes `pages/navbar.php`
- Has `<main id="app">` — all dynamic content loads here
- Loads Bootstrap 5 CDN (CSS in `<head>`, JS in `<footer>`)
- Loads `assets/css/style.css` and `assets/css/utility.css`
- Loads `assets/js/app.js` and `assets/js/validation.js` with `defer`

### api/router.php — Page Router

- Reads `$_GET['page']`
- Validates against `$allowed` whitelist
- `include`s the matching `pages/{page}.php`
- Returns HTML fragment (no full HTML shell)

### api/products.php — Products API

- Accepts: `?cat=`, `?search=`, `?sort=price_asc|price_desc|newest`, `?id=`
- Returns: JSON array of product objects
- Queries: `products` JOIN `categories`

### api/auth.php — Auth API

- `POST action=login` → verify password_hash, set `$_SESSION['user']`
- `POST action=register` → validate, insert user, set session
- `POST action=logout` → destroy session
- Returns: `{ success: bool, message: string }`

### api/cart.php — Cart API (session-based)

- `GET` → return current cart from `$_SESSION['cart']`
- `POST action=add` → add item to session cart
- `POST action=remove` → remove item by product_id
- `POST action=clear` → empty cart
- Returns: `{ cart: [...], total: float, count: int }`

### api/orders.php — Orders API

- `POST action=place` → write order + order_items to MySQL, clear cart
- `GET action=history` → return user's past orders (requires session)
- Returns: JSON order object or array

### database/connection.php — PDO Setup

```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cyclone_store');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed']);
    exit;
}
```

---

## 6. MySQL Tables

### products

| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR(150) | Watch name |
| brand | VARCHAR(80) | |
| price | DECIMAL(10,2) | INR |
| original_price | DECIMAL(10,2) | For strike-through discount |
| description | TEXT | |
| image | VARCHAR(255) | Path in assets/images/ |
| stock | INT | |
| category_id | INT FK | → categories.id |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

### categories

| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR(80) | Analog, Digital, Smart, Sport |
| slug | VARCHAR(80) | UNIQUE, used in URL/filter |

### users

| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR(100) | |
| email | VARCHAR(150) | UNIQUE |
| password_hash | VARCHAR(255) | password_hash() |
| phone | VARCHAR(15) | Optional |
| created_at | TIMESTAMP | |

### orders

| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| user_id | INT FK | → users.id |
| total | DECIMAL(10,2) | |
| status | ENUM | pending, confirmed, shipped, delivered |
| payment_method | VARCHAR(50) | UPI, card, COD |
| address | TEXT | JSON blob or plain text |
| created_at | TIMESTAMP | |

### order_items

| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| order_id | INT FK | → orders.id |
| product_id | INT FK | → products.id |
| qty | INT | |
| price | DECIMAL(10,2) | Price at time of purchase |

---

## 7. Pages & Components

### Pages (loaded via SPA router)

| Page file | Route `#` | Purpose |
|---|---|---|
| `pages/home.php` | `#home` | Hero, featured watches, categories strip |
| `pages/listing.php` | `#listing` | Product grid + filter/sort panel |
| `pages/product.php` | `#product&id=X` | Detail view — images, specs, Add to Cart |
| `pages/cart.php` | `#cart` | Cart table, item qty, total, checkout CTA |
| `pages/checkout.php` | `#checkout` | Address + UPI/Razorpay/COD payment form |
| `pages/auth.php` | `#auth` | Login tab + Register tab |

### Shared Partials (always in DOM via index.php)

| File | Contents |
|---|---|
| `pages/navbar.php` | Logo, search bar, cart icon badge, login/profile link |
| `pages/footer.php` | Category links, policy links, copyright + Bootstrap JS CDN |

### Key UI Components (Bootstrap + custom CSS)

| Component | Bootstrap base | Custom class |
|---|---|---|
| Product card | `.card` | `.product-card`, `.card-hover` |
| Search bar | `.input-group` | inline in navbar |
| Filter sidebar | `.list-group` | `.filter-panel` |
| Cart badge | `.badge` on nav icon | updates via JS |
| Toast alerts | Bootstrap Toast | triggered by `utils.js` |
| Auth modal / page | `.nav-tabs` + `.tab-pane` | |
| Payment UI | `.form-check`, `.btn` | `.payment-option` |

---

## 8. JS Modules

### assets/js/app.js — SPA Core

Responsibilities:
- `SPA.init()` — set up event listeners, load initial page from hash
- `SPA.loadPage(page, updateHistory)` — fetch view, inject into `#app`
- `SPA.updateActiveNav(page)` — toggle `.active` on navbar links
- `SPA.handlePageScripts(page)` — re-init page-specific JS after inject
- Cart badge update after every cart API call
- `popstate` listener for browser back/forward

### assets/js/validation.js — Forms

Responsibilities:
- `initLoginForm()` — email + password validation
- `initRegisterForm()` — name, email, password, confirm-password
- `initCheckoutForm()` — address fields, phone
- Generic `showError(field, msg)` and `clearErrors()` helpers

---

## 9. CSS Strategy

### assets/css/style.css — Brand tokens + overrides

```css
:root {
  /* Cyclone Store brand palette */
  --cs-primary:     #0A1628;   /* deep navy — primary text & navbar */
  --cs-accent:      #FF6B35;   /* burnt orange — CTA, badges, highlights */
  --cs-accent-soft: #FFF0EA;   /* accent tint — hover backgrounds */
  --cs-surface:     #F8F9FA;   /* page background */
  --cs-card:        #FFFFFF;   /* card background */
  --cs-border:      #E9ECEF;   /* dividers */
  --cs-muted:       #6C757D;   /* secondary text */

  /* Typography */
  --font-heading: 'Poppins', sans-serif;
  --font-body:    'Inter', sans-serif;

  /* Radius */
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 16px;
}
```

Bootstrap overrides: set `--bs-primary` to `--cs-primary`, `--bs-link-color` to `--cs-accent`.

### assets/css/utility.css — Helpers

Includes: `.card-hover`, `.btn-gradient`, `.product-card`, `.price-strike`, `.badge-cart`, `.section-gap`, `.filter-panel`.

---

## 10. Setup Checklist

### Phase 1 — Scaffold (create these files first)

- [ ] `cyclone-store/` folder in `htdocs/`
- [ ] `index.php` — SPA shell from template
- [ ] `pages/navbar.php` — Bootstrap navbar with `data-page` links
- [ ] `pages/footer.php` — footer + Bootstrap JS CDN
- [ ] `api/router.php` — page router
- [ ] `assets/js/app.js` — SPA core
- [ ] `assets/css/style.css` — brand tokens
- [ ] `assets/css/utility.css` — helpers
- [ ] `database/connection.php` — PDO setup
- [ ] `database/schema.sql` — all CREATE TABLE statements
- [ ] `.gitignore` — exclude `temp/`, `database/connection.php`

### Phase 2 — Pages

- [ ] `pages/home.php` — hero + product rows
- [ ] `pages/listing.php` — grid + filter panel
- [ ] `pages/product.php` — detail view
- [ ] `pages/cart.php` — session cart
- [ ] `pages/checkout.php` — payment form
- [ ] `pages/auth.php` — login + register tabs

### Phase 3 — API Endpoints

- [ ] `api/products.php` — product listing + single product
- [ ] `api/auth.php` — login, register, logout
- [ ] `api/cart.php` — cart CRUD via sessions
- [ ] `api/orders.php` — place order + history

### Phase 4 — Polish

- [ ] Cart badge live update in navbar
- [ ] Toast notifications (add to cart, login success, errors)
- [ ] Search bar live filter via `api/products.php?search=`
- [ ] Mobile navbar offcanvas or collapse
- [ ] Form validation via `validation.js`
- [ ] Loading spinner in `#app` during fetch
- [ ] 404 fallback in `router.php`

---

## 11. XAMPP Quick Start

```bash
# 1. Start XAMPP — Apache + MySQL
# 2. Open phpMyAdmin: http://localhost/phpmyadmin
# 3. Create database:
CREATE DATABASE cyclone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
# 4. Import schema:  database/schema.sql
# 5. Import seed:    database/seed.sql
# 6. Visit:          http://localhost/cyclone-store/
```

---

## 12. Git Setup

```gitignore
# .gitignore
temp/
database/connection.php
*.log
.DS_Store
Thumbs.db
```

```bash
git init
git add .
git commit -m "init: cyclone store project scaffold"
```

---

*Generated for Cyclone Store — vi.ck / VVyvernX project. Stack: PHP + Bootstrap 5 + Vanilla JS + MySQL on XAMPP.*
