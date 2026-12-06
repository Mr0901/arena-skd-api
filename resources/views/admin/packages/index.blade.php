@extends('layouts.admin')

@section('title', 'Manajemen Paket Tryout')
@section('page_title', 'Manajemen Paket Tryout')
@section('page_subtitle', 'Kelola paket CAT Full, Mini Quiz, dan Tryout Akbar Nasional.')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul paket..."
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
            <select name="type" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">Semua Tipe</option>
                <option value="cat_full" @selected(request('type') === 'cat_full')>CAT Full</option>
                <option value="mini_quiz" @selected(request('type') === 'mini_quiz')>Mini Quiz</option>
                <option value="akbar" @selected(request('type') === 'akbar')>Tryout Akbar</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.packages.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white text-sm font-bold shadow-sm transition">
            <span>+ Tambah Paket Tryout</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Paket</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Akses</th>
                        <th class="px-5 py-3.5">Soal (Published/Total)</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($packages as $package)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $package->title }}</div>
                                @if($package->description)
                                    <div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $package->description }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#1E40AF]">
                                    {{ strtoupper(str_replace('_', ' ', $package->type)) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-medium">{{ $package->duration_minutes }} Menit</td>
                            <td class="px-5 py-4">
                                @if($package->is_free)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">GRATIS</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#FEF3C7] text-amber-900">
                                        PREMIUM · Rp{{ number_format($package->price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-bold text-slate-900">{{ $package->published_questions_count }}</span>
                                <span class="text-slate-400">/ {{ $package->questions_count }}</span>
                            </td>
                            <td class="px-5 py-4">
                                @if($package->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.questions.index', ['package_id' => $package->id]) }}"
                                       class="px-3 py-1.5 rounded-lg bg-blue-50 text-[#1E40AF] text-xs font-semibold hover:bg-blue-100">
                                        Soal
                                    </a>
                                    <a href="{{ route('admin.packages.edit', $package) }}"
                                       class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-100">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}"
                                          onsubmit="return confirm('Hapus paket tryout ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                Belum ada paket tryout yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($packages->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
@endsection
