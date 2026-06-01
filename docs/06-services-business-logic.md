# Services and Business Logic

## InventoryService

Path:

```text
app/Services/InventoryService.php
```

This is the most important service in the system. Any inventory-related change should start here.

### quantity

```php
quantity(int $warehouseId, int $inkItemId): int
```

Returns the current quantity for a specific ink item inside a specific warehouse from `warehouse_ink_stocks`.

If no row exists, it returns `0`.

### balances

```php
balances(): Collection
```

Builds a collection containing one row for every active ink item in every warehouse.

Each row contains:

- `warehouse`
- `ink_item`
- `quantity`
- `is_low`

`is_low` is calculated as:

```text
quantity <= ink_item.minimum_stock_alert
```

Notes:

- This method includes zero quantity.
- This method is warehouse-level. One ink item appears once for every warehouse.
- Therefore, when separating "out of stock" from "low stock", use:
  - Out of stock: `quantity === 0`
  - Low stock: `quantity > 0 && quantity <= minimum_stock_alert`
- Do not use this collection directly for dashboard homepage alert counters unless you group by ink item first.

### createSupply

Creates a supply transaction and increases stock.

Steps:

1. Create `StockSupply`.
2. Create `StockSupplyItem` for each line item.
3. Call `adjustStock` with a positive value.
4. Record an audit log.

Seeders that create opening balances should use this method so transaction rows and current balance rows remain synchronized.

### updateSupply

Reverses the old supply effect first, then applies the new data.

### deleteSupply

Subtracts the supply effect from stock, deletes the supply, and records an audit log.

### createIssue

Creates an issue transaction and decreases stock.

Before saving, it validates:

```text
available >= requested_quantity
```

If the quantity is insufficient, it throws a `ValidationException`.

### updateIssue

Returns the old quantity to stock, validates the new request, and then saves it.

### deleteIssue

Returns issued quantities to stock and then deletes the transaction.

### transferStock

Transfers a quantity from one warehouse to another.

It validates that:

- The source warehouse is different from the destination warehouse.
- The source warehouse has sufficient quantity.

Then it:

- Decreases the source quantity.
- Increases the destination quantity.
- Records an audit log.

### adjustStock

A private method responsible for updating `warehouse_ink_stocks`.

Important properties:

- Uses `lockForUpdate`.
- Creates the stock balance row if it does not exist.
- Prevents the quantity from becoming negative.

## AuditService

Path:

```text
app/Services/AuditService.php
```

Records:

- Current user.
- Action name.
- Table name.
- Record ID.
- Old values.
- New values.
- IP address.
- User agent.

It is commonly used in CRUD, supply, issue, and transfer operations.
