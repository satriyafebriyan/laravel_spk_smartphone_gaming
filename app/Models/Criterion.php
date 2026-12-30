<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'unit',
        'type',
        'description',
        'color',
        'sort_order',
    ];
}
