<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model {
    
    use SoftDeletes;

    protected $fillable = [
        'name', 
        'opening_balance'
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function entries(){
        return $this->hasMany(Entry::class);
    }

    public function scopeWithSpent(Builder $query): Builder {
        return $query->withSum(['entries as spent' => fn ($e) => $e->whereHas('item.budget')], 'amount')->withCount(['entries as entries_count' => fn ($e) => $e->whereHas('item.budget')]);
    }

    public function getBalanceAttribute(): string {
        $spent = array_key_exists('spent', $this->attributes) ? ($this->attributes['spent'] ?? 0) : $this->entries()->whereHas('item.budget')->sum('amount');
        return Money::sub($this->opening_balance, $spent);
    }
}