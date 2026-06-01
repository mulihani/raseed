<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockIssue extends Model
{
    use HasFactory;

    protected $fillable = ['warehouse_id', 'department_id', 'issued_by_user_id', 'issued_by_user_name', 'updated_by_user_id', 'updated_by_user_name', 'request_number', 'issue_date', 'notes'];

    protected function casts(): array
    {
        return ['issue_date' => 'date'];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    public function getActorNameAttribute(): string
    {
        return $this->user?->name ?? $this->issued_by_user_name ?? '-';
    }

    public function getLastEditorNameAttribute(): string
    {
        return $this->updatedByUser?->name ?? $this->updated_by_user_name ?? '-';
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockIssueItem::class);
    }
}
