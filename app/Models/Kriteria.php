<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $fillable = [
        'kode',
        'nama',
        'tipe',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:3',
    ];

    /**
     * Relasi ke Sub Kriteria
     */
    public function subKriteria(): HasMany
    {
        return $this->hasMany(SubKriteria::class);
    }

    /**
     * Relasi ke Penilaian
     */
    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
