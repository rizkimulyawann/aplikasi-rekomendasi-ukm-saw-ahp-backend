<?php

namespace App\Services;

use App\Models\Kriteria;

class AhpService
{
    public function getSaatyOptions(): array
    {
        return [
            '0.111111' => '1/9',
            '0.125000' => '1/8',
            '0.142857' => '1/7',
            '0.166667' => '1/6',
            '0.200000' => '1/5',
            '0.250000' => '1/4',
            '0.333333' => '1/3',
            '0.500000' => '1/2',
            '1.000000' => '1',
            '2.000000' => '2',
            '3.000000' => '3',
            '4.000000' => '4',
            '5.000000' => '5',
            '6.000000' => '6',
            '7.000000' => '7',
            '8.000000' => '8',
            '9.000000' => '9',
        ];
    }

    public function calculateFromComparisons(array $kriteriaIds, array $comparisons): array
    {
        $n = count($kriteriaIds);
        if ($n < 2) {
            return [
                'weights' => array_fill_keys($kriteriaIds, 1.0),
                'lambda_max' => null,
                'ci' => null,
                'cr' => null,
            ];
        }

        $indexById = [];
        foreach ($kriteriaIds as $i => $id) {
            $indexById[(int) $id] = $i;
        }

        $A = array_fill(0, $n, array_fill(0, $n, 1.0));

        foreach ($comparisons as $id1 => $row) {
            foreach ($row as $id2 => $value) {
                $id1i = (int) $id1;
                $id2i = (int) $id2;

                if (!isset($indexById[$id1i], $indexById[$id2i])) {
                    continue;
                }

                if ($id1i === $id2i) {
                    continue;
                }

                $v = (float) $value;
                if ($v <= 0) {
                    continue;
                }

                $i = $indexById[$id1i];
                $j = $indexById[$id2i];

                $A[$i][$j] = $v;
                $A[$j][$i] = 1.0 / $v;
            }
        }

        $gms = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $prod = 1.0;
            for ($j = 0; $j < $n; $j++) {
                $prod *= $A[$i][$j];
            }
            $gms[$i] = pow($prod, 1.0 / $n);
        }

        $sum = array_sum($gms);
        if ($sum <= 0) {
            $sum = 1.0;
        }

        $w = [];
        for ($i = 0; $i < $n; $i++) {
            $w[$i] = $gms[$i] / $sum;
        }

        $Aw = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $s = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $s += $A[$i][$j] * $w[$j];
            }
            $Aw[$i] = $s;
        }

        $lambdaValues = [];
        for ($i = 0; $i < $n; $i++) {
            $lambdaValues[] = $w[$i] > 0 ? ($Aw[$i] / $w[$i]) : 0.0;
        }

        $lambdaMax = array_sum($lambdaValues) / $n;
        $ci = ($lambdaMax - $n) / ($n - 1);

        $ri = $this->randomIndex($n);
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;

        $weightsById = [];
        foreach ($kriteriaIds as $i => $id) {
            $weightsById[(int) $id] = $w[$i];
        }

        return [
            'weights' => $weightsById,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'cr' => $cr,
        ];
    }

    private function randomIndex(int $n): float
    {
        $ri = [
            1 => 0.00,
            2 => 0.00,
            3 => 0.58,
            4 => 0.90,
            5 => 1.12,
            6 => 1.24,
            7 => 1.32,
            8 => 1.41,
            9 => 1.45,
            10 => 1.49,
        ];

        return $ri[$n] ?? 1.49;
    }
}
