<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveExamAnswerRequest;
use App\Http\Resources\ExamQuestionResource;
use App\Http\Resources\ExamSessionResource;
use App\Http\Resources\ReviewQuestionResource;
use App\Http\Resources\TryoutPackageResource;
use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Services\ExamScoringService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ExamController extends Controller
{
    use ApiResponse;

    /**
     * Parameter resmi latihan per subtes (jumlah soal acak & durasi proporsional CAT BKN).
     *
     * @var array<string, array{count: int, duration_minutes: int}>
     */
    private const SUBTEST_CONFIG = [
        'TWK' => ['count' => 30, 'duration_minutes' => 27],
        'TIU' => ['count' => 35, 'duration_minutes' => 32],
        'TKP' => ['count' => 45, 'duration_minutes' => 41],
    ];

    /**
     * Komposisi soal dan durasi resmi Latihan Kilat 10 Soal Campuran (9 menit).
     *
     * @var array<string, int>
     */
    private const QUICK_PRACTICE_COMPOSITION = [
        'TWK' => 3,
        'TIU' => 3,
        'TKP' => 4,
    ];

    private const QUICK_PRACTICE_DURATION_MINUTES = 9;

    /**
     * Mulai sesi Latihan Kilat 10 Soal Campuran (3 TWK, 3 TIU, 4 TKP) berdurasi 9 menit.
     */
    public function startQuickPractice(Request $request): JsonResponse
    {
        $user = $request->user();

        $activeSession = ExamSession::query()
            ->where('user_id', $user->id)
            ->where('session_type', 'quick_practice')
            ->whereNull('finished_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if ($activeSession !== null) {
            $questions = $this->loadSessionQuestions($activeSession);
            $savedAnswers = $this->loadSavedAnswers($activeSession->id);

            return $this->successResponse([
                'session' => new ExamSessionResource($activeSession),
                'questions' => ExamQuestionResource::collection($questions),
                'saved_answers' => $savedAnswers,
                'is_resumed' => true,
            ], 'Melanjutkan sesi Latihan Kilat yang sedang berjalan.');
        }

        // Tarik soal acak per blok subtes lalu susun berurutan: 1-3 (TWK), 4-6 (TIU), 7-10 (TKP)
        $questions = collect();
        foreach (self::QUICK_PRACTICE_COMPOSITION as $category => $limit) {
            $subset = Question::query()
                ->published()
                ->where('category', $category)
                ->with('options')
                ->inRandomOrder()
                ->limit($limit)
                ->get();

            $questions = $questions->concat($subset);
        }
        $questions = $questions->values();

        if ($questions->isEmpty()) {
            return $this->errorResponse(
                'Belum tersedia soal berstatus published untuk Latihan Kilat.',
                422
            );
        }

        $startedAt = now();
        $expiresAt = $startedAt->copy()->addMinutes(self::QUICK_PRACTICE_DURATION_MINUTES);

        $session = ExamSession::create([
            'user_id' => $user->id,
            'package_id' => null,
            'session_type' => 'quick_practice',
            'subtest_category' => null,
            'question_ids' => $questions->pluck('id')->values()->all(),
            'started_at' => $startedAt,
            'expires_at' => $expiresAt,
        ]);

        return $this->successResponse([
            'session' => new ExamSessionResource($session),
            'questions' => ExamQuestionResource::collection($questions),
            'saved_answers' => [],
            'is_resumed' => false,
        ], 'Sesi Latihan Kilat 10 Soal berhasil dimulai.', 201);
    }

    /**
     * Mulai sesi latihan khusus per subtes (TWK, TIU, atau TKP) secara dinamis & acak.
     */
    public function startSubtest(Request $request, string $category): JsonResponse
    {
        $normalizedCategory = strtoupper(trim($category));

        if (! array_key_exists($normalizedCategory, self::SUBTEST_CONFIG)) {
            return $this->errorResponse(
                'Kategori subtes tidak valid. Pilih TWK, TIU, atau TKP.',
                422,
                ['category' => ['Kategori subtes harus berupa TWK, TIU, atau TKP.']]
            );
        }

        $user = $request->user();
        $config = self::SUBTEST_CONFIG[$normalizedCategory];

        // Jika masih ada sesi latihan subtes yang sama sedang berjalan, lanjutkan agar timer tidak reset
        $activeSession = ExamSession::query()
            ->where('user_id', $user->id)
            ->where('session_type', 'subtest')
            ->where('subtest_category', $normalizedCategory)
            ->whereNull('finished_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if ($activeSession !== null) {
            $questions = $this->loadSessionQuestions($activeSession);
            $savedAnswers = $this->loadSavedAnswers($activeSession->id);

            return $this->successResponse([
                'session' => new ExamSessionResource($activeSession),
                'questions' => ExamQuestionResource::collection($questions),
                'saved_answers' => $savedAnswers,
                'is_resumed' => true,
            ], "Melanjutkan sesi latihan subtes {$normalizedCategory} yang sedang berjalan.");
        }

        $questions = Question::query()
            ->published()
            ->where('category', $normalizedCategory)
            ->with('options')
            ->inRandomOrder()
            ->limit($config['count'])
            ->get();

        if ($questions->isEmpty()) {
            return $this->errorResponse(
                "Belum tersedia soal berstatus published untuk subtes {$normalizedCategory}.",
                422
            );
        }

        $startedAt = now();
        $expiresAt = $startedAt->copy()->addMinutes($config['duration_minutes']);

        $session = ExamSession::create([
            'user_id' => $user->id,
            'package_id' => null,
            'session_type' => 'subtest',
            'subtest_category' => $normalizedCategory,
            'question_ids' => $questions->pluck('id')->values()->all(),
            'started_at' => $startedAt,
            'expires_at' => $expiresAt,
        ]);

        return $this->successResponse([
            'session' => new ExamSessionResource($session),
            'questions' => ExamQuestionResource::collection($questions),
            'saved_answers' => [],
            'is_resumed' => false,
        ], "Sesi latihan subtes {$normalizedCategory} berhasil dimulai.", 201);
    }

    /**
     * Mulai sesi ujian baru untuk paket tryout tertentu dan kembalikan daftar soal
     * tanpa membocorkan score_weight maupun explanation_text.
     */
    public function start(Request $request, TryoutPackage $package): JsonResponse
    {
        $user = $request->user();

        if (! $package->is_active) {
            return $this->errorResponse('Paket tryout sedang tidak aktif.', 404);
        }

        if (! $package->is_free && ! $user->is_premium) {
            return $this->errorResponse('Paket ini khusus untuk pengguna Premium.', 403);
        }

        $now = now();
        if (($package->start_at !== null && $now->lt($package->start_at))
            || ($package->end_at !== null && $now->gt($package->end_at))) {
            return $this->errorResponse('Jadwal pelaksanaan tryout belum dibuka atau sudah berakhir.', 422);
        }

        $questions = $this->loadPublishedQuestions($package->id);

        if ($questions->isEmpty()) {
            return $this->errorResponse('Paket tryout belum memiliki soal berstatus published.', 422);
        }

        // Jika masih ada sesi berjalan (belum selesai & belum kedaluwarsa), kembalikan sesi tersebut
        // agar timer server tidak ter-reset saat browser di-refresh atau aplikasi dibuka ulang.
        $activeSession = ExamSession::query()
            ->where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->where('session_type', 'package')
            ->whereNull('finished_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if ($activeSession !== null) {
            $activeSession->setRelation('package', $package);

            $savedAnswers = $this->loadSavedAnswers($activeSession->id);

            return $this->successResponse([
                'session' => new ExamSessionResource($activeSession),
                'questions' => ExamQuestionResource::collection($questions),
                'saved_answers' => $savedAnswers,
                'is_resumed' => true,
            ], 'Melanjutkan sesi ujian yang sedang berjalan.');
        }

        $durationMinutes = $this->resolveExamDurationMinutes($package, $questions->count(), $user->formasi_target ?? 'umum');

        $startedAt = now();
        $expiresAt = $startedAt->copy()->addMinutes($durationMinutes);

        $session = ExamSession::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'session_type' => 'package',
            'started_at' => $startedAt,
            'expires_at' => $expiresAt,
        ]);

        $session->setRelation('package', $package);

        return $this->successResponse([
            'session' => new ExamSessionResource($session),
            'questions' => ExamQuestionResource::collection($questions),
            'saved_answers' => [],
            'is_resumed' => false,
        ], 'Sesi ujian berhasil dimulai.', 201);
    }

    /**
     * Ambil daftar soal serta progres jawaban sementara pada sesi ujian yang sedang berlangsung.
     */
    public function questions(Request $request, ExamSession $session): JsonResponse
    {
        if ((int) $session->user_id !== (int) $request->user()->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke sesi ujian ini.', 403);
        }

        if ($session->finished_at !== null) {
            return $this->errorResponse('Sesi ujian telah selesai. Gunakan endpoint review untuk melihat pembahasan.', 422);
        }

        if ($session->package_id !== null) {
            $session->load('package');
        }
        $questions = $this->loadSessionQuestions($session);
        $savedAnswers = $this->loadSavedAnswers($session->id);

        return $this->successResponse([
            'session' => new ExamSessionResource($session),
            'questions' => ExamQuestionResource::collection($questions),
            'saved_answers' => $savedAnswers,
        ], 'Daftar soal sesi ujian berhasil diambil.');
    }

    /**
     * Simpan atau perbarui jawaban sementara per soal beserta status ragu-ragu.
     */
    public function answer(SaveExamAnswerRequest $request, ExamSession $session): JsonResponse
    {
        if ((int) $session->user_id !== (int) $request->user()->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke sesi ujian ini.', 403);
        }

        if ($session->finished_at !== null) {
            return $this->errorResponse('Sesi ujian sudah ditutup sehingga jawaban tidak dapat diubah.', 422);
        }

        if (now()->greaterThan($session->expires_at)) {
            return $this->errorResponse('Waktu ujian telah habis. Silakan selesaikan sesi ujian.', 422);
        }

        $validated = $request->validated();

        $questionQuery = Question::query()
            ->whereKey($validated['question_id'])
            ->published();

        if ($session->usesStoredQuestionIds()) {
            $allowedIds = array_map('intval', $session->question_ids ?? []);
            if (! in_array((int) $validated['question_id'], $allowedIds, true)) {
                return $this->errorResponse('Soal tidak terdaftar pada sesi latihan ini.', 422);
            }
            $question = $questionQuery->first();
        } else {
            $question = $questionQuery
                ->where('tryout_package_id', $session->package_id)
                ->first();
        }

        if ($question === null) {
            return $this->errorResponse('Soal tidak terdaftar pada paket sesi ujian ini.', 422);
        }

        $selectedOptionId = $validated['selected_option_id'] ?? null;
        if ($selectedOptionId !== null) {
            $optionExists = QuestionOption::query()
                ->whereKey($selectedOptionId)
                ->where('question_id', $question->id)
                ->exists();

            if (! $optionExists) {
                return $this->errorResponse(
                    'Opsi jawaban yang dipilih tidak sesuai dengan soal terkait.',
                    422,
                    ['selected_option_id' => ['Opsi bukan bagian dari soal yang dimaksud.']]
                );
            }
        }

        $answer = ExamAnswer::updateOrCreate(
            [
                'session_id' => $session->id,
                'question_id' => $question->id,
            ],
            [
                'selected_option_id' => $selectedOptionId,
                'is_doubtful' => (bool) ($validated['is_doubtful'] ?? false),
                'earned_score' => 0,
            ]
        );

        $remainingSeconds = max(0, (int) now()->diffInSeconds($session->expires_at, false));

        return $this->successResponse([
            'session_id' => $session->id,
            'question_id' => $answer->question_id,
            'selected_option_id' => $answer->selected_option_id,
            'is_doubtful' => $answer->is_doubtful,
            'remaining_seconds' => $remainingSeconds,
        ], 'Jawaban berhasil disimpan.');
    }

    /**
     * Kunci sesi ujian, hitung skor TWK/TIU/TKP, evaluasi passing grade,
     * perbarui XP & Daily Streak, dan kembalikan rapor hasil lengkap.
     */
    public function finish(Request $request, ExamSession $session, ExamScoringService $scoringService): JsonResponse
    {
        if ((int) $session->user_id !== (int) $request->user()->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke sesi ujian ini.', 403);
        }

        $result = $scoringService->finishSession($session);
        /** @var ExamSession $finishedSession */
        $finishedSession = $result['session'];

        return $this->successResponse([
            'session' => new ExamSessionResource($finishedSession),
            'package' => $finishedSession->package ? new TryoutPackageResource($finishedSession->package) : null,
            'scores' => [
                'twk' => $finishedSession->score_twk,
                'tiu' => $finishedSession->score_tiu,
                'tkp' => $finishedSession->score_tkp,
                'total' => $finishedSession->total_score,
            ],
            'passing_grade' => $result['passing_grade'],
            'topic_breakdown' => $result['topic_breakdown'],
            'gamification' => $result['gamification'],
        ], 'Ujian berhasil diselesaikan. Rapor hasil telah diterbitkan.');
    }

    /**
     * Tampilkan pembahasan lengkap beserta bobot skor, dasar hukum, dan video YouTube
     * setelah sesi ujian selesai.
     */
    public function review(Request $request, ExamSession $session, ExamScoringService $scoringService): JsonResponse
    {
        $user = $request->user();

        if ((int) $session->user_id !== (int) $user->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke pembahasan sesi ini.', 403);
        }

        if ($session->finished_at === null) {
            return $this->errorResponse('Pembahasan hanya dapat diakses setelah sesi ujian diselesaikan.', 403);
        }

        if ($session->package_id !== null) {
            $session->load('package');
        }
        $questions = $this->loadSessionQuestions($session);

        $answersByQuestion = ExamAnswer::query()
            ->where('session_id', $session->id)
            ->get()
            ->keyBy('question_id');

        $questions->each(function (Question $question) use ($answersByQuestion): void {
            $question->setAttribute('exam_answer', $answersByQuestion->get($question->id));
        });

        if ($session->isSubtest()) {
            $passingGrade = $scoringService->evaluateSubtestPassingGrade(
                (string) $session->subtest_category,
                (int) $session->total_score,
                $user->formasi_target ?? 'umum'
            );
        } elseif ($session->isQuickPractice()) {
            $passingGrade = $scoringService->evaluateQuickPracticePassingGrade(
                $session->score_twk,
                $session->score_tiu,
                $session->score_tkp,
                $user->formasi_target ?? 'umum'
            );
        } else {
            $passingGrade = $scoringService->evaluatePassingGrade(
                $user->formasi_target ?? 'umum',
                $session->score_twk,
                $session->score_tiu,
                $session->score_tkp
            );
        }

        $topicBreakdown = $scoringService->buildTopicBreakdown($questions, $answersByQuestion);

        return $this->successResponse([
            'session' => new ExamSessionResource($session),
            'passing_grade' => $passingGrade,
            'topic_breakdown' => $topicBreakdown,
            'questions' => ReviewQuestionResource::collection($questions),
        ], 'Pembahasan soal berhasil diambil.');
    }

    /**
     * Tentukan durasi ujian (menit) sesuai standar CAT BKN KepmenPANRB 674/2026:
     * Paket penuh (110 soal atau tipe cat_full) = 130 menit khusus disabilitas, 100 menit umum/cumlaude.
     */
    private function resolveExamDurationMinutes(TryoutPackage $package, int $questionCount, string $formasiTarget): int
    {
        if ($package->type === 'cat_full' || $questionCount >= 110) {
            return $formasiTarget === 'disabilitas' ? 130 : 100;
        }

        return $package->duration_minutes;
    }

    /**
     * Ambil daftar jawaban sementara yang sudah tersimpan pada sesi ujian.
     */
    private function loadSavedAnswers(int $sessionId): Collection
    {
        return ExamAnswer::query()
            ->where('session_id', $sessionId)
            ->get(['question_id', 'selected_option_id', 'is_doubtful'])
            ->map(static fn (ExamAnswer $answer): array => [
                'question_id' => $answer->question_id,
                'selected_option_id' => $answer->selected_option_id,
                'is_doubtful' => $answer->is_doubtful,
            ])
            ->values();
    }

    /**
     * Muat soal untuk sesi reguler maupun sesi latihan per subtes sesuai urutan tersimpan.
     *
     * @return Collection<int, Question>
     */
    private function loadSessionQuestions(ExamSession $session): Collection
    {
        if ($session->usesStoredQuestionIds()) {
            $orderedIds = array_map('intval', $session->question_ids ?? []);
            if ($orderedIds === []) {
                return collect();
            }

            $questionsById = Question::query()
                ->whereIn('id', $orderedIds)
                ->published()
                ->with('options')
                ->get()
                ->keyBy('id');

            return collect($orderedIds)
                ->map(static fn (int $id): ?Question => $questionsById->get($id))
                ->filter()
                ->values();
        }

        return $this->loadPublishedQuestions((int) $session->package_id);
    }

    /**
     * Ambil soal berstatus published terurut berdasarkan urutan resmi SKD: TWK -> TIU -> TKP.
     *
     * @return Collection<int, Question>
     */
    private function loadPublishedQuestions(int $packageId): Collection
    {
        return Question::query()
            ->where('tryout_package_id', $packageId)
            ->published()
            ->with('options')
            ->orderByRaw("FIELD(category, 'TWK', 'TIU', 'TKP')")
            ->orderBy('id')
            ->get();
    }
}
