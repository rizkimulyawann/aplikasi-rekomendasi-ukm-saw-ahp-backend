<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAhpProfile extends Model
{
    protected $table = 'user_ahp_profiles';

    protected $fillable = [
        'user_id',
        'lambda_max',
        'ci',
        'cr',
    ];

    protected $casts = [
        'lambda_max' => 'decimal:6',
        'ci' => 'decimal:6',
        'cr' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
