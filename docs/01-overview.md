# Overview

Raseed is an internal Laravel application for managing ink inventory, supply transactions, issue transactions, transfers between warehouses, low-stock alerts, and PDF-exportable reports.

## Technology

- Laravel 13
- PHP 8.3+
- SQLite by default
- Blade + Bootstrap 5 installed locally through npm and bundled with Vite
- Bootstrap Icons installed locally through npm
- Spatie Laravel Permission for roles and permissions
- Laravel Breeze for basic authentication
- mPDF for PDF export with Arabic support

## Main Features

- Login and logout with audit logging.
- User, role, and permission management.
- Ink item management.
- Warehouse management.
- Department or beneficiary entity management.
- Direct stock entry into the default warehouse.
- Multi-item supply and issue transactions.
- Stock transfers from one warehouse to another.
- Prevention of issue or transfer operations when quantity is insufficient.
- Display of available quantity beside the selected ink item in issue and transfer forms.
- Standalone stock alerts with filters and PDF export.
- Reports for inventory, consumption, detailed ink movement, aggregated department consumption, and department issue details.

## Current Inventory Summary Behavior

The dashboard homepage treats all warehouses as one global inventory when counting out-of-stock and low-stock ink items:

- Out of stock: total quantity for the ink item across all warehouses is less than `1`.
- Low stock: total quantity is greater than `0` and less than or equal to `minimum_stock_alert`.

Warehouse-level stock alerts still use one row per ink item per warehouse.

## Default Users and Roles

They are created in `database/seeders/DatabaseSeeder.php`.

- `Super Admin`: all permissions.
- `Warehouse Employee`: supply, issue, and report viewing.
- `Report Viewer`: report viewing only.

Demo login credentials:

- Email: `admin@example.com`
- Password: `password`

## Language and Direction

The system supports Arabic and English:

- `resources/lang/ar/messages.php`
- `resources/lang/en/messages.php`

RTL/LTR direction is determined from `app()->getLocale()` inside Blade templates.

## Frontend Assets

Bootstrap is not loaded from a CDN. The application imports Bootstrap and Bootstrap Icons from npm packages:

- `resources/css/app.css`: Bootstrap LTR CSS and Bootstrap Icons.
- `resources/css/app-rtl.css`: Bootstrap RTL CSS and Bootstrap Icons.
- `resources/js/app.js`: Bootstrap JavaScript bundle.

The authenticated and guest layouts load these assets with Laravel Vite through `@vite(...)`.
