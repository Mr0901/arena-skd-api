<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Models\User;
use App\Services\ExplanationFormatter;
use Database\Seeders\BatchSoalSkd2Seeder;
use Database\Seeders\BatchSoalSkd3Seeder;
use Database\Seeders\BatchSoalSkdSeeder;
use Database\Seeders\FormatPembahasanSeeder;
use Database\Seeders\TryoutSampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StructuredExplanationTest extends TestCase
{
    use RefreshDatabase;

    public function test_explanation_formatter_formats_and_parses_preserving_bold_step_prefixes(): void
    {
        $formatter = app(ExplanationFormatter::class);

        $formatted = $formatter->format(
            'Jawaban benar adalah Opsi C (Opsi C).',
            [
                '**Ayat (1)** membahas negara kesatuan.',
                '**0,375** diubah menjadi **3/8**.',
            ],
            'Opsi lainnya keliru menurut kaidah.',
            'Hafalkan pecahan perdelapan.'
        );

        $parsed = $formatter->parse($formatted);

        $this->assertSame('Jawaban benar adalah Opsi C (Opsi C).', $parsed['core_answer']);
        $this->assertSame([
            '**Ayat (1)** membahas negara kesatuan.',
            '**0,375** diubah menjadi **3/8**.',
        ], $parsed['step_by_step']);
        $this->assertSame('Opsi lainnya keliru menurut kaidah.', $parsed['distractor_notes']);
        $this->assertSame('Hafalkan pecahan perdelapan.', $parsed['quick_tip']);

        // Fallback untuk format paragraf lama tanpa penanda tetap aman
        $legacyParsed = $formatter->parse('Kalimat inti pertama. Kalimat penjelas kedua. Kalimat ketiga.');
        $this->assertSame('Kalimat inti pertama.', $legacyParsed['core_answer']);
        $this->assertSame(['Kalimat penjelas kedua.', 'Kalimat ketiga.'], $legacyParsed['step_by_step']);
        $this->assertSame('', $legacyParsed['distractor_notes']);
        $this->assertSame('', $legacyParsed['quick_tip']);
    }

    public function test_review_endpoint_returns_explanation_structured_and_start_endpoint_does_not_leak_it(): void
    {
        $user = User::factory()->create(['formasi_target' => 'umum']);

        $package = TryoutPackage::create([
            'title' => 'Paket Uji Terstruktur',
            'type' => 'mini_quiz',
            'duration_minutes' => 15,
            'is_free' => true,
            'is_active' => true,
        ]);

        $formatter = app(ExplanationFormatter::class);
        $question = Question::create([
            'tryout_package_id' => $package->id,
            'category' => 'TWK',
            'sub_category' => 'Empat Konsensus Kebangsaan',
            'question_text' => 'Indonesia adalah negara...',
            'explanation_text' => $formatter->format(
                'Pasal 1 ayat (3) menegaskan Indonesia negara hukum (Opsi B).',
                [
                    'Rujuk **Pasal 1 ayat (3) UUD 1945**.',
                    '**Rechtsstaat** berarti negara hukum.',
                ],
                'Opsi A dari ayat (1), Opsi C dari ayat (2).',
                'Trias Pasal 1: Kesatuan, Kedaulatan, Hukum.'
            ),
            'legal_reference' => 'Pasal 1 ayat (3) UUD 1945',
            'status' => 'published',
        ]);

        foreach ([['A', 0], ['B', 5], ['C', 0], ['D', 0], ['E', 0]] as [$label, $weight]) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_label' => $label,
                'option_text' => "Opsi {$label}",
                'score_weight' => $weight,
            ]);
        }

        Sanctum::actingAs($user);

        $startResponse = $this->postJson("/api/exams/{$package->id}/start")->assertCreated();
        $firstQuestion = $startResponse->json('data.questions.0');
        $this->assertArrayNotHasKey('explanation_text', $firstQuestion);
        $this->assertArrayNotHasKey('explanation_structured', $firstQuestion);

        $sessionId = $startResponse->json('data.session.id');
        $this->postJson("/api/exams/sessions/{$sessionId}/finish")->assertOk();

        $reviewResponse = $this->getJson("/api/exams/sessions/{$sessionId}/review")->assertOk();
        $reviewResponse
            ->assertJsonPath('data.questions.0.explanation_structured.core_answer', 'Pasal 1 ayat (3) menegaskan Indonesia negara hukum (Opsi B).')
            ->assertJsonCount(2, 'data.questions.0.explanation_structured.step_by_step')
            ->assertJsonPath('data.questions.0.explanation_structured.distractor_notes', 'Opsi A dari ayat (1), Opsi C dari ayat (2).')
            ->assertJsonPath('data.questions.0.explanation_structured.quick_tip', 'Trias Pasal 1: Kesatuan, Kedaulatan, Hukum.');
    }

    public function test_format_pembahasan_seeder_converts_all_110_questions_and_preserves_weights(): void
    {
        $user = User::factory()->create(['email' => 'peserta@arenaskd.id']);

        $this->seed([
            TryoutSampleSeeder::class,
            BatchSoalSkdSeeder::class,
            BatchSoalSkd2Seeder::class,
            BatchSoalSkd3Seeder::class,
        ]);

        $this->assertSame(110, Question::query()->count());

        $this->seed(FormatPembahasanSeeder::class);

        $this->assertSame(110, Question::query()->count());
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'peserta@arenaskd.id']);

        $formatter = app(ExplanationFormatter::class);
        $questions = Question::with('options')->get();

        foreach ($questions as $question) {
            $parsed = $formatter->parse($question->explanation_text);

            $words = preg_split('/\s+/u', trim($parsed['core_answer']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $this->assertGreaterThanOrEqual(3, count($words), "Question {$question->id} core_answer too short.");
            $this->assertLessThanOrEqual(20, count($words), "Question {$question->id} core_answer exceeds 20 words.");
            $this->assertGreaterThanOrEqual(2, count($parsed['step_by_step']), "Question {$question->id} step_by_step < 2.");
            $this->assertLessThanOrEqual(4, count($parsed['step_by_step']), "Question {$question->id} step_by_step > 4.");
            $this->assertNotEmpty($parsed['distractor_notes'], "Question {$question->id} missing distractor_notes.");
            $this->assertNotEmpty($parsed['quick_tip'], "Question {$question->id} missing quick_tip.");

            // Pastikan bobot opsi tetap valid setelah konversi pembahasan
            $weights = $question->options->pluck('score_weight')->sort()->values()->all();
            if ($question->category === 'TKP') {
                $this->assertSame([1, 2, 3, 4, 5], $weights);
            } else {
                $this->assertSame([0, 0, 0, 0, 5], $weights);
            }
        }
    }

    public function test_admin_question_create_form_renders_four_part_template(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.questions.create'))
            ->assertOk()
            ->assertSee('Pembahasan Terstruktur (4 Bagian)')
            ->assertSee(ExplanationFormatter::MARKER_CORE_ANSWER)
            ->assertSee(ExplanationFormatter::MARKER_STEP_BY_STEP)
            ->assertSee(ExplanationFormatter::MARKER_DISTRACTOR_NOTES)
            ->assertSee(ExplanationFormatter::MARKER_QUICK_TIP);
    }
}
