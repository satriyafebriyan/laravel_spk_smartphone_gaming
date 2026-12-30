<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'code' => 'C1',
                'name' => 'AnTuTu 10',
                'unit' => 'poin',
                'type' => 'benefit',
                'description' => 'Skor komposit CPU, GPU, memori, dan UX; indikator utama performa gaming.',
                'color' => '#4f46e5',
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'RAM',
                'unit' => 'GB',
                'type' => 'benefit',
                'description' => 'Menjaga game berat dan multitasking tetap stabil.',
                'color' => '#0891b2',
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Storage',
                'unit' => 'GB',
                'type' => 'benefit',
                'description' => 'Ruang instalasi game; pengaruhnya tidak langsung.',
                'color' => '#64748b',
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Baterai',
                'unit' => 'mAh',
                'type' => 'benefit',
                'description' => 'Menentukan lama sesi bermain.',
                'color' => '#059669',
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'Refresh Rate',
                'unit' => 'Hz',
                'type' => 'benefit',
                'description' => 'Menentukan kehalusan gerak pada layar.',
                'color' => '#db2777',
                'sort_order' => 5,
            ],
            [
                'code' => 'C6',
                'name' => 'Harga',
                'unit' => 'Rp',
                'type' => 'cost',
                'description' => 'Keterjangkauan; makin murah makin baik.',
                'color' => '#ea580c',
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            Criterion::query()->updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
