@extends('layouts.admin')

@section('title', 'Tambah Soal Baru')
@section('page_title', 'Tambah Soal Baru')
@section('page_subtitle', 'Soal baru otomatis berstatus Draft dan wajib lolos validasi bobot SKD 2026.')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.questions.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.questions._form')

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.questions.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white text-sm font-bold shadow-sm">
                    Simpan Soal (Draft)
                </button>
            </div>
        </form>
    </div>
@endsection
