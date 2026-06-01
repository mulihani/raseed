<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name_ar', 'name_en', 'printer_model', 'notes'];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getDepartmentNameAttribute(): string
    {
        return $this->name;
    }

    public function issues(): HasMany
    {
        return $this->hasMany(StockIssue::class);
    }
}
