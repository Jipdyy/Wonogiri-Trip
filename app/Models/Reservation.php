<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'code', 'vacation_id', 'user_id', 'name',
        'no_hp', 'kunjungan', 'jumlah_peserta', 'total_bayar',
        'booking', 'note',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function vacation(): BelongsTo {
        return $this->belongsTo(Vacation::class);
    }
}
