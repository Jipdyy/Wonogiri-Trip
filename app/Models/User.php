<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'full_name', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany {
        return $this->hasMany(Category::class);
    }

    public function vacations(): HasMany {
        return $this->hasMany(Vacation::class);
    }

    public function resevations(): HasMany {
        return $this->hasMany(Reservation::class);
    }

}
