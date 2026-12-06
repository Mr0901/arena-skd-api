<?php

namespace Tests\Feature;

use App\Models\ExamSession;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Models\User;
use App\Services\ExamScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CbtExamAndScoringApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_cbt_exam_lifecycle_hides_weights_during_exam_and_scores_accurately_on_finish(): void
    {
        $user = User::factory()->create([
            'formasi_target' => 'umum',
            'xp_points' => 100,
            'current_streak' => 2,
            'last_activity_date' => now()->subDay()->toDateString(),
            'is_premium' => false,
        ]);

        $package = TryoutPackage::create([
            'title' => 'Paket Simulasi Uji Coba',
            'description' => 'Paket gratis uji coba CBT',
            'type' => 'mini_quiz',
            'duration_minutes' => 30,
            'is_free' => true,
            'price' => 0,
            'is_active' => true,
        ]);

        // Buat 1 TWK, 1 TIU, 1 TKP berstatus published + 1 soal draft (harus tersembunyi)
        $twk = $this->createQuestionWithOptions($package->id, 'TWK', 'Nasionalisme', 'published', [5, 0, 0, 0, 0]);
        $tiu = $this->createQuestionWithOptions($package->id, 'TIU', 'Numerik - Deret Angka', 'published', [0, 5, 0, 0, 0]);
        $tkp = $this->createQuestionWithOptions($package->id, 'TKP', 'Pelayanan Publik', 'published', [5, 4, 3, 2, 1]);
        $this->createQuestionWithOptions($package->id, 'TWK', 'Integritas', 'draft', [5, 0, 0, 0, 0]);

        Sanctum::actingAs($user);

        // 1. Cek Dashboard & Paket
        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.progress.xp_points', 100)
            ->assertJsonPath('data.progress.current_streak', 2);

        $this->getJson('/api/packages')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.published_questions_count', 3);

        // 2. Start Exam — pastikan score_weight & explanation_text TIDAK BOCOR
        $startResponse = $this->postJson("/api/exams/{$package->id}/start");
        $startResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data.questions');

        $sessionId = $startResponse->json('data.session.id');
        $firstQuestion = $startResponse->json('data.questions.0');
        $this->assertArrayNotHasKey('explanation_text', $firstQuestion);
        $this->assertArrayNotHasKey('legal_reference', $firstQuestion);
        $this->assertArrayNotHasKey('youtube_video_id', $firstQuestion);
        $this->assertArrayNotHasKey('score_weight', $firstQuestion['options'][0]);

        // 3. Review sebelum ujian selesai wajib ditolak (403)
        $this->getJson("/api/exams/sessions/{$sessionId}/review")
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        // 4. Jawab soal: TWK benar (+5), TIU salah (0), TKP bobot 4 (+4)
        $twkCorrectOption = $twk->options()->where('score_weight', 5)->firstOrFail();
        $tiuWrongOption = $tiu->options()->where('score_weight', 0)->firstOrFail();
        $tkpOption4 = $tkp->options()->where('score_weight', 4)->firstOrFail();

        $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
            'question_id' => $twk->id,
            'selected_option_id' => $twkCorrectOption->id,
            'is_doubtful' => false,
        ])->assertOk();

        $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
            'question_id' => $tiu->id,
            'selected_option_id' => $tiuWrongOption->id,
            'is_doubtful' => true,
        ])->assertOk()->assertJsonPath('data.is_doubtful', true);

        $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
            'question_id' => $tkp->id,
            'selected_option_id' => $tkpOption4->id,
            'is_doubtful' => false,
        ])->assertOk();

        // 5. Finish Exam — verifikasi kalkulasi skor, passing grade, XP & Streak
        $finishResponse = $this->postJson("/api/exams/sessions/{$sessionId}/finish");
        $finishResponse
            ->assertOk()
            ->assertJsonPath('data.scores.twk', 5)
            ->assertJsonPath('data.scores.tiu', 0)
            ->assertJsonPath('data.scores.tkp', 4)
            ->assertJsonPath('data.scores.total', 9)
            ->assertJsonPath('data.passing_grade.is_passed', false)
            ->assertJsonPath('data.gamification.current_streak', 3)
            ->assertJsonPath('data.gamification.xp_earned', 25);

        // Finish ulang wajib ditolak (422)
        $this->postJson("/api/exams/sessions/{$sessionId}/finish")
            ->assertStatus(422);

        // 6. Review setelah selesai — score_weight, explanation_text, legal_reference, youtube_video_id tersedia
        $reviewResponse = $this->getJson("/api/exams/sessions/{$sessionId}/review");
        $reviewResponse
            ->assertOk()
            ->assertJsonCount(3, 'data.questions');

        $reviewedFirst = $reviewResponse->json('data.questions.0');
        $this->assertArrayHasKey('explanation_text', $reviewedFirst);
        $this->assertArrayHasKey('legal_reference', $reviewedFirst);
        $this->assertArrayHasKey('youtube_video_id', $reviewedFirst);
        $this->assertArrayHasKey('score_weight', $reviewedFirst['options'][0]);
        $this->assertSame(5, $reviewedFirst['user_answer']['earned_score']);

        // 7. Lapor soal keliru
        $this->postJson("/api/questions/{$twk->id}/report", [
            'reason' => 'Terdapat kekeliruan penulisan tahun pada pembahasan.',
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'open')
            ->assertJsonPath('data.question_id', $twk->id);
    }

    public function test_answer_is_rejected_when_session_is_expired_or_option_mismatched(): void
    {
        $user = User::factory()->create();
        $package = TryoutPackage::create([
            'title' => 'Paket Tes Waktu',
            'type' => 'mini_quiz',
            'duration_minutes' => 10,
            'is_free' => true,
            'is_active' => true,
        ]);

        $q1 = $this->createQuestionWithOptions($package->id, 'TWK', 'Nasionalisme', 'published', [5, 0, 0, 0, 0]);
        $q2 = $this->createQuestionWithOptions($package->id, 'TIU', 'Silogisme', 'published', [5, 0, 0, 0, 0]);

        $session = ExamSession::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'started_at' => now()->subMinutes(5),
            'expires_at' => now()->addMinutes(5),
        ]);

        Sanctum::actingAs($user);

        // Opsi milik q2 tidak boleh dikirim untuk q1
        $q2Option = $q2->options()->firstOrFail();
        $this->postJson("/api/exams/sessions/{$session->id}/answer", [
            'question_id' => $q1->id,
            'selected_option_id' => $q2Option->id,
        ])->assertStatus(422);

        // Sesi kedaluwarsa tidak bisa menerima jawaban
        $session->update(['expires_at' => now()->subSecond()]);
        $q1Option = $q1->options()->firstOrFail();
        $this->postJson("/api/exams/sessions/{$session->id}/answer", [
            'question_id' => $q1->id,
            'selected_option_id' => $q1Option->id,
        ])->assertStatus(422);
    }

    public function test_passing_grade_rules_match_kepmenpanrb_674_2026_for_all_formations(): void
    {
        /** @var ExamScoringService $scoringService */
        $scoringService = app(ExamScoringService::class);

        // Formasi Umum: TWK >= 65, TIU >= 80, TKP >= 166
        $this->assertTrue($scoringService->evaluatePassingGrade('umum', 65, 80, 166)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('umum', 140, 75, 220)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('umum', 60, 150, 220)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('umum', 100, 120, 165)['is_passed']);

        // Formasi Cumlaude: TIU >= 85, Total >= 311
        $this->assertTrue($scoringService->evaluatePassingGrade('cumlaude', 50, 85, 176)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('cumlaude', 120, 80, 200)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('cumlaude', 50, 85, 175)['is_passed']);

        // Formasi Disabilitas: TIU >= 60, Total >= 286
        $this->assertTrue($scoringService->evaluatePassingGrade('disabilitas', 50, 60, 176)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('disabilitas', 100, 55, 200)['is_passed']);
        $this->assertFalse($scoringService->evaluatePassingGrade('disabilitas', 50, 60, 175)['is_passed']);
    }

    public function test_full_package_duration_and_active_session_resume_prevent_timer_reset(): void
    {
        $package = TryoutPackage::create([
            'title' => 'Simulasi CAT BKN 110 Soal',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        $question = $this->createQuestionWithOptions($package->id, 'TWK', 'Nasionalisme', 'published', [5, 0, 0, 0, 0]);
        $option = $question->options()->firstOrFail();

        // 1. Formasi Umum -> 100 menit (6000 detik), dan refresh/panggil start lagi me-resume sesi yang sama
        $umumUser = User::factory()->create(['formasi_target' => 'umum']);
        Sanctum::actingAs($umumUser);

        $firstStart = $this->postJson("/api/exams/{$package->id}/start")
            ->assertCreated()
            ->assertJsonPath('data.is_resumed', false);

        $sessionId = $firstStart->json('data.session.id');
        $remainingFirst = $firstStart->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(5995, $remainingFirst);
        $this->assertLessThanOrEqual(6000, $remainingFirst);

        // Simpan jawaban sementara
        $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
            'question_id' => $question->id,
            'selected_option_id' => $option->id,
            'is_doubtful' => true,
        ])->assertOk();

        // Simulasikan waktu berlalu 120 detik lalu user me-refresh dan memanggil start lagi
        ExamSession::whereKey($sessionId)->update([
            'started_at' => now()->subSeconds(120),
            'expires_at' => now()->addSeconds(5880),
        ]);

        $resumeResponse = $this->postJson("/api/exams/{$package->id}/start")
            ->assertOk()
            ->assertJsonPath('data.is_resumed', true)
            ->assertJsonPath('data.session.id', $sessionId)
            ->assertJsonPath('data.saved_answers.0.question_id', $question->id)
            ->assertJsonPath('data.saved_answers.0.selected_option_id', $option->id)
            ->assertJsonPath('data.saved_answers.0.is_doubtful', true);

        $remainingResumed = $resumeResponse->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(5875, $remainingResumed);
        $this->assertLessThanOrEqual(5880, $remainingResumed);

        // 2. Formasi Cumlaude -> 100 menit (6000 detik)
        $cumlaudeUser = User::factory()->create(['formasi_target' => 'cumlaude']);
        Sanctum::actingAs($cumlaudeUser);
        $cumlaudeStart = $this->postJson("/api/exams/{$package->id}/start")->assertCreated();
        $this->assertGreaterThanOrEqual(5995, $cumlaudeStart->json('data.session.remaining_seconds'));
        $this->assertLessThanOrEqual(6000, $cumlaudeStart->json('data.session.remaining_seconds'));

        // 3. Formasi Disabilitas -> 130 menit (7800 detik)
        $disabilitasUser = User::factory()->create(['formasi_target' => 'disabilitas']);
        Sanctum::actingAs($disabilitasUser);
        $disabilitasStart = $this->postJson("/api/exams/{$package->id}/start")->assertCreated();
        $this->assertGreaterThanOrEqual(7795, $disabilitasStart->json('data.session.remaining_seconds'));
        $this->assertLessThanOrEqual(7800, $disabilitasStart->json('data.session.remaining_seconds'));
    }

    /**
     * @param  array<int, int>  $weights
     */
    private function createQuestionWithOptions(
        int $packageId,
        string $category,
        string $subCategory,
        string $status,
        array $weights
    ): Question {
        $question = Question::create([
            'tryout_package_id' => $packageId,
            'category' => $category,
            'sub_category' => $subCategory,
            'question_text' => "Contoh pertanyaan {$category} - {$subCategory}",
            'explanation_text' => "Pembahasan resmi {$category}",
            'legal_reference' => 'KepmenPANRB No. 674 Tahun 2026',
            'youtube_video_id' => 'abc123XYZ',
            'status' => $status,
        ]);

        foreach (['A', 'B', 'C', 'D', 'E'] as $index => $label) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_label' => $label,
                'option_text' => "Opsi {$label}",
                'score_weight' => $weights[$index],
            ]);
        }

        return $question;
    }
}
