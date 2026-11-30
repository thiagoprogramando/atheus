<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetItem extends Model {
    
    use SoftDeletes;

    protected $fillable = [
        'name',
        'base_amount',
        'position',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'position'    => 'integer',
    ];

    protected static function booted(): void {
        static::creating(function (BudgetItem $item) {
            if ($item->position === null || $item->position === 0) {
                $item->position = (int) static::where('budget_id', $item->budget_id)->max('position') + 1;
            }
        });
    }

    public function budget() {
        return $this->belongsTo(Budget::class);
    }

    public function entries() {
        return $this->hasMany(Entry::class)->orderByDesc('occurred_on');
    }

    public function scopeWithSpent(Builder $query): Builder {
        return $query->withSum('entries as spent', 'amount');
    }

    public function getBalanceAttribute(): string {
        $spent = $this->spent ?? $this->entries()->sum('amount');

        return bcsub((string) $this->base_amount, (string) $spent, 2);
    }
}
