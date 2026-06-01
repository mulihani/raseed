# Views and Reports

## Layouts

### app.blade.php

Path:

```text
resources/views/layouts/app.blade.php
```

The authenticated system layout.

It contains:

- Sidebar navigation.
- Page links according to permissions.
- Language switcher.
- Current user name.
- Profile link.
- Logout button.
- System logo when `public/images/system-logo.png` exists.

### guest.blade.php

Layout for login, registration, and password reset pages.

## Logo

The expected logo path is:

```text
public/images/system-logo.png
```

Templates check for the file with:

```php
file_exists(public_path('images/system-logo.png'))
```

If the logo does not exist, the system name is shown as fallback text.

## Reports

Report pages share a common report navigation header through:

```text
resources/views/reports/partials/nav.blade.php
```

### Inventory Report

- Route: `/reports/inventory`
- View: `resources/views/reports/inventory.blade.php`
- PDF: `resources/views/reports/pdf/inventory.blade.php`

Displays only available ink items, meaning rows where quantity is greater than zero.

Ink catalog screens support a searchable ink-code selector for quickly filtering to a single ink item.

### Department Consumption Report

- Route: `/reports/consumption`
- View: `resources/views/reports/consumption.blade.php`

Displays aggregated ink consumption by ink item, with department, warehouse, and date filters.

### Detailed Ink Movement Report

- Route: `/reports/ink-movement`
- View: `resources/views/reports/ink-movement.blade.php`
- PDF: `resources/views/reports/pdf/ink-movement.blade.php`

Displays supply transactions in one table and issue transactions in a separate table, with ink item, warehouse, and date filters.

### Aggregated Department Consumption Report

- Route: `/reports/department-consumption`
- View: `resources/views/reports/department-consumption.blade.php`
- PDF: `resources/views/reports/pdf/department-consumption.blade.php`

Displays:

- Department name.
- Total issued ink quantity.

Conditions:

- Total quantity is greater than zero.
- Sorted from highest issued quantity to lowest.
- Supports date filters.

### Department Issue Details Report

- Route: `/reports/department-issues`
- View: `resources/views/reports/department-issues.blade.php`
- PDF: `resources/views/reports/pdf/department-issues.blade.php`

Displays:

- Date.
- Request number.
- Department.
- Warehouse.
- Ink code.
- Manufacturer.
- Color.
- Quantity.
- Notes.

Supports department and date filters.

### Stock Alerts

- Route: `/stock-alerts`
- View: `resources/views/stock/low-alerts.blade.php`
- PDF: `resources/views/stock/pdf/low-alerts.blade.php`

Filters:

- Status.
- Warehouse.

Supports `?pdf=1`.

These pages display warehouse-level alert rows. A single ink item can appear multiple times if it is low or out of stock in multiple warehouses.

The dashboard summary uses different logic: it groups quantities by ink item across all warehouses and counts each ink item once.

## PDF

PDF export uses mPDF in:

- `ReportController::downloadPdf`
- `StockController::downloadPdf`

Important settings:

- `autoScriptToLang`
- `autoLangToFont`
- Page direction according to the current locale.
