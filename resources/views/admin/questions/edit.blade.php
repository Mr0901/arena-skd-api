@extends('layouts.admin')

@section('title', 'Edit & QA Soal #' . $question->id)
@section('page_title', 'Edit & Quality Assurance Soal #' . $question->id)
@section('page_subtitle', $question->category . ' · ' . $question->sub_category)

@section('content')
    @php
        $hasExplanation = !empty(trim((string) $question->explanation_text));
        $canPublish = $question->status === 'verified' && $hasExplanation;
        $openReports = $question->reports->where('status', 'open');
    @endphp

    <!-- Panel Status QA & Transisi Berjenjang -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Status QA Saat Ini:</span>
            @if($question->status === 'published')
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">PUBLISHED (Tayang di Aplikasi)</span>
            @elseif($question->status === 'verified')
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FEF3C7] text-amber-900">VERIFIED (Siap Dipublikasikan)</span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ strtoupper($question->status) }}</span>
            @endif

            @if(! $canPublish && $question->status !== 'published')
                <span class="text-xs text-slate-500">
                    Syarat Publish:
                    {!! $question->status === 'verified' ? '<strong class="text-emerald-700">✓ Verified</strong>' : '<strong class="text-red-600">✗ Belum Verified</strong>' !!},
                    {!! $hasExplanation ? '<strong class="text-emerald-700">✓ Pembahasan terisi</strong>' : '<strong class="text-red-600">✗ Pembahasan kosong</strong>' !!}
                </span>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($question->status !== 'draft')
                <form method="POST" action="{{ route('admin.questions.draft', $question) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-bold hover:bg-slate-50">
                        Kembalikan ke Draft
                    </button>
                </form>
            @endif

            @if($question->status !== 'verified' && $question->status !== 'published')
                <form method="POST" action="{{ route('admin.questions.verify', $question) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-[#F59E0B] text-blue-950 text-xs font-bold hover:bg-amber-400 shadow-sm">
                        Verifikasi Soal (Verify)
                    </button>
                </form>
            @endif

            @if($question->status !== 'published')
                <form method="POST" action="{{ route('admin.questions.publish', $question) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            @disabled(! $canPublish)
                            class="px-4 py-2 rounded-xl text-xs font-bold shadow-sm {{ $canPublish ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                        Publikasikan Soal (Publish)
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Tiket Laporan Terkait Jika Ada -->
    @if($openReports->isNotEmpty())
        <div class="rounded-2xl border-2 border-[#F59E0B] bg-amber-50/70 p-5 space-y-3">
            <div class="font-bold text-amber-950 text-sm">
                Ada {{ $openReports->count() }} Tiket Laporan Peserta (Open) untuk Soal Ini:
            </div>
            <div class="space-y-2">
                @foreach($openReports as $rep)
                    <div class="bg-white rounded-xl border border-amber-200 p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <div class="text-xs text-slate-500">Pelapor: <strong>{{ $rep->user?->name ?? 'Peserta' }}</strong> · {{ $rep->created_at?->format('d M Y H:i') }}</div>
                            <div class="text-slate-800 mt-0.5">{{ $rep->reason }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">
                                Tandai Resolved
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Form Edit Soal -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.questions.update', $question) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.questions._form')

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                <a href="{{ route('admin.questions.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ← Kembali ke Daftar Soal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white text-sm font-bold shadow-sm">
                    Simpan Perubahan Soal
                </button>
            </div>
        </form>
    </div>
@endsection
