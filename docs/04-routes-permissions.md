# Routes and Permissions

Main routes are defined in:

```text
routes/web.php
routes/auth.php
```

All internal system routes are inside:

```php
Route::middleware(['auth', 'verified'])->group(...)
```

## Permissions

Created in `DatabaseSeeder`.

- `manage warehouses`
- `manage ink items`
- `manage departments`
- `manage users`
- `manage roles`
- `stock supply`
- `stock issue`
- `view reports`
- `view audit logs`

## Main Routes

### Dashboard

- `GET /dashboard`
- Name: `dashboard`
- Controller: `DashboardController`

### Warehouses

- Resource: `/warehouses`
- Controller: `WarehouseController`
- Permission: `manage warehouses`

### Ink Items

- Resource: `/ink-items`
- Controller: `InkItemController`
- Permission: `manage ink items`

### Departments

- Resource: `/departments`
- Controller: `DepartmentController`
- Permission: `manage departments`

### Stock

- `GET /stock`
- Resource: `stock`
- Controller: `StockController`
- Permission: `view reports`

Additional routes:

- `GET /stock/ink-catalog`
- `GET /stock/ink-catalog/pdf`
- `GET /stock/warehouse-stock/pdf`

### Stock Alerts

- `GET /stock-alerts`
- Name: `stock-alerts.index`
- Controller: `StockController@lowAlerts`
- Permission: `view reports`
- Supports `?pdf=1`.

Filters:

- `status=expired`
- `status=low`
- `warehouse_id={id}`

### Supplies

- Resource: `/supplies`
- Controller: `StockSupplyController`
- Permission: `stock supply`

### Issues

- Resource: `/issues`
- Controller: `StockIssueController`
- Permission: `stock issue`

Available quantity route:

- `GET /issues/quantity?warehouse_id={id}&ink_item_id={id}`

### Transfers

- Resource: `/transfers`
- Controller: `StockTransferController`
- Permission: `stock supply`

Available quantity route:

- `GET /transfers/quantity?warehouse_id={id}&ink_item_id={id}`

### Reports

Prefix:

```text
/reports
```

Routes:

- `/reports/inventory`
- `/reports/consumption`
- `/reports/ink-movement`
- `/reports/department-consumption`
- `/reports/department-issues`

Most reports support PDF export through a `pdf` or dedicated download route, depending on the controller action.

Permission:

- `view reports`

### Users and Roles

- Resource: `/users`
- Controller: `UserController`
- Permission: `manage users`

- Resource: `/roles`
- Controller: `RoleController`
- Permission: `manage roles`

### Audit Logs

- `GET /audit-logs`
- Controller: `AuditLogController`
- Permission: `view audit logs`

### Profile

- `GET /profile`
- `PATCH /profile`
- `DELETE /profile`
- Controller: `ProfileController`

## Route Naming Notes

- Resource routes follow Laravel's default names such as `warehouses.index`, `issues.create`, and `transfers.store`.
- Permission checks are implemented through route middleware using Spatie Permission names.
