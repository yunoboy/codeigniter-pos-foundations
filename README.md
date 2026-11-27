# CodeIgniter POS System – IT0049 Midterm Project

A complete Point-of-Sale (POS) system built with **CodeIgniter 4** and **MySQL**.
It brings together everything from Modules 1–4 (routing, MVC, database models, validated forms,
file upload and authentication) and adds the missing piece a real POS needs: **recording a sale**.

Developer: Yuan Evangelista

## Live Demo

[Open the hosted POS application](https://yuan-pos-foundations.freehosting.dev/public/)

Test login: **admin** / **password**

---

## Features

| Feature | What it does |
|---|---|
| **Login** | Only a logged-in staff member can open any management page. Passwords are checked with `password_verify()`. |
| **Dashboard** | Totals, today's sales, low-stock products and the latest sales. |
| **Products** | List, add, edit, delete. Upload a product image (JPG/PNG, max 2 MB), which is cropped to 400×400. A product that was already sold is **archived** instead of deleted, so the sales history stays complete. Archived products can be restored. |
| **Customers** | Full CRUD with validation (name required, valid email, phone digits only). A customer who has sales cannot be deleted. |
| **Staff (users)** | Full CRUD. Unique username, password of 8+ characters typed twice, **hashed password**, avatar upload (JPG/PNG, max 2 MB) cropped to 300×300. You cannot delete your own account or staff who recorded sales. |
| **Record Sale** | Choose a product, an optional customer and a quantity. The stock goes down by the quantity sold. If the quantity is more than the stock, the sale is **rejected with a clear message** and nothing changes. |
| **Sales History** | Every sale with product, customer (or "Walk-in"), staff member, quantity, total price and date. |

## Database schema

```
products  (id, name, price, stock_quantity, image, created_at, archived_at)
customers (id, full_name, email, phone, created_at)
users     (id, username UNIQUE, full_name, password, avatar, created_at)
sales     (id, product_id → products.id,
               customer_id → customers.id  (NULL = walk-in),
               sold_by     → users.id,
               quantity, total_price, created_at)
```

This follows the schema given in the project brief. The only addition is `products.archived_at`,
which lets a sold product be archived ("delete or archive") without breaking the foreign key in `sales`.

- Migrations: `app/Database/Migrations/`
- Seeder (sample data): `app/Database/Seeds/DatabaseSeeder.php`
- Full SQL export: `database/pos_foundations.sql`

## How a sale is recorded safely

`SaleModel::record()` runs inside a database transaction:

1. It checks that the product exists and is not archived.
2. It lowers the stock with **one** query that only works when enough stock is left:
   ```sql
   UPDATE products SET stock_quantity = stock_quantity - ?
   WHERE id = ? AND archived_at IS NULL AND stock_quantity >= ?
   ```
3. If no row was updated, there was not enough stock. The transaction is rolled back and the
   staff member sees: *"Not enough stock for Cooking Oil 1L. You asked for 10, but only 4 are left."*
4. Otherwise the sale is saved with `total_price = price × quantity`, worked out on the server.

Because the check and the update happen in the same query, two cashiers selling the last item at the
same time cannot push the stock below zero.

---

## Setup (local, with XAMPP)

### Requirements

- PHP 8.2 or newer with the **intl**, **mbstring**, **mysqli** and **gd** extensions
  (in XAMPP, enable `extension=gd` in `php.ini` if it is turned off)
- Composer
- MySQL or MariaDB (XAMPP)

### Steps

1. Clone the project and install the dependencies:

   ```bash
   git clone https://github.com/yunoboy/codeigniter-pos-foundations.git
   cd codeigniter-pos-foundations
   composer install
   ```

2. Copy the example settings file and edit it if your MySQL password is not empty:

   ```bash
   cp env .env          # Windows: copy env .env
   ```

3. Create an empty database named `pos_foundations` in phpMyAdmin, then fill it **one** of these ways:

   - **Option A (recommended):** run the migrations and the seeder

     ```bash
     php spark migrate --all
     php spark db:seed DatabaseSeeder
     ```

   - **Option B:** import `database/pos_foundations.sql` in phpMyAdmin.

4. Start the server:

   ```bash
   php spark serve
   ```

5. Open <http://localhost:8080> and log in.

### Sample logins

All sample staff accounts use the password **`password`**.

| Username | Name |
|---|---|
| admin | System Administrator |
| maria | Maria Santos |
| juan | Juan Dela Cruz |
| angela | Angela Reyes |

### Upgrading the database from TFA2–TFA4

If you already have the older `pos_foundations` database (customers and users only), do **not**
import the SQL file (it replaces the tables). Just run:

```bash
php spark migrate --all
```

This adds the new `products` and `sales` tables and keeps your existing customers and users.

---

## Routes

| Method | URI | Page | Login needed |
|---|---|---|---|
| GET | `/` | Home | No |
| GET | `/about` | About | No |
| GET / POST | `/login` | Login form / check login | No |
| POST | `/logout` | Log out | – |
| GET | `/dashboard` | Dashboard | Yes |
| GET | `/products`, `/products?archived=1` | Product list / archived list | Yes |
| GET / POST | `/products/new`, `/products` | Add product form / save | Yes |
| GET / POST | `/products/{id}/edit`, `/products/{id}` | Edit product form / save | Yes |
| POST | `/products/{id}/delete`, `/products/{id}/restore` | Delete or archive / restore | Yes |
| GET / POST | `/customers/...` | Same pattern as products | Yes |
| GET / POST | `/users/...` | Same pattern as products (staff accounts) | Yes |
| GET | `/sales` | Sales History | Yes |
| GET / POST | `/sales/new`, `/sales` | Record Sale form / save | Yes |

All protected routes are in one group in `app/Config/Routes.php` with the `auth` filter
(`app/Filters/AuthFilter.php`). A visitor who is not logged in is sent to `/login`, and after logging
in they return to the page they wanted.

## Security

- **Authentication:** `auth` filter on every management route; the session ID is regenerated after login.
- **Passwords:** hashed with `password_hash()` in `UserModel` before every insert/update, never stored in plain text.
- **CSRF protection:** turned on for every form (`app/Config/Filters.php`). Logout and delete actions use POST forms.
- **Validation:** every form is validated on the server; errors are shown next to each field and the typed values are kept.
- **Output escaping:** all data is printed with `esc()`.
- **Uploads (`app/Libraries/ImageUploader.php`):**
  - only JPG/PNG, max 2 MB, max 5000×5000 pixels (checked by real image content, MIME type and extension);
  - the image is re-drawn, cropped and resized by GD, which removes anything hidden in the original file;
  - saved with a random file name; only the file name is stored in the database;
  - `public/uploads/.htaccess` blocks scripts from running in the upload folder;
  - old images are deleted when replaced or when the record is deleted.

## Project structure (MVC)

```
app/
  Config/Routes.php            routes + auth filter group
  Filters/AuthFilter.php       login check
  Controllers/
    Auth.php                   login / logout
    Dashboard.php
    Products.php  Customers.php  Users.php   CRUD
    Sales.php                  Record Sale + Sales History
  Models/
    ProductModel.php  CustomerModel.php  UserModel.php (hashes passwords)
    SaleModel.php              record() transaction + history() query
  Libraries/ImageUploader.php  shared image validation + preparation
  Helpers/pos_helper.php       peso(), field_error(), upload_url(), current_user()
  Views/
    layouts/main.php           one shared layout (nav + flash messages)
    products/ customers/ users/ sales/ dashboard/ auth/ pages/
  Database/Migrations/  Database/Seeds/
database/pos_foundations.sql   full SQL export
tests/feature/PosWorkflowTest.php
```

## Running the tests

The feature tests use a separate MySQL database so your real data is never touched.

1. Create an empty database named `pos_foundations_test`.
2. Run:

   ```bash
   vendor/bin/phpunit
   ```

The tests check that:

- every management page redirects to `/login` when you are logged out
- login works with the right password and fails with a wrong one
- recording a sale lowers the stock and saves the right total
- selling more than the stock is rejected and nothing changes
- product, customer and staff CRUD work, with validation
- staff passwords are stored as hashes
- sold products are archived, and customers or staff with sales cannot be deleted

## Deployment

The hosted version runs on a PHP + MySQL host. To update it:

1. Upload the project files (including `vendor/`, or run `composer install --no-dev` on the server).
2. Create `.env` on the server with `CI_ENVIRONMENT = production`, the correct `app.baseURL`
   and the database login.
3. Run `php spark migrate --all` (or import `database/pos_foundations.sql` into an empty database).
4. Make sure `writable/` and `public/uploads/` can be written by the web server.

A `Dockerfile` is also included for container hosts such as Render.
