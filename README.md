<div align="center">

# StoreFlow POS

**A clean, universal, multi-tenant Point of Sale & Inventory web application built with Laravel and Supabase PostgreSQL.**

Each registered account gets its own completely isolated store workspace — categories, products, stock alerts, POS checkout, receipts, and sales analytics.

**Live Demo:** [https://storeflow-pos.wasmer.app](https://storeflow-pos.wasmer.app)

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Supabase](https://img.shields.io/badge/Database-Supabase%20PostgreSQL-3ECF8E?style=flat-square&logo=supabase&logoColor=white)
![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%205-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Wasmer](https://img.shields.io/badge/Deploy-Wasmer%20Edge-4946DD?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square)

</div>

---

## Key Features

- **Multi-Tenant Account Isolation** — Public sign-up lets anyone create a store. Every category, product, sale, and receipt is strictly scoped to `user_id` at both query and validation layers.
- **Universal Catalog & Inventory** — No niche or fixed-schedule lock-in. Works for cafes, retail shops, bookstores, salons, or pop-up stores. Includes SKUs, active/inactive toggles, inline quick restock, and per-product low-stock alert thresholds.
- **Fast Point of Sale (POS)** — Live product search (name & SKU), category filter pills, persistent cart (scoped per user ID), percentage discounts, Cash / Card / QR & E-Wallet payments, quick cash buttons, and order notes.
- **Atomic Checkout Transactions** — Stock validation and deduction execute inside a database transaction with row locking (`lockForUpdate()`), preventing overselling and rolling back cleanly on errors.
- **Receipts & Sales History** — Filter past transactions by date range and payment method, view immutable line-item snapshots, and print clean thermal-style receipts branded with your store name and currency.
- **Reports & Analytics** — 7-day and custom date-range revenue charts (Chart.js), top-selling products, payment method breakdowns, and print-ready reports.
- **Multi-Currency Store Settings** — Customize your store name, display currency (`$`, `€`, `£`, `¥`, `Rp`), and account profile.
- **Supabase PostgreSQL Ready** — Includes PostgreSQL SSL defaults, Laravel migrations, and a standalone [`supabase/schema.sql`](supabase/schema.sql) script.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13, PHP 8.3+, Laravel Fortify |
| Database | Supabase PostgreSQL (SQLite supported for local dev & tests) |
| Frontend | Blade, Bootstrap 5, Bootstrap Icons, Chart.js |
| Testing | PHPUnit 12 (in-memory SQLite) |
| Deployment | Wasmer Edge (Docker-ready via `Dockerfile`) |

---

## Demo Accounts

You can register your own store or sign in with either pre-seeded demo store to see multi-tenant data isolation in action:

| Demo Store | Email | Password |
| --- | --- | --- |
| Morning Brew Coffee | `alice@storeflow.test` | `password` |
| Chapter & Page Books | `bob@storeflow.test` | `password` |

---
## Getting Started

### Prerequisites

- **PHP 8.3+** with `pdo_pgsql` (for Supabase) and `pdo_sqlite` (for local testing) enabled in `php.ini`
- **Composer** (platform pinned to PHP `8.3.0` in `composer.json` for broad hosting compatibility)
- **A free [Supabase](https://supabase.com/) project** (or SQLite for quick local testing)

### 1. Clone & Install

```bash
git clone [https://github.com/RyuuRc/storeflow-pos.git](https://github.com/RyuuRc/storeflow-pos.git)
cd storeflow-pos
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Connect Supabase PostgreSQL

1. Open your Supabase project and go to **Project Settings → Database**.
2. Copy the **Direct connection** or **Session pooler** credentials (port `5432`).
3. Update `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=db.YOUR_PROJECT_REF.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=YOUR_SUPABASE_DB_PASSWORD
DB_SSLMODE=require
```

> **Windows tip:** If `php -m` does not list `pdo_pgsql`, uncomment `extension=pdo_pgsql` and `extension=pgsql` in your `php.ini` file.

### 3. Create Tables & Seed Demo Stores

Run Laravel migrations (recommended):

```bash
php artisan migrate --force
```

*Alternatively*, paste [`supabase/schema.sql`](supabase/schema.sql) into the **Supabase SQL Editor**.

To seed two completely isolated demo stores (a coffee shop and a bookstore):

```bash
php artisan db:seed
```

| Demo Store | Email | Password |
| --- | --- | --- |
| Morning Brew Coffee | `alice@storeflow.test` | `password` |
| Chapter & Page Books | `bob@storeflow.test` | `password` |

### 4. Run Locally

```bash
php artisan serve
```

Visit `http://localhost:8000` — create your own account or sign in with either demo store to see data isolation in action.

---

## Running Tests

Tests run against an in-memory SQLite database (no Supabase credentials needed):

```bash
php artisan test
```

Test coverage includes:
- Public landing page & account registration
- Strict cross-account tenant isolation (`categories`, `products`, `sales`, `receipts`, `pos/checkout`)
- Category & product CRUD with reference protection
- Atomic POS checkout, discounts, payment validation, and stock rollback
- Custom low-stock threshold status calculation & currency formatting

---

## Project Structure

```text
app/
├── Actions/Fortify/        # Registration & profile actions
├── Http/Controllers/       # Tenant-scoped Dashboard, POS, Catalog, Sales, Reports, Settings
└── Models/                 # User, Category, Product, Sale, SaleItem
database/
├── migrations/             # PostgreSQL & SQLite compatible schema
└── seeders/                # Two isolated demo stores (coffee shop & bookstore)
resources/views/
├── auth/                   # Login & registration pages
├── categories/             # Category management
├── dashboard/              # Analytics & low-stock alerts
├── layouts/                # App shell, auth layout, printable layout
├── pos/                    # Point of Sale interface
├── products/               # Product & stock management
├── reports/                # Charts & print-ready reports
├── sales/                  # History, details & receipts
├── settings/               # Store name, currency & profile
└── welcome.blade.php       # Public landing page
supabase/
└── schema.sql              # Standalone SQL schema for Supabase SQL Editor
tests/
├── Feature/                # Tenant isolation, catalog/settings, POS checkout tests
└── Unit/                   # Stock status & currency formatting tests
```

---

## Security & Data Isolation

- Every business table (`categories`, `products`, `sales`) contains a `user_id` foreign key with `ON DELETE CASCADE`.
- All queries use Eloquent `ownedBy($user)` scopes.
- Every route-model-bound controller action explicitly verifies `$model->user_id === $request->user()->id` (`403 Forbidden` otherwise).
- Validation rules (`Rule::exists`, `Rule::unique`) are scoped to the authenticated user's `user_id`.
- `sale_items` stores immutable snapshots (`product_name`, `unit_price`, `subtotal`) so historical receipts remain accurate even if products are later edited.

---

## License

This project is open-sourced software licensed under the [MIT License](LICENSE).
