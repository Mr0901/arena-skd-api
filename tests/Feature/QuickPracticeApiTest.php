<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Models\User;
use App\Services\ExamScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class QuickPracticeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_quick_practice_requires_authentication(): void
    {
        $this->postJson('/api/exams/quick-practice/start')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_quick_practice_returns_ordered_10_questions_and_9_minute_timer(): void
    {
        $package = TryoutPackage::create([
            'title' => 'Bank Soal Utama',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        $this->seedQuestions($package->id, 'TWK', 6, 'published');
        $this->seedQuestions($package->id, 'TIU', 6, 'published');
        $this->seedQuestions($package->id, 'TKP', 6, 'published');
        $this->seedQuestions($package->id, 'TWK', 2, 'draft');

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/exams/quick-practice/start')
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.session.session_type', 'quick_practice')
            ->assertJsonPath('data.session.package_id', null)
            ->assertJsonPath('data.is_resumed', false)
            ->assertJsonCount(10, 'data.questions');

        $remaining = $response->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(535, $remaining);
        $this->assertLessThanOrEqual(540, $remaining);

        // Pastikan urutan blok: 1-3 TWK, 4-6 TIU, 7-10 TKP & kunci jawaban tersembunyi
        $questions = $response->json('data.questions');
        $categories = array_column($questions, 'category');
        $this->assertSame(
            ['TWK', 'TWK', 'TWK', 'TIU', 'TIU', 'TIU', 'TKP', 'TKP', 'TKP', 'TKP'],
            $categories
        );
        $this->assertArrayNotHasKey('score_weight', $questions[0]['options'][0]);
        $this->assertArrayNotHasKey('explanation_text', $questions[0]);

        // Memanggil start lagi saat masih berjalan me-resume sesi yang sama
        $sessionId = $response->json('data.session.id');
        $this->postJson('/api/exams/quick-practice/start')
            ->assertOk()
            ->assertJsonPath('data.is_resumed', true)
            ->assertJsonPath('data.session.id', $sessionId);
    }

    public function test_quick_practice_finish_calculates_score_passing_xp_and_daily_streak(): void
    {
        $package = TryoutPackage::create([
            'title' => 'Bank Soal Utama',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        $this->seedQuestions($package->id, 'TWK', 5, 'published');
        $this->seedQuestions($package->id, 'TIU', 5, 'published');
        $this->seedQuestions($package->id, 'TKP', 5, 'published');

        $user = User::factory()->create([
            'xp_points' => 100,
            'current_streak' => 2,
            'last_activity_date' => now()->subDay()->toDateString(),
        ]);
        Sanctum::actingAs($user);

        $startRes = $this->postJson('/api/exams/quick-practice/start')->assertCreated();
        $sessionId = $startRes->json('data.session.id');
        $questions = $startRes->json('data.questions');

        // Jawab: 2 TWK benar (10), 2 TIU benar (10), 4 TKP bobot 4 (16) -> Total = 36 (>= 32, semua subtes > 0)
        $targetWeights = [5, 5, 0, 5, 5, 0, 4, 4, 4, 4];
        foreach ($questions as $idx => $q) {
            $opt = QuestionOption::where('question_id', $q['id'])
                ->where('score_weight', $targetWeights[$idx])
                ->firstOrFail();

            $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
                'question_id' => $q['id'],
                'selected_option_id' => $opt->id,
            ])->assertOk();
        }

        $finishRes = $this->postJson("/api/exams/sessions/{$sessionId}/finish")
            ->assertOk()
            ->assertJsonPath('data.scores.twk', 10)
            ->assertJsonPath('data.scores.tiu', 10)
            ->assertJsonPath('data.scores.tkp', 16)
            ->assertJsonPath('data.scores.total', 36)
            ->assertJsonPath('data.passing_grade.mode', 'quick_practice')
            ->assertJsonPath('data.passing_grade.is_passed', true)
            ->assertJsonPath('data.passing_grade.thresholds.total', 32)
            ->assertJsonPath('data.gamification.current_streak', 3);

        $this->assertGreaterThan(100, $finishRes->json('data.gamification.total_xp'));

        $this->getJson("/api/exams/sessions/{$sessionId}/review")
            ->assertOk()
            ->assertJsonCount(10, 'data.questions')
            ->assertJsonPath('data.passing_grade.mode', 'quick_practice');
    }

    public function test_quick_practice_passing_grade_requires_total_32_and_all_non_zero_subtests(): void
    {
        /** @var ExamScoringService $scoringService */
        $scoringService = app(ExamScoringService::class);

        // Total >= 32 dan semua subtes > 0 -> Lulus
        $this->assertTrue($scoringService->evaluateQuickPracticePassingGrade(10, 10, 12)['is_passed']);
        // Total >= 32 tetapi TIU = 0 (kosong/gagal semua) -> Tidak Lulus
        $this->assertFalse($scoringService->evaluateQuickPracticePassingGrade(15, 0, 20)['is_passed']);
        // Semua subtes > 0 tetapi Total < 32 -> Tidak Lulus
        $this->assertFalse($scoringService->evaluateQuickPracticePassingGrade(5, 5, 20)['is_passed']);
    }

    private function seedQuestions(int $packageId, string $category, int $count, string $status): void
    {
        $weights = $category === 'TKP' ? [5, 4, 3, 2, 1] : [5, 0, 0, 0, 0];

        for ($i = 1; $i <= $count; $i++) {
            $q = Question::create([
                'tryout_package_id' => $packageId,
                'category' => $category,
                'sub_category' => $category === 'TWK' ? 'Integritas' : ($category === 'TIU' ? 'Deret Angka' : 'Profesionalisme'),
                'question_text' => "Soal Kilat {$category} ke-{$i} ({$status})",
                'explanation_text' => "Pembahasan Kilat {$category} ke-{$i}",
                'legal_reference' => 'KepmenPANRB No. 674 Tahun 2026',
                'status' => $status,
            ]);

            foreach (['A', 'B', 'C', 'D', 'E'] as $idx => $label) {
                QuestionOption::create([
                    'question_id' => $q->id,
                    'option_label' => $label,
                    'option_text' => "Opsi {$label}",
                    'score_weight' => $weights[$idx],
                ]);
            }
        }
    }
}
