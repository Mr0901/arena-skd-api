@extends('layouts.admin')

@section('title', 'Bank Soal & Quality Assurance')
@section('page_title', 'Bank Soal & Quality Assurance')
@section('page_subtitle', 'Kelola soal TWK, TIU, TKP dan alur QA berjenjang: Draft → Verified → Published.')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan / sub-materi..."
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">

            <select name="package_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm max-w-xs">
                <option value="">Semua Paket</option>
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}" @selected((string) request('package_id') === (string) $pkg->id)>
                        {{ $pkg->title }}
                    </option>
                @endforeach
            </select>

            <select name="category" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">Semua Kategori</option>
                <option value="TWK" @selected(request('category') === 'TWK')>TWK</option>
                <option value="TIU" @selected(request('category') === 'TIU')>TIU</option>
                <option value="TKP" @selected(request('category') === 'TKP')>TKP</option>
            </select>

            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="verified" @selected(request('status') === 'verified')>Verified</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.questions.create', ['package_id' => request('package_id')]) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white text-sm font-bold shadow-sm">
            <span>+ Tambah Soal Baru</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Soal & Sub-Materi</th>
                        <th class="px-5 py-3.5">Paket</th>
                        <th class="px-5 py-3.5">Pembahasan</th>
                        <th class="px-5 py-3.5">Status QA</th>
                        <th class="px-5 py-3.5 text-right">Alur QA & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($questions as $question)
                        @php
                            $canPublish = $question->status === 'verified' && !empty(trim((string) $question->explanation_text));
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 max-w-md">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 rounded-md text-xs font-bold
                                        {{ $question->category === 'TWK' ? 'bg-blue-50 text-[#1E40AF]' : ($question->category === 'TIU' ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-800') }}">
                                        {{ $question->category }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-600">{{ $question->sub_category }}</span>
                                    @if($question->youtube_video_id)
                                        <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 text-[10px] font-bold">YT</span>
                                    @endif
                                </div>
                                <div class="text-slate-900 line-clamp-2">{{ $question->question_text }}</div>
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-600">
                                {{ $question->tryoutPackage?->title ?? 'Bank Soal Umum' }}
                            </td>

                            <td class="px-5 py-4 text-xs">
                                @if(!empty(trim((string) $question->explanation_text)))
                                    <span class="text-emerald-700 font-semibold">Terisi</span>
                                @else
                                    <span class="text-red-600 font-semibold">Kosong</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($question->status === 'published')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Published</span>
                                @elseif($question->status === 'verified')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#FEF3C7] text-amber-900">Verified</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ ucfirst($question->status) }}</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if($question->status !== 'verified' && $question->status !== 'published')
                                        <form method="POST" action="{{ route('admin.questions.verify', $question) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-[#F59E0B] text-blue-950 text-xs font-bold hover:bg-amber-400">
                                                Verify
                                            </button>
                                        </form>
                                    @endif

                                    @if($question->status !== 'published')
                                        <form method="POST" action="{{ route('admin.questions.publish', $question) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    @disabled(! $canPublish)
                                                    title="{{ $canPublish ? 'Publikasikan soal' : 'Wajib berstatus Verified dan Pembahasan terisi' }}"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold {{ $canPublish ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                                                Publish
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.questions.edit', $question) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-100">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.questions.destroy', $question) }}"
                                          onsubmit="return confirm('Hapus soal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada soal ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($questions->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $questions->links() }}
            </div>
        @endif
    </div>
@endsection
