<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = ['name_ar', 'name_en', 'location', 'notes'];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getStockQuantityAttribute($value): int
    {
        return (int) ($value ?? 0);
    }

    public function supplies(): HasMany
    {
        return $this->hasMany(StockSupply::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(StockIssue::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(WarehouseInkStock::class);
    }
}
