<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['avatar_path','name', 'document', 'phone', 'address', 'bio', 'email', 'password', ])]
#[Hidden(['password', 'remember_token', 'document'])]
class User extends Authenticatable {

    use HasFactory, HasUuids, Notifiable;

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function uniqueIds(): array {
        return ['uuid'];
    }

    public function parent() {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children() {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function ownedBudgets() {
        return $this->hasMany(Budget::class, 'owner_id');
    }

    public function budgets() {
        return $this->belongsToMany(Budget::class)->withPivot('role')->withTimestamps();
    }

    public function entries() {
        return $this->hasMany(Entry::class);
    }

    public function wallets() { 
        return $this->hasMany(Wallet::class); 
    }

    public function categories() {
        return $this->hasMany(Category::class)->orderBy('name');
    }
}