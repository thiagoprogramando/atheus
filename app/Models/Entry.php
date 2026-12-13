<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entry extends Model {

    use SoftDeletes;

    protected $fillable = [
        'description',
        'amount',
        'occurred_on',
        'notes',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'occurred_on' => 'date',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function item() {
        return $this->belongsTo(BudgetItem::class, 'budget_item_id');
    }

    public function budget() {
        return $this->hasOneThrough(Budget::class, BudgetItem::class, 'id', 'id', 'budget_item_id', 'budget_id');
    }

    public function wallet() {
        return $this->belongsTo(Wallet::class)->withTrashed();
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}