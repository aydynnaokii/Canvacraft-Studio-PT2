# CanvaCraft Studio - PT2 (PHP MVC & MySQL)

Web-based back-office inventory and order management system for Canva social media templates, built with a custom PHP MVC framework, PDO prepared statements, and Bootstrap 5 for TTTM2113 Project Tutorial 2.

## Features

- **Home Dashboard (`views/home.php`)**: Overview of template inventory counts, featured template previews, and module links.
- **Products Management (`productcontroller`)**: Full CRUD for 20 Canva templates (`T001`-`T020`) including custom `Format / Platform` and `Niche / Theme` fields, primary key updates, and template slide previews.
- **Customers Management (`customercontroller`)**: Full CRUD for registered customer records.
- **Staffs Management (`staffcontroller`)**: Full CRUD for staff accounts and contact details.
- **Orders & Order Details (`ordercontroller`, `orderdetailcontroller`)**: Order creation with joined customer/staff lookups, transactional cascading delete, and session-backed line item management.
- **Printable Invoices (`ordercontroller/invoice/{id}`)**: Dynamic itemized sales invoice with print-friendly styling.

## Project Structure

```text
pt2/
├── controllers/     # Product, Customer, Staff, Order, OrderDetail controllers
├── core/            # Controller base class, Database PDO wrapper, BASE_URL identifier
├── images/          # Product template preview slides
├── models/          # PDO CRUD models for all 5 MySQL tables
├── views/           # Bootstrap 5 layout partials and entity views
├── .htaccess        # URL rewrite rules for MVC routing
└── index.php        # Front controller router
```

## Setup

1. Create the 5 required MySQL tables (`tbl_products_a223500`, `tbl_customers_a223500`, `tbl_staffs_a223500`, `tbl_orders_a223500`, `tbl_orders_details_a223500`) in your database.
2. Copy `core/database.example.php` to `core/database.php` and fill in your database host, name, username, and password.
3. Adjust `RewriteBase` in `.htaccess` to match your local or server path (e.g., `/users/a223500/pt2/`).
