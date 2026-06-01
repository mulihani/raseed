# Development Guide

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

The default seed creates core system data only.

Optional demo inventory data:

```bash
php artisan db:seed --class=DemoInventorySeeder
```

If the project runs through Laragon:

```text
http://raseed.test
```

## Useful Commands

```bash
php artisan route:list
php artisan view:cache
php artisan config:clear
php artisan migrate:fresh --seed
php artisan db:seed --class=DemoInventorySeeder
php artisan test
```

## Production Deployment

Recommended production flow:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan migrate --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Optional demo inventory data:

```bash
php artisan db:seed --class=DemoInventorySeeder --force
```

Configure the web server document root to:

```text
public/
```

Use `php artisan migrate --force` for production database updates. The `migrate:fresh` command is intended for local reset workflows because it drops existing tables.

## Important Rules Before Development

- Do not duplicate stock adjustment logic in controllers.
- Use `InventoryService` when adding any operation that affects inventory.
- Use `InventoryService` in seeders when seeded data represents a real inventory operation. Creating `stock_supply_items` directly is not enough because the stock pages read from `warehouse_ink_stocks`.
- `DatabaseSeeder` is for core system data. Demo inventory data belongs under `DemoInventorySeeder`.
- Operational inventory forms should use active ink items only. Historical reports may include inactive ink items.
- When adding a new screen, add language keys in:
  - `resources/lang/ar/messages.php`
  - `resources/lang/en/messages.php`
- When adding an internal route, protect it with the appropriate permission.
- When adding PDF output, use mPDF using the same `downloadPdf` pattern.
- Avoid changing old unused Breeze files unless the page actually depends on them.

## Adding a New Report

Suggested steps:

1. Add a method to `ReportController` or another suitable controller.
2. Write the query using Eloquent or Query Builder.
3. Add a view in `resources/views/reports`.
4. Add a PDF view in `resources/views/reports/pdf` if needed.
5. Add a route inside the `reports` group.
6. Add navigation links if the screen is used from the interface.
7. Add translation keys.
8. Run:

```bash
php -l app/Http/Controllers/ReportController.php
php artisan route:list
php artisan view:cache
```

## Adding a New Inventory Operation

Any operation that affects inventory must:

1. Validate inputs through a Form Request or `$request->validate`.
2. Use a transaction.
3. Use `InventoryService` or add a new method to it.
4. Prevent negative quantities.
5. Record an audit log.
6. Account for warehouse, ink item, and quantity.

## Adding a New Permission

1. Add the permission name to `DatabaseSeeder`.
2. Attach it to the appropriate role.
3. Use middleware:

```php
->middleware('permission:permission name')
```

4. If the system is already installed, create a seeder or update command for permissions instead of relying on `migrate:fresh`.

## Verification After Changes

Use commands according to the change type:

```bash
php -l path/to/file.php
php artisan route:list
php artisan view:cache
php artisan test
```

## Sensitive Points

- `warehouse_ink_stocks` is the current balance table, and any issue in it appears directly in reports and alerts.
- `minimum_stock_alert` exists at the ink-item level, not per warehouse.
- `InventoryService::balances()` creates one row for every active ink item in every warehouse, even when quantity is zero.
- Stock alerts separate out-of-stock rows from low-stock rows to avoid double counting.
- Dashboard alert counters group stock by ink item across all warehouses. They should not count one ink item once per warehouse.
- Base migrations represent the current schema used when building a fresh installation.
