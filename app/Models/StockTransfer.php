<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransfer extends Model
{
    use HasFactory;

    protected $fillable = ['from_warehouse_id', 'to_warehouse_id', 'transferred_by_user_id', 'transferred_by_user_name', 'updated_by_user_id', 'updated_by_user_name', 'transfer_date', 'notes'];

    protected function casts(): array
    {
        return ['transfer_date' => 'date'];
    }

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by_user_id');
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    public function getActorNameAttribute(): string
    {
        return $this->user?->name ?? $this->transferred_by_user_name ?? '-';
    }

    public function getLastEditorNameAttribute(): string
    {
        return $this->updatedByUser?->name ?? $this->updated_by_user_name ?? '-';
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class);
    }
}
