<?php

namespace App\Services;

use App\Models\AhpComparison;
use Illuminate\Support\Facades\DB;

class AhpService
{
    public const RANDOM_INDEX = 1.24;

    public const BASE_MATRIX = [
        [1.0, 2.0, 5.0, 3.0, 4.0, 2.0],
        [0.5, 1.0, 4.0, 2.0, 3.0, 2.0],
        [0.2, 0.25, 1.0, 1.0 / 3.0, 0.5, 1.0 / 3.0],
        [1.0 / 3.0, 0.5, 3.0, 1.0, 2.0, 0.5],
        [0.25, 1.0 / 3.0, 2.0, 0.5, 1.0, 0.5],
        [0.5, 0.5, 3.0, 2.0, 2.0, 1.0],
    ];

    /**
     * Load the 6x6 comparison matrix from database (falling back to BASE_MATRIX).
     */
    public function getMatrix(): array
    {
        $matrix = self::BASE_MATRIX;
        $rows = AhpComparison::query()->get();

        foreach ($rows as $row) {
            if ($row->row_index >= 0 && $row->row_index < 6 && $row->col_index >= 0 && $row->col_index < 6) {
                $matrix[$row->row_index][$row->col_index] = (float) $row->value;
            }
        }

        return $matrix;
    }

    /**
     * Update upper-triangle cell (i, j) and its reciprocal (j, i) in database.
     */
    public function updatePair(int $i, int $j, float $value): array
    {
        if ($i < 0 || $i > 5 || $j < 0 || $j > 5 || $i === $j || $value <= 0) {
            throw new \InvalidArgumentException('Indeks atau nilai perbandingan AHP tidak valid.');
        }

        DB::transaction(function () use ($i, $j, $value) {
            AhpComparison::query()->updateOrCreate(
                ['row_index' => $i, 'col_index' => $j],
                ['value' => $value]
            );
            AhpComparison::query()->updateOrCreate(
                ['row_index' => $j, 'col_index' => $i],
                ['value' => 1.0 / $value]
            );
        });

        return $this->calculate($this->getMatrix());
    }

    /**
     * Reset comparison matrix in database back to BASE_MATRIX.
     */
    public function resetMatrix(): array
    {
        DB::transaction(function () {
            foreach (self::BASE_MATRIX as $i => $row) {
                foreach ($row as $j => $value) {
                    AhpComparison::query()->updateOrCreate(
                        ['row_index' => $i, 'col_index' => $j],
                        ['value' => (float) $value]
                    );
                }
            }
        });

        return $this->calculate(self::BASE_MATRIX);
    }

    /**
     * Compute AHP column sums, normalized matrix, priority vector, weights,
     * lambda max, CI, and CR.
     */
    public function calculate(?array $matrix = null): array
    {
        $A = $matrix ?? $this->getMatrix();
        $n = count($A);

        $col = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $col[$j] += (float) $A[$i][$j];
            }
        }

        $N = [];
        $pv = [];
        $w = [];
        for ($i = 0; $i < $n; $i++) {
            $rowNorm = [];
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $val = $col[$j] > 0 ? ((float) $A[$i][$j] / $col[$j]) : 0.0;
                $rowNorm[] = $val;
                $rowSum += $val;
            }
            $N[] = $rowNorm;
            $pv[] = $rowSum;
            $w[] = $rowSum / $n;
        }

        $ev = [];
        $lam = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $term = $w[$i] * $col[$i];
            $ev[] = $term;
            $lam += $term;
        }

        $ci = ($lam - $n) / ($n - 1);
        $cr = $ci / self::RANDOM_INDEX;

        return [
            'matrix' => $A,
            'col' => $col,
            'N' => $N,
            'pv' => $pv,
            'w' => $w,
            'ev' => $ev,
            'lam' => $lam,
            'CI' => $ci,
            'CR' => $cr,
            'RI' => self::RANDOM_INDEX,
            'consistent' => $cr <= 0.1,
        ];
    }
}
