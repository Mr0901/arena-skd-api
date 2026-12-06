<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionReport;
use App\Models\TryoutPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_user_cannot_access_admin_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));

        $regularUser = User::factory()->create([
            'email' => 'user@arenaskd.id',
            'password' => 'password123',
            'role' => 'user',
        ]);

        // Non-admin ditolak saat mencoba login ke halaman admin
        $this->post('/admin/login', [
            'email' => 'user@arenaskd.id',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Non-admin yang sudah terautentikasi via session juga ditolak oleh middleware admin
        $this->actingAs($regularUser)
            ->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard_metrics(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@arenaskd.id',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        User::factory()->count(2)->create(['role' => 'user']);

        $package = TryoutPackage::create([
            'title' => 'Paket Uji',
            'type' => 'mini_quiz',
            'duration_minutes' => 15,
            'is_free' => true,
            'is_active' => true,
        ]);

        $qTwk = Question::create([
            'tryout_package_id' => $package->id,
            'category' => 'TWK',
            'sub_category' => 'Nasionalisme',
            'question_text' => 'Pertanyaan TWK terpublikasi',
            'explanation_text' => 'Pembahasan TWK',
            'status' => 'published',
        ]);

        QuestionReport::create([
            'user_id' => User::where('role', 'user')->firstOrFail()->id,
            'question_id' => $qTwk->id,
            'reason' => 'Terdapat salah ketik pada opsi B.',
            'status' => 'open',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@arenaskd.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Utama')
            ->assertSee('Soal Terpublikasi')
            ->assertSee('Tiket Laporan Open');
    }

    public function test_admin_can_crud_tryout_packages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/packages', [
                'title' => 'Tryout Akbar CPNS 2026',
                'description' => 'Simulasi serentak 110 soal',
                'type' => 'akbar',
                'duration_minutes' => 100,
                'is_free' => 0,
                'price' => 25000,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.packages.index'));

        $package = TryoutPackage::where('title', 'Tryout Akbar CPNS 2026')->firstOrFail();
        $this->assertFalse($package->is_free);
        $this->assertSame(25000, $package->price);

        $this->actingAs($admin)
            ->put("/admin/packages/{$package->id}", [
                'title' => 'Tryout Akbar CPNS 2026 (Gratis)',
                'description' => 'Dibuka gratis',
                'type' => 'akbar',
                'duration_minutes' => 100,
                'is_free' => 1,
                'price' => 99000,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.packages.index'));

        $package->refresh();
        $this->assertTrue($package->is_free);
        $this->assertSame(0, $package->price);

        $this->actingAs($admin)
            ->delete("/admin/packages/{$package->id}")
            ->assertRedirect(route('admin.packages.index'));

        $this->assertSoftDeleted('tryout_packages', ['id' => $package->id]);
    }

    public function test_question_weight_validation_and_qa_status_workflow(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $package = TryoutPackage::create([
            'title' => 'Paket QA',
            'type' => 'cat_full',
            'duration_minutes' => 100,
            'is_free' => true,
            'is_active' => true,
        ]);

        // 1. TWK gagal jika opsi bernilai 5 ada 2 buah
        $this->actingAs($admin)
            ->post('/admin/questions', [
                'tryout_package_id' => $package->id,
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Pertanyaan TWK dengan bobot invalid',
                'options' => $this->buildOptionsPayload([5, 5, 0, 0, 0]),
            ])
            ->assertSessionHasErrors('options');

        // 2. TKP gagal jika bobot tidak unik 5,4,3,2,1
        $this->actingAs($admin)
            ->post('/admin/questions', [
                'tryout_package_id' => $package->id,
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Pertanyaan TKP dengan bobot kembar',
                'options' => $this->buildOptionsPayload([5, 5, 3, 2, 1]),
            ])
            ->assertSessionHasErrors('options');

        // 3. TIU Figural valid dengan gambar dan bobot 5,0,0,0,0 (pembahasan awalnya kosong)
        $this->actingAs($admin)
            ->post('/admin/questions', [
                'tryout_package_id' => $package->id,
                'category' => 'TIU',
                'sub_category' => 'Figural - Serial Gambar',
                'question_text' => 'Tentukan kelanjutan pola gambar berikut.',
                'image' => UploadedFile::fake()->image('figural.png', 200, 200),
                'explanation_text' => '',
                'legal_reference' => 'Rotasi 90 derajat searah jarum jam',
                'youtube_video_id' => 'dQw4w9WgXcQ',
                'options' => $this->buildOptionsPayload([0, 5, 0, 0, 0]),
            ])
            ->assertRedirect(route('admin.questions.index'));

        $question = Question::where('sub_category', 'Figural - Serial Gambar')->firstOrFail();
        $this->assertSame('draft', $question->status);
        $this->assertNotNull($question->image_path);
        Storage::disk('public')->assertExists($question->image_path);

        // 4. Tidak bisa publish saat masih draft
        $this->actingAs($admin)
            ->patch("/admin/questions/{$question->id}/publish")
            ->assertSessionHas('error');
        $this->assertSame('draft', $question->fresh()->status);

        // 5. Verify berhasil, namun tetap gagal publish karena explanation_text masih kosong
        $this->actingAs($admin)
            ->patch("/admin/questions/{$question->id}/verify")
            ->assertSessionHas('success');
        $this->assertSame('verified', $question->fresh()->status);

        $this->actingAs($admin)
            ->patch("/admin/questions/{$question->id}/publish")
            ->assertSessionHas('error');
        $this->assertSame('verified', $question->fresh()->status);

        // 6. Isi pembahasan lalu publish -> berhasil!
        $question->update(['explanation_text' => 'Gambar berputar 90 derajat searah jarum jam pada setiap langkah.']);
        $this->actingAs($admin)
            ->patch("/admin/questions/{$question->id}/publish")
            ->assertSessionHas('success');
        $this->assertSame('published', $question->fresh()->status);
    }

    public function test_admin_can_view_and_resolve_question_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $question = Question::create([
            'category' => 'TWK',
            'sub_category' => 'Bela Negara',
            'question_text' => 'Contoh soal bela negara',
            'explanation_text' => 'Pembahasan bela negara',
            'status' => 'published',
        ]);
        foreach (['A', 'B', 'C', 'D', 'E'] as $idx => $label) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_label' => $label,
                'option_text' => "Opsi {$label}",
                'score_weight' => $idx === 0 ? 5 : 0,
            ]);
        }

        $report = QuestionReport::create([
            'user_id' => $user->id,
            'question_id' => $question->id,
            'reason' => 'Kunci jawaban kurang tepat.',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->get('/admin/reports')
            ->assertOk()
            ->assertSee('Kunci jawaban kurang tepat.');

        $this->actingAs($admin)
            ->patch("/admin/reports/{$report->id}/resolve")
            ->assertSessionHas('success');

        $this->assertSame('resolved', $report->fresh()->status);
    }

    /**
     * @param  array<int, int>  $weights
     * @return array<string, array{option_text: string, score_weight: int}>
     */
    private function buildOptionsPayload(array $weights): array
    {
        $payload = [];
        foreach (['A', 'B', 'C', 'D', 'E'] as $index => $label) {
            $payload[$label] = [
                'option_text' => "Pilihan {$label}",
                'score_weight' => $weights[$index],
            ];
        }

        return $payload;
    }
}
