# Raseed Ink Stock Management

![Raseed Logo](public/images/system-logo.png)

Raseed is an internal Laravel-based system for managing ink inventory, supply transactions, issue transactions, transfers between warehouses, low-stock alerts, and PDF-exportable reports.

## Features

- Arabic/English interface with RTL and LTR support.
- Login, user management, roles, and permissions.
- Ink item, warehouse, and department management.
- Multi-item supply and issue transactions.
- Available quantity display when selecting ink items in issue and transfer forms.
- Prevention of issue or transfer operations when stock is insufficient.
- Stock transfers from one warehouse to another.
- Standalone stock alerts with filters and PDF export.
- Dashboard with inventory summary, out-of-stock items, and low-stock items.
- Inventory, consumption, movement, aggregated department, and detailed department reports.
- Audit log for important operations.
- PDF export using mPDF with Arabic support.

## Requirements

- PHP 8.3+
- Composer 2+
- SQLite PHP extension
- Node/npm for building Vite assets.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

The default seed installs the core system data only: permissions, roles, admin user, warehouses, and departments.

To install the demo ink catalog and opening balances:

```bash
php artisan db:seed --class=DemoInventorySeeder
```

Default database:

```text
database/database.sqlite
```

## Demo Login

```text
Email: admin@example.com
Password: password
```

## Logo

The system uses the logo at:

```text
public/images/system-logo.png
```

If the file does not exist, some templates display the system name as fallback text.

## Technical Documentation

Full technical documentation is available in:

```text
docs/
```

Start with:

- [docs/README.md](docs/README.md)
- [Overview](docs/01-overview.md)
- [Project Architecture](docs/02-architecture.md)
- [Database](docs/03-database.md)
- [Routes and Permissions](docs/04-routes-permissions.md)
- [Workflows](docs/05-workflows.md)
- [Services and Business Logic](docs/06-services-business-logic.md)
- [Views and Reports](docs/07-views-reports.md)
- [Development Guide](docs/08-development-guide.md)

## Useful Commands

```bash
php artisan route:list
php artisan view:cache
php artisan config:clear
php artisan migrate:fresh --seed
php artisan db:seed --class=DemoInventorySeeder
php artisan test
```

## Production Install

Use production values in `.env`, especially:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
```

Then run:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan migrate --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

The command above installs the core system data. Run the optional inventory seed only when the installation should include the demo ink catalog and opening balances:

```bash
php artisan db:seed --class=DemoInventorySeeder --force
```

Point the web server document root to `public/`.

Use `php artisan migrate --force` for production database updates. The `migrate:fresh` command is intended for local reset workflows because it drops existing tables.

## Development Notes

- Central inventory logic lives in `app/Services/InventoryService.php`.
- `warehouse_ink_stocks` represents the current balance for each ink item in each warehouse.
- Seeders that create inventory transactions should use `InventoryService` so balance rows are updated.
- `DatabaseSeeder` runs core system data. `DemoInventorySeeder` runs optional ink catalog and opening balance data.
- Permissions are based on Spatie Laravel Permission.
- Translation files:
  - `resources/lang/ar/messages.php`
  - `resources/lang/en/messages.php`
- Main layout templates:
  - `resources/views/layouts/app.blade.php`
  - `resources/views/layouts/guest.blade.php`

## Developer

Majed Mulihani  
majed@mulihani.com

## License

This project is open source and licensed under the [MIT License](LICENSE).
