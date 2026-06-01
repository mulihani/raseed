<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InkItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['ink_code', 'manufacturer', 'color', 'minimum_stock_alert', 'notes', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getLabelAttribute(): string
    {
        return trim($this->ink_code.' - '.$this->manufacturer, ' -');
    }

    public function supplyItems(): HasMany
    {
        return $this->hasMany(StockSupplyItem::class);
    }

    public function issueItems(): HasMany
    {
        return $this->hasMany(StockIssueItem::class);
    }

    public function transferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class);
    }

    public function warehouseStocks(): HasMany
    {
        return $this->hasMany(WarehouseInkStock::class);
    }

    public function hasInventoryHistory(): bool
    {
        return $this->supplyItems()->exists()
            || $this->issueItems()->exists()
            || $this->transferItems()->exists()
            || $this->warehouseStocks()->where('quantity', '>', 0)->exists();
    }

    public function clearZeroWarehouseStocks(): void
    {
        $this->warehouseStocks()->where('quantity', 0)->delete();
    }
}
