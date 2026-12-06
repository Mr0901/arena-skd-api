@extends('layouts.admin')

@section('title', 'Edit Paket Tryout')
@section('page_title', 'Edit Paket Tryout')
@section('page_subtitle', $package->title)

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.packages.update', $package) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.packages._form')

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.packages.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Kembali
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white text-sm font-bold shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
