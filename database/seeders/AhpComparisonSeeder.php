<?php

namespace Database\Seeders;

use App\Models\AhpComparison;
use App\Services\AhpService;
use Illuminate\Database\Seeder;

class AhpComparisonSeeder extends Seeder
{
    public function run(): void
    {
        $matrix = AhpService::BASE_MATRIX;

        foreach ($matrix as $i => $row) {
            foreach ($row as $j => $value) {
                AhpComparison::query()->updateOrCreate(
                    ['row_index' => $i, 'col_index' => $j],
                    ['value' => (float) $value]
                );
            }
        }
    }
}
