<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Category extends Model {
    
     protected $fillable = [
        'name', 
        'subtitle', 
        'color'
    ];

    protected function color(): Attribute {
        return Attribute::make(set: fn (string $value) => strtoupper($value));
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function entries() {
        return $this->hasMany(Entry::class);
    }

    public function getTextColorAttribute(): string {

        [$r, $g, $b] = sscanf($this->color, '#%02x%02x%02x');
        $lin         = function (int $c): float {
            $c /= 255;
            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        };

        $luminance = 0.2126 * $lin($r) + 0.7152 * $lin($g) + 0.0722 * $lin($b);
        return $luminance > 0.18 ? '#0D0D04' : '#FCFCFC';
    }
}
