<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockSupply extends Model
{
    use HasFactory;

    protected $fillable = ['warehouse_id', 'supplied_by_user_id', 'supplied_by_user_name', 'updated_by_user_id', 'updated_by_user_name', 'supply_date', 'notes'];

    protected function casts(): array
    {
        return ['supply_date' => 'date'];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplied_by_user_id');
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    public function getActorNameAttribute(): string
    {
        return $this->user?->name ?? $this->supplied_by_user_name ?? '-';
    }

    public function getLastEditorNameAttribute(): string
    {
        return $this->updatedByUser?->name ?? $this->updated_by_user_name ?? '-';
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockSupplyItem::class);
    }
}
