<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAhpComparison extends Model
{
    protected $table = 'user_ahp_comparisons';

    protected $fillable = [
        'user_id',
        'kriteria_id_1',
        'kriteria_id_2',
        'value',
    ];

    protected $casts = [
        'value' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kriteria1(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id_1');
    }

    public function kriteria2(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id_2');
    }
}
