@extends('layouts.admin')

@section('title', 'Manajemen Tiket Laporan Soal')
@section('page_title', 'Manajemen Tiket Laporan Soal')
@section('page_subtitle', 'Tindak lanjuti laporan kesalahan soal atau kunci jawaban dari peserta.')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.reports.index') }}"
               class="px-3.5 py-2 rounded-xl border {{ !request('status') ? 'bg-[#1E40AF] text-white border-[#1E40AF]' : 'bg-white text-slate-700 border-slate-200' }}">
                Semua ({{ $openCount + $resolvedCount }})
            </a>
            <a href="{{ route('admin.reports.index', ['status' => 'open']) }}"
               class="px-3.5 py-2 rounded-xl border {{ request('status') === 'open' ? 'bg-[#F59E0B] text-blue-950 border-[#F59E0B]' : 'bg-white text-slate-700 border-slate-200' }}">
                Open ({{ $openCount }})
            </a>
            <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}"
               class="px-3.5 py-2 rounded-xl border {{ request('status') === 'resolved' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">
                Resolved ({{ $resolvedCount }})
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Pelapor</th>
                        <th class="px-5 py-3.5">Soal Terlapor</th>
                        <th class="px-5 py-3.5">Alasan Laporan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $report)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">{{ $report->user?->name ?? 'Pengguna Terhapus' }}</div>
                                <div class="text-xs text-slate-500">{{ $report->user?->email }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $report->created_at?->format('d M Y H:i') }}</div>
                            </td>

                            <td class="px-5 py-4 max-w-sm">
                                @if($report->question)
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#1E40AF] text-xs font-bold">
                                            {{ $report->question->category }}
                                        </span>
                                        <span class="text-xs font-semibold text-slate-600">{{ $report->question->sub_category }}</span>
                                    </div>
                                    <div class="text-xs text-slate-700 line-clamp-2">{{ $report->question->question_text }}</div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Soal tidak tersedia</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 max-w-md text-slate-800">
                                {{ $report->reason }}
                            </td>

                            <td class="px-5 py-4">
                                @if($report->status === 'open')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#FEF3C7] text-amber-900">Open</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Resolved</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if($report->question)
                                        <a href="{{ route('admin.questions.edit', $report->question_id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-[#1E40AF] text-white text-xs font-semibold hover:bg-blue-900">
                                            Lihat & Perbaiki Soal
                                        </a>
                                    @endif

                                    @if($report->status === 'open')
                                        <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">
                                                Tandai Resolved
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.reports.reopen', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100">
                                                Buka Lagi
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada tiket laporan soal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reports->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection
