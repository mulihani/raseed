<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseInkStock extends Model
{
    use HasFactory;

    protected $fillable = ['warehouse_id', 'ink_item_id', 'quantity'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function inkItem(): BelongsTo
    {
        return $this->belongsTo(InkItem::class)->withTrashed();
    }
}
