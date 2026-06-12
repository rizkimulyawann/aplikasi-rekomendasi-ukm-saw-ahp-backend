<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'ukm_id',
        'kriteria_id',
        'sub_kriteria_id',
        'nilai',
        'user_id',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    /**
     * Relasi ke UKM
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Relasi ke Kriteria
     */
    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class);
    }

    /**
     * Relasi ke Sub Kriteria
     */
    public function subKriteria(): BelongsTo
    {
        return $this->belongsTo(SubKriteria::class);
    }

    /**
     * Relasi ke User (untuk penilaian pribadi)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
