<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacation extends Model
{
    protected $fillable = [
        'category_id', 'code', 'name', 'location',
        'price', 'kuota', 'status',
    ];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class);
    }
}
