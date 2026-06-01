<?php

namespace App\Services;

use App\Models\InkItem;
use App\Models\StockIssue;
use App\Models\StockTransfer;
use App\Models\StockSupply;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseInkStock;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function quantity(int $warehouseId, int $inkItemId): int
    {
        return (int) WarehouseInkStock::where('warehouse_id', $warehouseId)
            ->where('ink_item_id', $inkItemId)
            ->value('quantity');
    }

    public function balances(): Collection
    {
        $warehouses = Warehouse::orderBy('name_en')->get();

        return InkItem::where('is_active', true)->orderBy('ink_code')->get()->flatMap(
            fn (InkItem $item) => $warehouses->map(fn (Warehouse $warehouse) => (object) [
                'warehouse' => $warehouse,
                'ink_item' => $item,
                'quantity' => $this->quantity($warehouse->id, $item->id),
                'is_low' => $this->quantity($warehouse->id, $item->id) <= $item->minimum_stock_alert,
            ])
        );
    }

    public function createSupply(array $data, int $userId): StockSupply
    {
        return DB::transaction(function () use ($data, $userId) {
            $userName = User::whereKey($userId)->value('name');

            $supply = StockSupply::create([
                'warehouse_id' => $data['warehouse_id'],
                'supplied_by_user_id' => $userId,
                'supplied_by_user_name' => $userName,
                'supply_date' => $data['supply_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $ink = $this->resolveInkItem($item);
                $supply->items()->create(['ink_item_id' => $ink->id, 'quantity' => $item['quantity']]);
                $this->adjustStock((int) $data['warehouse_id'], $ink->id, (int) $item['quantity']);
            }

            app(AuditService::class)->log('stock_supply', $supply, null, $supply->load('items')->toArray());

            return $supply;
        });
    }

    public function updateSupply(StockSupply $supply, array $data, int $userId): StockSupply
    {
        return DB::transaction(function () use ($supply, $data, $userId) {
            $old = $supply->load('items')->toArray();
            $userName = User::whereKey($userId)->value('name');

            foreach ($supply->items as $item) {
                $this->adjustStock((int) $supply->warehouse_id, (int) $item->ink_item_id, -((int) $item->quantity));
            }

            $supply->update([
                'warehouse_id' => $data['warehouse_id'],
                'updated_by_user_id' => $userId,
                'updated_by_user_name' => $userName,
                'supply_date' => $data['supply_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $supply->items()->delete();

            foreach ($data['items'] as $item) {
                $ink = $this->resolveInkItem($item);
                $supply->items()->create(['ink_item_id' => $ink->id, 'quantity' => $item['quantity']]);
                $this->adjustStock((int) $data['warehouse_id'], $ink->id, (int) $item['quantity']);
            }

            app(AuditService::class)->log('stock_supply_update', $supply, $old, $supply->load('items')->toArray());

            return $supply;
        });
    }

    public function deleteSupply(StockSupply $supply): void
    {
        DB::transaction(function () use ($supply) {
            $old = $supply->load('items')->toArray();
            foreach ($supply->items as $item) {
                $this->adjustStock((int) $supply->warehouse_id, (int) $item->ink_item_id, -((int) $item->quantity));
            }
            $supply->delete();

            app(AuditService::class)->log('stock_supply_delete', $supply, $old, null);
        });
    }

    public function createIssue(array $data, int $userId): StockIssue
    {
        return DB::transaction(function () use ($data, $userId) {
            $userName = User::whereKey($userId)->value('name');

            foreach ($data['items'] as $item) {
                $available = $this->quantity((int) $data['warehouse_id'], (int) $item['ink_item_id']);
                if ($available < (int) $item['quantity']) {
                    $ink = InkItem::find($item['ink_item_id']);
                    throw ValidationException::withMessages([
                        'items' => __('messages.insufficient_stock', ['item' => $ink?->ink_code, 'available' => $available]),
                    ]);
                }
            }

            $issue = StockIssue::create([
                'warehouse_id' => $data['warehouse_id'],
                'department_id' => $data['department_id'],
                'issued_by_user_id' => $userId,
                'issued_by_user_name' => $userName,
                'request_number' => $data['request_number'],
                'issue_date' => $data['issue_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $issue->items()->create(['ink_item_id' => $item['ink_item_id'], 'quantity' => $item['quantity']]);
                $this->adjustStock((int) $data['warehouse_id'], (int) $item['ink_item_id'], -((int) $item['quantity']));
            }

            app(AuditService::class)->log('stock_issue', $issue, null, $issue->load('items')->toArray());

            return $issue;
        });
    }

    public function updateIssue(StockIssue $issue, array $data, int $userId): StockIssue
    {
        return DB::transaction(function () use ($issue, $data, $userId) {
            $old = $issue->load('items')->toArray();
            $userName = User::whereKey($userId)->value('name');

            foreach ($issue->items as $item) {
                $this->adjustStock((int) $issue->warehouse_id, (int) $item->ink_item_id, (int) $item->quantity);
            }

            foreach ($data['items'] as $item) {
                $available = $this->quantity((int) $data['warehouse_id'], (int) $item['ink_item_id']);
                if ($available < (int) $item['quantity']) {
                    $ink = InkItem::find($item['ink_item_id']);
                    throw ValidationException::withMessages([
                        'items' => __('messages.insufficient_stock', ['item' => $ink?->ink_code, 'available' => $available]),
                    ]);
                }
            }

            $issue->update([
                'warehouse_id' => $data['warehouse_id'],
                'department_id' => $data['department_id'],
                'updated_by_user_id' => $userId,
                'updated_by_user_name' => $userName,
                'request_number' => $data['request_number'],
                'issue_date' => $data['issue_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $issue->items()->delete();

            foreach ($data['items'] as $item) {
                $issue->items()->create(['ink_item_id' => $item['ink_item_id'], 'quantity' => $item['quantity']]);
                $this->adjustStock((int) $data['warehouse_id'], (int) $item['ink_item_id'], -((int) $item['quantity']));
            }

            app(AuditService::class)->log('stock_issue_update', $issue, $old, $issue->load('items')->toArray());

            return $issue;
        });
    }

    public function deleteIssue(StockIssue $issue): void
    {
        DB::transaction(function () use ($issue) {
            $old = $issue->load('items')->toArray();
            foreach ($issue->items as $item) {
                $this->adjustStock((int) $issue->warehouse_id, (int) $item->ink_item_id, (int) $item->quantity);
            }
            $issue->delete();

            app(AuditService::class)->log('stock_issue_delete', $issue, $old, null);
        });
    }

    public function transferStock(array $data, int $userId): StockTransfer
    {
        if ((int) $data['from_warehouse_id'] === (int) $data['to_warehouse_id']) {
            throw ValidationException::withMessages([
                'to_warehouse_id' => __('messages.warehouse'),
            ]);
        }

        return DB::transaction(function () use ($data, $userId) {
            $userName = User::whereKey($userId)->value('name');

            foreach ($data['items'] as $item) {
                $available = $this->quantity((int) $data['from_warehouse_id'], (int) $item['ink_item_id']);
                if ($available < (int) $item['quantity']) {
                    $ink = InkItem::find($item['ink_item_id']);
                    throw ValidationException::withMessages([
                        'items' => __('messages.insufficient_stock', ['item' => $ink?->ink_code, 'available' => $available]),
                    ]);
                }
            }

            $transfer = StockTransfer::create([
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id' => $data['to_warehouse_id'],
                'transferred_by_user_id' => $userId,
                'transferred_by_user_name' => $userName,
                'transfer_date' => $data['transfer_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $transfer->items()->create([
                    'ink_item_id' => $item['ink_item_id'],
                    'quantity' => $item['quantity'],
                ]);

                $this->adjustStock((int) $data['from_warehouse_id'], (int) $item['ink_item_id'], -((int) $item['quantity']));
                $this->adjustStock((int) $data['to_warehouse_id'], (int) $item['ink_item_id'], (int) $item['quantity']);
            }

            app(AuditService::class)->log('stock_transfer', $transfer, null, $transfer->load('items')->toArray());

            return $transfer;
        });
    }

    public function updateTransfer(StockTransfer $transfer, array $data, int $userId): StockTransfer
    {
        if ((int) $data['from_warehouse_id'] === (int) $data['to_warehouse_id']) {
            throw ValidationException::withMessages([
                'to_warehouse_id' => __('messages.warehouse'),
            ]);
        }

        return DB::transaction(function () use ($transfer, $data, $userId) {
            $old = $transfer->load('items')->toArray();
            $userName = User::whereKey($userId)->value('name');

            $this->reverseTransferStock($transfer);

            foreach ($data['items'] as $item) {
                $available = $this->quantity((int) $data['from_warehouse_id'], (int) $item['ink_item_id']);
                if ($available < (int) $item['quantity']) {
                    $ink = InkItem::find($item['ink_item_id']);
                    throw ValidationException::withMessages([
                        'items' => __('messages.insufficient_stock', ['item' => $ink?->ink_code, 'available' => $available]),
                    ]);
                }
            }

            $transfer->update([
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id' => $data['to_warehouse_id'],
                'updated_by_user_id' => $userId,
                'updated_by_user_name' => $userName,
                'transfer_date' => $data['transfer_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $transfer->items()->delete();

            foreach ($data['items'] as $item) {
                $transfer->items()->create([
                    'ink_item_id' => $item['ink_item_id'],
                    'quantity' => $item['quantity'],
                ]);

                $this->adjustStock((int) $data['from_warehouse_id'], (int) $item['ink_item_id'], -((int) $item['quantity']));
                $this->adjustStock((int) $data['to_warehouse_id'], (int) $item['ink_item_id'], (int) $item['quantity']);
            }

            app(AuditService::class)->log('stock_transfer_update', $transfer, $old, $transfer->load('items')->toArray());

            return $transfer;
        });
    }

    public function deleteTransfer(StockTransfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            $old = $transfer->load('items')->toArray();
            $this->reverseTransferStock($transfer);
            $transfer->delete();

            app(AuditService::class)->log('stock_transfer_delete', $transfer, $old, null);
        });
    }

    private function reverseTransferStock(StockTransfer $transfer): void
    {
        $transfer->loadMissing('items');

        foreach ($transfer->items as $item) {
            $availableAtDestination = $this->quantity((int) $transfer->to_warehouse_id, (int) $item->ink_item_id);
            if ($availableAtDestination < (int) $item->quantity) {
                $ink = InkItem::find($item->ink_item_id);
                throw ValidationException::withMessages([
                    'items' => __('messages.transfer_reverse_insufficient_stock', [
                        'item' => $ink?->ink_code,
                        'available' => $availableAtDestination,
                    ]),
                ]);
            }
        }

        foreach ($transfer->items as $item) {
            $this->adjustStock((int) $transfer->from_warehouse_id, (int) $item->ink_item_id, (int) $item->quantity);
            $this->adjustStock((int) $transfer->to_warehouse_id, (int) $item->ink_item_id, -((int) $item->quantity));
        }
    }

    private function resolveInkItem(array $item): InkItem
    {
        if (! empty($item['ink_item_id'])) {
            return InkItem::findOrFail($item['ink_item_id']);
        }

        $existingInk = InkItem::where('ink_code', $item['ink_code'])->first();
        if ($existingInk && ! $existingInk->is_active) {
            throw ValidationException::withMessages([
                'items' => __('messages.inactive_ink_not_allowed'),
            ]);
        }

        return InkItem::firstOrCreate(
            ['ink_code' => $item['ink_code']],
            [
                'manufacturer' => $item['manufacturer'] ?? null,
                'color' => $item['color'] ?? null,
                'minimum_stock_alert' => $item['minimum_stock_alert'] ?? 0,
                'is_active' => true,
            ]
        );
    }

    private function adjustStock(int $warehouseId, int $inkItemId, int $delta): WarehouseInkStock
    {
        $stock = WarehouseInkStock::where('warehouse_id', $warehouseId)
            ->where('ink_item_id', $inkItemId)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            $stock = WarehouseInkStock::create([
                'warehouse_id' => $warehouseId,
                'ink_item_id' => $inkItemId,
                'quantity' => 0,
            ]);
        }

        $newQuantity = (int) $stock->quantity + $delta;
        if ($newQuantity < 0) {
            $ink = InkItem::find($inkItemId);
            throw ValidationException::withMessages([
                'items' => __('messages.insufficient_stock', ['item' => $ink?->ink_code, 'available' => $stock->quantity]),
            ]);
        }

        $stock->update(['quantity' => $newQuantity]);

        return $stock;
    }
}
