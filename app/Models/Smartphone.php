<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Smartphone extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'antutu',
        'ram',
        'storage',
        'baterai',
        'refresh_rate',
        'harga',
        'sort_order',
    ];

    protected $casts = [
        'antutu' => 'integer',
        'ram' => 'float',
        'storage' => 'float',
        'baterai' => 'float',
        'refresh_rate' => 'float',
        'harga' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Return vector [C1, C2, C3, C4, C5, C6] matching TOPSIS order.
     */
    public function toCriteriaVector(): array
    {
        return [
            (float) $this->antutu,
            (float) $this->ram,
            (float) $this->storage,
            (float) $this->baterai,
            (float) $this->refresh_rate,
            (float) $this->harga,
        ];
    }
}
