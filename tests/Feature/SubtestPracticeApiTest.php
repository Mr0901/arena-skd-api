<?php

namespace Tests\Feature;

use App\Models\ExamSession;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SubtestPracticeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_subtest_start_rejects_invalid_category(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/exams/subtest/matematika/start')
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['category']]);
    }

    public function test_subtest_start_enforces_exact_counts_and_durations_case_insensitively_without_colliding_with_full_cat(): void
    {
        $package = TryoutPackage::create([
            'title' => 'Simulasi CAT Full',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        // Seed lebih banyak dari kuota (32 TWK, 37 TIU, 47 TKP) + 2 soal draft yang harus diabaikan
        $this->seedQuestions($package->id, 'TWK', 32, 'published');
        $this->seedQuestions($package->id, 'TWK', 2, 'draft');
        $this->seedQuestions($package->id, 'TIU', 37, 'published');
        $this->seedQuestions($package->id, 'TKP', 47, 'published');

        $user = User::factory()->create(['formasi_target' => 'umum']);
        Sanctum::actingAs($user);

        // Mulai sesi paket CAT penuh lebih dahulu agar dipastikan tidak bentrok dengan subtest
        $fullStart = $this->postJson("/api/exams/{$package->id}/start")
            ->assertCreated()
            ->assertJsonPath('data.session.session_type', 'package');
        $fullSessionId = $fullStart->json('data.session.id');

        // 1. TWK (lowercase): 30 soal, 27 menit (1620 detik)
        $twkStart = $this->postJson('/api/exams/subtest/twk/start')
            ->assertCreated()
            ->assertJsonPath('data.session.session_type', 'subtest')
            ->assertJsonPath('data.session.subtest_category', 'TWK')
            ->assertJsonPath('data.session.package_id', null)
            ->assertJsonCount(30, 'data.questions');

        $this->assertNotSame($fullSessionId, $twkStart->json('data.session.id'));
        $twkRemaining = $twkStart->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(1615, $twkRemaining);
        $this->assertLessThanOrEqual(1620, $twkRemaining);
        $this->assertArrayNotHasKey('score_weight', $twkStart->json('data.questions.0.options.0'));
        $this->assertArrayNotHasKey('explanation_text', $twkStart->json('data.questions.0'));

        // 2. TIU (mixed case): 35 soal, 32 menit (1920 detik)
        $tiuStart = $this->postJson('/api/exams/subtest/Tiu/start')
            ->assertCreated()
            ->assertJsonPath('data.session.subtest_category', 'TIU')
            ->assertJsonCount(35, 'data.questions');

        $tiuRemaining = $tiuStart->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(1915, $tiuRemaining);
        $this->assertLessThanOrEqual(1920, $tiuRemaining);

        // 3. TKP (lowercase): 45 soal, 41 menit (2460 detik)
        $tkpStart = $this->postJson('/api/exams/subtest/tkp/start')
            ->assertCreated()
            ->assertJsonPath('data.session.subtest_category', 'TKP')
            ->assertJsonCount(45, 'data.questions');

        $tkpRemaining = $tkpStart->json('data.session.remaining_seconds');
        $this->assertGreaterThanOrEqual(2455, $tkpRemaining);
        $this->assertLessThanOrEqual(2460, $tkpRemaining);
    }

    public function test_subtest_answer_finish_passing_grade_xp_and_review(): void
    {
        $package = TryoutPackage::create([
            'title' => 'Bank Soal Utama',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        $this->seedQuestions($package->id, 'TWK', 30, 'published');
        $tiuOutsideQuestion = $this->seedQuestions($package->id, 'TIU', 1, 'published')[0];

        $user = User::factory()->create([
            'formasi_target' => 'umum',
            'xp_points' => 50,
            'current_streak' => 0,
        ]);
        Sanctum::actingAs($user);

        $startRes = $this->postJson('/api/exams/subtest/TWK/start')->assertCreated();
        $sessionId = $startRes->json('data.session.id');
        $questions = $startRes->json('data.questions');

        // Soal TIU di luar sesi TWK wajib ditolak
        $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
            'question_id' => $tiuOutsideQuestion->id,
            'selected_option_id' => $tiuOutsideQuestion->options()->firstOrFail()->id,
        ])->assertStatus(422);

        // Jawab benar 13 soal TWK -> skor = 13 x 5 = 65 (tepat memenuhi ambang batas TWK >= 65)
        for ($i = 0; $i < 13; $i++) {
            $qId = $questions[$i]['id'];
            $correctOption = QuestionOption::where('question_id', $qId)
                ->where('score_weight', 5)
                ->firstOrFail();

            $this->postJson("/api/exams/sessions/{$sessionId}/answer", [
                'question_id' => $qId,
                'selected_option_id' => $correctOption->id,
                'is_doubtful' => false,
            ])->assertOk();
        }

        $finishRes = $this->postJson("/api/exams/sessions/{$sessionId}/finish")
            ->assertOk()
            ->assertJsonPath('data.scores.twk', 65)
            ->assertJsonPath('data.scores.tiu', 0)
            ->assertJsonPath('data.scores.tkp', 0)
            ->assertJsonPath('data.scores.total', 65)
            ->assertJsonPath('data.passing_grade.mode', 'subtest')
            ->assertJsonPath('data.passing_grade.subtest_category', 'TWK')
            ->assertJsonPath('data.passing_grade.is_passed', true)
            ->assertJsonPath('data.passing_grade.subtests.twk.min', 65)
            ->assertJsonPath('data.passing_grade.subtests.twk.passed', true);

        // XP bertambah dan tercatat ke riwayat latihan user
        $this->assertGreaterThan(50, $finishRes->json('data.gamification.total_xp'));
        $this->assertSame(1, $finishRes->json('data.gamification.current_streak'));
        $this->assertDatabaseHas('exam_sessions', [
            'id' => $sessionId,
            'session_type' => 'subtest',
            'subtest_category' => 'TWK',
            'score_twk' => 65,
            'total_score' => 65,
            'is_passed' => true,
        ]);

        // Review mengembalikan 30 soal beserta pembahasan dan bobot skor
        $this->getJson("/api/exams/sessions/{$sessionId}/review")
            ->assertOk()
            ->assertJsonCount(30, 'data.questions')
            ->assertJsonPath('data.passing_grade.is_passed', true);
    }

    /**
     * @return list<Question>
     */
    private function seedQuestions(int $packageId, string $category, int $count, string $status): array
    {
        $weights = $category === 'TKP' ? [5, 4, 3, 2, 1] : [5, 0, 0, 0, 0];
        $created = [];

        for ($i = 1; $i <= $count; $i++) {
            $q = Question::create([
                'tryout_package_id' => $packageId,
                'category' => $category,
                'sub_category' => $category === 'TWK' ? 'Nasionalisme' : ($category === 'TIU' ? 'Silogisme' : 'Pelayanan Publik'),
                'question_text' => "Soal {$category} ke-{$i} ({$status})",
                'explanation_text' => "Pembahasan {$category} ke-{$i}",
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

            $created[] = $q;
        }

        return $created;
    }
}
