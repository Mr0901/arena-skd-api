<?php

namespace App\Services;

use InvalidArgumentException;

class QuestionValidationService
{
    /**
     * Validasi aturan bobot opsi jawaban berdasarkan kategori soal SKD.
     *
     * @param  array<int, array{score_weight: int}>  $options
     */
    public function validateOptionWeights(string $category, array $options): void
    {
        if (count($options) !== 5) {
            throw new InvalidArgumentException("Soal {$category} wajib memiliki tepat 5 opsi (A-E).");
        }

        $weights = array_map(static fn (array $option): int => (int) $option['score_weight'], $options);
        sort($weights);

        if (in_array(strtoupper($category), ['TWK', 'TIU'], true)) {
            if ($weights !== [0, 0, 0, 0, 5]) {
                throw new InvalidArgumentException("Soal {$category} wajib memiliki tepat 1 opsi bernilai 5 dan 4 opsi bernilai 0.");
            }

            return;
        }

        if ($weights !== [1, 2, 3, 4, 5]) {
            throw new InvalidArgumentException('Soal TKP wajib memiliki 5 opsi berjenjang dengan bobot unik 1, 2, 3, 4, dan 5.');
        }
    }
}
