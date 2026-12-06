@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard Utama')
@section('page_subtitle', 'Ringkasan metrik peserta, bank soal terpublikasi, dan tiket QA Arena SKD.')

@section('content')
    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Peserta</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-[#1E40AF]">{{ number_format($totalParticipants) }}</span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-[#1E40AF]">Aktif</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">{{ number_format($completedSessionsCount) }} sesi ujian selesai</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Soal Terpublikasi</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalPublished) }}</span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Published</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">
                TWK: <strong>{{ $publishedTwk }}</strong> · TIU: <strong>{{ $publishedTiu }}</strong> · TKP: <strong>{{ $publishedTkp }}</strong>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Paket Tryout Aktif</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($activePackagesCount) }}</span>
                <a href="{{ route('admin.packages.index') }}" class="text-xs font-semibold text-[#1E40AF] hover:underline">Kelola →</a>
            </div>
            <p class="text-xs text-slate-500 mt-2">Tersedia untuk aplikasi Android & Web</p>
        </div>

        <div class="bg-white rounded-2xl border-2 {{ $openReportsCount > 0 ? 'border-[#F59E0B]' : 'border-slate-200' }} p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Tiket Laporan Open</div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold {{ $openReportsCount > 0 ? 'text-[#D97706]' : 'text-slate-900' }}">
                    {{ number_format($openReportsCount) }}
                </span>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#FEF3C7] text-amber-900 hover:bg-amber-200">
                    Tinjau →
                </a>
            </div>
            <p class="text-xs text-slate-500 mt-2">Laporan crowd-verification peserta</p>
        </div>
    </div>

    <!-- Distribusi Kategori Terpublikasi & Status Pipeline QA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Soal Published per Kategori</h2>
                <span class="text-xs font-semibold text-[#1E40AF]">Standar SKD</span>
            </div>

            <div class="space-y-3">
                <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-100 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-[#1E40AF]">TWK</div>
                        <div class="text-xs text-slate-500">Tes Wawasan Kebangsaan</div>
                    </div>
                    <span class="text-xl font-extrabold text-[#1E40AF]">{{ $publishedTwk }}</span>
                </div>

                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-amber-800">TIU</div>
                        <div class="text-xs text-slate-500">Tes Intelegensia Umum</div>
                    </div>
                    <span class="text-xl font-extrabold text-amber-700">{{ $publishedTiu }}</span>
                </div>

                <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-100 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-emerald-800">TKP</div>
                        <div class="text-xs text-slate-500">Tes Karakteristik Pribadi</div>
                    </div>
                    <span class="text-xl font-extrabold text-emerald-700">{{ $publishedTkp }}</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 grid grid-cols-3 gap-2 text-center text-xs">
                <div class="p-2 rounded-lg bg-slate-50">
                    <div class="text-slate-400">Draft</div>
                    <div class="font-bold text-slate-700">{{ $questionStatusCounts['draft'] ?? 0 }}</div>
                </div>
                <div class="p-2 rounded-lg bg-amber-50">
                    <div class="text-amber-600">Verified</div>
                    <div class="font-bold text-amber-800">{{ $questionStatusCounts['verified'] ?? 0 }}</div>
                </div>
                <div class="p-2 rounded-lg bg-emerald-50">
                    <div class="text-emerald-600">Published</div>
                    <div class="font-bold text-emerald-800">{{ $questionStatusCounts['published'] ?? 0 }}</div>
                </div>
            </div>
        </div>

        <!-- Daftar Tiket Laporan Open Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-bold text-slate-900">Tiket Laporan Soal Terbaru (Open)</h2>
                    <p class="text-xs text-slate-500">Segera verifikasi laporan peserta untuk menjaga akurasi 100%.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-[#1E40AF] hover:underline">
                    Lihat Semua →
                </a>
            </div>

            @if($recentOpenReports->isEmpty())
                <div class="py-10 text-center text-sm text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    Tidak ada tiket laporan soal berstatus <strong>open</strong> saat ini.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($recentOpenReports as $report)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="px-2 py-0.5 rounded-md font-bold bg-blue-50 text-[#1E40AF]">
                                        {{ $report->question?->category ?? '-' }}
                                    </span>
                                    <span class="font-semibold text-slate-700">{{ $report->question?->sub_category }}</span>
                                    <span class="text-slate-400">· oleh {{ $report->user?->name }}</span>
                                </div>
                                <p class="text-sm text-slate-800 line-clamp-2">{{ $report->reason }}</p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($report->question)
                                    <a href="{{ route('admin.questions.edit', $report->question_id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-[#1E40AF] text-white text-xs font-semibold hover:bg-blue-900">
                                        Perbaiki Soal
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
