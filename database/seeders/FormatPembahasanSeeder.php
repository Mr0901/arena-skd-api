<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Services\ExplanationFormatter;
use Database\Seeders\Data\PembahasanBatch1TkpData;
use Database\Seeders\Data\PembahasanBatch1TwkTiuData;
use Database\Seeders\Data\PembahasanBatch2Data;
use Database\Seeders\Data\PembahasanBatch3Data;
use Database\Seeders\Data\PembahasanTryoutSampleData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FormatPembahasanSeeder extends Seeder
{
    public const MAX_CORE_ANSWER_WORDS = 20;

    /**
     * Konversi explanation_text soal yang sudah ada menjadi format terstruktur 4 bagian
     * tanpa menghapus atau mengubah users maupun bobot opsi jawaban.
     */
    public function run(): void
    {
        $entries = $this->mergedEntries();
        $formatter = app(ExplanationFormatter::class);

        foreach ($entries as $questionText => $entry) {
            $this->assertValidEntry($questionText, $entry);
        }

        $updatedCount = 0;

        DB::transaction(function () use ($entries, $formatter, &$updatedCount): void {
            Question::query()
                ->orderBy('id')
                ->get()
                ->each(function (Question $question) use ($entries, $formatter, &$updatedCount): void {
                    $entry = $entries[$question->question_text] ?? null;

                    if ($entry === null) {
                        return;
                    }

                    $formatted = $formatter->format(
                        $entry['core_answer'],
                        $entry['step_by_step'],
                        $entry['distractor_notes'],
                        $entry['quick_tip'],
                    );

                    if ($question->explanation_text !== $formatted) {
                        $question->forceFill(['explanation_text' => $formatted])->save();
                    }

                    $updatedCount++;
                });
        });

        if ($this->command !== null) {
            $this->command->info("FormatPembahasanSeeder selesai: {$updatedCount} soal dikonversi ke format 4 bagian.");
        }
    }

    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public function mergedEntries(): array
    {
        return array_merge(
            PembahasanTryoutSampleData::entries(),
            PembahasanBatch1TwkTiuData::entries(),
            PembahasanBatch1TkpData::entries(),
            PembahasanBatch2Data::entries(),
            PembahasanBatch3Data::entries(),
        );
    }

    /**
     * @param  array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}  $entry
     */
    private function assertValidEntry(string $questionText, array $entry): void
    {
        $wordCount = count(preg_split('/\s+/u', trim($entry['core_answer']), -1, PREG_SPLIT_NO_EMPTY) ?: []);

        if ($wordCount < 3 || $wordCount > self::MAX_CORE_ANSWER_WORDS) {
            throw new RuntimeException(
                "core_answer ({$wordCount} kata) melanggar batas maks "
                .self::MAX_CORE_ANSWER_WORDS
                .' kata pada soal: '.mb_substr($questionText, 0, 80)
            );
        }

        $stepCount = count($entry['step_by_step']);
        if ($stepCount < 2 || $stepCount > 4) {
            throw new RuntimeException(
                "step_by_step wajib berisi 2-4 poin (ditemukan {$stepCount}) pada soal: "
                .mb_substr($questionText, 0, 80)
            );
        }

        if (trim($entry['distractor_notes']) === '' || trim($entry['quick_tip']) === '') {
            throw new RuntimeException(
                'distractor_notes dan quick_tip wajib terisi pada soal: '.mb_substr($questionText, 0, 80)
            );
        }
    }
}
