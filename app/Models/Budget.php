<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Budget extends Model {

    use softDeletes;

    protected $fillable = [
        'name',
        'description',
        'base_amount',
        'currency',
        'starts_on',
        'ends_on',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'starts_on'   => 'date',
        'ends_on'     => 'date',
        'archived_at' => 'datetime',
    ];

    protected static function booted(): void {
        static::creating(function (Budget $budget) {
            $budget->public_id ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string {
        return 'public_id';
    }
    
    public function owner() {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users() {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function items() {
        return $this->hasMany(BudgetItem::class)->orderBy('position');
    }

    public function archive(): void {
        $this->update(['archived_at' => now()]);
    }

    public function unarchive(): void {
        $this->update(['archived_at' => null]);
    }

    public function categories() {
        return $this->hasMany(Category::class, 'user_id', 'owner_id')->orderBy('name');
    }
}
