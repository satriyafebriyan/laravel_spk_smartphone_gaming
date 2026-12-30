<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Criterion;
use App\Models\Smartphone;
use App\Services\AhpService;
use App\Services\DatasetImportService;
use App\Services\TopsisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpkController extends Controller
{
    public function __construct(
        private readonly AhpService $ahpService,
        private readonly TopsisService $topsisService,
        private readonly DatasetImportService $importService
    ) {
    }

    public function index(): View
    {
        return view('spk.index', [
            'initialState' => $this->buildState(),
        ]);
    }

    public function state(): JsonResponse
    {
        return response()->json($this->buildState());
    }

    public function storeSmartphone(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:160'],
            'antutu' => ['required', 'numeric', 'gt:0'],
            'ram' => ['required', 'numeric', 'gt:0'],
            'storage' => ['required', 'numeric', 'gt:0'],
            'baterai' => ['required', 'numeric', 'gt:0'],
            'refresh_rate' => ['required', 'numeric', 'gt:0'],
            'harga' => ['required', 'numeric', 'gt:0'],
        ]);

        $count = Smartphone::query()->count();
        $maxOrder = (int) Smartphone::query()->max('sort_order');

        Smartphone::query()->create([
            'kode' => 'B' . ($count + 1),
            'nama' => trim($validated['nama']),
            'antutu' => (int) round((float) $validated['antutu']),
            'ram' => (float) $validated['ram'],
            'storage' => (float) $validated['storage'],
            'baterai' => (float) $validated['baterai'],
            'refresh_rate' => (float) $validated['refresh_rate'],
            'harga' => (int) round((float) $validated['harga']),
            'sort_order' => $maxOrder + 1,
        ]);

        $this->markSourceModified();

        return response()->json($this->buildState());
    }

    public function destroySmartphone(Smartphone $smartphone): JsonResponse
    {
        if (Smartphone::query()->count() <= 2) {
            return response()->json([
                'error' => 'Minimal 2 alternatif harus tersisa.',
            ], 422);
        }

        $smartphone->delete();
        $this->markSourceModified();

        return response()->json($this->buildState());
    }

    public function loadDemo(Request $request): JsonResponse
    {
        $mode = $request->input('mode', 'full');
        $path = database_path('seeders/data/smartphones_demo.json');
        $all = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        if ($mode === 'mini') {
            $miniIndices = [0, 4, 5, 12, 13, 50, 51, 61];
            $items = array_map(static fn (int $idx) => $all[$idx], $miniIndices);
            $sourceLabel = 'demo mini';
        } else {
            $items = $all;
            $sourceLabel = 'data demo';
        }

        $this->replaceSmartphones($items, $sourceLabel);

        return response()->json([
            'message' => "Termuat: {$sourceLabel} (" . count($items) . ' smartphone).',
            'state' => $this->buildState(),
        ]);
    }

    public function importDataset(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        try {
            $file = $request->file('file');
            $parsed = $this->importService->parseFile($file);
            $fileName = $file->getClientOriginalName();

            $this->replaceSmartphones($parsed['out'], $fileName);

            $msg = 'Berhasil: ' . count($parsed['out']) . " alternatif diimpor dari {$fileName}.";
            if ($parsed['skip'] > 0) {
                $msg .= " {$parsed['skip']} baris dilewati (angka kosong atau <= 0).";
            }

            return response()->json([
                'message' => $msg,
                'state' => $this->buildState(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Gagal import: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function updateAhp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'i' => ['required', 'integer', 'between:0,5'],
            'j' => ['required', 'integer', 'between:0,5', 'different:i'],
            'value' => ['required', 'numeric', 'gt:0'],
        ]);

        $this->ahpService->updatePair(
            (int) $validated['i'],
            (int) $validated['j'],
            (float) $validated['value']
        );

        return response()->json($this->buildState());
    }

    public function resetAhp(): JsonResponse
    {
        $this->ahpService->resetMatrix();

        return response()->json($this->buildState());
    }

    public function runMonteCarlo(): JsonResponse
    {
        $state = $this->buildState();
        $results = $this->topsisService->monteCarlo($state['data'], $state['ahp']['w'], 10000);

        return response()->json([
            'results' => $results,
        ]);
    }

    public function exportTemplate(): StreamedResponse
    {
        $rows = [
            ['Kode', 'Alternatif', 'C1 AnTuTu', 'C2 RAM (GB)', 'C3 Storage (GB)', 'C4 Baterai (mAh)', 'C5 Refresh (Hz)', 'C6 Harga (Rp)'],
            ['A1', 'Contoh Smartphone A', 1500000, 12, 256, 5000, 120, 7000000],
            ['A2', 'Contoh Smartphone B', 900000, 8, 128, 6000, 120, 3500000],
        ];

        return $this->streamCsv('template_dataset.csv', $rows);
    }

    public function exportDataset(): StreamedResponse
    {
        $smartphones = Smartphone::query()->orderBy('sort_order')->orderBy('id')->get();
        $rows = [
            ['Kode', 'Alternatif', 'C1 AnTuTu', 'C2 RAM (GB)', 'C3 Storage (GB)', 'C4 Baterai (mAh)', 'C5 Refresh (Hz)', 'C6 Harga (Rp)'],
        ];

        foreach ($smartphones as $sp) {
            $rows[] = [
                $sp->kode,
                $sp->nama,
                $sp->antutu,
                $sp->ram,
                $sp->storage,
                $sp->baterai,
                $sp->refresh_rate,
                $sp->harga,
            ];
        }

        return $this->streamCsv('data_alternatif.csv', $rows);
    }

    public function exportResults(): StreamedResponse
    {
        $state = $this->buildState();
        $data = $state['data'];
        $T = $state['topsis'];

        $rows = [
            ['Peringkat', 'Kode', 'Alternatif', 'C1 AnTuTu', 'C2 RAM (GB)', 'C3 Storage (GB)', 'C4 Baterai (mAh)', 'C5 Refresh (Hz)', 'C6 Harga (Rp)', 'D+', 'D-', 'V'],
        ];

        foreach ($T['order'] as $idx) {
            $d = $data[$idx];
            $rows[] = [
                $T['rank'][$idx],
                $d['kode'],
                $d['nama'],
                $d['x'][0],
                $d['x'][1],
                $d['x'][2],
                $d['x'][3],
                $d['x'][4],
                $d['x'][5],
                number_format($T['dp'][$idx], 6, '.', ''),
                number_format($T['dm'][$idx], 6, '.', ''),
                number_format($T['V'][$idx], 6, '.', ''),
            ];
        }

        return $this->streamCsv('hasil_peringkat.csv', $rows);
    }

    /**
     * Build complete application state computed by PHP AhpService and TopsisService.
     */
    private function buildState(): array
    {
        $criteria = Criterion::query()->orderBy('sort_order')->get();
        $smartphones = Smartphone::query()->orderBy('sort_order')->orderBy('id')->get();

        $data = $smartphones->map(static fn (Smartphone $sp): array => [
            'id' => $sp->id,
            'kode' => $sp->kode,
            'nama' => $sp->nama,
            'x' => $sp->toCriteriaVector(),
        ])->values()->all();

        $benefitFlags = $criteria->isNotEmpty()
            ? $criteria->map(static fn (Criterion $c): bool => $c->type === 'benefit')->values()->all()
            : TopsisService::BENEFIT_FLAGS;

        $ahp = $this->ahpService->calculate();
        $topsis = $this->topsisService->calculate($data, $ahp['w'], $benefitFlags);
        $scenarios = $this->topsisService->sensitivityScenarios($data, $ahp['w']);
        $source = AppSetting::getValue('dataset_source', 'data demo');

        return [
            'source' => $source,
            'criteria' => $criteria->map(static fn (Criterion $c): array => [
                'code' => $c->code,
                'name' => $c->name,
                'unit' => $c->unit,
                'type' => $c->type,
                'benefit' => $c->type === 'benefit',
                'description' => $c->description,
                'color' => $c->color,
            ])->values()->all(),
            'data' => $data,
            'ahp' => $ahp,
            'topsis' => $topsis,
            'scenarios' => $scenarios,
        ];
    }

    private function replaceSmartphones(array $items, string $sourceLabel): void
    {
        DB::transaction(function () use ($items, $sourceLabel) {
            Smartphone::query()->delete();

            $now = now();
            $rows = [];
            foreach ($items as $idx => $item) {
                $rows[] = [
                    'kode' => $item['kode'],
                    'nama' => $item['nama'],
                    'antutu' => (int) round((float) $item['x'][0]),
                    'ram' => (float) $item['x'][1],
                    'storage' => (float) $item['x'][2],
                    'baterai' => (float) $item['x'][3],
                    'refresh_rate' => (float) $item['x'][4],
                    'harga' => (int) round((float) $item['x'][5]),
                    'sort_order' => $idx + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 50) as $chunk) {
                Smartphone::query()->insert($chunk);
            }

            AppSetting::setValue('dataset_source', $sourceLabel);
        });
    }

    private function markSourceModified(): void
    {
        $source = AppSetting::getValue('dataset_source', 'data demo');
        if (!str_contains($source, 'diubah')) {
            AppSetting::setValue('dataset_source', $source . ' (diubah)');
        }
    }

    private function streamCsv(string $filename, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
