<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminAhpProfile extends Model
{
    protected $table = 'admin_ahp_profiles';

    protected $fillable = [
        'lambda_max',
        'ci',
        'cr',
    ];
}
