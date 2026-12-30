<?php

namespace App\Services;

class TopsisService
{
    public const BENEFIT_FLAGS = [true, true, true, true, true, false];

    /**
     * Normalize any weight array so its elements sum to 1.
     */
    public function normalizeWeights(array $weights): array
    {
        $sum = array_sum($weights);
        if ($sum <= 0) {
            $sum = 1.0;
        }

        return array_map(static fn (float $v): float => $v / $sum, array_map('floatval', $weights));
    }

    /**
     * Run all 6 stages of TOPSIS on dataset items:
     * Each item: ['id' => int, 'kode' => string, 'nama' => string, 'x' => [c1..c6]].
     */
    public function calculate(array $items, array $weights, array $benefitFlags = self::BENEFIT_FLAGS): array
    {
        $m = count($items);
        $n = count($weights);

        if ($m === 0) {
            return [
                'div' => array_fill(0, $n, 1.0),
                'R' => [],
                'Y' => [],
                'ip' => array_fill(0, $n, 0.0),
                'im' => array_fill(0, $n, 0.0),
                'dp' => [],
                'dm' => [],
                'V' => [],
                'order' => [],
                'rank' => [],
            ];
        }

        // Stage 1-2: Vector normalization divisors and R matrix
        $div = [];
        for ($j = 0; $j < $n; $j++) {
            $sq = 0.0;
            for ($i = 0; $i < $m; $i++) {
                $v = (float) $items[$i]['x'][$j];
                $sq += $v * $v;
            }
            $d = sqrt($sq);
            $div[$j] = $d > 0 ? $d : 1.0;
        }

        $R = [];
        $Y = [];
        for ($i = 0; $i < $m; $i++) {
            $rRow = [];
            $yRow = [];
            for ($j = 0; $j < $n; $j++) {
                $rv = (float) $items[$i]['x'][$j] / $div[$j];
                $rRow[$j] = $rv;
                $yRow[$j] = $rv * (float) $weights[$j];
            }
            $R[$i] = $rRow;
            $Y[$i] = $yRow;
        }

        // Stage 4: Ideal positive (A+) and negative (A-)
        $ip = [];
        $im = [];
        for ($j = 0; $j < $n; $j++) {
            $colVals = array_column($Y, $j);
            $mx = max($colVals);
            $mn = min($colVals);
            $ip[$j] = $benefitFlags[$j] ? $mx : $mn;
            $im[$j] = $benefitFlags[$j] ? $mn : $mx;
        }

        // Stage 5-6: Euclidean distances and preference values
        $dp = [];
        $dm = [];
        $V = [];
        for ($i = 0; $i < $m; $i++) {
            $sumP = 0.0;
            $sumM = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $diffP = $Y[$i][$j] - $ip[$j];
                $diffM = $Y[$i][$j] - $im[$j];
                $sumP += $diffP * $diffP;
                $sumM += $diffM * $diffM;
            }
            $dpVal = sqrt($sumP);
            $dmVal = sqrt($sumM);
            $dp[$i] = $dpVal;
            $dm[$i] = $dmVal;
            $denom = $dmVal + $dpVal;
            $V[$i] = $denom > 0 ? ($dmVal / $denom) : 0.0;
        }

        // Ranking descending by V (tie-break by original index ascending)
        $order = range(0, $m - 1);
        usort($order, static function (int $a, int $b) use ($V): int {
            if ($V[$b] > $V[$a]) {
                return 1;
            }
            if ($V[$b] < $V[$a]) {
                return -1;
            }

            return $a <=> $b;
        });

        $rank = array_fill(0, $m, 0);
        foreach ($order as $pos => $idx) {
            $rank[$idx] = $pos + 1;
        }

