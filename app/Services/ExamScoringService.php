<?php

namespace App\Services;

use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ExamScoringService
{
    /**
     * Ambang batas resmi kelulusan per subtes tunggal (KepmenPANRB No. 674 Tahun 2026).
     *
     * @var array<string, int>
     */
    private const SUBTEST_THRESHOLDS = [
        'TWK' => 65,
        'TIU' => 80,
        'TKP' => 166,
    ];

    public function __construct(
        private readonly GamificationService $gamificationService
    ) {}

    /**
     * Selesaikan sesi ujian secara atomik: hitung skor TWK/TIU/TKP dari bobot database,
     * evaluasi passing grade (reguler ataupun latihan subtes), dan perbarui XP/Streak pengguna.
     *
     * @return array{session: ExamSession, passing_grade: array<string, mixed>, topic_breakdown: array<int, array<string, mixed>>, gamification: array<string, mixed>}
     */
    public function finishSession(ExamSession $session): array
    {
        return DB::transaction(function () use ($session) {
            /** @var ExamSession $lockedSession */
            $lockedSession = ExamSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->finished_at !== null) {
                throw new UnprocessableEntityHttpException('Sesi ujian ini sudah diselesaikan sebelumnya.');
            }

            /** @var User $user */
            $user = User::query()->whereKey($lockedSession->user_id)->lockForUpdate()->firstOrFail();

            $questionsQuery = Question::query()->published();
            if ($lockedSession->usesStoredQuestionIds()) {
                $questionIds = array_map('intval', $lockedSession->question_ids ?? []);
                $questionsQuery->whereIn('id', $questionIds);
            } else {
                $questionsQuery->where('tryout_package_id', $lockedSession->package_id);
            }
            $questions = $questionsQuery->get(['id', 'category', 'sub_category']);

            $answersByQuestion = ExamAnswer::query()
                ->where('session_id', $lockedSession->id)
                ->with('selectedOption:id,question_id,score_weight')
                ->get()
                ->keyBy('question_id');

            $scores = [
                'TWK' => 0,
                'TIU' => 0,
                'TKP' => 0,
            ];

            foreach ($questions as $question) {
                /** @var ExamAnswer|null $answer */
                $answer = $answersByQuestion->get($question->id);
                if ($answer === null) {
                    continue;
                }

                $earnedScore = 0;
                if ($answer->selectedOption !== null && (int) $answer->selectedOption->question_id === (int) $question->id) {
                    $earnedScore = (int) $answer->selectedOption->score_weight;
                }

                if ((int) $answer->earned_score !== $earnedScore) {
                    $answer->forceFill(['earned_score' => $earnedScore])->save();
                }

                $scores[$question->category] += $earnedScore;
            }

            $totalScore = $scores['TWK'] + $scores['TIU'] + $scores['TKP'];

            if ($lockedSession->isSubtest()) {
                $subtestCategory = strtoupper((string) $lockedSession->subtest_category);
                $subtestScore = $scores[$subtestCategory] ?? 0;
                $passingEvaluation = $this->evaluateSubtestPassingGrade(
                    $subtestCategory,
                    $subtestScore,
                    $user->formasi_target ?? 'umum'
                );
            } elseif ($lockedSession->isQuickPractice()) {
                $passingEvaluation = $this->evaluateQuickPracticePassingGrade(
                    $scores['TWK'],
                    $scores['TIU'],
                    $scores['TKP'],
                    $user->formasi_target ?? 'umum'
                );
            } else {
                $passingEvaluation = $this->evaluatePassingGrade(
                    $user->formasi_target ?? 'umum',
                    $scores['TWK'],
                    $scores['TIU'],
                    $scores['TKP']
                );
            }

            $lockedSession->forceFill([
                'finished_at' => now(),
                'score_twk' => $scores['TWK'],
                'score_tiu' => $scores['TIU'],
                'score_tkp' => $scores['TKP'],
                'total_score' => $totalScore,
                'is_passed' => $passingEvaluation['is_passed'],
            ])->save();

            if ($lockedSession->package_id !== null) {
                $lockedSession->load('package');
            }

            $gamification = $this->gamificationService->recordExamCompletion($user, $lockedSession);
            $topicBreakdown = $this->buildTopicBreakdown($questions, $answersByQuestion);

            return [
                'session' => $lockedSession,
                'passing_grade' => $passingEvaluation,
                'topic_breakdown' => $topicBreakdown,
                'gamification' => $gamification,
            ];
        });
    }

    /**
     * Evaluasi kelulusan Passing Grade khusus mode Latihan Per Subtes (TWK >= 65, TIU >= 80, TKP >= 166).
     *
     * @return array{mode: string, subtest_category: string, formasi_target: string, is_passed: bool, thresholds: array<string, int>, subtests: array<string, mixed>}
     */
    public function evaluateSubtestPassingGrade(string $subtestCategory, int $score, string $formasiTarget = 'umum'): array
    {
        $normalized = strtoupper($subtestCategory);
        $minScore = self::SUBTEST_THRESHOLDS[$normalized] ?? 0;
        $key = strtolower($normalized);
        $isPassed = $score >= $minScore;

        return [
            'mode' => 'subtest',
            'subtest_category' => $normalized,
            'formasi_target' => $formasiTarget,
            'is_passed' => $isPassed,
            'thresholds' => [
                $key => $minScore,
            ],
            'subtests' => [
                $key => [
                    'score' => $score,
                    'min' => $minScore,
                    'passed' => $isPassed,
                ],
            ],
        ];
    }

    /**
     * Evaluasi kelulusan proporsional mode Latihan Kilat 10 Soal Campuran (maks 50 poin):
     * Lulus target kilat jika total skor >= 32 dan tidak ada subtes yang kosong/0.
     *
     * @return array{mode: string, formasi_target: string, is_passed: bool, thresholds: array<string, int>, subtests: array<string, mixed>}
     */
    public function evaluateQuickPracticePassingGrade(int $scoreTwk, int $scoreTiu, int $scoreTkp, string $formasiTarget = 'umum'): array
    {
        $totalScore = $scoreTwk + $scoreTiu + $scoreTkp;
        $hasNonZeroSubtests = $scoreTwk > 0 && $scoreTiu > 0 && $scoreTkp > 0;
        $isPassed = $totalScore >= 32 && $hasNonZeroSubtests;

        return [
            'mode' => 'quick_practice',
            'formasi_target' => $formasiTarget,
            'is_passed' => $isPassed,
            'thresholds' => [
                'total' => 32,
                'max_total' => 50,
            ],
            'subtests' => [
                'twk' => ['score' => $scoreTwk, 'min' => 1, 'max' => 15, 'passed' => $scoreTwk > 0],
                'tiu' => ['score' => $scoreTiu, 'min' => 1, 'max' => 15, 'passed' => $scoreTiu > 0],
                'tkp' => ['score' => $scoreTkp, 'min' => 1, 'max' => 20, 'passed' => $scoreTkp > 0],
                'total' => ['score' => $totalScore, 'min' => 32, 'max' => 50, 'passed' => $isPassed],
            ],
        ];
    }

    /**
     * Evaluasi status kelulusan Passing Grade berdasarkan KepmenPANRB Nomor 674 Tahun 2026.
     *
     * @return array{formasi_target: string, is_passed: bool, thresholds: array<string, int>, subtests: array<string, mixed>}
     */
    public function evaluatePassingGrade(string $formasiTarget, int $scoreTwk, int $scoreTiu, int $scoreTkp): array
    {
        $totalScore = $scoreTwk + $scoreTiu + $scoreTkp;

        return match ($formasiTarget) {
            'cumlaude' => [
                'formasi_target' => 'cumlaude',
                'is_passed' => $scoreTiu >= 85 && $totalScore >= 311,
                'thresholds' => [
                    'tiu' => 85,
                    'total' => 311,
                ],
                'subtests' => [
                    'twk' => ['score' => $scoreTwk, 'min' => null, 'passed' => true],
                    'tiu' => ['score' => $scoreTiu, 'min' => 85, 'passed' => $scoreTiu >= 85],
                    'tkp' => ['score' => $scoreTkp, 'min' => null, 'passed' => true],
                    'total' => ['score' => $totalScore, 'min' => 311, 'passed' => $totalScore >= 311],
                ],
            ],
            'disabilitas' => [
                'formasi_target' => 'disabilitas',
                'is_passed' => $scoreTiu >= 60 && $totalScore >= 286,
                'thresholds' => [
                    'tiu' => 60,
                    'total' => 286,
                ],
                'subtests' => [
                    'twk' => ['score' => $scoreTwk, 'min' => null, 'passed' => true],
                    'tiu' => ['score' => $scoreTiu, 'min' => 60, 'passed' => $scoreTiu >= 60],
                    'tkp' => ['score' => $scoreTkp, 'min' => null, 'passed' => true],
                    'total' => ['score' => $totalScore, 'min' => 286, 'passed' => $totalScore >= 286],
                ],
            ],
            default => [
                'formasi_target' => 'umum',
                'is_passed' => $scoreTwk >= 65 && $scoreTiu >= 80 && $scoreTkp >= 166,
                'thresholds' => [
                    'twk' => 65,
                    'tiu' => 80,
                    'tkp' => 166,
                ],
                'subtests' => [
                    'twk' => ['score' => $scoreTwk, 'min' => 65, 'passed' => $scoreTwk >= 65],
                    'tiu' => ['score' => $scoreTiu, 'min' => 80, 'passed' => $scoreTiu >= 80],
                    'tkp' => ['score' => $scoreTkp, 'min' => 166, 'passed' => $scoreTkp >= 166],
                    'total' => ['score' => $totalScore, 'min' => null, 'passed' => $scoreTwk >= 65 && $scoreTiu >= 80 && $scoreTkp >= 166],
                ],
            ],
        };
    }

    /**
     * Susun ringkasan akurasi per sub-kategori materi untuk grafik analisis rapor peserta.
     *
     * @param  Collection<int, Question>  $questions
     * @param  Collection<int, ExamAnswer>  $answersByQuestion
     * @return array<int, array<string, mixed>>
     */
    public function buildTopicBreakdown(Collection $questions, Collection $answersByQuestion): array
    {
        return $questions
            ->groupBy(fn (Question $q) => $q->category.'|'.$q->sub_category)
            ->map(function (Collection $group) use ($answersByQuestion) {
                /** @var Question $first */
                $first = $group->first();
                $totalQuestions = $group->count();
                $maxPossibleScore = $totalQuestions * 5;
                $achievedScore = 0;
                $answeredCount = 0;

                foreach ($group as $question) {
                    /** @var ExamAnswer|null $answer */
                    $answer = $answersByQuestion->get($question->id);
                    if ($answer !== null && $answer->selected_option_id !== null) {
                        $answeredCount++;
                        $achievedScore += (int) $answer->earned_score;
                    }
                }

                return [
                    'category' => $first->category,
                    'sub_category' => $first->sub_category,
                    'total_questions' => $totalQuestions,
                    'answered_count' => $answeredCount,
                    'achieved_score' => $achievedScore,
                    'max_score' => $maxPossibleScore,
                    'accuracy_percentage' => $maxPossibleScore > 0
                        ? round(($achievedScore / $maxPossibleScore) * 100, 1)
                        : 0.0,
                ];
            })
            ->values()
            ->all();
    }
}
