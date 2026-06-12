<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPerhitungan extends Model
{
    protected $table = 'hasil_perhitungan';

    protected $fillable = [
        'ukm_id',
        'user_id',
        'nilai_preferensi',
        'ranking',
    ];

    protected $casts = [
        'nilai_preferensi' => 'decimal:6',
    ];

    /**
     * Relasi ke UKM
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Relasi ke User (untuk ranking pribadi)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
