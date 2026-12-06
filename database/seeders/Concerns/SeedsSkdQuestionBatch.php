<?php

namespace Database\Seeders\Concerns;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Services\QuestionValidationService;
use Illuminate\Support\Facades\DB;

trait SeedsSkdQuestionBatch
{
    /**
     * Sisipkan batch soal tervalidasi ke paket Tryout Gratis aktif tanpa menghapus data lama.
     *
     * @param  array<int, array<string, mixed>>  $questions
     */
    protected function seedQuestionsToFreePackage(array $questions): void
    {
        $validationService = app(QuestionValidationService::class);

        DB::transaction(function () use ($questions, $validationService): void {
            $package = TryoutPackage::query()
                ->where('is_free', true)
                ->where('is_active', true)
                ->orderBy('id')
                ->firstOrFail();

            foreach ($questions as $item) {
                $formattedForValidation = array_map(
                    static fn (array $opt): array => ['score_weight' => $opt['weight']],
                    $item['options']
                );
                $validationService->validateOptionWeights($item['category'], $formattedForValidation);

                $alreadyExists = Question::query()
                    ->where('tryout_package_id', $package->id)
                    ->where('question_text', $item['question_text'])
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                $question = Question::create([
                    'tryout_package_id' => $package->id,
                    'category' => $item['category'],
                    'sub_category' => $item['sub_category'],
                    'question_text' => $item['question_text'],
                    'image_path' => null,
                    'explanation_text' => $item['explanation_text'],
                    'legal_reference' => $item['legal_reference'],
                    'youtube_video_id' => null,
                    'status' => 'published',
                ]);

                foreach ($item['options'] as $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_label' => $option['label'],
                        'option_text' => $option['text'],
                        'image_path' => null,
                        'score_weight' => $option['weight'],
                    ]);
                }
            }
        });
    }
}
