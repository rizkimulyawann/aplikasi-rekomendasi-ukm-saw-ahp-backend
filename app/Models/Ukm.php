<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ukm extends Model
{
    protected $table = 'ukm';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
    ];

    /**
     * Relasi ke Penilaian
     */
    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    /**
     * Relasi ke Hasil Perhitungan
     */
    public function hasilPerhitungan(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class);
    }
}
