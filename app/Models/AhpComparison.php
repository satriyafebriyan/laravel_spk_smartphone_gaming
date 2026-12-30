<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpComparison extends Model
{
    protected $fillable = [
        'row_index',
        'col_index',
        'value',
    ];

    protected $casts = [
        'row_index' => 'integer',
        'col_index' => 'integer',
        'value' => 'float',
    ];
}
