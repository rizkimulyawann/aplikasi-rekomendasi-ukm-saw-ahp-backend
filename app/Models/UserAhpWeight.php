<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAhpWeight extends Model
{
    protected $table = 'user_ahp_weights';

    protected $fillable = [
        'user_id',
        'kriteria_id',
        'weight',
    ];

    protected $casts = [
        'weight' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class);
    }
}
