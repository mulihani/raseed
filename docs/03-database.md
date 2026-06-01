# Database

The default database is SQLite:

```text
database/database.sqlite
```

## Core Tables

### users

Represents system users.

- `id`
- `name`
- `email` unique
- `email_verified_at`
- `password`
- `remember_token`
- `timestamps`

### ink_items

Represents the ink catalog.

- `id`
- `ink_code` ink number or code
- `manufacturer`
- `color`
- `minimum_stock_alert` alert threshold
- `notes`
- `is_active`
- `deleted_at`
- `timestamps`

Notes:

- Uses soft deletes.
- The displayed ink name is exposed through the `label` accessor, which combines `ink_code` and `manufacturer`.
- Inventory and alert reports depend on `minimum_stock_alert`.

### warehouses

Represents warehouses.

- `id`
- `name_ar`
- `name_en`
- `location`
- `notes`
- `timestamps`

The `name` accessor displays the name according to the current locale.

### departments

Represents departments or beneficiary entities.

- `id`
- `name_ar`
- `name_en`
- `printer_model`
- `notes`
- `timestamps`

The `name` accessor displays the name according to the current locale.

### warehouse_ink_stocks

Represents the current balance for each ink item inside each warehouse.

- `id`
- `warehouse_id`
- `ink_item_id`
- `quantity`
- `timestamps`

There is a composite unique constraint on:

```text
warehouse_id + ink_item_id
```

This table is the source of current quantities and is updated through `InventoryService::adjustStock`.

Seed data and maintenance scripts must keep this table synchronized with transaction tables. The preferred approach is to create inventory movements through `InventoryService`.

### stock_supplies

Supply transaction header.

- `id`
- `warehouse_id`
- `supplied_by_user_id`
- `supply_date`
- `notes`
- `timestamps`

### stock_supply_items

Supply transaction line items.

- `id`
- `stock_supply_id`
- `ink_item_id`
- `quantity`
- `timestamps`

### stock_issues

Issue transaction header.

- `id`
- `warehouse_id`
- `department_id`
- `issued_by_user_id`
- `request_number` unique
- `issue_date`
- `notes`
- `timestamps`

### stock_issue_items

Issue transaction line items.

- `id`
- `stock_issue_id`
- `ink_item_id`
- `quantity`
- `timestamps`

### stock_transfers

Stock transfer header.

- `id`
- `from_warehouse_id`
- `to_warehouse_id`
- `transferred_by_user_id`
- `transfer_date`
- `notes`
- `timestamps`

### stock_transfer_items

Transfer line items.

- `id`
- `stock_transfer_id`
- `ink_item_id`
- `quantity`
- `timestamps`

### audit_logs

Audit trail for operations.

- `id`
- `user_id`
- `action`
- `table_name`
- `record_id`
- `old_values`
- `new_values`
- `ip_address`
- `user_agent`
- `timestamps`

`old_values` and `new_values` are stored as JSON casts in `AuditLog`.

## Permission Tables

Created through Spatie Laravel Permission:

- `permissions`
- `roles`
- `model_has_permissions`
- `model_has_roles`
- `role_has_permissions`

## Important Relationships

- A warehouse has balances: `Warehouse -> stocks`.
- A warehouse has supplies and issues.
- An ink item has balances in `warehouse_ink_stocks`.
- An issue belongs to a warehouse, department, user, and line items.
- A supply belongs to a warehouse, user, and line items.
- A transfer belongs to a source warehouse, destination warehouse, user, and line items.

## Seed Data

Core seeders create:

- Default permissions and roles.
- A default admin user.
- Default warehouses and departments.

Optional inventory seeders create:

- Ink catalog rows.
- Opening stock balances.

Seeder entry points:

- `DatabaseSeeder`: core system data.
- `CoreSystemSeeder`: permissions, roles, admin user, warehouses, and departments.
- `DemoInventorySeeder`: optional demo inventory data.
- `DemoInkCatalogSeeder`: optional ink catalog rows.
- `DemoOpeningBalanceSeeder`: optional opening stock balances.

Opening balances are inserted through `InventoryService::createSupply()`, which creates transaction history and current balance rows in `warehouse_ink_stocks`.
