<?php

namespace App\Services;

class ExplanationFormatter
{
    public const MARKER_CORE_ANSWER = '[CORE_ANSWER]';
    public const MARKER_STEP_BY_STEP = '[STEP_BY_STEP]';
    public const MARKER_DISTRACTOR_NOTES = '[DISTRACTOR_NOTES]';
    public const MARKER_QUICK_TIP = '[QUICK_TIP]';

    /**
     * Format 4 bagian pembahasan terstruktur menjadi string kanonik untuk kolom explanation_text.
     *
     * @param  list<string>  $stepByStep
     */
    public function format(
        string $coreAnswer,
        array $stepByStep,
        string $distractorNotes,
        string $quickTip
    ): string {
        $stepsText = collect($stepByStep)
            ->map(static fn (string $step): string => '- '.trim(preg_replace('/^(?:[-•]\s*|\*(?!\*)\s*|\d+[.)]\s+)/', '', trim($step)) ?? ''))
            ->filter(static fn (string $step): bool => $step !== '-')
            ->implode("\n");

        return implode("\n\n", [
            self::MARKER_CORE_ANSWER."\n".trim($coreAnswer),
            self::MARKER_STEP_BY_STEP."\n".$stepsText,
            self::MARKER_DISTRACTOR_NOTES."\n".trim($distractorNotes),
            self::MARKER_QUICK_TIP."\n".trim($quickTip),
        ]);
    }

    /**
     * Parse kolom explanation_text menjadi array terstruktur 4 bagian untuk API review/result.
     *
     * @return array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}
     */
    public function parse(?string $explanationText): array
    {
        $raw = trim((string) $explanationText);

        if ($raw === '') {
            return [
                'core_answer' => '',
                'step_by_step' => [],
                'distractor_notes' => '',
                'quick_tip' => '',
            ];
        }

        if (! str_contains($raw, self::MARKER_CORE_ANSWER)) {
            $sentences = preg_split('/(?<=[.!?])\s+/', $raw) ?: [$raw];

            return [
                'core_answer' => trim($sentences[0] ?? $raw),
                'step_by_step' => array_values(array_slice($sentences, 1, 4)),
                'distractor_notes' => '',
                'quick_tip' => '',
            ];
        }

        $core = $this->extractSection($raw, self::MARKER_CORE_ANSWER, [
            self::MARKER_STEP_BY_STEP,
            self::MARKER_DISTRACTOR_NOTES,
            self::MARKER_QUICK_TIP,
        ]);

        $stepsRaw = $this->extractSection($raw, self::MARKER_STEP_BY_STEP, [
            self::MARKER_DISTRACTOR_NOTES,
            self::MARKER_QUICK_TIP,
        ]);

        $distractor = $this->extractSection($raw, self::MARKER_DISTRACTOR_NOTES, [
            self::MARKER_QUICK_TIP,
        ]);

        $quickTip = $this->extractSection($raw, self::MARKER_QUICK_TIP, []);

        $steps = collect(preg_split('/\r?\n/', $stepsRaw) ?: [])
            ->map(static fn (string $line): string => trim(preg_replace('/^(?:[-•]\s*|\*(?!\*)\s*|\d+[.)]\s+)/', '', trim($line)) ?? ''))
            ->filter(static fn (string $line): bool => $line !== '')
            ->values()
            ->all();

        return [
            'core_answer' => $core,
            'step_by_step' => $steps,
            'distractor_notes' => $distractor,
            'quick_tip' => $quickTip,
        ];
    }

    /**
     * Template default 4 bagian untuk panduan pengisian soal baru di Web Admin Panel.
     */
    public static function template(): string
    {
        return implode("\n\n", [
            self::MARKER_CORE_ANSWER."\nTulis 1 kalimat padat (maksimal 20 kata) inti alasan jawaban benar.",
            self::MARKER_STEP_BY_STEP."\n- Langkah 1: **Kata kunci/angka** inti dari soal.\n- Langkah 2: **Penalaran/hitung** menuju opsi tepat.",
            self::MARKER_DISTRACTOR_NOTES."\nRingkas alasan opsi pengecoh salah (atau rincian skor 5-4-3-2-1 untuk TKP).",
            self::MARKER_QUICK_TIP."\nTulis 1 kalimat Trik Cepat / Kata Kunci BKN.",
        ]);
    }

    /**
     * @param  list<string>  $nextMarkers
     */
    private function extractSection(string $text, string $marker, array $nextMarkers): string
    {
        $startPos = strpos($text, $marker);
        if ($startPos === false) {
            return '';
        }

        $contentStart = $startPos + strlen($marker);
        $endPos = strlen($text);

        foreach ($nextMarkers as $nextMarker) {
            $pos = strpos($text, $nextMarker, $contentStart);
            if ($pos !== false && $pos < $endPos) {
                $endPos = $pos;
            }
        }

        return trim(substr($text, $contentStart, $endPos - $contentStart));
    }
}
