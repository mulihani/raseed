# Workflows

## 1. Supply Transaction

Files:

- Controller: `StockSupplyController`
- Service: `InventoryService`
- View: `resources/views/transactions/form.blade.php`

Flow:

1. The user selects a warehouse and enters one or more ink items with quantities.
2. Validation ensures that warehouse, ink items, quantities, and dates are valid.
3. Existing ink selections are limited to active ink items. Inactive ink items cannot be added to new inventory operations, but an inactive item already present on an old transaction may remain while editing that same transaction.
4. `InventoryService::createSupply` creates the supply header.
5. It creates `StockSupplyItem` rows for each item.
6. It increases `warehouse_ink_stocks.quantity` through `adjustStock`.
7. It records the operation in `audit_logs`.

When a supply is updated:

1. The old supply quantities are reversed.
2. The new line items are saved.
3. The new quantities are applied.

When a supply is deleted:

1. Its quantities are subtracted from the current stock.
2. The supply is deleted.
3. An audit log is recorded.

## 2. Issue Transaction

Files:

- Controller: `StockIssueController`
- Service: `InventoryService`
- View: `resources/views/transactions/form.blade.php`

Flow:

1. The user selects a warehouse and department.
2. The available quantity for each selected ink item is shown through `/issues/quantity`.
3. Ink selections are limited to active ink items for new issue operations. Inactive historical items remain available only when editing the transaction that already contains them.
4. Before saving, `InventoryService::createIssue` validates:

```text
available >= requested_quantity
```

5. If the quantity is insufficient, a `ValidationException` is thrown.
6. If the quantity is sufficient, issue rows are created and stock is reduced.
7. The operation is recorded in `audit_logs`.

## 3. Transfer Between Warehouses

Files:

- Controller: `StockTransferController`
- Service: `InventoryService`
- View: `resources/views/transfers/form.blade.php`

Flow:

1. The user selects source and destination warehouses.
2. Available quantity is displayed based on the source warehouse and selected ink item through `/transfers/quantity`.
3. Only active ink items are available for transfer.
4. `InventoryService::transferStock` prevents transfers to the same warehouse.
5. It validates that the source warehouse has enough quantity.
6. It decreases the source quantity and increases the destination quantity.
7. It records the operation in `audit_logs`.

## 4. Direct Stock Entry

Files:

- Controller: `StockController`
- View: `resources/views/stock/create.blade.php`

This flow is mainly intended for the `Super Admin`.

1. The default warehouse is resolved from the first available warehouse ordered by English and Arabic name.
2. The user enters ink codes and quantities.
3. An internal supply transaction is created with `InventoryService::createSupply`.

## 5. Stock Alerts

Files:

- Controller: `StockController@lowAlerts`
- View: `resources/views/stock/low-alerts.blade.php`
- PDF: `resources/views/stock/pdf/low-alerts.blade.php`

This depends on `InventoryService::balances`.

Conditions:

- Expired/out of stock: `quantity === 0`
- Low stock: `quantity > 0 && quantity <= minimum_stock_alert`

The page displays only rows matching:

```text
quantity <= minimum_stock_alert
```

It then applies status and warehouse filters and sorts by quantity in ascending order.

## 6. Dashboard

Files:

- Controller: `DashboardController`
- View: `resources/views/dashboard.blade.php`

Displays:

- Number of ink items.
- Number of warehouses.
- Total current stock.
- Number of out-of-stock ink items.
- Number of low-stock ink items.
- Latest supply transactions.
- Latest issue transactions.

Alert counters on the dashboard are intentionally global:

1. Active ink items are left joined to `warehouse_ink_stocks`.
2. Quantities are summed by `ink_items.id`.
3. Each ink item can contribute at most one count to the dashboard.

This prevents one ink item from being counted once per warehouse on the homepage. For example, if an ink item has quantity `0` in one warehouse but quantity `50` in another warehouse, it is not counted as out of stock on the dashboard.

Warehouse-specific out-of-stock rows remain available through stock alert pages.

## 7. Profile

Files:

- Controller: `ProfileController`
- Request: `ProfileUpdateRequest`
- View: `resources/views/profile/edit.blade.php`

Allows editing:

- Name, with duplicate prevention.
- Email, with duplicate prevention.
- Password through `PasswordController`.
