<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Smartphone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmartphoneSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/smartphones_demo.json');
        $items = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($items) {
            Smartphone::query()->delete();

            $now = now();
            $rows = [];
            foreach ($items as $idx => $item) {
                $rows[] = [
                    'kode' => $item['kode'],
                    'nama' => $item['nama'],
                    'antutu' => (int) round($item['x'][0]),
                    'ram' => (float) $item['x'][1],
                    'storage' => (float) $item['x'][2],
                    'baterai' => (float) $item['x'][3],
                    'refresh_rate' => (float) $item['x'][4],
                    'harga' => (int) round($item['x'][5]),
                    'sort_order' => $idx + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 50) as $chunk) {
                Smartphone::query()->insert($chunk);
            }

            AppSetting::setValue('dataset_source', 'data demo');
        });
    }
}
