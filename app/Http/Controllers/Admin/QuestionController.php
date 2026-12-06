<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionRequest;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Services\QuestionValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;

class QuestionController extends Controller
{
    /**
     * Daftar sub-kategori kisi-kisi resmi SKD sesuai PRD.
     *
     * @var array<string, list<string>>
     */
    private const OFFICIAL_SUB_CATEGORIES = [
        'TWK' => [
            'Nasionalisme',
            'Integritas',
            'Bela Negara',
            'Empat Konsensus Kebangsaan',
            'Bahasa Indonesia',
        ],
        'TIU' => [
            'Verbal - Silogisme',
            'Verbal - Penalaran Induktif',
            'Verbal - Penalaran Analitis',
            'Numerik - Berhitung Cepat',
            'Numerik - Deret Angka',
            'Numerik - Perbandingan Kuantitatif',
            'Numerik - Soal Cerita',
            'Figural - Serial Gambar',
            'Figural - Analogi Gambar',
            'Figural - Penalaran Matriks',
        ],
        'TKP' => [
            'Pelayanan Publik',
            'Jejaring Kerja',
            'Sosial Budaya',
            'Teknologi Informasi dan Komunikasi',
            'Profesionalisme',
            'Anti Radikalisme',
        ],
    ];

    public function index(Request $request): View
    {
        $query = Question::query()
            ->with(['tryoutPackage:id,title', 'options']);

        if ($request->filled('package_id')) {
            $query->where('tryout_package_id', $request->integer('package_id'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('question_text', 'like', "%{$search}%")
                    ->orWhere('sub_category', 'like', "%{$search}%");
            });
        }

        $questions = $query->latest()->paginate(15)->withQueryString();
        $packages = TryoutPackage::query()->orderBy('title')->get(['id', 'title']);

        return view('admin.questions.index', compact('questions', 'packages'));
    }

    public function create(Request $request): View
    {
        $packages = TryoutPackage::query()->orderBy('title')->get(['id', 'title']);
        $subCategories = self::OFFICIAL_SUB_CATEGORIES;
        $defaultPackageId = $request->integer('package_id') ?: null;

        return view('admin.questions.create', compact('packages', 'subCategories', 'defaultPackageId'));
    }

    public function store(QuestionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('questions', 'public');
            }

            $question = Question::create([
                'tryout_package_id' => $validated['tryout_package_id'] ?? null,
                'category' => $validated['category'],
                'sub_category' => $validated['sub_category'],
                'question_text' => $validated['question_text'],
                'image_path' => $imagePath,
                'explanation_text' => $validated['explanation_text'] ?? null,
                'legal_reference' => $validated['legal_reference'] ?? null,
                'youtube_video_id' => $validated['youtube_video_id'] ?? null,
                'status' => 'draft',
            ]);

            $this->syncOptions($question, $validated['options']);
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal baru berhasil disimpan dengan status Draft.');
    }

    public function edit(Question $question): View
    {
        $question->load(['options', 'reports' => fn ($q) => $q->with('user:id,name')->latest()]);
        $packages = TryoutPackage::query()->orderBy('title')->get(['id', 'title']);
        $subCategories = self::OFFICIAL_SUB_CATEGORIES;
        $optionsByLabel = $question->options->keyBy('option_label');

        return view('admin.questions.edit', compact('question', 'packages', 'subCategories', 'optionsByLabel'));
    }

    public function update(QuestionRequest $request, Question $question): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $question) {
            $imagePath = $question->image_path;

            if ($request->boolean('remove_image') && $imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }

            if ($request->hasFile('image')) {
                if ($imagePath !== null) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file('image')->store('questions', 'public');
            }

            $question->update([
                'tryout_package_id' => $validated['tryout_package_id'] ?? null,
                'category' => $validated['category'],
                'sub_category' => $validated['sub_category'],
                'question_text' => $validated['question_text'],
                'image_path' => $imagePath,
                'explanation_text' => $validated['explanation_text'] ?? null,
                'legal_reference' => $validated['legal_reference'] ?? null,
                'youtube_video_id' => $validated['youtube_video_id'] ?? null,
            ]);

            $this->syncOptions($question, $validated['options']);
        });

        return redirect()->route('admin.questions.edit', $question)
            ->with('success', 'Butir soal dan bobot opsi berhasil diperbarui.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil dihapus dari daftar aktif.');
    }

    /**
     * Transisi status QA: Draft / In Review -> Verified.
     */
    public function verify(Question $question, QuestionValidationService $validationService): RedirectResponse
    {
        $question->load('options');

        try {
            $validationService->validateOptionWeights(
                $question->category,
                $question->options->map(fn (QuestionOption $opt) => ['score_weight' => $opt->score_weight])->all()
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', 'Gagal memverifikasi soal: '.$e->getMessage());
        }

        $question->update(['status' => 'verified']);

        return back()->with('success', 'Soal #'.$question->id.' telah terverifikasi (Verified).');
    }

    /**
     * Transisi status QA: Verified -> Published (wajib sudah verified dan memiliki pembahasan).
     */
    public function publish(Question $question, QuestionValidationService $validationService): RedirectResponse
    {
        if ($question->status !== 'verified') {
            return back()->with('error', 'Soal tidak dapat dipublikasikan karena belum berstatus Verified.');
        }

        if (empty(trim((string) $question->explanation_text))) {
            return back()->with('error', 'Kolom pembahasan wajib diisi sebelum soal dapat dipublikasikan.');
        }

        $question->load('options');

        try {
            $validationService->validateOptionWeights(
                $question->category,
                $question->options->map(fn (QuestionOption $opt) => ['score_weight' => $opt->score_weight])->all()
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', 'Gagal mempublikasikan soal: '.$e->getMessage());
        }

        $question->update(['status' => 'published']);

        return back()->with('success', 'Soal #'.$question->id.' resmi berstatus Published dan tayang di aplikasi.');
    }

    /**
     * Kembalikan status soal ke Draft untuk revisi ulang.
     */
    public function draft(Question $question): RedirectResponse
    {
        $question->update(['status' => 'draft']);

        return back()->with('success', 'Status soal #'.$question->id.' dikembalikan ke Draft.');
    }

    /**
     * Sinkronkan opsi A-E beserta bobot nilai ke tabel question_options.
     *
     * @param  array<string, array{option_text: string, score_weight: int|string}>  $options
     */
    private function syncOptions(Question $question, array $options): void
    {
        foreach (['A', 'B', 'C', 'D', 'E'] as $label) {
            QuestionOption::updateOrCreate(
                [
                    'question_id' => $question->id,
                    'option_label' => $label,
                ],
                [
                    'option_text' => $options[$label]['option_text'],
                    'score_weight' => (int) $options[$label]['score_weight'],
                ]
            );
        }
    }
}