        return [
            'div' => $div,
            'R' => $R,
            'Y' => $Y,
            'ip' => $ip,
            'im' => $im,
            'dp' => $dp,
            'dm' => $dm,
            'V' => $V,
            'order' => $order,
            'rank' => $rank,
        ];
    }

    /**
     * Evaluate sensitivity scenarios (±20% per criterion + 4 extra scenarios).
     */
    public function sensitivityScenarios(array $items, array $baseWeights): array
    {
        $base = $this->calculate($items, $baseWeights);
        $baseChampIdx = $base['order'][0] ?? 0;

        $scenarios = [
            ['AHP (dasar)', $baseWeights],
        ];

        for ($j = 0; $j < 6; $j++) {
            foreach ([1.2 => '+20%', 0.8 => '−20%'] as $mult => $label) {
                $w = $baseWeights;
                $w[$j] *= $mult;
                $scenarios[] = ['C' . ($j + 1) . ' ' . $label, $w];
            }
        }

        $scenarios[] = ['Harga setara AnTuTu', [0.2792, 0.1513, 0.0511, 0.1513, 0.0879, 0.2792]];
        $scenarios[] = ['Bobot sama rata', [1, 1, 1, 1, 1, 1]];
        $scenarios[] = ['Harga dominan (50%)', [0.2, 0.1, 0.05, 0.1, 0.05, 0.5]];
        $scenarios[] = ['Performa dominan (50%)', [0.5, 0.15, 0.05, 0.1, 0.1, 0.1]];

        $results = [];
        foreach ($scenarios as [$name, $rawWeights]) {
            $t = $this->calculate($items, $this->normalizeWeights($rawWeights));
            $o = $t['order'];
            $results[] = [
                'scenario' => $name,
                'rank1' => isset($o[0]) ? $items[$o[0]]['nama'] : '-',
                'rank2' => isset($o[1]) ? $items[$o[1]]['nama'] : '-',
                'rank3' => isset($o[2]) ? $items[$o[2]]['nama'] : '-',
                'v_top' => isset($o[0]) ? $t['V'][$o[0]] : 0.0,
                'base_champ_rank' => $t['rank'][$baseChampIdx] ?? 0,
            ];
        }

        return $results;
    }

    /**
     * Run deterministic 10,000-iteration Monte Carlo simulation (seed 42, weight × [0.5..1.5]).
     */
    public function monteCarlo(array $items, array $baseWeights, int $iterations = 10000): array
    {
        $m = count($items);
        if ($m === 0) {
            return [];
        }

        // Precompute normalized matrix R once for fast 10,000 iterations
        $n = count($baseWeights);
        $div = [];
        for ($j = 0; $j < $n; $j++) {
            $sq = 0.0;
            for ($i = 0; $i < $m; $i++) {
                $v = (float) $items[$i]['x'][$j];
                $sq += $v * $v;
            }
            $d = sqrt($sq);
            $div[$j] = $d > 0 ? $d : 1.0;
        }

        $R = [];
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $R[$i][$j] = (float) $items[$i]['x'][$j] / $div[$j];
            }
        }

        // Precompute column min/max of R (since weights are positive, ideal indices are invariant!)
        $rMax = [];
        $rMin = [];
        for ($j = 0; $j < $n; $j++) {
            $col = array_column($R, $j);
            $rMax[$j] = max($col);
            $rMin[$j] = min($col);
        }

        $s = 42;
        $counts = [];

        for ($k = 0; $k < $iterations; $k++) {
            $w = [];
            $wSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $s = ($s * 1664525 + 1013904223) % 4294967296;
                $rnd = $s / 4294967296.0;
                $val = (float) $baseWeights[$j] * (0.5 + $rnd);
                $w[$j] = $val;
                $wSum += $val;
            }
            $invSum = $wSum > 0 ? (1.0 / $wSum) : 1.0;
            $w2 = [];
            for ($j = 0; $j < $n; $j++) {
                $w[$j] *= $invSum;
                $w2[$j] = $w[$j] * $w[$j];
            }

            $bestIdx = 0;
            $bestV = -1.0;

            for ($i = 0; $i < $m; $i++) {
                $sumP = 0.0;
                $sumM = 0.0;
                for ($j = 0; $j < $n; $j++) {
                    $rv = $R[$i][$j];
                    if (self::BENEFIT_FLAGS[$j]) {
                        $dp = $rv - $rMax[$j];
                        $dm = $rv - $rMin[$j];
                    } else {
                        $dp = $rv - $rMin[$j];
                        $dm = $rv - $rMax[$j];
                    }
                    $sumP += $w2[$j] * $dp * $dp;
                    $sumM += $w2[$j] * $dm * $dm;
                }
                $dP = sqrt($sumP);
                $dM = sqrt($sumM);
                $den = $dM + $dP;
                $v = $den > 0 ? ($dM / $den) : 0.0;
                if ($v > $bestV) {
                    $bestV = $v;
                    $bestIdx = $i;
                }
            }

            $name = $items[$bestIdx]['nama'];
            $counts[$name] = ($counts[$name] ?? 0) + 1;
        }

        arsort($counts);

        $out = [];
        foreach ($counts as $name => $cnt) {
            $out[] = [
                'nama' => $name,
                'count' => $cnt,
                'percentage' => round(($cnt / $iterations) * 100, 2),
            ];
        }

        return $out;
    }
}
