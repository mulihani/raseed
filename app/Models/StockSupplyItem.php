<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockSupplyItem extends Model
{
    use HasFactory;

    protected $fillable = ['stock_supply_id', 'ink_item_id', 'quantity'];

    public function supply(): BelongsTo
    {
        return $this->belongsTo(StockSupply::class, 'stock_supply_id');
    }

    public function inkItem(): BelongsTo
    {
        return $this->belongsTo(InkItem::class)->withTrashed();
    }
}
