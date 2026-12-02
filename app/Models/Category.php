<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['code', 'name', 'description'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function vacations(): HasMany {
        return $this->hasMany(Vacation::class);
    }
}
