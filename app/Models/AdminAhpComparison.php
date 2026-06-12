<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminAhpComparison extends Model
{
    protected $table = 'admin_ahp_comparisons';

    protected $fillable = [
        'kriteria_id_1',
        'kriteria_id_2',
        'value',
    ];
}
