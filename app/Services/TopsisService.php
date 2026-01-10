<?php

namespace App\Services;

use App\Models\Kos;
use App\Models\Kriteria;

class TopsisService
{
    public function calculateTopsis()
    {
        $kos = Kos::all();
        $criterias = Kriteria::all();

        if ($kos->isEmpty() || $criterias->isEmpty()) {
            return [];
        }

        // Get matrix
        $matrix = [];
        foreach ($kos as $k) {
            $matrix[] = [
                $k->price,
                $k->distance,
                $k->facilities,
                $k->security,
                $k->cleanliness,
            ];
        }

        // Normalize matrix
        $normalized = $this->normalizeMatrix($matrix, $criterias);

        // Weight normalized matrix
        $weighted = $this->weightMatrix($normalized, $criterias);

        // Ideal solutions
        $idealPositive = $this->idealSolution($weighted, $criterias, 'positive');
        $idealNegative = $this->idealSolution($weighted, $criterias, 'negative');

        // Distances
        $distancesPositive = [];
        $distancesNegative = [];
        foreach ($weighted as $row) {
            $distancesPositive[] = $this->euclideanDistance($row, $idealPositive);
            $distancesNegative[] = $this->euclideanDistance($row, $idealNegative);
        }

        // Preference values
        $preferences = [];
        for ($i = 0; $i < count($distancesPositive); $i++) {
            $preferences[] = $distancesNegative[$i] / ($distancesPositive[$i] + $distancesNegative[$i]);
        }

        // Rank
        $ranked = [];
        foreach ($kos as $index => $k) {
            $ranked[] = [
                'kos' => $k,
                'score' => $preferences[$index],
            ];
        }

        usort($ranked, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $ranked;
    }

    private function normalizeMatrix($matrix, $criterias)
    {
        $normalized = [];
        $cols = count($matrix[0]);
        for ($j = 0; $j < $cols; $j++) {
            $sum = 0;
            foreach ($matrix as $row) {
                $sum += pow($row[$j], 2);
            }
            $sqrt = sqrt($sum);
            foreach ($matrix as $i => $row) {
                $normalized[$i][$j] = $row[$j] / $sqrt;
            }
        }
        return $normalized;
    }

    private function weightMatrix($normalized, $criterias)
    {
        $weighted = [];
        foreach ($normalized as $i => $row) {
            foreach ($row as $j => $val) {
                $weighted[$i][$j] = $val * $criterias[$j]->weight;
            }
        }
        return $weighted;
    }

    private function idealSolution($weighted, $criterias, $idealType)
    {
        $ideal = [];
        $cols = count($weighted[0]);
        for ($j = 0; $j < $cols; $j++) {
            $criteria = $criterias[$j];
            if ($idealType == 'positive') {
                $ideal[$j] = ($criteria->type == 'benefit') ? max(array_column($weighted, $j)) : min(array_column($weighted, $j));
            } else {
                $ideal[$j] = ($criteria->type == 'benefit') ? min(array_column($weighted, $j)) : max(array_column($weighted, $j));
            }
        }
        return $ideal;
    }

    private function euclideanDistance($a, $b)
    {
        $sum = 0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += pow($a[$i] - $b[$i], 2);
        }
        return sqrt($sum);
    }
}
